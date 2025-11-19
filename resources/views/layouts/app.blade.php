<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    @stack('styles')
</head>

<body style="background-color: #e0e0e0;">
    <nav class="navbar navbar-light bg-light mb-4">
        <div class="container-fluid d-flex align-items-center">
            <a class="navbar-brand d-flex align-items-center" href="#">
                
                <img src="{{ asset('img/insyst-logo.png') }}" alt="Logo" width="100" height="50" class="me-2">

                <span class="fw-bold fs-5">MANAJEMEN PRODUK</span>

            </a>
        </div>
    </nav>


    <div class="container mb-5">
        @yield('content')
    </div>

    <footer class="text-center py-3 bg-light">
        <small>© 2025 – Nico Saputra Front End</small>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('js/product.js') }}"></script>

    @stack('scripts')
</body>
</html>
