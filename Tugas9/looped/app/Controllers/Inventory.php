<?php

namespace App\Controllers;

class Inventory extends BaseController
{
    public function products()
    {
        $db = db_connect();

        return view('admin/inventory', [
            'title' => 'Products',
            'type' => 'products',
            'rows' => $db->table('products p')
                ->select('p.*, c.name AS category_name')
                ->join('categories c', 'c.id = p.category_id')
                ->orderBy('p.id', 'DESC')
                ->get()->getResultArray(),
            'categories' => $db->table('categories')
                ->get()->getResultArray(),
            'edit' => $db->table('products')
                ->where('id', (int) $this->request->getGet('edit'))
                ->get()->getRowArray()
        ]);
    }

    public function categories()
    {
        $db = db_connect();

        return view('admin/inventory', [
            'title' => 'Categories',
            'type' => 'categories',
            'rows' => $db->table('categories')
                ->orderBy('name', 'ASC')
                ->get()->getResultArray(),
            'categories' => [],
            'edit' => $db->table('categories')
                ->where('id', (int) $this->request->getGet('edit'))
                ->get()->getRowArray()
        ]);
    }

    public function saveProduct()
    {
        $db = db_connect();
        $id = (int) $this->request->getPost('id');

        if (!$this->validate([
            'name' => 'required|max_length[150]',
            'category_id' => 'required|is_natural_no_zero',
            'price' => 'required|is_natural|less_than_equal_to[2147483647]',
            'size' => 'required|max_length[30]',
            'condition' => 'required|in_list[Like New,Excellent,Good,Fair]',
            'stock' => 'required|is_natural|less_than_equal_to[2147483647]'
        ])) {
            return redirect()->back()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $categoryId = (int) $this->request->getPost('category_id');

        if (!$db->table('categories')->where('id', $categoryId)->get()->getRowArray()) {
            return redirect()->back()
                ->with('error', 'Invalid category.');
        }

        $old = $id ? $db->table('products')
            ->where('id', $id)->get()->getRowArray() : null;

        if ($id && !$old) {
            return redirect()->to('admin/products')
                ->with('error', 'Product not found.');
        }

        $data = [
            'name' => trim($this->request->getPost('name')),
            'category_id' => $categoryId,
            'description' => $this->request->getPost('description'),
            'price' => (int) $this->request->getPost('price'),
            'size' => trim($this->request->getPost('size')),
            'condition' => $this->request->getPost('condition'),
            'stock' => (int) $this->request->getPost('stock')
        ];

        $file = $this->request->getFile('photo');
        $newPhoto = null;

        try {
            if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                if (!$this->validate([
                    'photo' => 'uploaded[photo]|is_image[photo]|mime_in[photo,image/jpeg,image/png,image/webp]|max_size[photo,2048]'
                ])) {
                    return redirect()->back()
                        ->with('error', 'Use JPG, PNG or WEBP, maximum 2 MB.');
                }

                $extensions = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                $newPhoto = bin2hex(random_bytes(16)) . '.'
                    . $extensions[$file->getMimeType()];

                $file->move(FCPATH . 'uploads/products', $newPhoto);

                $data['photo'] = $newPhoto;
            }

            $builder = $db->table('products');

            $saved = $id
                ? $builder->where('id', $id)->update($data)
                : $builder->insert($data);

            if (!$saved) {
                throw new \RuntimeException('Save failed.');
            }
        } catch (\Throwable $e) {
            $this->removePhoto($newPhoto);

            return redirect()->back()
                ->with('error', 'Product could not be saved.');
        }

        if ($newPhoto && !empty($old['photo'])) {
            $this->removePhoto($old['photo']);
        }

        return redirect()->to('admin/products')
            ->with('success', 'Product successfully saved.');
    }

    public function deleteProduct($id)
    {
        $db = db_connect();

        $product = $db->table('products')
            ->where('id', $id)->get()->getRowArray();

        if (!$product) {
            return redirect()->back()
                ->with('error', 'Product not found.');
        }

        try {
            if (!$db->table('products')->where('id', $id)->delete()) {
                throw new \RuntimeException();
            }
        } catch (\Throwable $e) {
            return redirect()->back()
                ->with('error', 'This product is linked to an order. Set its stock to 0 instead.');
        }

        $this->removePhoto($product['photo']);

        return redirect()->to('admin/products')
            ->with('success', 'Product deleted.');
    }

    public function saveCategory()
    {
        $db = db_connect();
        $id = (int) $this->request->getPost('id');

        if (!$this->validate([
            'name' => 'required|max_length[100]'
        ])) {
            return redirect()->back()
                ->with('error', 'Category name is required.');
        }

        $data = [
            'name' => trim($this->request->getPost('name'))
        ];

        try {
            $builder = $db->table('categories');

            $saved = $id
                ? $builder->where('id', $id)->update($data)
                : $builder->insert($data);

            if (!$saved) {
                throw new \RuntimeException();
            }
        } catch (\Throwable $e) {
            return redirect()->back()
                ->with('error', 'Category could not be saved. Check for duplicates.');
        }

        return redirect()->to('admin/categories')
            ->with('success', 'Category saved.');
    }

    public function deleteCategory($id)
    {
        try {
            if (!db_connect()->table('categories')
                ->where('id', $id)->delete()) {
                throw new \RuntimeException();
            }
        } catch (\Throwable $e) {
            return redirect()->back()
                ->with('error', 'This category still contains products.');
        }

        return redirect()->to('admin/categories')
            ->with('success', 'Category deleted.');
    }

    private function removePhoto($photo)
    {
        if (!empty($photo)) {
            $path = FCPATH . 'uploads/products/' . basename($photo);

            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}
