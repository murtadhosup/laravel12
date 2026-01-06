<?php
namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function dashboard()
    {
        $income = Transaction::where('type','income')->sum('amount');
        $expense = Transaction::where('type','expense')->sum('amount');
        $balance = $income - $expense;
        $latest = Transaction::latest('date')->take(5)->get();

        return view('dashboard', compact('income','expense','balance','latest'));
    }

    public function index(Request $req)
    {
        $q = Transaction::query();

        if ($req->filled('type')) $q->where('type',$req->type);
        if ($req->filled('search')) $q->where('title','like','%'.$req->search.'%');

        $transactions = $q->orderBy('date','desc')->paginate(10)->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        return view('transactions.create');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'title'=>'required|string|max:255',
            'type'=>'required|in:income,expense',
            'amount'=>'required|numeric|min:0',
            'date'=>'required|date',
            'notes'=>'nullable|string'
        ]);

        Transaction::create($data);

        return redirect()->route('transactions.index')->with('success','Transaksi berhasil ditambahkan');
    }

    public function show(Transaction $transaction)
    {
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $r, Transaction $transaction)
    {
        $data = $r->validate([
            'title'=>'required|string|max:255',
            'type'=>'required|in:income,expense',
            'amount'=>'required|numeric|min:0',
            'date'=>'required|date',
            'notes'=>'nullable|string'
        ]);

        $transaction->update($data);

        return redirect()->route('transactions.index')->with('success','Transaksi diperbarui');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return back()->with('success','Transaksi dihapus');
    }
}

