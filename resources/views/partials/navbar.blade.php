<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Keuanganku</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navb">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navb">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ route('transactions.index') }}">Transaksi</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('transactions.create') }}">Tambah</a></li>
            </ul>

            <form class="d-flex" action="{{ route('transactions.index') }}" method="get">
                <input class="form-control me-2" type="search" name="search" placeholder="Cari judul..." value="{{ request('search') }}">
                <select class="form-select me-2" name="type">
                    <option value="">Semua</option>
                    <option value="income" @selected(request('type')==='income')>Pemasukan</option>
                    <option value="expense" @selected(request('type')==='expense')>Pengeluaran</option>
                </select>
                <button class="btn btn-outline-light" type="submit">Cari</button>
            </form>
        </div>
    </div>
</nav>
