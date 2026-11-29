<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('login')
                ->with('error', 'Please sign in first.');
        }

        if (
            !empty($arguments) &&
            !in_array(session()->get('role'), $arguments, true)
        ) {

            return redirect()->to('/')
                ->with('error', 'Access denied.');
        }
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {}
}
