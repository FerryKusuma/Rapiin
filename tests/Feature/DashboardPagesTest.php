<?php

namespace Tests\Feature;

use Tests\TestCase;

class DashboardPagesTest extends TestCase
{
    public function test_each_module_page_renders_its_own_heading_and_preview_notice(): void
    {
        $pages = [
            'dashboard' => 'Ringkasan harimu',
            'keuangan' => 'Keuangan',
            'tugas' => 'Daftar tugas',
            'catatan' => 'Catatanmu',
            'kalender' => 'Kalender kegiatan',
            'goals' => 'Tujuan yang sedang kamu bangun',
            'habits' => 'Ritme kecil, perubahan besar',
            'analytics' => 'Kenali progresmu',
            'langganan' => 'Pilih ruang yang sesuai',
            'admin' => 'Pusat kendali Rapiin',
        ];

        foreach ($pages as $route => $heading) {
            $response = $this->get(route($route));

            $response
                ->assertOk()
                ->assertSee($heading)
                ->assertSee('Pratinjau antarmuka.')
                ->assertSee('<svg', false)
                ->assertSee(route('dashboard'));
        }
    }

    public function test_homepage_links_to_the_dashboard_preview(): void
    {
        $response = $this->get(route('home'));

        $response
            ->assertOk()
            ->assertSee(route('dashboard'))
            ->assertSee('Mulai Sekarang')
            ->assertSee('Pelajari Fitur')
            ->assertSee('href="#fitur"', false)
            ->assertSee('hero-scene', false)
            ->assertSee('feature-row', false)
            ->assertSee('<ul class="module-list"', false)
            ->assertSee('Goals')
            ->assertSee('Habits')
            ->assertSee('<svg', false);
    }

    public function test_admin_preview_includes_platform_sections_and_security_notice(): void
    {
        $response = $this->get(route('admin'));

        $response
            ->assertOk()
            ->assertSee('id="admin-users"', false)
            ->assertSee('id="admin-payments"', false)
            ->assertSee('id="admin-catalog"', false)
            ->assertSee('id="admin-faq"', false)
            ->assertSee('id="admin-complaints"', false)
            ->assertSee('id="admin-activity"', false)
            ->assertSee('data-admin-plan-filter', false)
            ->assertSee('Autentikasi admin, otorisasi, dan koneksi data belum tersedia');
    }
}
