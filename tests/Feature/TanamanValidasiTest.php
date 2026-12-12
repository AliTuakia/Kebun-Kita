<?php

namespace Tests\Feature;

use App\Models\Tanaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class TanamanValidasiTest extends TestCase
{
    use RefreshDatabase;

    private string $publicSementara;

    protected function setUp(): void
    {
        parent::setUp();

        $this->publicSementara = sys_get_temp_dir().DIRECTORY_SEPARATOR.'kebun-validasi-'.uniqid();
        File::ensureDirectoryExists($this->publicSementara.DIRECTORY_SEPARATOR.Tanaman::UPLOAD_DIR);
        $this->app->usePublicPath($this->publicSementara);

        $this->actingAs(User::factory()->create());
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->publicSementara);

        parent::tearDown();
    }

    public function test_short_text_fields_are_rejected_in_indonesian(): void
    {
        $this->post(route('tanaman.store'), [
            'gambar' => UploadedFile::fake()->image('uji.jpg', 100, 100),
            'nama_tanaman' => 'Ok',
            'jenis' => 'Rempah',
            'umur' => 5,
            'lokasi_penanaman' => 'X',
            'jenis_perawatan' => 'Pemangkasan',
        ])->assertSessionHasErrors([
            'nama_tanaman' => 'Nama tanaman minimal 3 karakter.',
            'lokasi_penanaman' => 'Lokasi penanaman minimal 3 karakter.',
        ]);

        $this->assertDatabaseCount('tanaman', 0);
    }

    public function test_long_text_fields_are_rejected_in_indonesian(): void
    {
        $this->post(route('tanaman.store'), [
            'gambar' => UploadedFile::fake()->image('uji.jpg', 100, 100),
            'nama_tanaman' => str_repeat('a', 101),
            'jenis' => 'Rempah',
            'umur' => 5,
            'lokasi_penanaman' => str_repeat('b', 151),
            'jenis_perawatan' => 'Pemangkasan',
        ])->assertSessionHasErrors([
            'nama_tanaman' => 'Nama tanaman maksimal 100 karakter.',
            'lokasi_penanaman' => 'Lokasi penanaman maksimal 150 karakter.',
        ]);
    }

    public function test_age_bounds_are_rejected_in_indonesian(): void
    {
        $data = [
            'gambar' => UploadedFile::fake()->image('uji.jpg', 100, 100),
            'nama_tanaman' => 'Kemangi',
            'jenis' => 'Rempah',
            'lokasi_penanaman' => 'Bedeng A1',
            'jenis_perawatan' => 'Pemangkasan',
        ];

        $this->post(route('tanaman.store'), $data + ['umur' => -5])
            ->assertSessionHasErrors(['umur' => 'Umur tidak boleh kurang dari 0 bulan.']);

        $this->post(route('tanaman.store'), $data + ['umur' => 700])
            ->assertSessionHasErrors(['umur' => 'Umur maksimal 600 bulan (50 tahun).']);
    }
}
