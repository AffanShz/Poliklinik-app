<?php

namespace Tests\Feature;

use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UasCapstoneTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role, array $overrides = []): User
    {
        static $counter = 1;
        $num = $counter++;

        return User::create(array_merge([
            'nama' => ucfirst($role) . " {$num}",
            'alamat' => 'Jl. Contoh No. ' . $num,
            'no_ktp' => str_pad((string) $num, 16, '0', STR_PAD_LEFT),
            'no_hp' => '0812345678' . $num,
            'no_rm' => $role === 'pasien' ? '202612-' . str_pad((string) $num, 3, '0', STR_PAD_LEFT) : null,
            'role' => $role,
            'email' => "{$role}{$num}@example.com",
            'password' => Hash::make('password123'),
        ], $overrides));
    }

    public function test_admin_can_crud_obat_stok_and_dokter_periksa_manages_stok(): void
    {
        $admin = $this->createUser('admin');
        $poli = Poli::create(['nama_poli' => 'Poli Umum', 'keterangan' => 'Umum']);
        $dokter = $this->createUser('dokter', ['id_poli' => $poli->id]);
        $pasien = $this->createUser('pasien');

        $this->actingAs($admin)
            ->post(route('obat.store'), [
                'nama_obat' => 'Paracetamol',
                'kemasan' => 'Strip',
                'stok' => 5,
                'harga' => 10000,
            ])
            ->assertRedirect(route('obat.index'))
            ->assertSessionHas('success');

        $obat = Obat::where('nama_obat', 'Paracetamol')->firstOrFail();
        $this->assertSame(5, $obat->stok);

        $this->actingAs($admin)
            ->put(route('obat.update', $obat->id), [
                'nama_obat' => 'Paracetamol 500mg',
                'kemasan' => 'Strip',
                'stok' => 2,
                'harga' => 12000,
            ])
            ->assertRedirect(route('obat.index'))
            ->assertSessionHas('success');

        $obat->refresh();
        $this->assertSame(2, $obat->stok);

        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
        ]);

        $daftar = DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Demam',
            'no_antrian' => 1,
        ]);

        // Tolak jika stok kurang (minta 3 padahal stok 2)
        $this->actingAs($dokter)
            ->post(route('periksa-pasien.store'), [
                'id_daftar_poli' => $daftar->id,
                'obat_json' => json_encode([$obat->id, $obat->id, $obat->id]),
                'catatan' => 'Minum teratur',
                'biaya_periksa' => 36000,
            ])
            ->assertSessionHas('error');

        $this->assertSame(2, $obat->fresh()->stok);
        $this->assertSame(0, Periksa::count());
        $this->assertSame(0, DetailPeriksa::count());

        // Berhasil jika stok cukup (minta 2 dari stok 2)
        $this->actingAs($dokter)
            ->post(route('periksa-pasien.store'), [
                'id_daftar_poli' => $daftar->id,
                'obat_json' => json_encode([$obat->id, $obat->id]),
                'catatan' => 'Istirahat cukup',
                'biaya_periksa' => 24000,
            ])
            ->assertRedirect(route('periksa-pasien.index'))
            ->assertSessionHas('success');

        $this->assertSame(0, $obat->fresh()->stok);
        $this->assertSame(1, Periksa::count());
        $this->assertSame(2, DetailPeriksa::count());
    }

    public function test_pasien_riwayat_ordering_detail_and_access_protection(): void
    {
        $poli = Poli::create(['nama_poli' => 'Poli Gigi', 'keterangan' => 'Gigi']);
        $dokter = $this->createUser('dokter', ['id_poli' => $poli->id]);
        $pasienA = $this->createUser('pasien');
        $pasienB = $this->createUser('pasien');

        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Selasa',
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '11:00:00',
        ]);

        $lama = DaftarPoli::create([
            'id_pasien' => $pasienA->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Keluhan Lama',
            'no_antrian' => 1,
        ]);

        $baru = DaftarPoli::create([
            'id_pasien' => $pasienA->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Keluhan Baru',
            'no_antrian' => 2,
        ]);

        $obat = Obat::create([
            'nama_obat' => 'Amoxicillin',
            'kemasan' => 'Kapsul',
            'stok' => 10,
            'harga' => 15000,
        ]);

        $periksa = Periksa::create([
            'id_daftar_poli' => $lama->id,
            'tgl_periksa' => now(),
            'catatan' => 'Selesai periksa',
            'biaya_periksa' => 165000,
        ]);

        DetailPeriksa::create([
            'id_periksa' => $periksa->id,
            'id_obat' => $obat->id,
        ]);

        $response = $this->actingAs($pasienA)->get(route('pasien.riwayat.index'));
        $response->assertStatus(200);
        $response->assertSee('Sudah Diperiksa');
        $response->assertSee('Belum Diperiksa');

        $riwayats = $response->viewData('riwayats');
        $this->assertSame($baru->id, $riwayats->first()->id);
        $this->assertSame($lama->id, $riwayats->last()->id);

        // Detail yang sudah diperiksa
        $this->actingAs($pasienA)
            ->get(route('pasien.riwayat.show', $lama->id))
            ->assertStatus(200)
            ->assertSee('Selesai periksa')
            ->assertSee('Amoxicillin')
            ->assertSee('165.000');

        // Pendaftaran belum diperiksa redirect ke index dengan error
        $this->actingAs($pasienA)
            ->get(route('pasien.riwayat.show', $baru->id))
            ->assertRedirect(route('pasien.riwayat.index'))
            ->assertSessionHas('error');

        // Proteksi akses pasien lain
        $this->actingAs($pasienB)
            ->get(route('pasien.riwayat.show', $lama->id))
            ->assertStatus(404);
    }

    public function test_admin_can_export_excel_and_pdf_and_non_admin_is_blocked(): void
    {
        $admin = $this->createUser('admin');
        $poli = Poli::create(['nama_poli' => 'Poli Anak', 'keterangan' => 'Anak']);
        $dokter = $this->createUser('dokter', ['id_poli' => $poli->id]);
        $pasien = $this->createUser('pasien');

        Obat::create([
            'nama_obat' => 'Vitamin C',
            'kemasan' => 'Tablet',
            'stok' => 20,
            'harga' => 5000,
        ]);

        $exportRoutes = [
            'dokter.export.excel',
            'dokter.export.pdf',
            'pasien.export.excel',
            'pasien.export.pdf',
            'obat.export.excel',
            'obat.export.pdf',
        ];

        foreach ($exportRoutes as $routeName) {
            $this->actingAs($admin)
                ->get(route($routeName))
                ->assertStatus(200);

            $this->actingAs($dokter)
                ->get(route($routeName))
                ->assertStatus(403);

            $this->actingAs($pasien)
                ->get(route($routeName))
                ->assertStatus(403);
        }
    }

    public function test_all_roles_can_update_password_with_validation(): void
    {
        foreach (['admin', 'dokter', 'pasien'] as $role) {
            $user = $this->createUser($role);

            $this->actingAs($user)
                ->get(route('profile.edit'))
                ->assertStatus(200)
                ->assertSee($user->nama)
                ->assertSee($user->email);

            // Password lama salah
            $this->actingAs($user)
                ->put(route('profile.password.update'), [
                    'current_password' => 'salah-banget',
                    'password' => 'passwordbaru123',
                    'password_confirmation' => 'passwordbaru123',
                ])
                ->assertSessionHasErrors('current_password');

            // Konfirmasi password tidak cocok
            $this->actingAs($user)
                ->put(route('profile.password.update'), [
                    'current_password' => 'password123',
                    'password' => 'passwordbaru123',
                    'password_confirmation' => 'tidaksama123',
                ])
                ->assertSessionHasErrors('password');

            // Berhasil update password
            $this->actingAs($user)
                ->put(route('profile.password.update'), [
                    'current_password' => 'password123',
                    'password' => 'passwordbaru123',
                    'password_confirmation' => 'passwordbaru123',
                ])
                ->assertSessionHas('success');

            $this->assertTrue(Hash::check('passwordbaru123', $user->fresh()->password));
        }
    }
}
