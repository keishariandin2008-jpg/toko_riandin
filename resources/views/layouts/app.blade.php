
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Toko Riandin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f7f8fa;
            color: #252525;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #eeeeee;
        }

        .brand {
            font-weight: 700;
            letter-spacing: .5px;
        }

        .main-container {
            max-width: 1100px;
            margin: 40px auto;
        }

        .content-card {
            background: white;
            border: 1px solid #eeeeee;
            border-radius: 12px;
            padding: 25px;
        }

        .btn-dark {
            background: #252525;
        }

        .table th {
            color: #777;
            font-size: 13px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand brand" href="{{ route('products.index') }}">
            TOKO RIANDIN
        </a>
        <span class="text-muted small">Pengelolaan Data Produk</span>
    </div>
</nav>

<div class="container main-container">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</div>

<footer class="text-center text-muted py-4 small">
    © {{ date('Y') }} Toko Riandin
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
