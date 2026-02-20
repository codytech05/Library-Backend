<?php

namespace App\Http\Controllers;

use App\Models\Reader;
use App\Models\Issue;
use App\Models\IssueBook;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IssueController extends Controller
{

    // ================= STORE =================

    public function store(Request $request)
    {
        $request->validate([
            'READER_ID' => 'nullable|exists:readers,id',
            'BOOK_IDS' => 'required|array|min:1',
            'BOOK_IDS.*' => 'exists:books,id',
            'READER_NAME' => 'required|string',
            'READER_MOBILE_NO' => 'required|digits:10',
            'ADDRESS' => 'required|string',
        ]);

        $issue = DB::transaction(function () use ($request) {

            if ($request->READER_ID) {
                $reader = Reader::find($request->READER_ID);
            } else {
                $reader = Reader::where(
                    'READER_MOBILE_NO',
                    $request->READER_MOBILE_NO
                )->first();
            }

            if (!$reader) {
                $reader = Reader::create([
                    'READER_NAME' => $request->READER_NAME,
                    'READER_MOBILE_NO' => $request->READER_MOBILE_NO,
                    'ADDRESS' => $request->ADDRESS,
                ]);
            } else {
                $reader->update([
                    'READER_NAME' => $request->READER_NAME,
                    'ADDRESS' => $request->ADDRESS,
                ]);
            }

            $issue = Issue::firstOrCreate(
                ['READER_ID' => $reader->id],
                ['ISSUED_AT' => now()]
            );

            $existingBooks = IssueBook::where('ISSUE_ID', $issue->id)
                ->pluck('BOOK_ID')
                ->toArray();

            $booksToAdd = array_diff($request->BOOK_IDS, $existingBooks);

            foreach ($booksToAdd as $bookId) {
                IssueBook::create([
                    'ISSUE_ID' => $issue->id,
                    'BOOK_ID' => $bookId,
                ]);
            }

            return $issue;
        });

        return response()->json([
            'message' => 'Books issued successfully',
            'issue' => $this->formatIssue($issue->id)
        ], 200);
    }


    // ================= INDEX =================

    public function index()
    {
        $issues = Issue::with(['reader', 'books.book'])
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($issue) {
                return $this->mapIssue($issue);
            });

        return response()->json($issues);
    }


    // ================= UPDATE =================

    public function update(Request $request, $id)
    {
        $request->validate([
            'BOOK_IDS' => 'required|array|min:1',
            'BOOK_IDS.*' => 'exists:books,id',
            'READER_NAME' => 'required|string',
            'READER_MOBILE_NO' => 'required|digits:10',
            'ADDRESS' => 'required|string',
        ]);

        DB::transaction(function () use ($request, $id) {

            $issue = Issue::findOrFail($id);
            $reader = Reader::findOrFail($issue->READER_ID);

            $reader->update([
                'READER_NAME' => $request->READER_NAME,
                'READER_MOBILE_NO' => $request->READER_MOBILE_NO,
                'ADDRESS' => $request->ADDRESS,
            ]);

            $existingBooks = IssueBook::where('ISSUE_ID', $issue->id)
                ->pluck('BOOK_ID')
                ->toArray();

            $newBooks = $request->BOOK_IDS;

            $booksToAdd = array_diff($newBooks, $existingBooks);
            $booksToRemove = array_diff($existingBooks, $newBooks);

            IssueBook::where('ISSUE_ID', $issue->id)
                ->whereIn('BOOK_ID', $booksToRemove)
                ->delete();

            foreach ($booksToAdd as $bookId) {
                IssueBook::create([
                    'ISSUE_ID' => $issue->id,
                    'BOOK_ID' => $bookId,
                ]);
            }
        });

        return response()->json([
            'message' => 'Issue updated successfully',
            'issue' => $this->formatIssue($id)
        ], 200);
    }


    // ================= DELETE =================

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {

            $issue = Issue::findOrFail($id);
            $readerId = $issue->READER_ID;

            IssueBook::where('ISSUE_ID', $issue->id)->delete();
            $issue->delete();

            $otherIssues = Issue::where('READER_ID', $readerId)->exists();

            if (!$otherIssues) {
                Reader::where('id', $readerId)->delete();
            }
        });

        return response()->json(['message' => 'Issue deleted successfully'], 200);
    }


    // ================= SEARCH BOOK =================

    public function searchBooks(Request $request)
    {
        return Book::where('BOOK_NAME', 'LIKE', "%{$request->search}%")
            ->orWhere('id', 'LIKE', "%{$request->search}%")
            ->orderBy('BOOK_NAME')
            ->limit(10)
            ->get()
            ->map(fn ($book) => [
                'id' => $book->id,
                'label' => $book->id . ' - ' . $book->BOOK_NAME,
            ]);
    }


    // ================= HELPER METHODS =================

    private function formatIssue($id)
    {
        $issue = Issue::with(['reader', 'books.book'])->findOrFail($id);
        return $this->mapIssue($issue);
    }

    private function mapIssue($issue)
    {
        return [
            'ISSUE_ID' => $issue->id,
            'READER_ID' => $issue->READER_ID,
            'READER_NAME' => $issue->reader->READER_NAME,
            'READER_MOBILE_NO' => $issue->reader->READER_MOBILE_NO,
            'ADDRESS' => $issue->reader->ADDRESS,
            'DATE_TIME' => optional($issue->ISSUED_AT)->format('d-m-Y h:i A'),
            'BOOK_IDS' => $issue->books->pluck('BOOK_ID')->toArray(),
            'BOOKS' => $issue->books->pluck('book.BOOK_NAME')->implode(', ')
        ];
    }
}