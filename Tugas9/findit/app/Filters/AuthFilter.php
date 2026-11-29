<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Pengguna belum login
        if ($session->get('logged_in') !== true) {
            return redirect()
                ->to(site_url('login'))
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Pengguna tidak memiliki role yang diizinkan
        if (!empty($arguments) &&
            !in_array($session->get('user_role'), $arguments, true)) {
            return redirect()
                ->to(site_url('explore'))
                ->with('error', 'Kamu tidak memiliki akses ke halaman tersebut.');
        }
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak ada proses tambahan setelah request
    }
}
