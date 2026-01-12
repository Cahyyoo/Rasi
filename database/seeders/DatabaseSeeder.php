<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Murid;
use App\Models\Guru;
use App\Models\wakel;
use App\Models\tingkat_kelas;
use App\Models\kelas;
use App\Models\mapel;
use App\Models\rapor;
use App\Models\perencanaan;
use Jurusan as GlobalJurusan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'role' => 'admin',
            'password' => bcrypt('12345')
        ]);

        User::create([
            'name' => 'guru',
            'email' => 'guru@gmail.com',
            'role' => 'guru_mapel',
            'password' => bcrypt('12345')
        ]);

        Murid::create([
            'nis' => '12345',
            'nama' => 'Nugraha',
            'tempat_lahir' => 'Bandung',
            'jenis_kelamin' => 'Laki-laki',
            'agama' => 'Islam',
            'kelas' => 'XII-RPL-1',
            'slug' => 'XII-RPL-1'
        ]);

        Murid::create([
            'nis' => '54321',
            'nama' => 'Nugroho',
            'tempat_lahir' => 'Jakarta',
            'jenis_kelamin' => 'Laki-laki',
            'agama' => 'Islam',
            'kelas' => 'XII-RPL-2',
            'slug' => 'XII-RPL-2'
        ]);

        Guru::create([
            'nip' => '12345678',
            'nama' => 'Guru 1',
            'user_id' => 3,
            'mapel_id' => '1',
            'tempat_lahir' => 'Bandung',
            'jenis_kelamin' => 'Laki-laki',
            'agama' => 'Islam',
            'kelas_id' => '1',
            'tingkat_id' => 3
        ]);

        Guru::create([
            'nip' => '87654321',
            'nama' => 'Guru 2',
            'user_id' => 3,
            'mapel_id' => '2',
            'tempat_lahir' => 'Jakarta',
            'jenis_kelamin' => 'Perempuan',
            'agama' => 'Islam',
            'kelas_id' => '1',
            'tingkat_id' => 3
        ]);

        Kelas::create([
            'tingkat_id' => 3,
            'nama_kelas' => 'XII-RPL-1'
        ]);

        Kelas::create([
            'tingkat_id' => 3,
            'nama_kelas' => 'XII-RPL-2'
        ]);

        tingkat_kelas::create([
            'tingkat' => 'X'
        ]);

        tingkat_kelas::create([
            'tingkat' => 'XI'
        ]);

        tingkat_kelas::create([
            'tingkat' => 'XII'
        ]);

        tingkat_kelas::create([
            'tingkat' => 'XIII'
        ]);

        Wakel::create([
            'guru_id' => 1,
            'kelas_id' => 1
        ]);

        Mapel::create([
            'mapel' => 'Matematika',
            'kelas_id' => '2'
        ]);

        Mapel::create([
            'mapel' => 'PBO',
            'kelas_id' => '2'
        ]);

        rapor::create([
            'murid_id' => '1',
            'mapel_id' => '1',
            'nilai_pengetahuan' => 90,
            'nilai_keterampilan' => 90,
            'semester' => 3
        ]);

        rapor::create([
            'murid_id' => '1',
            'mapel_id' => '2',
            'nilai_pengetahuan' => 80,
            'nilai_keterampilan' => 90,
            'semester' => 3
        ]);

        rapor::create([
            'murid_id' => '2',
            'mapel_id' => '1',
            'nilai_pengetahuan' => 80,
            'nilai_keterampilan' => 90,
            'semester' => 3
        ]);

        rapor::create([
            'murid_id' => '2',
            'mapel_id' => '2',
            'nilai_pengetahuan' => 90,
            'nilai_keterampilan' => 90,
            'semester' => 3
        ]);
    }
}
