<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['member', 'details.book'])->latest()->paginate(10);
        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $members = Member::all();
        $books = Book::where('stock', '>', 0)->get();
        return view('borrowings.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'borrow_date' => 'required|date',
            'book_ids' => 'required|array',
            'book_ids.*' => 'exists:books,id',
            'quantities' => 'required|array',
            'quantities.*' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $borrowing = Borrowing::create([
                    'member_id' => $request->member_id,
                    'borrow_date' => $request->borrow_date,
                    'status' => 'borrowed',
                ]);

                foreach ($request->book_ids as $index => $book_id) {
                    $qty = $request->quantities[$index];
                    $book = Book::lockForUpdate()->find($book_id);

                    if ($book->stock < $qty) {
                        throw new \Exception("Stok buku {$book->title} tidak mencukupi!");
                    }

                    $borrowing->details()->create([
                        'book_id' => $book_id,
                        'quantity' => $qty,
                    ]);

                    $book->decrement('stock', $qty);
                }
            });

            return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil dicatat!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        DB::transaction(function () use ($borrowing) {
            $borrowing->update([
                'status' => 'returned',
                'return_date' => now(),
            ]);

            foreach ($borrowing->details as $detail) {
                $detail->book->increment('stock', $detail->quantity);
            }
        });

        return redirect()->back()->with('success', 'Buku berhasil dikembalikan!');
    }

    public function destroy(Borrowing $borrowing)
    {
        DB::transaction(function () use ($borrowing) {
            if ($borrowing->status === 'borrowed') {
                foreach ($borrowing->details as $detail) {
                    $detail->book->increment('stock', $detail->quantity);
                }
            }
            
            $borrowing->details()->delete();
            $borrowing->delete();
        });

        return redirect()->route('borrowings.index')->with('success', 'Data peminjaman berhasil dihapus.');
    }
}