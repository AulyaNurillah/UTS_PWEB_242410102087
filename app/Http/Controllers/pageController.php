<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public $destinasi =
    [
        ['key' => 'pesawat', 'label' => 'Pesawat', 'desc' => 'Pesan tiket pesawat ke berbagai kota'],
        ['key' => 'hotel', 'label' => 'Hotel', 'desc' => 'Booking hotel nyaman dan aman'],
        ['key' => 'wisata', 'label' => 'Wisata', 'desc' => 'Paket wisata menarik'],
        ['key' => 'kereta', 'label' => 'Kereta', 'desc' => 'Tiket kereta antarkota']
    ];

    public function loginProcess(Request $req)
    {
        $username = $req->input('username');
        $password = $req->input('password');

        $validuser = 'aulya';
        $validpass = 'aul123';

        if ($username === $validuser && $password === $validpass)
        {
            return redirect()->route('dashboard', ['username' => $username]);
        }
        else
        {
            return redirect()->route('login')->with('error', 'Username atau password salah!');
        }
    }

    public function dashboard(Request $req)
    {
        $username = $req->query('username');
        return view('dashboard', compact('username'));
    }

    public function pengelolaan(Request $req)
    {
        $username = $req->query('username');

        $data = [
            'tiket_pesawat' =>
            [
                ['tujuan' => 'Jakarta - Bali', 'maskapai' => 'Garuda Indonesia', 'harga' => '1.200.000'],
                ['tujuan' => 'Surabaya - Singapore', 'maskapai' => 'Air Asia', 'harga' => '900.000'],
                ['tujuan' => 'Medan - Kuala Lumpur', 'maskapai' => 'Lion Air', 'harga' => '850.000'],
            ],

            'hotel' =>
            [
                ['nama' => 'The Mulia Resort', 'lokasi' => 'Bali', 'harga' => '2.000.000/malam'],
                ['nama' => 'Hotel Aston', 'lokasi' => 'Yogyakarta', 'harga' => '1.500.000/malam'],
                ['nama' => 'Luminor Hotel', 'lokasi' => 'Jakarta', 'harga' => '1.200.000/malam'],
            ],

            'tiket_kereta' =>
            [
                ['tujuan' => 'Jakarta - Surabaya', 'kereta' => 'Argo Parahyangan', 'harga' => '550.000'],
                ['tujuan' => 'Jakarta - Yogyakarta', 'kereta' => 'Argo Lawu', 'harga' => '450.000'],
                ['tujuan' => 'Bandung - Surabaya', 'kereta' => 'Argo Wilis', 'harga' => '350.000'],
            ],

            'aktivitas' =>
            [
                ['nama' => 'Bali Watersport Package', 'harga' => '350.000'],
                ['nama' => 'Mount Bromo Sunrise Tour', 'harga' => '500.000'],
                ['nama' => 'Universal Studio Singapore', 'harga' => '1.200.000'],
            ],
        ];

        return view('pengelolaan', compact('data', 'username'));
    }

    public function profile(Request $req)
    {
        $username = $req->query('username');
        return view('profile', compact('username'));
    }

    public function logout()
    {
        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }
}
