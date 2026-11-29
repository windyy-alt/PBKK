<?php

namespace App\Controllers;

class Admin extends BaseController
{
    public function index()
    {
        $db = db_connect();

        return view('admin/dashboard', [
            'title' => 'Dashboard',
            'totalProducts' => $db->table('products')->countAllResults(),
            'totalOrders' => $db->table('orders')->countAllResults(),
            'totalCustomers' => $db->table('users')
                ->where('role', 'customer')->countAllResults(),
            'pendingOrders' => $db->table('orders')
                ->where('status', 'Pending')->countAllResults()
        ]);
    }
}
