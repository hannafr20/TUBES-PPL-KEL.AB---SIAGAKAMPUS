@extends('layouts.siagakampus')

@section('title', 'Dashboard Monitoring & Rekap Banjir — SiagaKampus Tel-U')

@section('content')
@php
    $alertLevel = $zoneStats['tinggi'] > 0
        ? ['label' => 'SIAGA TINGGI', 'desc' => 'Terdapat ' . $zoneStats['tinggi'] . ' zona banjir risiko tinggi dan ' . $roadStats['ditutup'] . ' ruas jalan kampus ditutup sementara.', 'bg' => 'from-rose-600 to-rose-700', 'badge' => 'bg-white/20 text-white']
        : ($zoneStats['sedang'] > 0
            ? ['label' => 'WASPADA GENANGAN', 'desc' => 'Terdapat ' . $zoneStats['sedang'] . ' zona genangan sedang. Harap perhatikan rute alternatif kampus.', 'bg' => 'from-amber-500 to-amber-600', 'badge' => 'bg-white/20 text-white']
            : ['label' => 'KAMPUS AMAN', 'desc' => 'Tidak ada zona banjir risiko tinggi maupun sedang saat ini.', 'bg' => 'from-emerald-600 to-emerald-700', 'badge' => 'bg-white/20 text-white']);
    $completionRate = $teamStats['total'] > 0 ? round(($teamStats['completed'] / $teamStats['total']) * 100) : 0;
@endphp

