@extends('layouts.app')
@section('title','Dashboard')

@php($rupiah = fn($n) => 'Rp '.number_format($n,0,',','.'))

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4"><x-stat-card label="Pemasukan" :value="$rupiah($income)"/></div>
    <div class="col-md-4"><x-stat-card label="Pengeluaran" :value="$rupiah($expense)"/></div>
    <div class="col-md-4"><x-stat-card label="Saldo" :value="$rupiah($balance)"/></div>
</div>

<div class="card shadow-sm">
    <div class="card-header">Transaksi Terbaru</div>
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr><th>Tanggal</th><th>Judul</th><th>Jenis</th><th class="text-end">Jumlah</th></tr>
            </thead>
            <tbody>
                @forelse($latest as $t)
                    <tr>
                        <td>{{ $t->date->format('d/m/Y') }}</td>
                        <td>{{ $t->title }}</td>
                        <td>
                            <span @class(['badge','bg-success'=>$t->type==='income','bg-danger'=>$t->type==='expense'])>
                                {{ strtoupper($t->type) }}
                            </span>
                        </td>
                        <td class="text-end">{{ $rupiah($t->amount) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada transaksi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
