<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('home');
    }

    public function login(Request $request)
    {
        $response = Http::post(env('API_URL') . '/login', [
            'nik'                  => $request->nik,
            'password'             => $request->password,
            'g-recaptcha-response' => $request->input('g-recaptcha-response'),
        ]);

        $result = $response->json();

        if ($response->successful()) {
            $userData = $result['data']['user'];
            $token = $result['data']['access_token'];

            session([
                'token' => $token,
                'user'  => $userData,
                'role'  => $userData['role']
            ]);

            if ($userData['role'] == 1) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('user.dashboard');
        }

        $errorMessage = $result['message'] ?? 'Login gagal, silakan cek kembali.';

        if (isset($result['errors'])) {
            $errorMessage = collect($result['errors'])->flatten()->first();
        }

        return back()->withErrors(['message' => $errorMessage])->withInput();
    }

    public function logout(Request $request)
    {
        $token = session('token');

        try {
            Http::withToken($token)->post(env('API_URL') . '/logout');
        } catch (\Exception $e) {
        }

        $request->session()->flush();

        return redirect()->route('login')->with('success', 'Berhasil keluar sistem.');
    }

    public function register(Request $request)
    {
        $isUsaha = $request->has('is_usaha');

        $payload = [
            'nik'                   => $request->nik,
            'nama_lengkap'          => $request->nama_lengkap,
            'email'                 => $request->email,
            'no_wa'                 => $request->no_wa,
            'password'              => $request->password,
            'password_confirmation' => $request->password_confirmation,
            'kecamatan_id'          => $request->kecamatan_id,
            'desa_id'               => $request->desa_id,
            'detail_alamat'         => $request->detail_alamat,
            'is_usaha'              => $isUsaha,
        ];

        if ($isUsaha) {
            $payload['nama_usaha']      = $request->nama_usaha;
            $payload['bidang_id']       = $request->bidang_id;
            $payload['deskripsi_usaha'] = $request->deskripsi_usaha;
        }

        $response = Http::post(env('API_URL') . '/register', $payload);

        if ($response->successful()) {
            return redirect('/')->with('success', 'Registrasi Berhasil!');
        }

        return back()->withErrors($response->json()['errors'] ?? [])->withInput();
    }
}
