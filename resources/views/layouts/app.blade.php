
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Library Management System')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            📚 Library Log
        </div>

        <div class="sidebar-label">Main Menu</div>

        <a href="{{ route('books.index') }}"
           class="sidebar-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
            📖 Books
        </a>

        <a href="{{ route('borrowings.create') }}"
           class="sidebar-link {{ request()->routeIs('borrowings.create') ? 'active' : '' }}">
            ➕ Borrow a Book
        </a>

        <a href="{{ route('borrowings.index') }}"
           class="sidebar-link {{ request()->routeIs('borrowings.index') ? 'active' : '' }}">
            📋 Borrowing Log
        </a>

        <div class="sidebar-label">System</div>

        <a href="{{ route('books.index') }}" class="sidebar-link">
            🏠 Dashboard
        </a>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- PAGE CONTENT -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please check the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
