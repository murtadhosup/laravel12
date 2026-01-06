@extends('layout')

@section('content')
<h2>Detail Transaksi</h2>

<div class="card">
    <div class="card-body">
        <p><strong>Tipe:</strong> {{ ucfirst($transaction->type) }}</p>
        <p><strong>Jumlah:</strong> Rp {{ number_format($transaction->amount, 2, ',', '.') }}</p>
        <p><strong>Tanggal:</strong> {{ $transaction->date }}</p>
        <p><strong>Kategori:</strong> {{ $transaction->category }}</p>
        <p><strong>Catatan:</strong> {{ $transaction->notes }}</p>
    </div>
</div>

<a href="{{ route('transactions.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
