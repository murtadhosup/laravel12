@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Judul</label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
            value="{{ old('title', $transaction->title ?? '') }}">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">Jenis</label>
        <select name="type" class="form-select @error('type') is-invalid @enderror">
            <option value="income" @selected(old('type', $transaction->type ?? '') === 'income')>Pemasukan</option>
            <option value="expense" @selected(old('type', $transaction->type ?? '') === 'expense')>Pengeluaran</option>
        </select>
        @error('type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">Jumlah (Rp)</label>
        <input type="number" name="amount" step="1" class="form-control @error('amount') is-invalid @enderror"
            value="{{ old('amount', $transaction->amount ?? '') }}">
        @error('amount')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Tanggal</label>
        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror"
            value="{{ old('date', optional($transaction->date ?? null)->format('Y-m-d')) }}">
        @error('date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Catatan</label>
        <textarea name="notes" rows="3" class="form-control">{{ old('notes', $transaction->notes ?? '') }}</textarea>
    </div>
</div>

<div class="mt-3 d-flex gap-2">
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a href="{{ route('transactions.index') }}" class="btn btn-light">Batal</a>
</div>
