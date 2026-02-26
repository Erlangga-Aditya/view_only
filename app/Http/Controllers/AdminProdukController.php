<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminProdukController extends Controller
{
    // public function index()
    // {
    //     return view('admin.produk.index');
    // }

    // public function getData($status = null)
    // {
    //     $baseUrl = 'http://127.0.0.1:8000/api/admin/produk';

    //     if ($status !== null) {
    //         $response = Http::get($baseUrl, [
    //             'status' => $status
    //         ]);
    //     } else {
    //         $response = Http::get($baseUrl);
    //     }

    //     if (!$response->successful()) {
    //         return response()->json([
    //             'message' => 'Gagal mengambil data'
    //         ], 500);
    //     }

    //     return response()->json($response->json());
    // }
}
