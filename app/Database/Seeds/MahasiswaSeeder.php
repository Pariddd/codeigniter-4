<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
  public function run(): void
  {
    $data = [
      ['nim' => '2501010001', 'nama' => 'Ahmad Fauzi',   'jurusan' => 'Teknik Informatika',    'alamat' => ' Banda Aceh'],
      ['nim' => '2401010002', 'nama' => 'Siti Rahma',    'jurusan' => 'Sistem Informasi',      'alamat' => 'Lhokseumawe'],
      ['nim' => '2301010003', 'nama' => 'Budi Santoso',  'jurusan' => 'Teknik Informatika',    'alamat' => 'Medan'],
      ['nim' => '2301020001', 'nama' => 'Dian Puspita',  'jurusan' => 'Manajemen Informatika', 'alamat' => 'Aceh Utara'],
      ['nim' => '2301020002', 'nama' => 'Rizky Maulana', 'jurusan' => 'Sistem Informasi',      'alamat' => 'Bireuen'],
    ];

    $model = new \App\Models\MahasiswaModel();
    $model->insertBatch($data);
  }
}
