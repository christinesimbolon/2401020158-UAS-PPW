@php
    // $ruang bernilai null saat form tambah, dan berisi model Ruang saat form edit.
@endphp

<p>
    <label for="kode">Kode Ruang</label><br>
    <input type="text" id="kode" name="kode" maxlength="20"
           value="{{ old('kode', $ruang?->kode) }}" required>
    @error('kode')
        <br><strong>{{ $message }}</strong>
    @enderror
</p>

<p>
    <label for="nama">Nama Ruang</label><br>
    <input type="text" id="nama" name="nama" maxlength="255"
           value="{{ old('nama', $ruang?->nama) }}" required>
    @error('nama')
        <br><strong>{{ $message }}</strong>
    @enderror
</p>

<p>
    <label for="gedung_id">Gedung</label><br>
    <select id="gedung_id" name="gedung_id" required>
        <option value="">-- Pilih Gedung --</option>
        @foreach ($gedungs as $gedung)
            <option value="{{ $gedung->id }}"
                @selected((string) old('gedung_id', $ruang?->gedung_id) === (string) $gedung->id)>
                {{ $gedung->nama }}
            </option>
        @endforeach
    </select>
    @error('gedung_id')
        <br><strong>{{ $message }}</strong>
    @enderror
</p>
