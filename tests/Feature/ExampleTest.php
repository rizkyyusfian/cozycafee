<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame('sqlite', config('database.connections.sqlite.driver'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertEmpty(config('database.connections.sqlite.url'));
    }

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testBasicTest()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_login_does_not_echo_credentials(): void
    {
        \Illuminate\Support\Facades\DB::table('account')->insert([
            'nama' => 'Demo', 'username' => 'demo', 'pass' => bcrypt('test-only'), 'kategori' => 'owner',
        ]);
        $this->expectOutputString('');
        $this->post('/postlogin', ['username' => 'demo', 'password' => 'test-only', 'kategori' => 'owner'])
            ->assertRedirect('/history')->assertSessionHas('role', 'owner')->assertDontSee('test-only');
    }
}
