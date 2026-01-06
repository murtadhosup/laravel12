@extends('layouts.app')
@section('title', 'Transaksi')

@php($rupiah = fn($n) => 'Rp ' . number_format($n, 0, ',', '.'))

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Transaksi</h1>
        <a href="{{ route('transactions.create') }}" class="btn btn-primary">+ Tambah</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered border-secondary table-striped table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Judul</th>
                        <th>Jenis</th>
                        <th class="text-end">Jumlah</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($transactions->count())
                        @foreach ($transactions as $i => $t)
                            <tr>
                                <td>{{ $transactions->firstItem() + $i }}</td>
                                <td>{{ $t->title }}</td>
                                <td>
                                    {{-- <span @class(['badge','bg-success'=>$t->type==='income','bg-danger'=>$t->type==='expense'])>
                        {{ $t->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                    </span> --}}
                            <span @class([
                                'px-3 py-1 rounded-pill fw-semibold text-capitalize',
                                'bg-success-subtle text-success' => $t->type === 'income',
                                'bg-danger-subtle text-danger' => $t->type === 'expense',
                            ])>
                                @if ($t->type === 'income')
                                    <i class="bi bi-arrow-up-circle me-1"></i> Pemasukan
                                @else
                                    <i class="bi bi-arrow-down-circle me-1"></i> Pengeluaran
                                @endif
                            </span>
                                </td>
                                <td class="text-end">@rupiah($t->amount)</td>
                                <td>{{ $t->date->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('transactions.edit', $t) }}"
                                        class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#confirm-{{ $t->id }}">Hapus</button>

                                    <!-- Modal konfirmasi -->
                                    <div class="modal fade" id="confirm-{{ $t->id }}" tabindex="-1"
                                        aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Hapus Transaksi</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">Yakin ingin menghapus
                                                    <strong>{{ $t->title }}</strong>?</div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Batal</button>
                                                    <form action="{{ route('transactions.destroy', $t) }}" method="post">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-search"></i> Tidak ada data ditemukan.
                            </td>
                        </tr>
                    @endif
                </tbody>

            </table>
        </div>

        <div class="card-footer d-flex justify-content-between align-items-center">
            {{ $transactions->links('vendor.pagination.bootstrap-5') }}
        </div>
    </div>
@endsection
