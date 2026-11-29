<?php

namespace App\Controllers;

class Admin extends BaseController
{
    private function config($type)
    {
        $configs = [
            'mahasiswa' => [
                'title' => 'Data Mahasiswa',
                'table' => 'mahasiswa',
                'role' => 'mahasiswa',
                'fields' => [
                    'nrp' => 'NRP',
                    'prodi' => 'Program Studi',
                    'angkatan' => 'Angkatan'
                ]
            ],
            'dosen' => [
                'title' => 'Data Dosen',
                'table' => 'dosen',
                'role' => 'dosen',
                'fields' => [
                    'nidn' => 'NIDN',
                    'prodi' => 'Program Studi'
                ]
            ],
            'matakuliah' => [
                'title' => 'Mata Kuliah',
                'table' => 'mata_kuliah',
                'role' => null,
                'fields' => [
                    'kode' => 'Kode Mata Kuliah',
                    'nama' => 'Nama Mata Kuliah',
                    'sks' => 'SKS',
                    'semester' => 'Semester',
                    'dosen_id' => 'Dosen Pengampu'
                ]
            ]
        ];

        return $configs[$type] ?? null;
    }

    public function index($type)
    {
        $config = $this->config($type);

        if (!$config) {
            return redirect()->to('/dashboard');
        }

        $db = db_connect();
        $builder = $db->table($config['table'] . ' t');

        if ($config['role']) {
            $builder->select('t.*, u.name, u.email');
            $builder->join('users u', 'u.id = t.user_id');
        } else {
            $builder->select('t.*, u.name AS dosen_name');
            $builder->join('dosen d', 'd.id = t.dosen_id');
            $builder->join('users u', 'u.id = d.user_id');
        }

        return view('admin/crud', [
            'title' => $config['title'],
            'type' => $type,
            'config' => $config,
            'rows' => $builder->get()->getResultArray(),
            'dosen' => $db->table('dosen d')
                ->select('d.id, u.name')
                ->join('users u', 'u.id = d.user_id')
                ->get()->getResultArray()
        ]);
    }

    public function save($type)
    {
        $config = $this->config($type);

        if (!$config) {
            return redirect()->to('/dashboard');
        }

        $db = db_connect();
        $id = (int) $this->request->getPost('id');

        $data = [];

        foreach ($config['fields'] as $field => $label) {
            $value = $this->request->getPost($field);

            if (!is_scalar($value) || trim((string) $value) === '') {
                return redirect()->back()
                    ->with('error', $label . ' wajib diisi.');
            }

            $data[$field] = trim((string) $value);
        }

        $numericFields = [
            'angkatan',
            'sks',
            'semester',
            'dosen_id'
        ];

        foreach ($numericFields as $field) {
            if (
                isset($data[$field]) &&
                (!ctype_digit($data[$field]) || (int) $data[$field] < 1)
            ) {
                return redirect()->back()
                    ->with('error', 'Data angka tidak valid.');
            }
        }

        $account = [];

        if ($config['role']) {
            $name = trim((string) $this->request->getPost('name'));
            $email = trim((string) $this->request->getPost('email'));
            $password = (string) $this->request->getPost('password');

            if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return redirect()->back()
                    ->with('error', 'Nama atau email tidak valid.');
            }

            if ((!$id || $password !== '') && strlen($password) < 8) {
                return redirect()->back()
                    ->with('error', 'Password minimal 8 karakter.');
            }

            $account = [
                'name' => $name,
                'email' => $email
            ];

            if ($password !== '') {
                $account['password_hash'] =
                    password_hash($password, PASSWORD_DEFAULT);
            }
        }

        try {
            $db->transBegin();

            if ($id) {
                $old = $db->table($config['table'])
                    ->where('id', $id)
                    ->get()->getRowArray();

                if (!$old) {
                    throw new \RuntimeException('Data tidak ditemukan.');
                }

                if ($config['role']) {
                    $db->table('users')
                        ->where('id', $old['user_id'])
                        ->where('role', $config['role'])
                        ->update($account);
                }

                $db->table($config['table'])
                    ->where('id', $id)
                    ->update($data);
            } else {
                if ($config['role']) {
                    $account['role'] = $config['role'];

                    $db->table('users')->insert($account);

                    $data['user_id'] = $db->insertID();
                }

                $db->table($config['table'])->insert($data);
            }

            if (!$db->transStatus()) {
                throw new \RuntimeException('Gagal menyimpan.');
            }

            $db->transCommit();

            return redirect()->to('admin/' . $type)
                ->with('success', 'Data berhasil disimpan.');
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()
                ->with('error', 'Gagal menyimpan. Periksa duplikasi atau kelengkapan data.');
        }
    }

    public function delete($type, $id)
    {
        $config = $this->config($type);

        if (!$config) {
            return redirect()->to('/dashboard');
        }

        $db = db_connect();

        try {
            $db->transBegin();

            $row = $db->table($config['table'])
                ->where('id', $id)
                ->get()->getRowArray();

            if (!$row) {
                throw new \RuntimeException('Data tidak ditemukan.');
            }

            $db->table($config['table'])
                ->where('id', $id)
                ->delete();

            if ($config['role']) {
                $db->table('users')
                    ->where('id', $row['user_id'])
                    ->where('role', $config['role'])
                    ->delete();
            }

            if (!$db->transStatus()) {
                throw new \RuntimeException('Gagal menghapus.');
            }

            $db->transCommit();

            return redirect()->to('admin/' . $type)
                ->with('success', 'Data berhasil dihapus.');
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()
                ->with('error', 'Data tidak dapat dihapus karena masih terkait dengan data lain.');
        }
    }
}
