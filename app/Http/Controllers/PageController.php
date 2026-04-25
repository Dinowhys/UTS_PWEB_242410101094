<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function prosesLogin(Request $request)
    {
       $username = $request->input('username');
       $password = $request->input('password');
           $akunValid = [
        'admin'    => '123456',
        'dino'     => 'dino123',
        'nox'      => 'nox123',  ];
            if (isset($akunValid[$username]) && $akunValid[$username] === $password) {
        session(['username' => $username]);
        return redirect()->route('dashboard');
    

    }

    return back()->with('error', 'Username atau password salah!');
}

    public function dashboard(Request $request)
    {
        $username = session('username', 'Admin');

        $stats = [
            ['label' => 'Total Produk', 'value' => '24', 'icon' => '☕'],
            ['label' => 'Asal Daerah', 'value' => '8', 'icon' => '🗺️'],
            ['label' => 'Stok Menipis', 'value' => '3', 'icon' => '⚠️'],
            ['label' => 'Terjual Bulan Ini', 'value' => '152 kg', 'icon' => '📦'],
        ];

        $produkTerbaru = [
            ['nama' => 'Arabika Gayo Aceh', 'asal' => 'Aceh', 'harga' => 95000, 'stok' => 20],
            ['nama' => 'Robusta Lampung', 'asal' => 'Lampung', 'harga' => 55000, 'stok' => 35],
            ['nama' => 'Arabika Kintamani Bali', 'asal' => 'Bali', 'harga' => 110000, 'stok' => 15],
            ['nama' => 'Liberika Meranti Riau', 'asal' => 'Riau', 'harga' => 130000, 'stok' => 5],
        ];

        return view('dashboard', compact('username', 'stats', 'produkTerbaru'));
    }

    public function pengelolaan(Request $request)
    {
        $username = session('username', 'Admin');

        $produk = [
            [
                'id'       => 1,
                'nama'     => 'Arabika Gayo Aceh',
                'jenis'    => 'Arabika',
                'asal'     => 'Aceh',
                'proses'   => 'Natural',
                'harga'    => 95000,
                'stok'     => 20,
                'status'   => 'Tersedia',
            ],
            [
                'id'       => 2,
                'nama'     => 'Robusta Lampung',
                'jenis'    => 'Robusta',
                'asal'     => 'Lampung',
                'proses'   => 'Washed',
                'harga'    => 55000,
                'stok'     => 35,
                'status'   => 'Tersedia',
            ],
            [
                'id'       => 3,
                'nama'     => 'Arabika Kintamani Bali',
                'jenis'    => 'Arabika',
                'asal'     => 'Bali',
                'proses'   => 'Honey',
                'harga'    => 110000,
                'stok'     => 15,
                'status'   => 'Tersedia',
            ],
            [
                'id'       => 4,
                'nama'     => 'Liberika Meranti Riau',
                'jenis'    => 'Liberika',
                'asal'     => 'Riau',
                'proses'   => 'Natural',
                'harga'    => 130000,
                'stok'     => 5,
                'status'   => 'Stok Menipis',
            ],
            [
                'id'       => 5,
                'nama'     => 'Arabika Toraja Sulawesi',
                'jenis'    => 'Arabika',
                'asal'     => 'Sulawesi',
                'proses'   => 'Wet Hulled',
                'harga'    => 105000,
                'stok'     => 18,
                'status'   => 'Tersedia',
            ],
            [
                'id'       => 6,
                'nama'     => 'Robusta Flores Bajawa',
                'jenis'    => 'Robusta',
                'asal'     => 'NTT',
                'proses'   => 'Washed',
                'harga'    => 70000,
                'stok'     => 3,
                'status'   => 'Stok Menipis',
            ],
            [
                'id'       => 7,
                'nama'     => 'Arabika Mandailing Sumut',
                'jenis'    => 'Arabika',
                'asal'     => 'Sumatera Utara',
                'proses'   => 'Wet Hulled',
                'harga'    => 90000,
                'stok'     => 25,
                'status'   => 'Tersedia',
            ],
            [
                'id'       => 8,
                'nama'     => 'Excelsa Temanggung',
                'jenis'    => 'Excelsa',
                'asal'     => 'Jawa Tengah',
                'proses'   => 'Natural',
                'harga'    => 85000,
                'stok'     => 2,
                'status'   => 'Stok Menipis',
            ],
        ];

        return view('pengelolaan', compact('username', 'produk'));
    }

    public function profile(Request $request)
    {
        $username = session('username', 'Admin');

        $info = [
            'nama_lengkap' => 'Admin Kopi Nusantara',
            'username'     => $username,
            'email'        => $username . '@kopinusantara.id',
            'role'         => 'Administrator Toko',
            'bergabung'    => 'april 2026',
        ];

        return view('profile', compact('username', 'info'));
    }
}
