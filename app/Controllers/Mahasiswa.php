<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;
use CodeIgniter\HTTP\ResponseInterface;

class Mahasiswa extends BaseController
{
    protected MahasiswaModel $model;

    public function __construct()
    {
        $this->model = new MahasiswaModel();
    }

    public function index(): string
    {
        $keyword = $this->request->getGet('search');

        $data = [
            'title'     => 'Data Mahasiswa',
            'keyword'   => $keyword ?? '',
            'mahasiswa' => $keyword
                ? $this->model->search($keyword)
                : $this->model->getAllSorted(),
        ];

        return view('mahasiswa/index', $data);
    }

    public function create(): string
    {
        return view('mahasiswa/create', [
            'title'      => 'Tambah Mahasiswa',
            'validation' => service('validation'),
        ]);
    }

    public function store()
    {
        $data = [
            'nim'     => $this->request->getPost('nim'),
            'nama'    => $this->request->getPost('nama'),
            'jurusan' => $this->request->getPost('jurusan'),
            'alamat'  => $this->request->getPost('alamat'),
        ];

        if (! $this->model->insert($data)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->model->errors());
        }

        return redirect()->to('/mahasiswa')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function visi()
    {
        return view('visi');
    }
}
