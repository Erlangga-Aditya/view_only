<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        $token = session('token');
        $response = Http::withToken($token)->get(env('API_URL') . '/admin/dashboard-stats');

        if ($response->successful()) {
            $dashboardData = $response->json()['data'];
            return view('admin.dashboard', compact('dashboardData'));
        }

        return redirect()->route('login')
            ->with('error', 'Gagal memuat data dashboard. Sesi mungkin telah berakhir.');
    }

    public function showVerifikasiUsaha()
    {
        $token = session('token');
        $response = Http::withToken($token)->get(env('API_URL') . '/admin/umkm');

        if ($response->successful()) {
            $VerifikasiUsaha = $response->json()['data'];
            $stats = $response->json()['meta']['status_summary'];

            foreach ($VerifikasiUsaha as &$item) {
                $item['formatted_date'] = Carbon::parse($item['created_at'])->translatedFormat('d F Y');
            }

            return view('admin.verifikasi_usaha', compact('VerifikasiUsaha', 'stats'));
        }

        return redirect()->route('admin.dashboard')
            ->with('error', 'Gagal memuat data Verifikasi Usaha.');
    }

    public function processVerify(Request $request, $id)
    {
        $token = session('token');
        $response = Http::withToken($token)->post(env('API_URL') . "/admin/umkm/verify/{$id}", [
            'action'  => $request->action,
            'catatan' => $request->catatan ?? 'Diproses oleh Admin'
        ]);

        if ($response->successful()) {
            return back()->with('success', 'Status berhasil diperbarui!');
        }

        return back()->with('error', $response->json()['message'] ?? 'Gagal memperbarui status.');
    }

    public function showVerifikasiAkun()
    {
        $token = session('token');
        $response = Http::withToken($token)->get(env('API_URL') . '/admin/users');

        if ($response->successful()) {
            $VerifikasiAkun = $response->json()['data'];
            $stats = $response->json()['meta'];

            foreach ($VerifikasiAkun as &$item) {
                $item['formatted_date'] = Carbon::parse($item['created_at'])->translatedFormat('d F Y');
            }

            return view('admin.verifikasi_akun', compact('VerifikasiAkun', 'stats'));
        }

        return redirect()->route('admin.dashboard')
            ->with('error', 'Gagal memuat data Verifikasi Usaha.');
    }

    public function processVerification(Request $request, $id)
    {
        $token = session('token');
        $response = Http::withToken($token)->post(env('API_URL') . "/admin/users/verify/{$id}", [
            'action'  => $request->action,
            'catatan' => $request->catatan
        ]);

        $result = $response->json();

        if ($response->successful()) {
            return back()->with('success', $result['message'] ?? 'Status berhasil diperbarui.');
        }

        return back()->withErrors(['message' => $result['message'] ?? 'Gagal memperbarui status.'])->withInput();
    }

    public function showUmkm()
    {
        return view('admin.umkm');
    }

    public function showKatalog()
    {
        $token = session('token');

        if (!$token) {
            return redirect()->route('login')->with('error', 'Sesi Anda telah habis. Silakan login kembali.');
        }

        $response = Http::withToken($token)->get(env('API_URL') . '/admin/produk');

        $semuaProduk = [];
        $pengajuanBaru = [];
        $perluRevisi = [];
        $apiError = null;

        if ($response->successful()) {
            $data = $response->json()['data'] ?? [];
            $collection = collect($data);

            $semuaProduk = $collection->where('status', 1)->all();
            $pengajuanBaru = $collection->where('status', 0)->all();
            $perluRevisi = $collection->where('status', 3)->all();
        } else {
            $apiError = "Gagal memuat data dari API. Kode Status: " . $response->status();
        }

        return view('admin.katalog', compact('semuaProduk', 'pengajuanBaru', 'perluRevisi', 'apiError'));
    }

    public function verifyProduk(Request $request, $id)
    {
        $token = session('token');
        $response = Http::withToken($token)->post(env('API_URL') . "/admin/produk/verify/{$id}", [
            'status' => (int) $request->status,
            'catatan_admin' => $request->catatan_admin
        ]);

        if ($response->successful()) {
            $pesan = $request->status == 1 ? 'Produk berhasil diverifikasi!' : 'Produk dikembalikan untuk direvisi!';
            return redirect()->back()->with('success', $pesan);
        }

        return redirect()->back()->with('error', 'Gagal memproses produk: ' . $response->json('message', 'Terjadi kesalahan.'));
    }

    public function deleteProduk($id)
    {
        $token = session('token');
        $response = Http::withToken($token)->delete(env('API_URL') . "/admin/produk/{$id}");

        if ($response->successful()) {
            return redirect()->back()->with('success', 'Produk berhasil dihapus!');
        }

        return redirect()->back()->with('error', 'Gagal menghapus produk: ' . $response->json('message', 'Terjadi kesalahan.'));
    }
}
