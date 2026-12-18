<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanitiaScheduleController extends Controller
{
    /**
     * Halaman pengaturan identitas & jadwal pemilihan untuk Panitia (di Landing).
     */
    public function index()
    {
        $user = Auth::user();
        $election = $user->activeElection();

        if (!$election) {
            return redirect()->route('panitia.paslon.index')
                ->with('info', 'Aktifkan paket langganan terlebih dahulu sebelum mengatur judul dan jadwal pemilihan.');
        }

        return view('landing.atur-jadwal', compact('election'));
    }

    /**
     * Simpan perubahan identitas (sekolah, judul, periode) & jadwal pemilihan Panitia.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $election = $user->activeElection();

        if (!$election) {
            return redirect()->route('panitia.paslon.index')
                ->with('error', 'Kegiatan pemilihan aktif tidak ditemukan.');
        }

        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:150'],
            'title' => ['required', 'string', 'max:180'],
            'period' => ['nullable', 'string', 'max:40'],
            'start_time' => ['required', 'date'],
            'end_time' => ['required', 'date', 'after:start_time'],
        ], [
            'school_name.required' => 'Nama sekolah / instansi wajib diisi.',
            'title.required' => 'Judul kegiatan pemilihan wajib diisi.',
            'start_time.required' => 'Waktu mulai pemilihan wajib diisi.',
            'start_time.date' => 'Format waktu mulai tidak valid.',
            'end_time.required' => 'Waktu selesai pemilihan wajib diisi.',
            'end_time.date' => 'Format waktu selesai tidak valid.',
            'end_time.after' => 'Waktu selesai harus lebih lambat dari waktu mulai.',
        ]);

        $startTime = Carbon::parse($validated['start_time']);
        $endTime = Carbon::parse($validated['end_time']);
        $period = trim((string) ($validated['period'] ?? ''));

        $election->update([
            'school_name' => trim($validated['school_name']),
            'title' => trim($validated['title']),
            'period' => $period !== '' ? $period : $startTime->format('Y'),
            'start_time' => $startTime,
            'end_time' => $endTime,
        ]);

        if ($user->school_name !== $election->school_name) {
            $user->update(['school_name' => $election->school_name]);
        }

        return redirect()->route('panitia.jadwal.index')
            ->with('success', 'Judul, nama instansi, dan jadwal pemilihan berhasil diperbarui! Perubahan langsung tampil di Halaman Utama.');
    }
}
