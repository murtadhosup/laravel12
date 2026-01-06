<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('transactions.index') }}">Aplikasi Transaksi</a>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="text-center text-muted mt-4 mb-3">
        <small>© {{ date('Y') }} - Dibuat untuk tugas validasi & form handling</small>
    </footer>
</body>
</html>
