<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvitationController;

// Jalur utama untuk menampilkan undangan dengan nama tamu kustom (?to=Nama+Tamu)
Route::get('/', [InvitationController::class, 'index'])->name('undangan.index');

// Jalur untuk memproses form RSVP saat tamu menekan tombol kirim ucapan
Route::post('/rsvp', [InvitationController::class, 'store'])->name('rsvp.store');