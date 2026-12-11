<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class HomeController extends BaseController
{
    private function products(): array
    {
        return [
            ['slug'=>'wireless-headphone','name'=>'Wireless Headphone','category'=>'Elektronik','price'=>299000,'stock'=>20,'icon'=>'headphone','color'=>'#dbe9d5','description'=>'Headphone Bluetooth untuk menikmati musik dan fokus belajar.','sold'=>45],
            ['slug'=>'sneakers-casual','name'=>'Sneakers Casual','category'=>'Fashion','price'=>350000,'stock'=>15,'icon'=>'shoe','color'=>'#f1ddc9','description'=>'Sepatu kasual untuk menemani aktivitas sehari-hari.','sold'=>30],
            ['slug'=>'smart-watch','name'=>'Smart Watch','category'=>'Aksesoris','price'=>450000,'stock'=>10,'icon'=>'watch','color'=>'#e1e4ea','description'=>'Jam tangan digital dengan desain minimalis.','sold'=>38],
            ['slug'=>'daily-tote','name'=>'Daily Tote Bag','category'=>'Fashion','price'=>89000,'stock'=>24,'icon'=>'bag','color'=>'#f4e6b9','description'=>'Tas ringan untuk membawa kebutuhan harian.','sold'=>26],
            ['slug'=>'desk-notebook','name'=>'Desk Notebook','category'=>'Alat Tulis','price'=>39000,'stock'=>32,'icon'=>'book','color'=>'#e9d9d2','description'=>'Buku catatan praktis untuk kuliah dan pekerjaan.','sold'=>14],
            ['slug'=>'wireless-mouse','name'=>'Wireless Mouse','category'=>'Elektronik','price'=>129000,'stock'=>18,'icon'=>'mouse','color'=>'#dce6ee','description'=>'Mouse nirkabel ringkas untuk meja kerja.','sold'=>32],
            ['slug'=>'daily-tumbler','name'=>'Daily Tumbler','category'=>'Aksesoris','price'=>99000,'stock'=>20,'icon'=>'bottle','color'=>'#d8e5d7','description'=>'Botol minum yang mudah dibawa ke mana saja.','sold'=>18],
            ['slug'=>'pencil-case','name'=>'Canvas Pencil Case','category'=>'Alat Tulis','price'=>49000,'stock'=>25,'icon'=>'case','color'=>'#f1dccc','description'=>'Tempat pensil kanvas untuk merapikan alat tulis.','sold'=>10],
        ];
    }

    private function categories(): array
    {
        return ['Elektronik'=>'headphone', 'Fashion'=>'bag', 'Aksesoris'=>'watch', 'Alat Tulis'=>'book'];
    }

    public function index(): string
    {
        $products = $this->products();
        $latest = array_slice(array_reverse($products), 0, 4);
        usort($products, static fn($a, $b) => $b['sold'] <=> $a['sold']);
        return view('frontend/home', ['title'=>'Beranda', 'categories'=>$this->categories(), 'best'=>array_slice($products, 0, 4), 'latest'=>$latest]);
    }

    public function catalog(): string
    {
        $q = $this->request->getGet('q');
        $category = $this->request->getGet('category');
        $sort = $this->request->getGet('sort');
        $q = is_string($q) ? trim($q) : '';
        $category = is_string($category) ? $category : '';
        $sort = is_string($sort) ? $sort : '';
        $products = array_values(array_filter($this->products(), static fn($p) =>
            ($category === '' || $p['category'] === $category) &&
            ($q === '' || stripos($p['name'].' '.$p['category'], $q) !== false)
        ));
        if ($sort === 'asc' || $sort === 'desc') {
            usort($products, static fn($a, $b) => $sort === 'asc' ? $a['price'] <=> $b['price'] : $b['price'] <=> $a['price']);
        }
        return view('frontend/catalog', ['title'=>'Katalog', 'products'=>$products, 'categories'=>$this->categories(), 'q'=>$q, 'category'=>$category, 'sort'=>$sort]);
    }

    public function detail(string $slug): string
    {
        foreach ($this->products() as $product) {
            if ($product['slug'] === $slug) {
                return view('frontend/detail', ['title'=>$product['name'], 'product'=>$product]);
            }
        }
        throw PageNotFoundException::forPageNotFound();
    }

    public function about(): string
    {
        return view('frontend/info', ['title'=>'Tentang Kami', 'heading'=>'Belanja jadi lebih mudah.', 'description'=>'ShopEase adalah prototipe toko online untuk kebutuhan sehari-hari, mulai dari elektronik, fashion, aksesoris hingga alat tulis. Aplikasi ini dikembangkan sebagai latihan routing, controller, dan view menggunakan CodeIgniter 4.']);
    }

    public function contact(): string
    {
        return view('frontend/info', ['title'=>'Kontak', 'heading'=>'Ada yang bisa kami bantu?', 'description'=>'Halaman kontak ShopEase masih berupa demonstrasi. Layanan pelanggan dan transaksi belum tersedia pada tahap pengembangan landing page.']);
    }
}
