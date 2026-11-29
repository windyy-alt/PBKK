<?php

namespace App\Controllers;

class Dosen extends BaseController
{
    private function getDosen()
    {
        return db_connect()->table('dosen')
            ->where('user_id', session()->get('user_id'))
            ->get()->getRowArray();
    }

    public function matakuliah()
    {
        $db = db_connect();
        $dosen = $this->getDosen();

        if (!$dosen) {
            return redirect()->to('dashboard')
                ->with('error', 'Data dosen tidak ditemukan.');
        }

        $matakuliah = $db->table('mata_kuliah')
            ->where('dosen_id', $dosen['id'])
            ->orderBy('kode', 'ASC')
            ->get()->getResultArray();

        return view('dosen/matakuliah', [
            'title' => 'Mata Kuliah Diampu',
            'matakuliah' => $matakuliah
        ]);
    }

    public function nilai()
    {
        $db = db_connect();
        $dosen = $this->getDosen();

        if (!$dosen) {
            return redirect()->to('dashboard')
                ->with('error', 'Data dosen tidak ditemukan.');
        }

        $builder = $db->table('krs k')
            ->select('k.id, k.nilai, m.kode, m.nama AS matkul, s.nrp, u.name')
            ->join('mata_kuliah m', 'm.id = k.mata_kuliah_id')
            ->join('mahasiswa s', 's.id = k.mahasiswa_id')
            ->join('users u', 'u.id = s.user_id')
            ->where('m.dosen_id', $dosen['id'])
            ->where('k.tahun_akademik', '2026/2027')
            ->where('k.periode', 'Ganjil');

        $matkulId = (int) $this->request->getGet('matkul');

        if ($matkulId > 0) {
            $builder->where('m.id', $matkulId);
        }

        return view('dosen/nilai', [
            'title' => 'Input Nilai',
            'rows' => $builder
                ->orderBy('m.kode', 'ASC')
                ->orderBy('u.name', 'ASC')
                ->get()->getResultArray()
        ]);
    }

    public function simpan($id)
    {
        $db = db_connect();
        $dosen = $this->getDosen();
        $nilai = $this->request->getPost('nilai');

        if (!$dosen) {
            return redirect()->to('dashboard');
        }

        if (!is_numeric($nilai) || $nilai < 0 || $nilai > 100) {
            return redirect()->back()
                ->with('error', 'Nilai harus antara 0 sampai 100.');
        }

        $krs = $db->table('krs k')
            ->select('k.id')
            ->join('mata_kuliah m', 'm.id = k.mata_kuliah_id')
            ->where('k.id', $id)
            ->where('m.dosen_id', $dosen['id'])
            ->where('k.tahun_akademik', '2026/2027')
            ->where('k.periode', 'Ganjil')
            ->get()->getRowArray();

        if (!$krs) {
            return redirect()->back()
                ->with('error', 'Anda tidak memiliki akses.');
        }

        $saved = $db->table('krs')
            ->where('id', $id)
            ->update([
                'nilai' => round((float) $nilai, 2)
            ]);

        if (!$saved) {
            return redirect()->back()
                ->with('error', 'Nilai gagal disimpan.');
        }

        return redirect()->back()
            ->with('success', 'Nilai berhasil disimpan.');
    }
}
