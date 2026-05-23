<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Dosen extends BaseController
{
    public function index()
    {
        return view('dosen/index');
    }

    public function profil()
    {
        return view('dosen/profil');
    }
}
