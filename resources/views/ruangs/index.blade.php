@extends('layouts.app')

@section('judul', 'Daftar Ruang')

@section('konten')
    <h2>Daftar Ruang</h2>

    @if (session('sukses'))
        <p><strong>{{ session('sukses') }}</strong></p>
    @endif

    {{-- Pencarian berdasarkan nama ruang dan filter gedung (metode GET, bisa digabung) --}}
    <form action="{{ route('ruang.index') }}" method="GET">
        <label for="cari">Cari nama ruang:</label>
        <input type="text" id="cari" name="cari" value="{{ $cari }}" maxlength="100">

        <label for="gedung_id">Gedung:</label>
        <select id="gedung_id" name="gedung_id">
            <option value="">-- Semua Gedung --</option>
            @foreach ($gedungs as $gedung)
                <option value="{{ $gedung->id }}" @selected((string) $gedungId === (string) $gedung->id)>
                    {{ $gedung->nama }}
                </option>
            @endforeach
        </select>

        <button type="submit">Cari</button>
        <a href="{{ route('ruang.index') }}">Reset</a>
    </form>

    @if (Auth::user()->isAdmin())
        <p><a href="{{ route('ruang.create') }}">+ Tambah Ruang</a></p>
    @endif

    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Ruang</th>
                <th>Nama Gedung</th>
                @if (Auth::user()->isAdmin())
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($ruangs as $ruang)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $ruang->kode }}</td>
                    <td>{{ $ruang->nama }}</td>
                    <td>{{ $ruang->gedung->nama }}</td>
                    @if (Auth::user()->isAdmin())
                        <td>
                            <a href="{{ route('ruang.edit', $ruang) }}">Edit</a>

                            <form action="{{ route('ruang.destroy', $ruang) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus ruang ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ Auth::user()->isAdmin() ? 5 : 4 }}">
                        Tidak ada data ruang yang cocok dengan pencarian/filter.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>Jumlah data: {{ $ruangs->count() }} ruang</p>
@endsection
