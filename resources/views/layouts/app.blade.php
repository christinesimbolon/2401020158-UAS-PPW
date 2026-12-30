<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Daftar Ruang Kampus')</title>
</head>
<body>
    <header>
        <h1>Daftar Ruang Kampus</h1>

        <nav>
            @auth
                <span>Masuk sebagai: <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->role }})</span> |
                <a href="{{ route('ruang.index') }}">Daftar Ruang</a>
                @if (Auth::user()->isAdmin())
                    | <a href="{{ route('ruang.create') }}">Tambah Ruang</a>
                @endif
                |
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </nav>
        <hr>
    </header>

    <main>
        @yield('konten')
    </main>
</body>
</html>
