<?php

namespace App\Controllers;

use App\Models\ReportModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Reports extends BaseController
{
    public function create(): string
    {
        return view('reports/create');
    }

    
    public function store()
    {
        $data = [
            'type' => (string) $this->request->getPost('type'),
            'title' => trim((string) $this->request->getPost('title')),
            'category' => (string) $this->request->getPost('category'),
            'location' => trim((string) $this->request->getPost('location')),
            'event_date' => (string) $this->request->getPost('event_date'),
            'description' => trim((string) $this->request->getPost('description')),
        ];

        // 1. Validasi data laporan
        $rules = [
            'type' => 'required|in_list[lost,found]',
            'title' => 'required|min_length[3]|max_length[150]',
            'category' => 'required|in_list[Elektronik,Aksesoris,Dokumen,Kunci,Tas,Lainnya]',
            'location' => 'required|max_length[200]',
            'event_date' => 'required|valid_date[Y-m-d]',
            'description' => 'required|min_length[10]|max_length[2000]',
        ];

        if (! $this->validateData($data, $rules)) {
            return redirect()
                ->to(site_url('reports/create'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $validated = $this->validator->getValidated();

        // 2. Ambil file foto
        $photo = $this->request->getFile('photo');
        $fileName = null;
        $uploadDir = FCPATH . 'uploads/reports/';

        // 3. Validasi foto jika pengguna mengunggahnya
        if ($photo !== null && $photo->getError() !== UPLOAD_ERR_NO_FILE) {

            if (! $photo->isValid()) {
                return redirect()
                    ->to(site_url('reports/create'))
                    ->withInput()
                    ->with('errors', [
                        'photo' => $photo->getErrorString()
                    ]);
            }

            $photoRules = [
                'photo' => 'is_image[photo]'
                    . '|mime_in[photo,image/jpeg,image/png,image/webp]'
                    . '|ext_in[photo,jpg,jpeg,png,webp]'
                    . '|max_size[photo,2048]'
            ];

            if (! $this->validateData([], $photoRules)) {
                return redirect()
                    ->to(site_url('reports/create'))
                    ->withInput()
                    ->with('errors', $this->validator->getErrors());
            }
        }

        // 4. Simpan file dan laporan
        try {
            if ($photo !== null && $photo->isValid()) {

                if (! is_dir($uploadDir)) {
                    if (! mkdir($uploadDir, 0755, true) && ! is_dir($uploadDir)) {
                        throw new \RuntimeException('Folder upload gagal dibuat.');
                    }
                }

                $fileName = $photo->getRandomName();
                $photo->move($uploadDir, $fileName);
            }

            // Identitas berasal dari session login
            $validated['user_id'] = (int) session()->get('user_id');
            $validated['status'] = 'open';
            $validated['photo'] = $fileName;

            $reportModel = new ReportModel();

            if ($reportModel->insert($validated) === false) {
                throw new \RuntimeException('Insert laporan gagal.');
            }

        } catch (\Throwable $e) {

            // Hapus foto jika penyimpanan laporan gagal
            if ($fileName !== null && is_file($uploadDir . $fileName)) {
                unlink($uploadDir . $fileName);
            }

            log_message('error', 'Gagal menyimpan laporan: ' . $e->getMessage());

            return redirect()
                ->to(site_url('reports/create'))
                ->withInput()
                ->with('errors', [
                    'save' => 'Laporan gagal disimpan. Silakan coba lagi.'
                ]);
        }

        return redirect()
            ->to(site_url('explore'))
            ->with('success', 'Laporan berhasil dibuat!');
    }


    public function edit(int $id): string
    {
        $reportModel = new ReportModel();

        $report = $reportModel
            ->where('id', $id)
            ->where('user_id', (int) session()->get('user_id'))
            ->first();

        if ($report === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('reports/edit', [
            'report' => $report
        ]);
    }


    
    public function update(int $id)
    {
        $reportModel = new ReportModel();
        $userId = (int) session()->get('user_id');

        // Pastikan laporan milik pengguna yang login
        $report = $reportModel
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if ($report === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $editUrl = site_url('reports/' . $id . '/edit');

        // Ambil data form
        $data = [
            'type' => (string) $this->request->getPost('type'),
            'title' => trim((string) $this->request->getPost('title')),
            'category' => (string) $this->request->getPost('category'),
            'location' => trim((string) $this->request->getPost('location')),
            'event_date' => (string) $this->request->getPost('event_date'),
            'description' => trim((string) $this->request->getPost('description')),
        ];

        $rules = [
            'type' => 'required|in_list[lost,found]',
            'title' => 'required|min_length[3]|max_length[150]',
            'category' => 'required|in_list[Elektronik,Aksesoris,Dokumen,Kunci,Tas,Lainnya]',
            'location' => 'required|max_length[200]',
            'event_date' => 'required|valid_date[Y-m-d]',
            'description' => 'required|min_length[10]|max_length[2000]',
        ];

        if (! $this->validateData($data, $rules)) {
            return redirect()
                ->to($editUrl)
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $validated = $this->validator->getValidated();

        // Ambil foto baru (opsional)
        $photo = $this->request->getFile('photo');
        $hasNewPhoto = $photo !== null
            && $photo->getError() !== UPLOAD_ERR_NO_FILE;

        if ($hasNewPhoto) {

            if (! $photo->isValid()) {
                return redirect()
                    ->to($editUrl)
                    ->withInput()
                    ->with('errors', [
                        'photo' => $photo->getErrorString()
                    ]);
            }

            $photoRules = [
                'photo' => 'is_image[photo]'
                    . '|mime_in[photo,image/jpeg,image/png,image/webp]'
                    . '|ext_in[photo,jpg,jpeg,png,webp]'
                    . '|max_size[photo,2048]'
            ];

            if (! $this->validateData([], $photoRules)) {
                return redirect()
                    ->to($editUrl)
                    ->withInput()
                    ->with('errors', $this->validator->getErrors());
            }
        }

        $uploadDir = FCPATH . 'uploads/reports/';
        $newFileName = null;

        try {

            // Simpan foto baru jika dipilih
            if ($hasNewPhoto) {

                if (! is_dir($uploadDir)) {
                    if (! mkdir($uploadDir, 0755, true)
                        && ! is_dir($uploadDir)) {
                        throw new \RuntimeException(
                            'Folder upload gagal dibuat.'
                        );
                    }
                }

                $newFileName = $photo->getRandomName();

                $photo->move($uploadDir, $newFileName);

                $validated['photo'] = $newFileName;
            }

            // Update data milik pengguna
            $updated = $reportModel->builder()
                ->where('id', $id)
                ->where('user_id', $userId)
                ->update($validated);

            if (! $updated) {
                throw new \RuntimeException(
                    'Update laporan gagal.'
                );
            }

        } catch (\Throwable $e) {

            // Jika database gagal, bersihkan foto baru
            if ($newFileName !== null
                && is_file($uploadDir . $newFileName)) {
                unlink($uploadDir . $newFileName);
            }

            log_message(
                'error',
                'Gagal memperbarui laporan: ' . $e->getMessage()
            );

            return redirect()
                ->to($editUrl)
                ->withInput()
                ->with('errors', [
                    'save' => 'Laporan gagal diperbarui. Silakan coba lagi.'
                ]);
        }

        // Setelah update sukses, hapus foto lama
        if ($newFileName !== null) {

            $oldFileName = basename(
                (string) ($report['photo'] ?? '')
            );

            if ($oldFileName !== ''
                && $oldFileName !== $newFileName
                && is_file($uploadDir . $oldFileName)) {

                if (! @unlink($uploadDir . $oldFileName)) {
                    log_message(
                        'warning',
                        'Foto lama gagal dihapus: ' . $oldFileName
                    );
                }
            }
        }

        // Bersihkan file foto setelah laporan berhasil dihapus
        $photoName = basename((string) ($report['photo'] ?? ''));

        if ($photoName !== '') {

            $photoPath = FCPATH . 'uploads/reports/' . $photoName;

            if (is_file($photoPath)) {

                if (! @unlink($photoPath)) {
                    log_message(
                        'warning',
                        'Gagal menghapus foto laporan: ' . $photoName
                    );
                }

            }
        }

        return redirect()
            ->to(site_url('explore'))
            ->with('success', 'Laporan berhasil diperbarui!');
    }


    public function delete(int $id)
    {
        $reportModel = new ReportModel();
        $userId = (int) session()->get('user_id');

        $report = $reportModel
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if ($report === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $hasClaims = db_connect()
            ->table('claims')
            ->where('report_id', $id)
            ->countAllResults() > 0;

        if ($hasClaims) {
            return redirect()
                ->to(site_url('explore'))
                ->with('error', 'Laporan tidak dapat dihapus karena sudah memiliki klaim.');
        }

        try {
            $reportModel->builder()
                ->where('id', $id)
                ->where('user_id', $userId)
                ->delete();

        } catch (DatabaseException $e) {
            return redirect()
                ->to(site_url('explore'))
                ->with('error', 'Laporan tidak dapat dihapus karena masih digunakan oleh data lain.');
        }

        return redirect()
            ->to(site_url('explore'))
            ->with('success', 'Laporan berhasil dihapus!');
    }



}
