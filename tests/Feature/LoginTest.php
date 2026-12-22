<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_tamu_diarahkan_ke_halaman_login(): void // AC-01.1
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Masuk ke Teduh Properti');
    }

    public function test_pengguna_bisa_login_dengan_akun_yang_benar(): void // AC-01.2
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        $this->get('/dashboard')->assertOk();
    }

    public function test_password_dan_email_salah_mendapat_pesan_yang_sama(): void // AC-01.3
    {
        $user = User::factory()->create();
        $message = ['email' => 'Email atau password tidak cocok.'];

        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors($message);
        $this->post('/login', ['email' => 'tidakada@teduh.test', 'password' => 'password'])->assertSessionHasErrors($message);

        $this->assertGuest();
    }

    public function test_login_ditahan_setelah_lima_kali_gagal(): void // AC-01.4
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $attempt) {
            $this->post('/login', ['email' => $user->email, 'password' => 'salah']);
        }

        // Percobaan keenam ditolak walaupun password-nya benar.
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_dashboard_tertutup_lagi_setelah_logout(): void // AC-01.5
    {
        $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect('/login');

        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/register')->assertNotFound();
    }
}
