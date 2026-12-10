<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'           => 'required|string|max:100',
            'nim'            => ['required', 'regex:/^[0-9]{10}$/'],
            'jurusan'        => 'required|string|max:100',
            'lokasi'         => 'required|string|max:150',
            'location_type'  => 'required|in:gedung,taman,lapangan,jalan',
            'latitude'       => 'required|numeric',
            'longitude'      => 'required|numeric',
            'photo'          => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
            'pengaduan'      => 'required|string|min:10',
            'water_depth_cm' => 'nullable|integer',
        ], [
            'nim.regex'   => 'NIM harus tepat 10 digit angka resmi Telkom University (contoh: 1301213088).',
            'photo.max'   => 'Ukuran foto maksimal adalah 10 MB!',
            'photo.image' => 'File yang diunggah harus berupa gambar (JPG, PNG, atau WEBP).',
        ]);

        $photoPath = $request->file('photo')->store('reports', 'public');

        $report = Report::create([
            'user_id'        => Auth::id() ?? null,
            'nama'           => $validated['nama'],
            'nim'            => $validated['nim'],
            'jurusan'        => $validated['jurusan'],
            'lokasi'         => $validated['lokasi'],
            'location_type'  => $validated['location_type'],
            'latitude'       => $validated['latitude'],
            'longitude'      => $validated['longitude'],
            'photo_path'     => $photoPath,
            'pengaduan'      => $validated['pengaduan'],
            'water_depth_cm' => $request->input('water_depth_cm', 30),
            'status'         => 'pending',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Laporan banjir berhasil disimpan dan disinkronkan ke peta!',
                'data'    => $report,
            ]);
        }

        return redirect()->back()->with('success', 'Laporan banjir berhasil dikirim dan ditandai di peta!');
    }

    public function getMapPoints()
    {
        $reports = Report::where('status', '!=', 'resolved')
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $reports->map(function ($r) {
                return [
                    'id'             => $r->id,
                    'nama'           => $r->nama,
                    'nim'            => $r->nim,
                    'jurusan'        => $r->jurusan,
                    'lokasi'         => $r->lokasi,
                    'pengaduan'      => $r->pengaduan,
                    'water_depth_cm' => $r->water_depth_cm,
                    'lat'            => (float) $r->latitude,
                    'lng'            => (float) $r->longitude,
                    'photo_url'      => asset('storage/' . $r->photo_path),
                    'created_at'     => $r->created_at->diffForHumans(),
                ];
            }),
        ]);
    }
}