<?php

namespace App\Http\Controllers;

use App\Models\GambarTanaman;
use App\Models\Tanaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class TanamanController extends Controller
{
    /**
     * Indonesian validation messages, passed to every validate() call below.
     *
     * @var array<string, string>
     */
    private const PESAN = [
        'required' => ':attribute wajib diisi.',
        'gambar.required' => 'Gambar tanaman wajib diunggah.',
        'image' => ':attribute harus berupa file gambar.',
        'mimes' => ':attribute harus berformat JPG, JPEG, PNG, atau WEBP.',
        'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        'string' => ':attribute harus berupa teks.',
        'in' => ':attribute yang dipilih tidak valid.',
        'integer' => ':attribute harus berupa angka bulat.',
        // Plain "min" and "max" keys, because the nested "min.string" form only
        // works in a language file, not in an inline messages array.
        'min' => ':attribute minimal :min karakter.',
        'max' => ':attribute maksimal :max karakter.',
        'umur.min' => 'Umur tidak boleh kurang dari 0 bulan.',
        'umur.max' => 'Umur maksimal 600 bulan (50 tahun).',
    ];

    /**
     * Field names as they appear in those messages.
     *
     * @var array<string, string>
     */
    private const NAMA_FIELD = [
        'gambar' => 'Gambar',
        'nama_tanaman' => 'Nama tanaman',
        'jenis' => 'Jenis',
        'umur' => 'Umur',
        'lokasi_penanaman' => 'Lokasi penanaman',
        'jenis_perawatan' => 'Jenis perawatan',
    ];

    public function index(): View
    {
        $daftarTanaman = Tanaman::latest('id_tanaman')->get();

        return view('admin.tanaman.index', compact('daftarTanaman'));
    }

    public function create(): View
    {
        return view('admin.tanaman.create', [
            'tanaman' => new Tanaman,
            'daftarJenis' => Tanaman::DAFTAR_JENIS,
            'daftarPerawatan' => Tanaman::DAFTAR_PERAWATAN,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_tanaman' => ['required', 'string', 'min:3', 'max:100'],
            'jenis' => ['required', Rule::in(Tanaman::DAFTAR_JENIS)],
            'umur' => ['required', 'integer', 'min:0', 'max:600'],
            'lokasi_penanaman' => ['required', 'string', 'min:3', 'max:150'],
            'jenis_perawatan' => ['required', Rule::in(Tanaman::DAFTAR_PERAWATAN)],
        ], self::PESAN, self::NAMA_FIELD);

        $berkas = $request->file('gambar');
        $data['gambar'] = $this->namaBerkas($berkas);

        $tanaman = Tanaman::create($data);
        $this->simpanGambar($tanaman, $berkas);

        return redirect()->route('tanaman.index')
            ->with('success', "Data tanaman \"{$tanaman->nama_tanaman}\" berhasil ditambahkan.");
    }

    public function edit(Tanaman $tanaman): View
    {
        return view('admin.tanaman.edit', [
            'tanaman' => $tanaman,
            'daftarJenis' => Tanaman::DAFTAR_JENIS,
            'daftarPerawatan' => Tanaman::DAFTAR_PERAWATAN,
        ]);
    }

    public function update(Request $request, Tanaman $tanaman): RedirectResponse
    {
        $data = $request->validate([
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_tanaman' => ['required', 'string', 'min:3', 'max:100'],
            'jenis' => ['required', Rule::in(Tanaman::DAFTAR_JENIS)],
            'umur' => ['required', 'integer', 'min:0', 'max:600'],
            'lokasi_penanaman' => ['required', 'string', 'min:3', 'max:150'],
            'jenis_perawatan' => ['required', Rule::in(Tanaman::DAFTAR_PERAWATAN)],
        ], self::PESAN, self::NAMA_FIELD);

        $berkas = $request->hasFile('gambar') ? $request->file('gambar') : null;

        if ($berkas) {
            $data['gambar'] = $this->namaBerkas($berkas);
        } else {
            unset($data['gambar']);
        }

        $tanaman->update($data);

        if ($berkas) {
            $this->simpanGambar($tanaman, $berkas);
        }

        return redirect()->route('tanaman.index')
            ->with('success', "Data tanaman \"{$tanaman->nama_tanaman}\" berhasil diperbarui.");
    }

    public function destroy(Tanaman $tanaman): RedirectResponse
    {
        $nama = $tanaman->nama_tanaman;

        // tanaman_gambar has an ON DELETE CASCADE foreign key, so the stored
        // photo goes with the row.
        $tanaman->delete();

        return redirect()->route('tanaman.index')
            ->with('success', "Data tanaman \"{$nama}\" berhasil dihapus.");
    }

    /**
     * Download every plant record as a PDF report.
     */
    public function exportPdf(): Response
    {
        $daftarTanaman = Tanaman::with('berkasGambar')->orderBy('id_tanaman')->get();

        $pdf = Pdf::loadView('admin.tanaman.pdf', [
            'daftarTanaman' => $daftarTanaman,
            'dicetakPada' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-tanaman-'.now()->format('Ymd-His').'.pdf');
    }

    /**
     * Serve a plant photo. Public, because the catalogue pages use it.
     */
    public function gambar(Tanaman $tanaman): Response
    {
        $berkas = $tanaman->berkasGambar;

        if ($berkas !== null) {
            return response($berkas->data, 200, [
                'Content-Type' => $berkas->mime,
                'Content-Length' => (string) strlen($berkas->data),
                // Safe to cache hard: gambar_url appends a "v" that changes
                // every time the row is saved.
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }

        // Rows whose photo is still one of the sample files under public/.
        $path = public_path(Tanaman::UPLOAD_DIR.'/'.$tanaman->gambar);

        if (is_file($path)) {
            return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
        }

        abort(404);
    }

    /**
     * A readable, unique name kept on the row for reference and for reports.
     */
    private function namaBerkas(UploadedFile $file): string
    {
        return now()->format('YmdHis').'-'.Str::random(8).'.'.$file->extension();
    }

    /**
     * Put the uploaded bytes in the database.
     *
     * Uploads used to be moved into public/uploads/tanaman, which works on a
     * local machine but not on the deployed host: its container filesystem is
     * discarded once the request ends, so the freshly saved photo was already
     * gone by the time the browser asked for it.
     */
    private function simpanGambar(Tanaman $tanaman, UploadedFile $file): void
    {
        GambarTanaman::updateOrCreate(
            ['id_tanaman' => $tanaman->id_tanaman],
            [
                'mime' => $file->getMimeType() ?: 'application/octet-stream',
                'data' => (string) file_get_contents($file->getRealPath()),
            ],
        );
    }
}
