<?php

namespace App\Controllers;

class Shop extends BaseController
{
    public function index()
    {
        $db = db_connect();

        $search = trim((string) $this->request->getGet('search'));
        $category = (int) $this->request->getGet('category');

        $builder = $db->table('products p')
            ->select('p.*, c.name AS category_name')
            ->join('categories c', 'c.id = p.category_id');

        if ($search !== '') {
            $builder->groupStart()
                ->like('p.name', $search)
                ->orLike('p.description', $search)
                ->groupEnd();
        }

        if ($category > 0) {
            $builder->where('p.category_id', $category);
        }

        return view('shop/index', [
            'title' => 'Shop Preloved Fashion',
            'products' => $builder->orderBy('p.id', 'DESC')
                ->get()->getResultArray(),
            'categories' => $db->table('categories')
                ->get()->getResultArray(),
            'search' => $search,
            'category' => $category
        ]);
    }

    public function detail($id)
    {
        $product = db_connect()->table('products p')
            ->select('p.*, c.name AS category_name')
            ->join('categories c', 'c.id = p.category_id')
            ->where('p.id', $id)
            ->get()->getRowArray();

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('shop/detail', [
            'title' => $product['name'],
            'product' => $product
        ]);
    }
}
