<?php

namespace App\Models;

use Database\Factories\TanamanFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

class Tanaman extends Model
{
    /** @use HasFactory<TanamanFactory> */
    use HasFactory;

    /**
     * Folder under public/ holding the sample photos used by the seeder.
     *
     * Uploads are no longer written here: the host wipes the container
     * filesystem after every request, so photo bytes go into the
     * tanaman_gambar table instead. See GambarTanaman.
     */
    public const UPLOAD_DIR = 'uploads/tanaman';

    /**
     * Allowed values for the "jenis" column, used by the form and by validation.
     *
     * @var list<string>
     */
    public const DAFTAR_JENIS = [
        'Sayuran',
        'Buah',
        'Rempah',
        'Tanaman Obat',
        'Tanaman Hias',
    ];

    /**
     * Allowed values for "jenis_perawatan". Keep in step with KETERANGAN_PERAWATAN.
     *
     * @var list<string>
     */
    public const DAFTAR_PERAWATAN = [
        'Penyiraman Rutin',
        'Pemupukan Berkala',
        'Pemangkasan',
        'Pengendalian Hama',
        'Penyiangan Gulma',
    ];

    /**
     * Icon and explanation shown for each care type on the public pages.
     *
     * @var array<string, array{string, string}>
     */
    public const KETERANGAN_PERAWATAN = [
        'Penyiraman Rutin' => ['bi-droplet', 'Disiram pagi dan sore agar media tanam tetap lembap, terutama di musim kemarau.'],
        'Pemupukan Berkala' => ['bi-recycle', 'Diberi pupuk kompos atau organik cair setiap dua minggu untuk menjaga kesuburan.'],
        'Pemangkasan' => ['bi-scissors', 'Daun tua dan cabang kering dipotong supaya tanaman tumbuh rapi dan sehat.'],
        'Pengendalian Hama' => ['bi-bug', 'Dipantau tiap minggu dan disemprot pestisida nabati bila muncul hama.'],
        'Penyiangan Gulma' => ['bi-flower3', 'Rumput liar di sekitar tanaman dicabut agar tidak berebut unsur hara.'],
    ];

    protected $table = 'tanaman';

    protected $primaryKey = 'id_tanaman';

    protected $fillable = [
        'gambar',
        'nama_tanaman',
        'jenis',
        'umur',
        'lokasi_penanaman',
        'jenis_perawatan',
    ];

    /**
     * Stored bytes of this plant's photo.
     *
     * @return HasOne<GambarTanaman, $this>
     */
    public function berkasGambar(): HasOne
    {
        return $this->hasOne(GambarTanaman::class, 'id_tanaman', 'id_tanaman');
    }

    /**
     * Number of plants per type, keyed by "jenis". Used by the public page and the dashboard.
     *
     * @return Collection<string, int>
     */
    public static function jumlahPerJenis(): Collection
    {
        return self::query()
            ->selectRaw('jenis, COUNT(*) as jumlah')
            ->groupBy('jenis')
            ->pluck('jumlah', 'jenis');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'umur' => 'integer',
        ];
    }

    /**
     * Public URL of the plant photo.
     *
     * Always points at the streaming route rather than a static file, so this
     * works the same whether the bytes are in the database or still on disk.
     * The "v" parameter changes whenever the row is saved, which stops the
     * browser from showing a stale photo after the picture is replaced.
     */
    protected function gambarUrl(): Attribute
    {
        return Attribute::get(fn (): string => route('tanaman.gambar', [
            'tanaman' => $this->id_tanaman,
            'v' => $this->updated_at?->timestamp ?? 0,
        ]));
    }

    /**
     * Plant age in months, written out as "8 bulan" or "1 tahun 2 bulan".
     */
    protected function umurLabel(): Attribute
    {
        return Attribute::get(function (): string {
            $tahun = intdiv($this->umur, 12);
            $bulan = $this->umur % 12;

            if ($tahun === 0) {
                return $bulan.' bulan';
            }

            return $bulan === 0 ? $tahun.' tahun' : $tahun.' tahun '.$bulan.' bulan';
        });
    }

    /**
     * Formatted ID used in tables and reports, e.g. TNM-007.
     */
    protected function kode(): Attribute
    {
        return Attribute::get(fn (): string => 'TNM-'.str_pad((string) $this->id_tanaman, 3, '0', STR_PAD_LEFT));
    }
}
