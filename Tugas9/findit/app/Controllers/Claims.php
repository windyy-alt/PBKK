<?php

namespace App\Controllers;

use App\Models\ReportModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Claims extends BaseController
{
    // TAMPILKAN FORM CLAIM
    public function create(int $reportId)
    {
        $reportModel = new ReportModel();
        $userId = (int) session()->get('user_id');

        $report = $reportModel->find($reportId);

        // Klaim hanya untuk Found Item yang masih Open
        // dan bukan laporan milik sendiri
        if (
            $report === null
            || $report['type'] !== 'found'
            || $report['status'] !== 'open'
            || (int) $report['user_id'] === $userId
        ) {
            throw PageNotFoundException::forPageNotFound();
        }

        // Cegah pengguna mengklaim laporan yang sama dua kali
        $existingClaim = db_connect()
            ->table('claims')
            ->where('report_id', $reportId)
            ->where('user_id', $userId)
            ->countAllResults();

        if ($existingClaim > 0) {
            return redirect()
                ->to(site_url('explore'))
                ->with('error', 'Kamu sudah mengajukan klaim untuk barang ini.');
        }

        return view('claims/create', [
            'report' => $report
        ]);
    }


    // SIMPAN CLAIM KE DATABASE
    public function store(int $reportId)
    {
        $reportModel = new ReportModel();
        $userId = (int) session()->get('user_id');

        $report = $reportModel->find($reportId);

        // Validasi ulang di server
        if (
            $report === null
            || $report['type'] !== 'found'
            || $report['status'] !== 'open'
            || (int) $report['user_id'] === $userId
        ) {
            throw PageNotFoundException::forPageNotFound();
        }

        // Periksa duplikasi klaim
        $db = db_connect();

        $existingClaim = $db->table('claims')
            ->where('report_id', $reportId)
            ->where('user_id', $userId)
            ->countAllResults();

        if ($existingClaim > 0) {
            return redirect()
                ->to(site_url('explore'))
                ->with('error', 'Kamu sudah mengajukan klaim untuk barang ini.');
        }

        // Validasi penjelasan kepemilikan
        $data = [
            'message' => trim(
                (string) $this->request->getPost('message')
            )
        ];

        $rules = [
            'message' => 'required|min_length[15]|max_length[1000]'
        ];

        if (! $this->validateData($data, $rules)) {
            return redirect()
                ->to(site_url('reports/' . $reportId . '/claim'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Simpan klaim
        try {
            $saved = $db->table('claims')->insert([
                'report_id' => $reportId,
                'user_id'   => $userId,
                'message'   => $this->validator->getValidated()['message'],
                'status'    => 'pending'
            ]);

            if (! $saved) {
                throw new \RuntimeException('Gagal menyimpan klaim.');
            }

        } catch (\Throwable $e) {
            log_message('error', 'Claim gagal: ' . $e->getMessage());

            return redirect()
                ->to(site_url('reports/' . $reportId . '/claim'))
                ->withInput()
                ->with('errors', [
                    'save' => 'Klaim gagal dikirim. Silakan coba lagi.'
                ]);
        }

        return redirect()
            ->to(site_url('explore'))
            ->with('success', 'Klaim berhasil diajukan! Menunggu review Admin.');
    }



    public function index(): string
    {
        $claims = db_connect()
            ->table('claims c')
            ->select('c.id, c.message, c.status, c.created_at,
                    r.title AS item_title, r.location')
            ->join('reports r', 'r.id = c.report_id')
            ->where('c.user_id', (int) session()->get('user_id'))
            ->orderBy('c.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('claims/index', [
            'claims' => $claims
        ]);
    }

}
