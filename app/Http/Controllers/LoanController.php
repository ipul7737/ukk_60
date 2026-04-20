<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{

    // minjem
    public function store(Book $book)
    {
        // stok cek
        if ($book->stok <= 0) {
            return back()->with('error', 'Buku tidak tersedia');
        }

        Loan::create([
            'user_id'       => Auth::id(),
            'book_id'       => $book->id,
            'tanggal_pinjam' => now(),
            'due_date'      => now()->addDays(3),
            'status'        => 'dipinjam',
            'denda'         => 0
        ]);

        // kurangi stok
        $book->decrement('stok');

        return back()->with('success', 'Buku berhasil dipinjam');
    }


    // halaman minjem admin
    public function index(Request $request)
    {
        $search = $request->search;

        $loans = Loan::with(['user', 'book'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%");
                })
                ->orWhereHas('book', function ($q) use ($search) {
                    $q->where('judul', 'like', "%$search%");
                });
            })
            ->latest()
            ->get();

        return view('admin.peminjaman.index', compact('loans'));
    }


    // balikin buku admin
    public function kembalikan($id)
    {
        $loan = Loan::findOrFail($id);
        $book = Book::find($loan->book_id);
        $today = now();
        $denda = 0;

        if ($today->greaterThan($loan->due_date)) {
            $days = $today->diffInDays($loan->due_date);
            $denda = $days * 1000;
        }

        $loan->update([
            'tanggal_kembali' => $today,
            'denda'           => $denda,
            'status'          => 'kembali'
        ]);

        if ($book) {
            $book->increment('stok');
        }

        return back()->with('success', 'Buku berhasil dikembalikan');
    }


    // minjem murid
    public function myLoans()
    {
        $loans = Loan::with('book')
            ->where('user_id', Auth::id())
            ->get();

        return view('murid.pinjam', compact('loans'));
    }


    // riwayat pengembalian admin
    public function riwayat()
    {
        $loans = Loan::with(['user', 'book'])
            ->where('status', 'kembali')
            ->latest()
            ->get();

        return view('admin.riwayat.index', compact('loans'));
    }


    // buku yg lagi dipinjem murid
    public function pengembalian()
    {
        $loans = Loan::with('book')
            ->where('user_id', Auth::id())
            ->where('status', 'dipinjam')
            ->get();

        return view('murid.pengembalian', compact('loans'));
    }


    // kembalikan buku pro
    public function kembalikanMurid($id)
    {
        $loan = Loan::findOrFail($id);

        if ($loan->user_id !== Auth::id()) {
            return back()->with('error', 'Akses ditolak');
        }

        $book = Book::find($loan->book_id);
        $today = now();
        $denda = 0;

        if ($today->greaterThan($loan->due_date)) {
            $days = $today->diffInDays($loan->due_date);
            $denda = $days * 1000;
        }

        $loan->update([
            'tanggal_kembali' => $today,
            'denda'           => $denda,
            'status'          => 'kembali'
        ]);

        if ($book) {
            $book->increment('stok');
        }

        return back()->with('success', 'Buku berhasil dikembalikan');
    }


    // riwayat minjem m
    public function riwayatMurid()
    {
        $loans = Loan::with('book')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('murid.riwayat', compact('loans'));
    }
}
