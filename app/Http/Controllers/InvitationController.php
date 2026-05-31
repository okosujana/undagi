<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvitationController extends Controller
{
    /**
     * Menampilkan Halaman Undangan
     */
    public function index(Request $request)
    {
        // 1. Ambil nama tamu dari URL param '?to=' atau '?untuk='
        // Jika tidak ada di URL, otomatis diisi "Tamu Undangan"
        $namaTamu = $request->query('to', $request->query('untuk', 'Tamu Undangan'));

        // 2. Ambil semua data ucapan dari database untuk ditampilkan di buku tamu bawah
        // Diurutkan dari yang paling baru dikirim (latest)
        $daftarUcapan = DB::table('rsvps')->latest()->get();

        // 3. Lempar data nama tamu dan daftar ucapan ke file tampilan (Blade view)
        return view('undangan', compact('namaTamu', 'daftarUcapan'));
    }

    /**
     * Menyimpan Data RSVP / Ucapan dari Tamu
     */
    public function store(Request $request)
    {
        // 1. Validasi input form agar tidak kosong dan aman (jumlah_orang dihapus)
        // Penulisan 'in' diperbaiki menggunakan koma
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'kehadiran' => 'required|in:hadir,tidak_hadir,ragu_ragu',
            'ucapan' => 'nullable|string|max:500',
        ]);

        // 2. Bersihkan teks ucapan dari tag HTML berbahaya (Anti-XSS / Hack)
        $ucapanBersih = strip_tags($validated['ucapan']);

        // 3. Suntikkan data ke tabel rsvps di database mysql undagi-1
        DB::table('rsvps')->insert([
            'nama' => strip_tags($validated['nama']),
            'kehadiran' => $validated['kehadiran'],
            'ucapan' => $ucapanBersih,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Setelah sukses, kembalikan tamu ke halaman utama dengan efek scroll langsung ke section ucapan
        return redirect()->to(url()->previous() . '#buku-tamu')->with('success', 'Matur suksma, doa restu Anda telah tersimpan!');
    }
}