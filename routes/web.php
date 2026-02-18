<?php

use RouterOS\Client;
use RouterOS\Query;
use Illuminate\Support\Facades\Route;
use app\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mikrotik', function () {
    try {
        // Konfigurasi koneksi ke Mikrotik
        $client = new Client([
            'host' => '192.168.31.125',
            'user' => 'admin',
            'pass' => '12',
            'port' => 8728,
        ]);

        $client->connect();

        // Contoh: Menambahkan IP address baru
        $addQuery = (new Query('/ip/address/add'))
            ->equal('address', '192.168.20.1/24')
            ->equal('interface', 'ether2');

        $client->query($addQuery)->read();

        // Menampilkan semua IP address yang ada di Mikrotik
        $printQuery = new Query('/ip/address/print');
        $result = $client->query($printQuery)->read();

        dd($result);
        return response()->json($result);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Tidak dapat terhubung ke Mikrotik: ' . $e->getMessage()
        ], 500);
    }
});

Route::get('/formlogin', [LoginController::class, 'form'])->name('login');
Route::post('/hasillogin', [LoginController::class, 'hasilget'])->name('hasil');
