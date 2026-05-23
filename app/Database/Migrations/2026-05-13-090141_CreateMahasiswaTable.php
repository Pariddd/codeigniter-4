<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMahasiswaTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nim' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'unique'     => true,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'jurusan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'alamat' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('mahasiswa');

        // Seed data awal
        $data = [
            ['nim' => '2201010001', 'nama' => 'Ahmad Fauzi',   'jurusan' => 'Teknik Informatika',    'alamat' => 'Jl. Merdeka No. 12, Banda Aceh',     'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nim' => '2201010002', 'nama' => 'Siti Rahma',    'jurusan' => 'Sistem Informasi',      'alamat' => 'Jl. Teuku Umar No. 5, Lhokseumawe',  'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nim' => '2201010003', 'nama' => 'Budi Santoso',  'jurusan' => 'Teknik Informatika',    'alamat' => 'Jl. Sudirman No. 88, Medan',          'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nim' => '2201020001', 'nama' => 'Dian Puspita',  'jurusan' => 'Manajemen Informatika', 'alamat' => 'Jl. Diponegoro No. 3, Aceh Utara',   'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nim' => '2201020002', 'nama' => 'Rizky Maulana', 'jurusan' => 'Sistem Informasi',      'alamat' => 'Jl. Cut Nyak Dien No. 7, Bireuen',   'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ];

        $this->db->table('mahasiswa')->insertBatch($data);
    }

    public function down()
    {
        $this->forge->dropTable('mahasiswa');
    }
}
