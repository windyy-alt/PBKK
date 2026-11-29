<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = db_connect();

        $data = [
            'title' => 'Dashboard',
            'totalMahasiswa' => $db->table('mahasiswa')->countAllResults(),
            'totalDosen' => $db->table('dosen')->countAllResults(),
            'totalMatkul' => $db->table('mata_kuliah')->countAllResults()
        ];

        return view('dashboard', $data);
    }
}
