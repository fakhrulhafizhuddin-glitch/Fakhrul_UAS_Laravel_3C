<?php

namespace Tests\Feature;

use App\Models\KategoriPoster;
use App\Models\NotifikasiAdmin;
use App\Models\Pesanan;
use App\Models\Poster;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosterLynkTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_halaman_publik_dan_empat_jenis_poster_dapat_dibuka(): void
    {
        // Halaman awal pilih peran (Admin / Pembeli)
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Masuk sebagai Pembeli')
            ->assertSee('Masuk sebagai Admin (Penjual)');

        // Etalase beranda & katalog
        $this->get('/beranda')->assertStatus(200)->assertSee('Fakhrul Studio')->assertSee('Upgrade Otakmu');
        $this->get('/katalog')->assertStatus(200)->assertSee('Koleksi Poster Digital');

        foreach (['ilustrasi', 'infografis', 'publik', 'ilmiah'] as $slug) {
            $this->get('/katalog?kategori=' . $slug)->assertStatus(200);
        }

        $this->assertSame(17, Poster::count());

        $poster = Poster::firstOrFail();
        $this->get(route('user.poster.show', $poster))
            ->assertStatus(200)
            ->assertSee($poster->judul);

        $this->get('/login?role=admin')->assertStatus(200)->assertSee('Admin (Penjual)');
        $this->get('/login?role=user')->assertStatus(200)->assertSee('Pembeli (User)');
        $this->get('/register')->assertStatus(200);
    }

    public function test_tamu_dialihkan_ke_login_pada_halaman_terproteksi(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/poster')->assertRedirect('/login');
        $this->get('/keranjang')->assertRedirect('/login');
        $this->get('/pesanan-saya')->assertRedirect('/login');
    }

    public function test_pembeli_mendapat_403_di_admin_dan_dapat_melakukan_checkout(): void
    {
        $pembeli = User::where('email', 'pembeli@posterlynk.test')->firstOrFail();
        $poster  = Poster::where('stok_lisensi', '>', 0)->firstOrFail();

        // Pengarah /dashboard untuk pembeli -> beranda
        $this->actingAs($pembeli)->get('/dashboard')->assertRedirect(route('user.beranda'));

        // Akses halaman admin ditolak 403
        $this->actingAs($pembeli)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($pembeli)->get('/admin/poster')->assertStatus(403);
        $this->actingAs($pembeli)->get('/admin/pengguna')->assertStatus(403);

        // Tambah ke keranjang & lihat keranjang
        $this->actingAs($pembeli)
            ->post(route('user.keranjang.store', $poster))
            ->assertRedirect();

        $this->actingAs($pembeli)
            ->get(route('user.keranjang.index'))
            ->assertStatus(200)
            ->assertSee($poster->judul);

        // Checkout & cek riwayat pesanan
        $this->actingAs($pembeli)
            ->post(route('user.checkout'), ['metode_pembayaran' => 'QRIS Instan'])
            ->assertRedirect(route('user.pesanan.index'));

        $this->actingAs($pembeli)
            ->get(route('user.pesanan.index'))
            ->assertStatus(200)
            ->assertSee($poster->judul);
    }

    public function test_admin_dapat_crud_poster_dan_mendapat_403_di_halaman_khusus_pembeli(): void
    {
        $admin    = User::where('email', 'admin@posterlynk.test')->firstOrFail();
        $kategori = KategoriPoster::where('slug', 'ilmiah')->firstOrFail();

        // Pengarah /dashboard untuk admin -> admin.dashboard
        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('admin.dashboard'));

        // Halaman admin dapat diakses
        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/poster')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/kategori')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/pengguna')->assertStatus(200)->assertSee('pembeli@posterlynk.test');
        $this->actingAs($admin)->get('/admin/pesanan')->assertStatus(200);

        // Halaman khusus pembeli ditolak 403 untuk admin
        $this->actingAs($admin)->get('/keranjang')->assertStatus(403);
        $this->actingAs($admin)->get('/pesanan-saya')->assertStatus(403);

        // Create Poster
        $this->actingAs($admin)
            ->post(route('admin.poster.store'), [
                'kategori_poster_id' => $kategori->id,
                'judul'              => 'Poster Uji Ilmiah AI 2026',
                'desainer'           => 'Tim Riset Uji',
                'deskripsi'          => 'Deskripsi poster uji ilmiah lengkap.',
                'harga'              => 55000,
                'format_file'        => 'PDF & PNG 300 DPI',
                'ukuran'             => 'A1 (594 x 841 mm)',
                'stok_lisensi'       => 20,
            ])
            ->assertRedirect(route('admin.poster.index'));

        $posterBaru = Poster::where('judul', 'Poster Uji Ilmiah AI 2026')->firstOrFail();

        // Show & Update Poster
        $this->actingAs($admin)->get(route('admin.poster.show', $posterBaru))->assertStatus(200);
        $this->actingAs($admin)
            ->put(route('admin.poster.update', $posterBaru), [
                'kategori_poster_id' => $kategori->id,
                'judul'              => 'Poster Uji Ilmiah AI Revisi',
                'desainer'           => 'Tim Riset Uji',
                'deskripsi'          => 'Deskripsi poster uji ilmiah revisi.',
                'harga'              => 65000,
                'format_file'        => 'PDF & PNG 300 DPI',
                'ukuran'             => 'A1 (594 x 841 mm)',
                'stok_lisensi'       => 15,
            ])
            ->assertRedirect(route('admin.poster.index'));

        $this->assertDatabaseHas('poster', ['judul' => 'Poster Uji Ilmiah AI Revisi', 'harga' => 65000]);

        // Delete Poster
        $this->actingAs($admin)
            ->delete(route('admin.poster.destroy', $posterBaru))
            ->assertRedirect(route('admin.poster.index'));

        $this->assertDatabaseMissing('poster', ['id' => $posterBaru->id]);
    }

    public function test_notifikasi_keranjang_pembayaran_berhasil_dan_pembatalan_pesanan(): void
    {
        $admin   = User::where('email', 'admin@posterlynk.test')->firstOrFail();
        $pembeli = User::where('email', 'pembeli@posterlynk.test')->firstOrFail();
        $poster  = Poster::where('stok_lisensi', '>', 5)->firstOrFail();
        $stokAwal = $poster->stok_lisensi;

        // Pembeli tidak boleh akses halaman notifikasi admin
        $this->actingAs($pembeli)->get('/admin/notifikasi')->assertStatus(403);

        // 1) Pembeli memasukkan poster ke keranjang -> Admin langsung mendapat notifikasi & melihat keranjang aktif
        $this->actingAs($pembeli)
            ->post(route('user.keranjang.store', $poster))
            ->assertRedirect();

        $this->assertDatabaseHas('notifikasi_admin', [
            'tipe'      => 'keranjang',
            'user_id'   => $pembeli->id,
            'poster_id' => $poster->id,
            'dibaca'    => false,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.notifikasi.index'))
            ->assertStatus(200)
            ->assertSee($poster->judul)
            ->assertSee($pembeli->name)
            ->assertSee('Keranjang Pembeli Aktif');

        // 2) Pembeli membayar (checkout) -> muncul tampilan checklist "Pembayaran Berhasil!"
        $this->actingAs($pembeli)
            ->followingRedirects()
            ->post(route('user.checkout'), ['metode_pembayaran' => 'QRIS Instan'])
            ->assertStatus(200)
            ->assertSee('Pembayaran Berhasil!')
            ->assertSee('QRIS Instan');

        $pesanan = Pesanan::where('user_id', $pembeli->id)->latest('id')->firstOrFail();
        $this->assertSame('lunas', $pesanan->status);
        $this->assertSame($stokAwal - 1, $poster->fresh()->stok_lisensi);

        $this->assertDatabaseHas('notifikasi_admin', [
            'tipe'       => 'pesanan_baru',
            'user_id'    => $pembeli->id,
            'pesanan_id' => $pesanan->id,
        ]);

        // 3) Pembeli membatalkan pesanan -> status jadi dibatalkan, stok kembali, unduhan diblokir, Admin dapat notifikasi
        $this->actingAs($pembeli)
            ->patch(route('user.pesanan.batal', $pesanan))
            ->assertRedirect(route('user.pesanan.index'));

        $this->assertSame('dibatalkan', $pesanan->fresh()->status);
        $this->assertSame($stokAwal, $poster->fresh()->stok_lisensi);

        // Unduh poster dari pesanan yang sudah dibatalkan ditolak 403
        $this->actingAs($pembeli)
            ->get(route('user.pesanan.unduh', [$pesanan, $poster]))
            ->assertStatus(403);

        $notifBatal = NotifikasiAdmin::where('tipe', 'pembatalan')
            ->where('pesanan_id', $pesanan->id)
            ->firstOrFail();
        $this->assertFalse($notifBatal->dibaca);

        // Admin dapat melihat notifikasi pembatalan, filter tipe, dan menandai dibaca
        $this->actingAs($admin)
            ->get(route('admin.notifikasi.index', ['tipe' => 'pembatalan']))
            ->assertStatus(200)
            ->assertSee($pesanan->kode_pesanan);

        $this->actingAs($admin)
            ->patch(route('admin.notifikasi.baca', $notifBatal))
            ->assertRedirect();

        $this->assertTrue($notifBatal->fresh()->dibaca);

        $this->actingAs($admin)
            ->patch(route('admin.notifikasi.baca-semua'))
            ->assertRedirect();

        $this->assertSame(0, NotifikasiAdmin::where('dibaca', false)->count());

        // Dashboard & halaman pesanan admin tetap berjalan normal dan menampilkan status Dibatalkan
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Dibatalkan');

        $this->actingAs($admin)
            ->get(route('admin.pesanan.index'))
            ->assertStatus(200)
            ->assertSee('Dibatalkan');
    }
}
