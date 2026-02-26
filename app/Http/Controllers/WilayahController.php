<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WilayahController extends Controller
{
    public function getKecamatan()
    {
        $response = Http::get(env('API_URL') . '/kecamatan');
        return response()->json($response->json());
    }

    public function getDesa($id)
    {
        $response = Http::get(env('API_URL') . '/desa/' . $id);
        return response()->json($response->json());
    }

    public function getBidang()
    {
        $response = Http::get(env('API_URL') . '/bidang');
        return response()->json($response->json());
    }
}
