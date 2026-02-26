<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UserController extends Controller
{
    public function index()
    {
        $token = session('token');
        $response = Http::withToken($token)->get(env('API_URL') . '/user-profile');

        if ($response->successful()) {
            $dashboardData = $response->json()['data'];
            return view('user.dashboard', compact('dashboardData'));
        }

        return redirect()->route('login')
            ->with('error', 'Gagal memuat data dashboard. Sesi mungkin telah berakhir.');
    }

    public function showProfile()
    {
        $token = session('token');

        $responseProfile = Http::withToken($token)->get(env('API_URL') . '/user-profile');

        if (!$responseProfile->successful()) {
            return redirect()->route('user.dashboard')->with('error', 'Gagal memuat data profile.');
        }

        $ProfileData = $responseProfile->json()['data'];

        $responseKecamatan = Http::get(env('API_URL') . '/kecamatan');
        $kecamatans = $responseKecamatan->successful() ? $responseKecamatan->json()['data'] : [];

        $desas = [];
        if (!empty($ProfileData['kecamatan_id'])) {
            $responseDesa = Http::get(env('API_URL') . '/desa/' . $ProfileData['kecamatan_id']);
            $desas = $responseDesa->successful() ? $responseDesa->json()['data'] : [];
        }

        return view('user.profile', compact('ProfileData', 'kecamatans', 'desas'));
    }

    public function updateProfile(Request $request)
    {
        $token = session('token');

        if (!$token) {
            return redirect()->route('login')->withErrors(['message' => 'Sesi telah habis, silakan login kembali.']);
        }

        $response = Http::withToken($token)->acceptJson()->put(env('API_URL') . '/user/update', [
            'nik'           => $request->nik,
            'nama_lengkap'  => $request->nama_lengkap,
            'no_wa'         => $request->no_wa,
            'email'         => $request->email,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'disabilitas'   => $request->disabilitas,
            'kecamatan_id'  => $request->kecamatan_id,
            'desa_id'       => $request->desa_id,
            'detail_alamat' => $request->detail_alamat,
        ]);

        $result = $response->json();

        if ($response->successful()) {
            $userData = session('user');
            $updatedData = array_merge($userData, $result['data']);
            session(['user' => $updatedData]);

            return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
        }

        $errorMessage = $result['message'] ?? 'Gagal memperbarui profil.';

        if (isset($result['errors'])) {
            return redirect()->back()->withErrors($result['errors'])->withInput();
        }

        return redirect()->back()->withErrors(['message' => $errorMessage])->withInput();
    }

    public function showKatalog($id = null)
    {
        return view('user.katalog', ['umkm_id' => $id]);
    }

    public function katalog($umkmId)
    {
        $token = session('token');

        if (!$token) {
            return response()->json(['message' => 'Unauthorized. Silakan login kembali.'], 401);
        }

        $response = Http::withToken($token)->get(env('API_URL') . '/my-umkm/' . $umkmId . '/produks');

        return response()->json($response->json(), $response->status());
    }

    public function create()
    {
        return view('user.tambah_usaha');
    }

    public function storeUmkm(Request $request)
    {
        $token = session('token');

        if (!$token) {
            return response()->json(['message' => 'Unauthorized. Silakan login kembali.'], 401);
        }

        $client = Http::withToken($token);

        if ($request->hasFile('foto_nib')) {
            $file = $request->file('foto_nib');
            $client = $client->attach(
                'foto_nib',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            );
        }

        $response = $client->post(env('API_URL') . '/umkm', [
            'nama_usaha'      => $request->nama_usaha,
            'bidang_id'       => $request->bidang_id,
            'detail_alamat'   => $request->alamat_usaha,
            'kecamatan_id'    => $request->kecamatan_id,
            'desa_id'         => $request->desa_id,
            'deskripsi_usaha' => $request->deskripsi_usaha,
            'nib'             => $request->nib,
            'nomor_pirt'      => $request->pirt,
            'kbli'            => $request->kbli,
        ]);

        return response()->json($response->json(), $response->status());
    }

    public function updateProduk(Request $request, $id)
    {
        $token = session('token');

        if (!$token) {
            return response()->json(['message' => 'Unauthorized. Silakan login kembali.'], 401);
        }

        $client = Http::withToken($token);
        $dataToSend = $request->except(['foto_1', 'foto_2', 'foto_3']);
        $dataToSend['_method'] = 'PUT';

        for ($i = 1; $i <= 3; $i++) {
            $key = "foto_$i";
            if ($request->hasFile($key)) {
                $file = $request->file($key);
                $client = $client->attach(
                    $key,
                    file_get_contents($file->getRealPath()),
                    $file->getClientOriginalName()
                );
            }
        }

        $response = $client->post(env('API_URL') . '/produk/' . $id, $dataToSend);

        return response()->json($response->json(), $response->status());
    }

    public function getMyUmkmList()
    {
        $token = session('token');

        if (!$token) {
            return response()->json(['message' => 'Unauthorized. Silakan login kembali.'], 401);
        }

        $response = Http::withToken($token)->get(env('API_URL') . '/my-umkm');

        return response()->json($response->json(), $response->status());
    }

    public function storeProduk(Request $request)
    {
        $token = session('token');

        if (!$token) {
            return response()->json(['message' => 'Unauthorized. Silakan login kembali.'], 401);
        }

        $client = Http::withToken($token);

        for ($i = 1; $i <= 3; $i++) {
            $key = "foto_$i";
            if ($request->hasFile($key)) {
                $file = $request->file($key);
                $client = $client->attach(
                    $key,
                    file_get_contents($file->getRealPath()),
                    $file->getClientOriginalName()
                );
            }
        }

        $response = $client->post(env('API_URL') . '/produk', $request->except(['foto_1', 'foto_2', 'foto_3']));

        return response()->json($response->json(), $response->status());
    }
}
