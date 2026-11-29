<?php

namespace App\Controllers;

use App\Models\ReportModel;

class Admin extends BaseController
{
    public function index(): string
    {
        $db = db_connect();

        // STATISTICS
        $stats = [
            'totalReports' => $db->table('reports')
                ->countAllResults(),

            'lostItems' => $db->table('reports')
                ->where('type', 'lost')
                ->countAllResults(),

            'foundItems' => $db->table('reports')
                ->where('type', 'found')
                ->countAllResults(),

            'pendingClaims' => $db->table('claims')
                ->where('status', 'pending')
                ->countAllResults(),
        ];

        // RECENT REPORTS
        $reportModel = new ReportModel();

        $recentReports = $reportModel
            ->orderBy('id', 'DESC')
            ->findAll(8);

        // SEND DATA TO VIEW
        return view('admin/dashboard', [
            'pageTitle'     => 'Dashboard',
            'stats'         => $stats,
            'recentReports' => $recentReports,
        ]);
    }


    public function reports(): string
    {
        $db = db_connect();

        // Ambil seluruh laporan beserta nama pelapor
        $reports = $db->table('reports r')
            ->select(
                'r.id, r.title, r.category, r.location, 
                r.event_date, r.type, r.status, 
                u.name AS reporter'
            )
            ->join('users u', 'u.id = r.user_id', 'left')
            ->orderBy('r.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/reports', [
            'pageTitle' => 'Manage Reports',
            'reports' => $reports,
        ]);
    }

    public function updateReportStatus(int $id)
    {
        $reportModel = new \App\Models\ReportModel();

        // Ambil status yang dikirim dari tombol
        $status = (string) $this->request->getPost('status');

        // Hanya dua status yang diperbolehkan
        if (! in_array($status, ['open', 'resolved'], true)) {
            return redirect()
                ->to(site_url('admin/reports'))
                ->with('error', 'Status laporan tidak valid.');
        }

        // Pastikan laporan tersedia
        $report = $reportModel->find($id);

        if ($report === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Simpan perubahan ke SQL Server
        try {
            $updated = $reportModel->update($id, [
                'status' => $status
            ]);

            if ($updated === false) {
                throw new \RuntimeException('Update status gagal.');
            }

        } catch (\Throwable $e) {
            log_message('error', 'Update status laporan gagal: ' . $e->getMessage());

            return redirect()
                ->to(site_url('admin/reports'))
                ->with('error', 'Gagal memperbarui status laporan.');
        }

        $message = $status === 'resolved'
            ? 'Laporan berhasil ditandai sebagai Resolved!'
            : 'Laporan berhasil dibuka kembali!';

        return redirect()
            ->to(site_url('admin/reports'))
            ->with('success', $message);
    }


    public function users(): string
    {
        $db = db_connect();

        // Ambil akun pengguna beserta jumlah laporannya
        $users = $db->table('users u')
            ->select('u.id, u.name, u.email, u.role, u.created_at')
            ->select(
                '(SELECT COUNT(*) FROM reports r WHERE r.user_id = u.id) AS report_count',
                false
            )
            ->orderBy('u.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/users', [
            'pageTitle' => 'Manage Users',
            'users' => $users,
        ]);
    }


    public function claims(): string
    {
        $db = db_connect();

        // Ambil klaim, informasi barang, dan identitas pengklaim
        $claims = $db->table('claims c')
            ->select('
                c.id,
                c.report_id,
                c.message,
                c.status,
                c.created_at,
                r.title AS item_title,
                r.status AS report_status,
                u.name AS claimant_name,
                u.email AS claimant_email
            ')
            ->join('reports r', 'r.id = c.report_id')
            ->join('users u', 'u.id = c.user_id')
            ->orderBy('c.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/claims', [
            'pageTitle' => 'Manage Claims',
            'claims'    => $claims,
        ]);
    }


    // APPROVE ATAU REJECT CLAIM
    public function reviewClaim(int $id)
    {
        $decision = (string) $this->request->getPost('decision');

        if (! in_array($decision, ['approved', 'rejected'], true)) {
            return redirect()
                ->to(site_url('admin/claims'))
                ->with('error', 'Keputusan klaim tidak valid.');
        }

        $db = db_connect();

        // Gunakan transaksi karena approval mengubah beberapa data
        $db->transBegin();

        try {
            $claim = $db->table('claims c')
                ->select('c.id, c.report_id, c.status,
                        r.status AS report_status')
                ->join('reports r', 'r.id = c.report_id')
                ->where('c.id', $id)
                ->get()
                ->getRowArray();

            if ($claim === null || $claim['status'] !== 'pending') {
                throw new \RuntimeException(
                    'Klaim tidak ditemukan atau sudah diproses.'
                );
            }

            // Jika disetujui, laporan harus masih Open
            if ($decision === 'approved') {

                $db->table('reports')
                    ->where('id', $claim['report_id'])
                    ->where('status', 'open')
                    ->update([
                        'status' => 'resolved'
                    ]);

                if ($db->affectedRows() !== 1) {
                    throw new \RuntimeException(
                        'Laporan sudah Resolved atau tidak tersedia.'
                    );
                }
            }

            // Perbarui status klaim yang dipilih
            $db->table('claims')
                ->where('id', $id)
                ->where('status', 'pending')
                ->update([
                    'status' => $decision
                ]);

            if ($db->affectedRows() !== 1) {
                throw new \RuntimeException(
                    'Klaim sudah diproses oleh Admin lain.'
                );
            }

            // Satu barang hanya boleh memiliki satu klaim Approved
            if ($decision === 'approved') {

                $db->table('claims')
                    ->where('report_id', $claim['report_id'])
                    ->where('id !=', $id)
                    ->where('status', 'pending')
                    ->update([
                        'status' => 'rejected'
                    ]);
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Transaksi database gagal.'
                );
            }

            if (! $db->transCommit()) {
                throw new \RuntimeException(
                    'Gagal menyelesaikan transaksi.'
                );
            }

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message(
                'error',
                'Gagal memproses claim #' . $id . ': ' . $e->getMessage()
            );

            return redirect()
                ->to(site_url('admin/claims'))
                ->with(
                    'error',
                    'Gagal memproses klaim. Periksa apakah klaim '
                    . 'masih Pending dan laporan masih Open.'
                );
        }

        $message = $decision === 'approved'
            ? 'Klaim disetujui! Laporan ditandai Resolved.'
            : 'Klaim berhasil ditolak.';

        return redirect()
            ->to(site_url('admin/claims'))
            ->with('success', $message);
    }


}
