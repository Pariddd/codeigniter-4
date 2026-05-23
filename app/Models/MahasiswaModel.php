<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table            = 'mahasiswa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nim', 'nama', 'jurusan', 'alamat'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules      = [
        'nim'     => 'required|min_length[5]|max_length[20]|is_unique[mahasiswa.nim,id,{id}]',
        'nama'    => 'required|min_length[3]|max_length[100]',
        'jurusan' => 'required|max_length[100]',
        'alamat'  => 'permit_empty|max_length[500]',
    ];
    protected $validationMessages   = [
        'nim' => [
            'required'   => 'NIM wajib diisi.',
            'is_unique'  => 'NIM sudah terdaftar.',
        ],
        'nama' => [
            'required'   => 'Nama wajib diisi.',
            'min_length' => 'Nama minimal 3 karakter.',
        ],
        'jurusan' => [
            'required'   => 'Jurusan wajib diisi.',
        ],
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getAllSorted(): array
    {
        return $this->orderBy('nama', 'ASC')->findAll();
    }

    public function search(string $keyword): array
    {
        return $this->groupStart()
            ->like('nama', $keyword)
            ->orLike('nim', $keyword)
            ->groupEnd()
            ->orderBy('nama', 'ASC')
            ->findAll();
    }
}
