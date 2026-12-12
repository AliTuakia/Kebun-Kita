<?php

namespace Tests\Feature;

use App\Models\Tanaman;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TanamanDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_detail_page_is_public_and_shows_every_required_field(): void
    {
        $tanaman = Tanaman::factory()->create([
            'nama_tanaman' => 'Jahe Merah',
            'jenis' => 'Tanaman Obat',
            'umur' => 14,
            'lokasi_penanaman' => 'Bedeng C3 - Kebun Belakang',
            'jenis_perawatan' => 'Pemupukan Berkala',
        ]);

        $this->get(route('tanaman.show', $tanaman))
            ->assertOk()
            ->assertSee('Jahe Merah')
            ->assertSee($tanaman->kode)
            ->assertSee('Tanaman Obat')
            ->assertSee('1 tahun 2 bulan')
            ->assertSee('Bedeng C3 - Kebun Belakang')
            ->assertSee('Pemupukan Berkala');
    }

    public function test_detail_page_explains_the_care_type(): void
    {
        $tanaman = Tanaman::factory()->create(['jenis_perawatan' => 'Pengendalian Hama']);

        $this->get(route('tanaman.show', $tanaman))
            ->assertOk()
            ->assertSee(Tanaman::KETERANGAN_PERAWATAN['Pengendalian Hama'][1]);
    }

    public function test_catalogue_cards_link_to_the_detail_page(): void
    {
        $tanaman = Tanaman::factory()->create();

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee(route('tanaman.show', $tanaman), false);
    }

    public function test_detail_page_suggests_other_plants_of_the_same_type(): void
    {
        $tanaman = Tanaman::factory()->create(['nama_tanaman' => 'Kunyit', 'jenis' => 'Tanaman Obat']);
        Tanaman::factory()->create(['nama_tanaman' => 'Temulawak', 'jenis' => 'Tanaman Obat']);
        Tanaman::factory()->create(['nama_tanaman' => 'Mawar Merah', 'jenis' => 'Tanaman Hias']);

        $this->get(route('tanaman.show', $tanaman))
            ->assertOk()
            ->assertSee('Temulawak')
            ->assertDontSee('Mawar Merah');
    }

    public function test_unknown_plant_returns_not_found(): void
    {
        $this->get('/tanaman/9999')->assertNotFound();
    }

    public function test_login_page_shows_the_demo_account(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Akun demo untuk pengujian')
            ->assertSee('admin123');
    }
}
