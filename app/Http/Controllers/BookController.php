<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    // add new book with image
    public function store(Request $request)
    {
        $request->validate([
            'BOOK_NAME'   => 'required',
            'AUTHOR'      => 'required|string',
            'FRONT_IMAGE' => 'required|image|mimes:jpg,jpeg,png',
            'BACK_IMAGE'  => 'required|image|mimes:jpg,jpeg,png',
        ]);

        // Check if same book already exists
        $exists = Book::where('BOOK_NAME', $request->BOOK_NAME)
                        ->where('AUTHOR', $request->AUTHOR)
                        ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Book already exists'
            ], 409);
        }

            $originalName = pathinfo(
                $request->FRONT_IMAGE->getClientOriginalName(),
                PATHINFO_FILENAME
            );
        
        // Generate image names
        $frontImageName = $originalName . '_front_'. time() . '.' .$request->FRONT_IMAGE->extension();
        $backImageName  = $originalName . '_back_'. time() . '.' .$request->BACK_IMAGE->extension();

        // Store images
        $request->FRONT_IMAGE->storeAs('books', $frontImageName, 'public');
        $request->BACK_IMAGE->storeAs('books', $backImageName, 'public');

        // Create new book data
        $book = Book::create([
            'BOOK_NAME'   => $request->BOOK_NAME,
            'AUTHOR'      => $request->AUTHOR,
            'FRONT_IMAGE' => $frontImageName,
            'BACK_IMAGE'  => $backImageName,
        ]);

        return response()->json([
            'message' => 'Book added successfully',
            'book' => $book
        ], 201);
    }

    // SHOW ALL BOOKS with pagination and search
        public function index(Request $request)
    {
        $query = Book::query();

        // search by book name or author
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('BOOK_NAME', 'LIKE', "%{$search}%")
                ->orWhere('AUTHOR', 'LIKE', "%{$search}%");
            });
        }

        $books = $query->orderBy('id', 'desc')->paginate(10);

        return response()->json([
            'total_books' => $books->total(),
            'current_page' => $books->currentPage(),
            'per_page' => $books->perPage(),
            'books' => $books->items(),
        ], 200);
    }


    // SHOW SINGLE BOOK
    public function show($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Book not found'
            ], 404);
        }

        return response()->json([
            'book' => $book
        ], 200);
    }

    // UPDATE BOOK with image
    public function update(Request $request, $id)
    {
        $request->validate([
            'BOOK_NAME'   => 'sometimes|required|string|max:255',
            'AUTHOR'      => 'sometimes|required|string|max:255',
            'FRONT_IMAGE' => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
            'BACK_IMAGE'  => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Book not found'
            ], 404);
        }

        // Determine new values for duplicate check
        $newBookName = $request->BOOK_NAME ?? $book->BOOK_NAME;
        $newAuthor   = $request->AUTHOR ?? $book->AUTHOR;

        $exists = Book::where('BOOK_NAME', $newBookName)
                      ->where('AUTHOR', $newAuthor)
                      ->where('id', '!=', $id)
                      ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Book with same name and author already exists'
            ], 409);
        }

        // Update text fields
        $book->BOOK_NAME = $newBookName;
        $book->AUTHOR    = $newAuthor;

        // Update FRONT IMAGE
        if ($request->hasFile('FRONT_IMAGE')) {

            if ($book->FRONT_IMAGE && 
                Storage::disk('public')->exists('books/' . $book->FRONT_IMAGE)) {
                Storage::disk('public')->delete('books/' . $book->FRONT_IMAGE);
            }

            $frontImageName = time() . '_front.' . $request->FRONT_IMAGE->extension();
            $request->FRONT_IMAGE->storeAs('books', $frontImageName, 'public');

            $book->FRONT_IMAGE = $frontImageName;
        }

        // Update BACK IMAGE
        if ($request->hasFile('BACK_IMAGE')) {

            if ($book->BACK_IMAGE && 
                Storage::disk('public')->exists('books/' . $book->BACK_IMAGE)) {
                Storage::disk('public')->delete('books/' . $book->BACK_IMAGE);
            }

            $backImageName = time() . '_back.' . $request->BACK_IMAGE->extension();
            $request->BACK_IMAGE->storeAs('books', $backImageName, 'public');

            $book->BACK_IMAGE = $backImageName;
        }

        $book->save();

        return response()->json([
            'message' => 'Book updated successfully',
            'book'    => $book
        ], 200);
    }

    // delete books with (whole record deletion)
    public function destroy(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book){
            return response()->json([
                'message' => 'Book not found'
            ], 404);
        }
    
        // delete both images and book 
        if ($book->FRONT_IMAGE){
            Storage::disk('public')->delete('books/' . $book->FRONT_IMAGE);
        }
        if ($book->BACK_IMAGE)
        Storage::disk('public')->delete('books/' . $book->BACK_IMAGE);
        $book->delete();

        return response()->json([
            'message' => 'Book and images deleted successfully'
        ], 200);
    }

    
}
