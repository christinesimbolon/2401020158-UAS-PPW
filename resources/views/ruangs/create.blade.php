@extends('layouts.app')

@section('judul', 'Tambah Ruang')

@section('konten')
    <h2>Tambah Ruang</h2>

    @if ($errors->any())
        <div>
            <strong>Periksa kembali isian Anda:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ruang.store') }}" method="POST">
        @csrf

        @include('ruangs._form', ['ruang' => null])

        <p>
            <button type="submit">Simpan</button>
            <a href="{{ route('ruang.index') }}">Kembali ke daftar</a>
        </p>
    </form>
@endsection
