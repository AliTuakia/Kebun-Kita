<?php

namespace Tests\Feature;

use App\Models\Tanaman;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BerandaTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_page_lists_plants_without_login(): void
    {
        Tanaman::factory()->create(['nama_tanaman' => 'Cabe Rawit', 'jenis' => 'Rempah']);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Cabe Rawit')
            ->assertSee('Login Admin');
    }

    public function test_public_page_can_search_by_name(): void
    {
        Tanaman::factory()->create(['nama_tanaman' => 'Cabe Rawit']);
        Tanaman::factory()->create(['nama_tanaman' => 'Mawar Merah']);

        $this->get(route('beranda', ['cari' => 'cabe']))
            ->assertOk()
            ->assertSee('Cabe Rawit')
            ->assertDontSee('Mawar Merah');
    }

    public function test_public_page_can_filter_by_type(): void
    {
        Tanaman::factory()->create(['nama_tanaman' => 'Tomat Cherry', 'jenis' => 'Sayuran']);
        Tanaman::factory()->create(['nama_tanaman' => 'Mawar Merah', 'jenis' => 'Tanaman Hias']);

        $this->get(route('beranda', ['jenis' => 'Tanaman Hias']))
            ->assertOk()
            ->assertSee('Mawar Merah')
            ->assertDontSee('Tomat Cherry');
    }
}
