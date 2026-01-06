@extends('layouts.app')
@section('title', 'Tambah Transaksi')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">Tambah Transaksi</div>
        <div class="card-body">
            <form action="{{ route('transactions.store') }}" method="post">
                @include('transactions._form')
            </form>
        </div>
    </div>
@endsection
