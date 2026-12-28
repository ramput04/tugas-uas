<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_with_seeded_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Sambutan Kepala Bagian Kemahasiswaan')
            ->assertSee('Pelepasan Mahasiswa KKN Periode 2026');

        $this->get(route('posts.index'))
            ->assertOk()
            ->assertSee('Pelepasan Mahasiswa KKN Periode 2026');

        $this->get(route('posts.show', 'pelepasan-mahasiswa-kkn-periode-2026'))
            ->assertOk()
            ->assertSee('Pelepasan Mahasiswa KKN Periode 2026');

        $this->get(route('profile'))
            ->assertOk()
            ->assertSee('Visi dan Misi Kemahasiswaan')
            ->assertSee('Teknik Informatika')
            ->assertSee('Auditorium Kampus');

        $this->get(route('clubs.index', ['q' => 'Futsal', 'category' => 'Olahraga']))
            ->assertOk()
            ->assertSee('UKM Futsal')
            ->assertDontSee('UKM Paduan Suara');

        $this->get(route('clubs.show', 'ukm-futsal'))
            ->assertOk()
            ->assertSee('UKM Futsal')
            ->assertSee('Latihan Rutin UKM Futsal');

        $this->get(route('events.index', ['club' => 'ukm-futsal']))
            ->assertOk()
            ->assertSee('Latihan Rutin UKM Futsal')
            ->assertSee('Pertemuan Koordinasi UKM Futsal');

        $this->get(route('events.show', 'latihan-rutin-ukm-futsal'))
            ->assertOk()
            ->assertSee('Latihan Rutin UKM Futsal');
    }
}
