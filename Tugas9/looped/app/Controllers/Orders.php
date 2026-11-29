<?php

namespace App\Controllers;

class Orders extends BaseController
{
    private const TRANSITIONS = [
        'Pending' => ['Processing', 'Cancelled'],
        'Processing' => ['Shipped', 'Cancelled'],
        'Shipped' => ['Completed'],
        'Completed' => [],
        'Cancelled' => []
    ];

    private function getOrders($admin = false)
    {
        $db = db_connect();

        $builder = $db->table('orders o')
            ->select('o.*, u.name AS customer_name')
            ->join('users u', 'u.id = o.user_id');

        if (!$admin) {
            $builder->where('o.user_id', session()->get('user_id'));
        }

        $orders = $builder->orderBy('o.id', 'DESC')
            ->get()->getResultArray();

        foreach ($orders as &$order) {
            $order['items'] = $db->table('order_items')
                ->where('order_id', $order['id'])
                ->get()->getResultArray();
        }

        unset($order);

        return $orders;
    }

    public function index()
    {
        return view('shop/orders', [
            'title' => 'My Orders',
            'orders' => $this->getOrders()
        ]);
    }

    public function manage()
    {
        return view('admin/orders', [
            'title' => 'Orders',
            'orders' => $this->getOrders(true),
            'transitions' => self::TRANSITIONS
        ]);
    }

    public function update($id)
    {
        $db = db_connect();
        $status = $this->request->getPost('status');

        $order = $db->table('orders')
            ->where('id', $id)
            ->get()->getRowArray();

        if (!$order || !in_array(
            $status,
            self::TRANSITIONS[$order['status']] ?? [],
            true
        )) {
            return redirect()->back()
                ->with('error', 'Invalid status change.');
        }

        try {
            $db->transBegin();

            $saved = $db->table('orders')
                ->where('id', $id)
                ->where('status', $order['status'])
                ->update(['status' => $status]);

            if (!$saved || (int) $db->affectedRows() !== 1) {
                throw new \RuntimeException();
            }

            if ($status === 'Cancelled') {
                $items = $db->table('order_items')
                    ->where('order_id', $id)
                    ->get()->getResultArray();

                foreach ($items as $item) {
                    $qty = (int) $item['quantity'];

                    $updated = $db->table('products')
                        ->where('id', $item['product_id'])
                        ->set('stock', 'stock + ' . $qty, false)
                        ->update();

                    if (!$updated || (int) $db->affectedRows() !== 1) {
                        throw new \RuntimeException();
                    }
                }
            }

            if (!$db->transStatus() || !$db->transCommit()) {
                throw new \RuntimeException();
            }

            return redirect()->to('admin/orders')
                ->with('success', 'Order status updated.');
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()
                ->with('error', 'Could not update order.');
        }
    }
}
