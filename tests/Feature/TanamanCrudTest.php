<?php

namespace Tests\Feature;

use App\Models\GambarTanaman;
use App\Models\Tanaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class TanamanCrudTest extends TestCase
{
    use RefreshDatabase;

    private string $publicSementara;

    protected function setUp(): void
    {
        parent::setUp();

        $this->publicSementara = sys_get_temp_dir().DIRECTORY_SEPARATOR.'kebun-test-'.uniqid();
        File::ensureDirectoryExists($this->publicSementara.DIRECTORY_SEPARATOR.Tanaman::UPLOAD_DIR);
        $this->app->usePublicPath($this->publicSementara);

        $this->actingAs(User::factory()->create());
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->publicSementara);

        parent::tearDown();
    }

    /**
     * @return array<string, mixed>
     */
    private function dataValid(array $override = []): array
    {
        return array_merge([
            'gambar' => UploadedFile::fake()->image('cabe.jpg', 800, 600),
            'nama_tanaman' => 'Cabe Rawit',
            'jenis' => 'Rempah',
            'umur' => 4,
            'lokasi_penanaman' => 'Bedeng A2 - Kebun Depan',
            'jenis_perawatan' => 'Pengendalian Hama',
        ], $override);
    }

    private function pathGambar(string $namaFile): string
    {
        return public_path(Tanaman::UPLOAD_DIR.'/'.$namaFile);
    }

    public function test_index_shows_plants_in_datatable(): void
    {
        $tanaman = Tanaman::factory()->create(['nama_tanaman' => 'Sereh Wangi']);

        $this->get(route('tanaman.index'))
            ->assertOk()
            ->assertSee('id="tabelTanaman"', false)
            ->assertSee('Sereh Wangi')
            ->assertSee($tanaman->kode);
    }

    public function test_create_form_renders(): void
    {
        $this->get(route('tanaman.create'))
            ->assertOk()
            ->assertSee('Tambah Data Tanaman');
    }

    public function test_store_saves_plant_and_stores_image_in_database(): void
    {
        $this->post(route('tanaman.store'), $this->dataValid())
            ->assertRedirect(route('tanaman.index'))
            ->assertSessionHas('success');

        $tanaman = Tanaman::sole();

        $this->assertSame('Cabe Rawit', $tanaman->nama_tanaman);
        $this->assertSame(4, $tanaman->umur);

        // The photo belongs in the database, not on the container filesystem,
        // which the host wipes after the request.
        $this->assertFileDoesNotExist($this->pathGambar($tanaman->gambar));

        $berkas = $tanaman->berkasGambar;

        $this->assertNotNull($berkas);
        $this->assertSame('image/jpeg', $berkas->mime);
        $this->assertNotEmpty($berkas->data);
    }

    public function test_store_rejects_empty_form(): void
    {
        $this->from(route('tanaman.create'))
            ->post(route('tanaman.store'), [])
            ->assertRedirect(route('tanaman.create'))
            ->assertSessionHasErrors([
                'gambar' => 'Gambar tanaman wajib diunggah.',
                'nama_tanaman' => 'Nama tanaman wajib diisi.',
                'jenis',
                'umur',
                'lokasi_penanaman',
                'jenis_perawatan',
            ]);

        $this->assertDatabaseCount('tanaman', 0);
    }

    public function test_store_rejects_invalid_values(): void
    {
        $this->post(route('tanaman.store'), $this->dataValid([
            'gambar' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            'jenis' => 'Bukan Jenis',
            'umur' => -3,
            'jenis_perawatan' => 'Asal',
        ]))->assertSessionHasErrors(['gambar', 'jenis', 'umur', 'jenis_perawatan']);

        $this->assertDatabaseCount('tanaman', 0);
    }

    public function test_store_rejects_image_larger_than_two_megabytes(): void
    {
        $this->post(route('tanaman.store'), $this->dataValid([
            'gambar' => UploadedFile::fake()->image('besar.jpg')->size(3000),
        ]))->assertSessionHasErrors(['gambar' => 'Ukuran gambar maksimal 2 MB.']);
    }

    public function test_edit_form_shows_current_values(): void
    {
        $tanaman = Tanaman::factory()->create(['nama_tanaman' => 'Lidah Buaya']);

        $this->get(route('tanaman.edit', $tanaman))
            ->assertOk()
            ->assertSee('Lidah Buaya')
            ->assertSee($tanaman->kode);
    }

    public function test_update_without_new_image_keeps_old_image(): void
    {
        $tanaman = Tanaman::factory()->create(['gambar' => 'lama.jpg']);

        $this->put(route('tanaman.update', $tanaman), $this->dataValid([
            'gambar' => null,
            'nama_tanaman' => 'Cabe Merah Keriting',
            'umur' => 6,
        ]))->assertRedirect(route('tanaman.index'));

        $tanaman->refresh();

        $this->assertSame('Cabe Merah Keriting', $tanaman->nama_tanaman);
        $this->assertSame(6, $tanaman->umur);
        $this->assertSame('lama.jpg', $tanaman->gambar);
    }

    public function test_update_with_new_image_replaces_stored_image(): void
    {
        $tanaman = Tanaman::factory()->create(['gambar' => 'lama.jpg']);
        GambarTanaman::create([
            'id_tanaman' => $tanaman->id_tanaman,
            'mime' => 'image/png',
            'data' => 'gambar lama',
        ]);

        $this->put(route('tanaman.update', $tanaman), $this->dataValid())
            ->assertRedirect(route('tanaman.index'));

        $tanaman->refresh();
        $berkas = $tanaman->berkasGambar;

        $this->assertNotSame('lama.jpg', $tanaman->gambar);
        $this->assertSame(1, GambarTanaman::count());
        $this->assertSame('image/jpeg', $berkas->mime);
        $this->assertNotSame('gambar lama', $berkas->data);
    }

    public function test_image_route_serves_the_stored_image(): void
    {
        $tanaman = Tanaman::factory()->create();
        GambarTanaman::create([
            'id_tanaman' => $tanaman->id_tanaman,
            'mime' => 'image/png',
            'data' => 'byte-gambar',
        ]);

        $response = $this->get($tanaman->gambar_url);

        $response->assertOk();
        $response->assertHeader('content-type', 'image/png');
        $this->assertSame('byte-gambar', $response->getContent());
    }

    public function test_image_route_falls_back_to_the_sample_file(): void
    {
        File::put($this->pathGambar('contoh.jpg'), 'gambar contoh');
        $tanaman = Tanaman::factory()->create(['gambar' => 'contoh.jpg']);

        $this->get($tanaman->gambar_url)->assertOk();
    }

    public function test_image_route_is_public(): void
    {
        $tanaman = Tanaman::factory()->create();
        GambarTanaman::create([
            'id_tanaman' => $tanaman->id_tanaman,
            'mime' => 'image/png',
            'data' => 'byte-gambar',
        ]);

        auth()->logout();

        $this->get($tanaman->gambar_url)->assertOk();
    }

    public function test_update_validates_input(): void
    {
        $tanaman = Tanaman::factory()->create();

        $this->put(route('tanaman.update', $tanaman), ['nama_tanaman' => ''])
            ->assertSessionHasErrors(['nama_tanaman', 'jenis', 'umur', 'lokasi_penanaman', 'jenis_perawatan'])
            ->assertSessionDoesntHaveErrors('gambar');
    }

    public function test_destroy_deletes_record_and_image(): void
    {
        $tanaman = Tanaman::factory()->create(['gambar' => 'hapus.jpg']);
        GambarTanaman::create([
            'id_tanaman' => $tanaman->id_tanaman,
            'mime' => 'image/jpeg',
            'data' => 'gambar',
        ]);

        $this->delete(route('tanaman.destroy', $tanaman))
            ->assertRedirect(route('tanaman.index'))
            ->assertSessionHas('success');

        $this->assertModelMissing($tanaman);
        $this->assertSame(0, GambarTanaman::count());
    }

    public function test_export_pdf_downloads_report(): void
    {
        Tanaman::factory()->count(3)->create();

        $response = $this->get(route('tanaman.pdf'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
        $this->assertStringContainsString('laporan-data-tanaman-', $response->headers->get('content-disposition'));
    }

    public function test_dashboard_shows_summary(): void
    {
        Tanaman::factory()->create(['nama_tanaman' => 'Stroberi', 'jenis' => 'Buah']);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Stroberi')
            ->assertSee('Jumlah Tanaman per Jenis');
    }
}
