<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Antrian;
use Illuminate\Support\Facades\Cache;

class AntrianController extends Controller
{
    // 1. TAMPILAN HALAMAN (VIEWS)
    public function guestView() {
        return view('guest');
    }

    public function adminView() {
        return view('admin');
    }

    public function papanView() {
        return view('papan');
    }
    // 2. LOGIKA PENDAFTARAN & PANGGILAN
    public function daftar(Request $request)
    {
        $request->validate(['nama_tamu' => 'required']);
        $nomor_terakhir = Antrian::whereDate('created_at', today())->max('nomor_antrian') ?? 0;      
        $antrian = Antrian::create([
            'nomor_antrian' => $nomor_terakhir + 1,
            'nama_tamu' => $request->nama_tamu,
            'status' => 'menunggu'
        ]);

        $this->updateCacheData();
        return back()->with('success', 'Nomor Antrian Anda: ' . $antrian->nomor_antrian);
    }

    public function panggil($id)
    {
        $antrian = Antrian::findOrFail($id);
        $antrian->update(['status' => 'dipanggil']);
        Cache::put('antrian_panggilan', $antrian);
        $this->updateCacheData();
        return response()->json(['success' => true]);
    }

    public function terlewat($id)
    {
        $antrian = Antrian::findOrFail($id);
        $antrian->update(['status' => 'terlewat']);
        $this->updateCacheData();

        return response()->json(['success' => true]);
    }
    private function updateCacheData()
    {
        $data = [
            'menunggu' => Antrian::where('status', 'menunggu')->orderBy('nomor_antrian', 'asc')->get(),
            'terlewat' => Antrian::where('status', 'terlewat')->orderBy('nomor_antrian', 'asc')->get(),
            'sedang_dipanggil' => Cache::get('antrian_panggilan', null)
        ];
        Cache::put('antrian_data', $data);
    }
    // 3. REAL-TIME: SSE STREAM
    public function stream(Request $request)
    {
        set_time_limit(0); 
        $request->session()->save();
        return response()->stream(function () {
            while (true) {
                $data = Cache::get('antrian_data', []);
                echo 'event: queue-update' . PHP_EOL;
                echo 'data: ' . json_encode($data) . PHP_EOL;
                echo PHP_EOL; 
                ob_flush();
                flush();
                if (connection_aborted()) break;
                sleep(1);
            }
        }, 200, [
            'Content-Type'  => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}