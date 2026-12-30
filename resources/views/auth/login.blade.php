@extends('layouts.app')

@section('judul', 'Login')

@section('konten')
    <h2>Login</h2>

    @if (session('sukses'))
        <p><strong>{{ session('sukses') }}</strong></p>
    @endif

    @if ($errors->any())
        <div>
            <strong>Login gagal:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login.proses') }}" method="POST">
        @csrf

        <p>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        </p>

        <p>
            <label for="password">Password</label><br>
            <input type="password" id="password" name="password" required>
        </p>

        <p>
            <label><input type="checkbox" name="remember" value="1"> Ingat saya</label>
        </p>

        <p>
            <button type="submit">Login</button>
        </p>
    </form>
@endsection
