@extends('layouts.app')
@section('title','Edit Transaksi')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">Edit Transaksi</div>
    <div class="card-body">
        <form action="{{ route('transactions.update',$transaction) }}" method="post">
            @method('PUT')
            @include('transactions._form')
        </form>
    </div>
</div>
@endsection
