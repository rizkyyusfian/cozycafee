<?php

namespace Tests\Feature;

use App\Seeders\PortfolioDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioDemoTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertEmpty(config('database.connections.sqlite.url'));
    }

    public function test_demo_sign_in_and_main_pages(): void
    {
        $this->seed(PortfolioDemoSeeder::class);
        $this->seed(PortfolioDemoSeeder::class);
        $this->withoutExceptionHandling();
        $this->get('/login-admin')->assertOk();
        $this->post('/postlogin', [
            'username' => 'demo', 'password' => 'demo-test-only', 'kategori' => 'owner',
        ])->assertRedirect('/history')->assertSessionHas('loginadmin', true);
        $this->get('/history')->assertOk();
        $this->get('/')->assertOk()->assertSee('Kopi susu aren');
        $this->get('/menuDetail')->assertOk()->assertSee('Kopi susu aren');
        $this->get('/eventDetail')->assertOk()->assertSee('Senar Senja');
        $this->get('/announcementDetail')->assertOk()->assertSee('Jam kedai');
        $this->post('/postAnnouncement', ['title' => 'Berita demo', 'desc' => 'Pengumuman uji'])
            ->assertRedirect('/announcement');
        $this->get('/announcementDetail')->assertOk()->assertSee('Berita demo');
    }
}