<div class="space-y-6">
    <!-- Header Cetak Khusus Print -->
    <div class="hidden print:block border-b-2 border-slate-900 pb-3 mb-4">
        <div class="text-xl font-bold">LAPORAN MONITORING ZONA BANJIR, RUTE AKSES &amp; TIM LAPANGAN</div>
        <div class="text-xs text-slate-600">SiagaKampus Telkom University &bull; Dicetak pada {{ now()->format('d M Y, H:i') }} WIB</div>
    </div>

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 print:hidden">
        <div>
            <div class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-sky-600 mb-1">
                <span>PBI 02, 07, 08 &bull; Rekap &amp; Pelaporan</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Dashboard Monitoring &amp; Rekap Banjir</h1>
            <p class="text-sm text-slate-500 mt-0.5">Ringkasan kondisi zona banjir, status akses jalan kampus, titik kumpul evakuasi, dan kinerja tim lapangan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="window.print()" class="px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-sm font-semibold text-slate-700 shadow-sm transition">
                Cetak / Simpan PDF
            </button>
            <a href="{{ route('flood-dashboard.export.csv') }}" class="px-3.5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-sm font-semibold text-white shadow-sm transition">
                Ekspor Laporan (CSV)
            </a>
        </div>
    </div>

    <!-- Banner Status Kesiapsiagaan Kampus -->
    <div class="rounded-2xl bg-gradient-to-r {{ $alertLevel['bg'] }} text-white p-5 shadow-md flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="space-y-1">
            <div class="inline-flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold tracking-wider {{ $alertLevel['badge'] }}">
                    STATUS: {{ $alertLevel['label'] }}
                </span>
                <span class="text-xs text-white/80">Diperbarui {{ now()->format('d M Y, H:i') }} WIB</span>
            </div>
            <p class="text-sm sm:text-base font-medium text-white/95">{{ $alertLevel['desc'] }}</p>
        </div>
        <div class="flex items-center gap-2 shrink-0 print:hidden">
            <a href="{{ route('map.index') }}" class="px-4 py-2 rounded-xl bg-white text-slate-900 hover:bg-slate-100 text-xs font-bold shadow-sm transition">
                Buka Peta Rute Aman
            </a>
            <a href="{{ route('field-assignments.index') }}" class="px-4 py-2 rounded-xl bg-black/20 hover:bg-black/30 text-white text-xs font-bold border border-white/25 transition">
                Kelola Tim Lapangan
            </a>
        </div>
    </div>

    <!-- 4 Kartu Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Zona Banjir Aktif</div>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ $zoneStats['total'] }}</div>
            <div class="mt-2 text-xs text-slate-500">
                <span class="text-rose-600 font-semibold">{{ $zoneStats['tinggi'] }} Tinggi</span> &bull;
                <span class="text-amber-600 font-semibold">{{ $zoneStats['sedang'] }} Sedang</span> &bull;
                <span class="text-emerald-600 font-semibold">{{ $zoneStats['rendah'] }} Rendah</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Akses Jalan Kampus</div>
            <div class="text-3xl font-extrabold text-rose-600 mt-1">{{ $roadStats['ditutup'] }} <span class="text-sm font-medium text-slate-400">ditutup</span></div>
            <div class="mt-2 text-xs text-slate-500">
                <span class="text-amber-600 font-semibold">{{ $roadStats['hati_hati'] }} Waspada</span> &bull;
                <span class="text-emerald-600 font-semibold">{{ $roadStats['aman'] }} Aman</span> dari {{ $roadStats['total'] }} ruas
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Penugasan Tim Lapangan</div>
            <div class="text-3xl font-extrabold text-sky-600 mt-1">{{ $teamStats['total'] }}</div>
            <div class="mt-2 text-xs text-slate-500">
                <span class="text-amber-600 font-semibold">{{ $teamStats['pending'] }} Pending</span> &bull;
                <span class="text-sky-600 font-semibold">{{ $teamStats['in_progress'] }} Aktif</span> &bull;
                <span class="text-emerald-600 font-semibold">{{ $teamStats['completed'] }} Selesai</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Penyelesaian Tugas Tim</div>
            <div class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $completionRate }}%</div>
            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden mt-3">
                <div class="h-full bg-emerald-500 rounded-full transition-all" style="width: {{ $completionRate }}%"></div>
            </div>
        </div>
    </div>

    <!-- Distribusi Risiko & Beban Kerja Tim -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Proporsi Risiko Zona Banjir -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Sebaran Risiko Zona Banjir</h2>
                    <p class="text-xs text-slate-400">Distribusi tingkat bahaya genangan aktif di area kampus.</p>
                </div>
                <a href="{{ route('zones.export.csv') }}" class="text-xs text-sky-600 hover:underline font-semibold print:hidden">Unduh CSV</a>
            </div>
            @php
                $totalZ = max(1, $zoneStats['total']);
                $pctTinggi = round(($zoneStats['tinggi'] / $totalZ) * 100);
                $pctSedang = round(($zoneStats['sedang'] / $totalZ) * 100);
                $pctRendah = round(($zoneStats['rendah'] / $totalZ) * 100);
            @endphp
            <div class="space-y-3.5">
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1.5">
                        <span class="text-rose-700">Risiko Tinggi (Akses Ditutup)</span>
                        <span>{{ $zoneStats['tinggi'] }} zona ({{ $pctTinggi }}%)</span>
                    </div>
                    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-rose-500 rounded-full" style="width: {{ $pctTinggi }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1.5">
                        <span class="text-amber-700">Risiko Sedang (Waspada Genangan)</span>
                        <span>{{ $zoneStats['sedang'] }} zona ({{ $pctSedang }}%)</span>
                    </div>
                    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-amber-400 rounded-full" style="width: {{ $pctSedang }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1.5">
                        <span class="text-emerald-700">Risiko Rendah (Genangan Ringan)</span>
                        <span>{{ $zoneStats['rendah'] }} zona ({{ $pctRendah }}%)</span>
                    </div>
                    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $pctRendah }}%"></div>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <div class="text-xs font-bold uppercase tracking-wide text-slate-500 mb-2.5">Titik Kumpul Evakuasi Siaga</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach ($assemblyPoints as $pt)
                        <div class="p-3 rounded-xl border border-emerald-200 bg-emerald-50/50 text-xs">
                            <div class="font-bold text-slate-800">{{ $pt['name'] }}</div>
                            <div class="text-[11px] text-emerald-700 mt-0.5">{{ $pt['status_label'] }} &bull; Kap. {{ $pt['capacity'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Beban Kerja Petugas Lapangan -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Rekap Kinerja Petugas Tim Lapangan</h2>
                    <p class="text-xs text-slate-400">Distribusi tugas per petugas berdasarkan status progres.</p>
                </div>
                <a href="{{ route('field-assignments.export.csv') }}" class="text-xs text-sky-600 hover:underline font-semibold print:hidden">Unduh CSV</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-3 py-3">Petugas</th>
                            <th class="px-3 py-3 text-center">Pending</th>
                            <th class="px-3 py-3 text-center">Aktif</th>
                            <th class="px-3 py-3 text-center">Selesai</th>
                            <th class="px-3 py-3 text-center">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($officerWorkload as $w)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-3 py-3">
                                    <div class="font-semibold text-slate-900">{{ $w->name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $w->phone }}</div>
                                </td>
                                <td class="px-3 py-3 text-center font-bold text-amber-600">{{ $w->pending_count }}</td>
                                <td class="px-3 py-3 text-center font-bold text-sky-600">{{ $w->progress_count }}</td>
                                <td class="px-3 py-3 text-center font-bold text-emerald-600">{{ $w->completed_count }}</td>
                                <td class="px-3 py-3 text-center font-bold text-slate-900">{{ $w->total }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-8 text-center text-slate-400">Belum ada penugasan tim lapangan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel Ruas Jalan Terdampak Banjir -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Ruas Jalan Terdampak &amp; Pengalihan Rute</h2>
                <p class="text-xs text-slate-400">Dievaluasi otomatis dari perpotongan poligon zona banjir aktif terhadap jaringan jalan kampus.</p>
            </div>
            <a href="{{ route('map.index') }}" class="text-xs font-semibold text-sky-600 hover:underline print:hidden">Buka Peta Rute Aman &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Nama Ruas Jalan</th>
                        <th class="px-4 py-3.5">Panjang</th>
                        <th class="px-4 py-3.5">Status Akses</th>
                        <th class="px-5 py-3.5">Zona Banjir Penyebab</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php
                        $impactedRoads = array_filter($roads, fn($r) => $r['status'] !== 'aman');
                    @endphp
                    @forelse ($impactedRoads as $road)
                        @php
                            $rClass = $road['status'] === 'ditutup'
                                ? 'bg-rose-100 text-rose-800 border border-rose-200'
                                : 'bg-amber-100 text-amber-800 border border-amber-200';
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $road['name'] }}</td>
                            <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap">{{ $road['distance_m'] }} m</td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full font-bold {{ $rClass }}">{{ $road['status_label'] }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">
                                {{ implode(', ', array_column($road['affected_zones'], 'name')) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-emerald-700 font-semibold">Seluruh ruas jalan kampus saat ini aman dilalui!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
