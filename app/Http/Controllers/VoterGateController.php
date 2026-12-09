<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\VoterToken;
use Illuminate\Http\Request;

class VoterGateController extends Controller
{
    public function showGate(Request $request)
    {
        $hasActiveSession = in_array($request->session()->get('voting_role'), ['voter', 'panitia_token'], true);
        return view('landing.masuk-peserta', compact('hasActiveSession'));
    }

    public function verifyToken(Request $request)
    {
        $request->validate([
            'token' => ['required', 'string', 'max:50'],
        ], [
            'token.required' => 'Masukkan kode token terlebih dahulu.',
        ]);

        $code = strtoupper(trim($request->input('token')));

        // 1. Cek apakah ini Token Panitia (berkali-kali pakai)
        $electionByPanitiaToken = Election::where('panitia_token', $code)
            ->where('is_active', true)
            ->first();

        if ($electionByPanitiaToken) {
            $request->session()->put([
                'voting_role' => 'panitia_token',
                'election_id' => $electionByPanitiaToken->id,
                'active_token_code' => $code,
                'voter_name' => 'Mode Pratinjau Panitia',
                'voter_kelas' => $electionByPanitiaToken->school_name,
            ]);
            $request->session()->forget('voter_token_id');

            return redirect()->route('kandidat')
                ->with('info', 'Berhasil masuk dengan Token Panitia (' . $code . '). Token ini bisa digunakan berkali-kali untuk mengecek daftar paslon & pratinjau bilik suara.');
        }

        // 2. Cek apakah ini Token Peserta (1x pakai)
        $voterToken = VoterToken::with('election')
            ->where('token', $code)
            ->first();

        if (!$voterToken) {
            return back()
                ->withErrors(['token' => 'Kode token tidak ditemukan. Periksa kembali token dari panitia OSIS.'])
                ->withInput();
        }

        if ($voterToken->is_used) {
            return back()
                ->withErrors(['token' => 'Token ' . $code . ' sudah pernah digunakan untuk memilih (berlaku 1x pakai).'])
                ->withInput();
        }

        if (!$voterToken->election || !$voterToken->election->is_active) {
            return back()
                ->withErrors(['token' => 'Sesi pemilihan untuk token ini sedang tidak aktif.'])
                ->withInput();
        }

        $request->session()->put([
            'voting_role' => 'voter',
            'voter_token_id' => $voterToken->id,
            'election_id' => $voterToken->election_id,
            'active_token_code' => $voterToken->token,
            'voter_name' => $voterToken->student_name ?: 'Peserta Pemilih',
            'voter_kelas' => $voterToken->kelas ?: $voterToken->election->school_name,
        ]);

        return redirect()->route('kandidat')
            ->with('success', 'Token valid! Selamat datang, ' . ($voterToken->student_name ?: 'Peserta') . '. Pelajari visi-misi paslon lalu masuk ke Bilik Suara.');
    }

    public function leaveGate(Request $request)
    {
        $request->session()->forget([
            'voting_role',
            'voter_token_id',
            'election_id',
            'active_token_code',
            'voter_name',
            'voter_kelas',
        ]);

        return redirect()->route('Home')->with('info', 'Sesi token telah ditutup.');
    }
}
