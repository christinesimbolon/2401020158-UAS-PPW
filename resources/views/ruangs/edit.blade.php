@extends('layouts.app')

@section('judul', 'Edit Ruang')

@section('konten')
    <h2>Edit Ruang: {{ $ruang->kode }}</h2>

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

    <form action="{{ route('ruang.update', $ruang) }}" method="POST">
        @csrf
        @method('PUT')

        @include('ruangs._form', ['ruang' => $ruang])

        <p>
            <button type="submit">Simpan Perubahan</button>
            <a href="{{ route('ruang.index') }}">Kembali ke daftar</a>
        </p>
    </form>
@endsection
