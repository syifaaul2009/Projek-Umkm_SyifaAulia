<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function index() {
    // Mengambil data produk untuk ditampilkan di halaman utama pelanggan
    return view('customer.index'); 
}

public function profile() {
    // Menampilkan halaman profil dan riwayat sesuai poin 4
    return view('customer.profile');
}
public function edit()
{
    return view('customer.edit');
}
}
