<?php

namespace App\Controllers;

class Mahasiswa extends BaseController
{
    private const TAHUN = '2026/2027';
    private const PERIODE = 'Ganjil';

    private function getMahasiswa()
    {
        return db_connect()->table('mahasiswa')
            ->where('user_id', session()->get('user_id'))
            ->get()->getRowArray();
    }

    public function krs()
    {
        $db = db_connect();
        $mahasiswa = $this->getMahasiswa();

        if (!$mahasiswa) {
            return redirect()->to('/dashboard')
                ->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $matakuliah = $db->table('mata_kuliah m')
            ->select('m.*, u.name AS dosen_name')
            ->join('dosen d', 'd.id = m.dosen_id')
            ->join('users u', 'u.id = d.user_id')
            ->orderBy('m.kode', 'ASC')
            ->get()->getResultArray();

        $krs = $db->table('krs k')
            ->select('k.*, m.kode, m.nama, m.sks')
            ->join('mata_kuliah m', 'm.id = k.mata_kuliah_id')
            ->where('k.mahasiswa_id', $mahasiswa['id'])
            ->where('k.tahun_akademik', self::TAHUN)
            ->where('k.periode', self::PERIODE)
            ->get()->getResultArray();

        return view('mahasiswa/krs', [
            'title' => 'Pengisian KRS',
            'matakuliah' => $matakuliah,
            'krs' => $krs,
            'selected' => array_map(
                'intval',
                array_column($krs, 'mata_kuliah_id')
            ),
            'totalSks' => array_sum(array_column($krs, 'sks')),
            'tahun' => self::TAHUN,
            'periode' => self::PERIODE
        ]);
    }

    public function ambil()
    {
        $db = db_connect();
        $mahasiswa = $this->getMahasiswa();

        if (!$mahasiswa) {
            return redirect()->back()
                ->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $id = (int) $this->request->getPost('mata_kuliah_id');

        $matkul = $db->table('mata_kuliah')
            ->where('id', $id)
            ->get()->getRowArray();

        if (!$matkul) {
            return redirect()->back()
                ->with('error', 'Mata kuliah tidak ditemukan.');
        }

        $data = [
            'mahasiswa_id' => $mahasiswa['id'],
            'mata_kuliah_id' => $id,
            'tahun_akademik' => self::TAHUN,
            'periode' => self::PERIODE
        ];

        $exists = $db->table('krs')
            ->where($data)
            ->countAllResults();

        if ($exists) {
            return redirect()->back()
                ->with('error', 'Mata kuliah sudah diambil.');
        }

        try {
            if (!$db->table('krs')->insert($data)) {
                throw new \RuntimeException();
            }

            return redirect()->to('mahasiswa/krs')
                ->with('success', 'Mata kuliah berhasil diambil.');
        } catch (\Throwable $e) {
            return redirect()->back()
                ->with('error', 'Mata kuliah gagal diambil.');
        }
    }

    public function batal($id)
    {
        $db = db_connect();
        $mahasiswa = $this->getMahasiswa();

        if (!$mahasiswa) {
            return redirect()->back()
                ->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $db->table('krs')
            ->where('id', $id)
            ->where('mahasiswa_id', $mahasiswa['id'])
            ->where('tahun_akademik', self::TAHUN)
            ->where('periode', self::PERIODE)
            ->where('nilai', null)
            ->delete();

        if (!$db->affectedRows()) {
            return redirect()->back()
                ->with('error', 'Mata kuliah tidak dapat dibatalkan.');
        }

        return redirect()->to('mahasiswa/krs')
            ->with('success', 'Mata kuliah berhasil dibatalkan.');
    }

    private function konversiNilai($nilai)
    {
        if ($nilai >= 85) return ['A', 4.0];
        if ($nilai >= 75) return ['B', 3.0];
        if ($nilai >= 65) return ['C', 2.0];
        if ($nilai >= 50) return ['D', 1.0];

        return ['E', 0.0];
    }

    public function khs()
    {
        return $this->hasilStudi(false);
    }

    public function transkrip()
    {
        return $this->hasilStudi(true);
    }

    private function hasilStudi($transkrip)
    {
        $db = db_connect();
        $mahasiswa = $this->getMahasiswa();

        if (!$mahasiswa) {
            return redirect()->to('dashboard')
                ->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $builder = $db->table('krs k')
            ->select('k.*, m.kode, m.nama, m.sks')
            ->join('mata_kuliah m', 'm.id = k.mata_kuliah_id')
            ->where('k.mahasiswa_id', $mahasiswa['id']);

        if (!$transkrip) {
            $builder->where('k.tahun_akademik', self::TAHUN)
                ->where('k.periode', self::PERIODE);
        } else {
            $builder->where('k.nilai IS NOT NULL', null, false);
        }

        $rows = $builder
            ->orderBy('k.tahun_akademik', 'ASC')
            ->orderBy('m.kode', 'ASC')
            ->get()->getResultArray();

        $totalSks = 0;
        $sksDinilai = 0;
        $totalBobot = 0;

        foreach ($rows as &$row) {
            $sks = (int) $row['sks'];
            $totalSks += $sks;

            $row['huruf'] = '-';
            $row['bobot'] = null;

            if ($row['nilai'] !== null) {
                [$huruf, $bobot] = $this->konversiNilai(
                    (float) $row['nilai']
                );

                $row['huruf'] = $huruf;
                $row['bobot'] = $bobot;

                $sksDinilai += $sks;
                $totalBobot += $bobot * $sks;
            }
        }

        unset($row);

        $ip = $sksDinilai > 0
            ? $totalBobot / $sksDinilai
            : null;

        return view('mahasiswa/hasil_studi', [
            'title' => $transkrip ? 'Transkrip Nilai' : 'Kartu Hasil Studi',
            'transkrip' => $transkrip,
            'mahasiswa' => $mahasiswa,
            'rows' => $rows,
            'totalSks' => $totalSks,
            'sksDinilai' => $sksDinilai,
            'ip' => $ip,
            'tahun' => self::TAHUN,
            'periode' => self::PERIODE
        ]);
    }
}
