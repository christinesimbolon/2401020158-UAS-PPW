<?php

namespace App\Http\Controllers;

use App\Models\Gedung;
use App\Models\Ruang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RuangController extends Controller
{
    /**
     * READ: daftar ruang + pencarian nama + filter gedung (bisa digabung).
     */
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));

        // Filter gedung hanya dipakai jika nilainya berupa angka yang valid.
        $gedungId = $request->query('gedung_id');
        $gedungId = ($gedungId !== null && ctype_digit((string) $gedungId))
            ? (int) $gedungId
            : null;

        $ruangs = Ruang::with('gedung')
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where('nama', 'like', '%' . $cari . '%');
            })
            ->when($gedungId !== null, function ($query) use ($gedungId) {
                $query->where('gedung_id', $gedungId);
            })
            ->orderBy('kode')
            ->get();

        $gedungs = Gedung::orderBy('nama')->get();

        return view('ruangs.index', compact('ruangs', 'gedungs', 'cari', 'gedungId'));
    }

    /**
     * FORM CREATE: menampilkan form tambah ruang.
     */
    public function create(): View
    {
        $gedungs = Gedung::orderBy('nama')->get();

        return view('ruangs.create', compact('gedungs'));
    }

    /**
     * CREATE: menyimpan ruang baru setelah lolos validasi.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->aturanValidasi(), $this->pesanValidasi());

        Ruang::create($validated);

        return redirect()
            ->route('ruang.index')
            ->with('sukses', 'Ruang berhasil ditambahkan.');
    }

    /**
     * FORM EDIT: menampilkan form ubah ruang.
     */
    public function edit(Ruang $ruang): View
    {
        $gedungs = Gedung::orderBy('nama')->get();

        return view('ruangs.edit', compact('ruang', 'gedungs'));
    }

    /**
     * UPDATE: menyimpan perubahan ruang.
     * Kode unik mengecualikan id ruang yang sedang diedit.
     */
    public function update(Request $request, Ruang $ruang): RedirectResponse
    {
        $validated = $request->validate($this->aturanValidasi($ruang), $this->pesanValidasi());

        $ruang->update($validated);

        return redirect()
            ->route('ruang.index')
            ->with('sukses', 'Ruang berhasil diperbarui.');
    }

    /**
     * DELETE: menghapus ruang.
     */
    public function destroy(Ruang $ruang): RedirectResponse
    {
        $ruang->delete();

        return redirect()
            ->route('ruang.index')
            ->with('sukses', 'Ruang berhasil dihapus.');
    }

    /**
     * Aturan validasi untuk create dan update.
     *
     * @return array<string, array<int, mixed>>
     */
    private function aturanValidasi(?Ruang $ruang = null): array
    {
        return [
            'kode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('ruangs', 'kode')->ignore($ruang?->id),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'gedung_id' => ['required', 'integer', Rule::exists('gedungs', 'id')],
        ];
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    private function pesanValidasi(): array
    {
        return [
            'kode.required' => 'Kode ruang wajib diisi.',
            'kode.string' => 'Kode ruang harus berupa teks.',
            'kode.max' => 'Kode ruang maksimal 20 karakter.',
            'kode.unique' => 'Kode ruang sudah digunakan, silakan pakai kode lain.',
            'nama.required' => 'Nama ruang wajib diisi.',
            'nama.string' => 'Nama ruang harus berupa teks.',
            'nama.max' => 'Nama ruang maksimal 255 karakter.',
            'gedung_id.required' => 'Gedung wajib dipilih.',
            'gedung_id.integer' => 'Gedung yang dipilih tidak valid.',
            'gedung_id.exists' => 'Gedung yang dipilih tidak tersedia di database.',
        ];
    }
}
