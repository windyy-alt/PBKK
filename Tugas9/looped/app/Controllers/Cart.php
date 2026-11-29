<?php

namespace App\Controllers;

class Cart extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $cart = session()->get('cart') ?? [];

        $items = [];
        $total = 0;
        $available = true;

        foreach ($cart as $id => $qty) {
            $product = $db->table('products')
                ->where('id', $id)
                ->get()->getRowArray();

            if (!$product) {
                unset($cart[$id]);
                continue;
            }

            $product['quantity'] = (int) $qty;
            $product['subtotal'] = (int) $product['price'] * $qty;

            if ((int) $product['stock'] < $qty) {
                $available = false;
            }

            $total += $product['subtotal'];
            $items[] = $product;
        }

        session()->set('cart', $cart);

        return view('shop/cart', [
            'title' => 'Shopping Cart',
            'items' => $items,
            'total' => $total,
            'available' => $available
        ]);
    }

    public function add($id)
    {
        if (session()->get('role') === 'admin') {
            return redirect()->back()
                ->with('error', 'Please use a customer account.');
        }

        $product = db_connect()->table('products')
            ->where('id', $id)
            ->get()->getRowArray();

        $cart = session()->get('cart') ?? [];
        $qty = ($cart[$id] ?? 0) + 1;

        if (!$product || $qty > (int) $product['stock']) {
            return redirect()->back()
                ->with('error', 'Item is out of stock or already in your cart.');
        }

        $cart[$id] = $qty;

        session()->set('cart', $cart);

        return redirect()->to('cart')
            ->with('success', 'Good find! Item added to your cart.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart') ?? [];

        unset($cart[$id]);

        session()->set('cart', $cart);

        return redirect()->to('cart')
            ->with('success', 'Item removed.');
    }

    public function checkout()
    {
        $cart = session()->get('cart') ?? [];

        if (empty($cart)) {
            return redirect()->to('cart')
                ->with('error', 'Your cart is empty.');
        }

        if (!$this->validate([
            'recipient' => 'required|max_length[100]',
            'phone' => 'required|max_length[30]',
            'address' => 'required|max_length[500]'
        ])) {
            return redirect()->to('cart')
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $db = db_connect();
        $total = 0;
        $items = [];

        try {
            $db->transBegin();

            ksort($cart);

            foreach ($cart as $id => $qty) {
                $qty = (int) $qty;

                $product = $db->table('products')
                    ->where('id', $id)
                    ->get()->getRowArray();

                if (
                    !$product || $qty < 1 ||
                    (int) $product['stock'] < $qty
                ) {
                    throw new \RuntimeException(
                        'An item is no longer available.'
                    );
                }

                $price = (int) $product['price'];

                $updated = $db->table('products')
                    ->where('id', $id)
                    ->where('stock >=', $qty)
                    ->where('price', $price)
                    ->set('stock', 'stock - ' . $qty, false)
                    ->update();

                if (!$updated || $db->affectedRows() !== 1) {
                    throw new \RuntimeException(
                        'Stock or price changed. Please review your cart.'
                    );
                }

                $total += $price * $qty;

                $items[] = [
                    'product_id' => $id,
                    'product_name' => $product['name'],
                    'quantity' => $qty,
                    'price' => $price
                ];
            }

            if ($total > 2147483647) {
                throw new \RuntimeException('Order total is too large.');
            }

            $saved = $db->table('orders')->insert([
                'user_id' => session()->get('user_id'),
                'recipient' => trim($this->request->getPost('recipient')),
                'phone' => trim($this->request->getPost('phone')),
                'address' => trim($this->request->getPost('address')),
                'total' => $total,
                'status' => 'Pending'
            ]);

            if (!$saved) {
                throw new \RuntimeException('Order failed.');
            }

            $orderId = $db->insertID();

            foreach ($items as $item) {
                $item['order_id'] = $orderId;

                if (!$db->table('order_items')->insert($item)) {
                    throw new \RuntimeException('Order failed.');
                }
            }

            if (!$db->transStatus()) {
                throw new \RuntimeException('Transaction failed.');
            }

            if (!$db->transCommit()) {
                throw new \RuntimeException('Transaction failed.');
            }

            session()->remove('cart');

            return redirect()->to('orders')
                ->with('success', 'Order placed! Thank you for shopping at LOOPED.');
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to('cart')
                ->with('error', 'Checkout failed. Please check product availability and try again.');
        }
    }
}
