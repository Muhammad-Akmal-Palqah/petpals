<?php

namespace App\Services;

use App\Models\Booking;

class WhatsAppLinkGenerator
{
    public static function buatLink(Booking $booking): string
    {
        $nomorHp = preg_replace('/[^0-9]/', '', $booking->caretaker->user->no_hp);
        if (str_starts_with($nomorHp, '0')) {
            $nomorHp = '62' . substr($nomorHp, 1);
        }

        $tglMulai = $booking->tgl_mulai->format('d M Y');
        $tglSelesai = $booking->tgl_selesai->format('d M Y');

        $pesan = sprintf(
            "Halo %s, reservasi penitipan PetPals saya telah *LUNAS*.\n\n• ID Reservasi: %s\n• Nama Hewan: %s (%s)\n• Layanan: %s\n• Tanggal: %s s/d %s\n\nMohon koordinasi untuk serah terima hewan ya!",
            $booking->caretaker->user->nama,
            $booking->kode_reservasi,
            $booking->pet->nama,
            $booking->pet->spesies,
            $booking->jenis_layanan,
            $tglMulai,
            $tglSelesai
        );

        return 'https://wa.me/' . $nomorHp . '?text=' . rawurlencode($pesan);
    }
}