@extends('layouts.siagakampus')

@section('title', 'Penugasan Tim Lapangan — SiagaKampus Tel-U')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-sky-600 mb-1">
                <span>PBI 08 &bull; Koordinasi Evakuasi</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Penugasan &amp; Tracking Tim Lapangan</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola distribusi tugas evakuasi, perlengkapan lapangan, dan pantau progres status secara real-time.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('flood-dashboard.index') }}" class="px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-sm font-semibold text-slate-700 shadow-sm transition">
                Lihat Monitoring
            </a>
            <a href="{{ route('field-assignments.export.csv') }}" class="px-3.5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-sm font-semibold text-white shadow-sm transition">
                Ekspor CSV Tugas
            </a>
        </div>
    </div>

    <!-- Statistik Tim Lapangan -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Total Penugasan</div>
                <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['total'] }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-amber-200 p-4 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wide text-amber-600">Menunggu (Pending)</div>
                <div class="text-3xl font-extrabold text-amber-600 mt-1">{{ $stats['pending'] }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-sky-200 p-4 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wide text-sky-600">Sedang Berjalan</div>
                <div class="text-3xl font-extrabold text-sky-600 mt-1">{{ $stats['in_progress'] }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200 p-4 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wide text-emerald-600">Selesai</div>
                <div class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $stats['completed'] }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Form Buat / Edit Penugasan -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sticky top-20">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h2 id="assignment-form-title" class="text-base font-bold text-slate-900">Buat Penugasan Baru</h2>
                    <p class="text-xs text-slate-400">Tetapkan petugas, peralatan, dan instruksi lapangan.</p>
                </div>
                <button type="button" id="btn-cancel-assignment-edit" class="hidden px-2.5 py-1 rounded-lg bg-rose-50 text-xs font-semibold text-rose-600 hover:bg-rose-100">Batal</button>
            </div>

            <form id="assignment-form" method="POST" action="{{ route('field-assignments.store') }}" data-store-action="{{ route('field-assignments.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="assignment-form-method" value="POST">

                <div>
                    <label for="fa-user" class="block text-xs font-semibold text-slate-700 mb-1.5">Petugas Tim Lapangan</label>
                    <select id="fa-user" name="user_id" required class="w-full rounded-xl border-slate-300 text-sm px-3.5 py-2.5 focus:ring-sky-500 focus:border-sky-500">
                        <option value="">-- Pilih Petugas --</option>
                        @foreach ($officers as $officer)
                            <option value="{{ $officer->id }}" @selected(old('user_id') == $officer->id)>
                                {{ $officer->name }} ({{ $officer->role }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="fa-inventory" class="block text-xs font-semibold text-slate-700 mb-1.5">Peralatan / Inventaris Dibawa</label>
                    <select id="fa-inventory" name="inventory_id" required class="w-full rounded-xl border-slate-300 text-sm px-3.5 py-2.5 focus:ring-sky-500 focus:border-sky-500">
                        <option value="">-- Pilih Peralatan --</option>
                        @foreach ($inventories as $inv)
                            <option value="{{ $inv->id }}" @selected(old('inventory_id') == $inv->id)>
                                {{ $inv->item_name }} (Stok: {{ $inv->quantity }} &bull; {{ $inv->condition_status }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="fa-report" class="block text-xs font-semibold text-slate-700 mb-1.5">Ref. Laporan (Opsional)</label>
                        <select id="fa-report" name="report_id" class="w-full rounded-xl border-slate-300 text-xs py-2.5 px-3 focus:ring-sky-500 focus:border-sky-500">
                            <option value="">Tidak ada</option>
                            @foreach ($reports as $rep)
                                <option value="{{ $rep->id }}" @selected(old('report_id') == $rep->id)>#{{ $rep->id }} — {{ \Illuminate\Support\Str::limit($rep->title, 26) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="fa-sos" class="block text-xs font-semibold text-slate-700 mb-1.5">Ref. SOS (Opsional)</label>
                        <select id="fa-sos" name="sos_alert_id" class="w-full rounded-xl border-slate-300 text-xs py-2.5 px-3 focus:ring-sky-500 focus:border-sky-500">
                            <option value="">Tidak ada</option>
                            @foreach ($sosAlerts as $sos)
                                <option value="{{ $sos->id }}" @selected(old('sos_alert_id') == $sos->id)>SOS #{{ $sos->id }} ({{ $sos->status }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="fa-status" class="block text-xs font-semibold text-slate-700 mb-1.5">Status Awal</label>
                    <select id="fa-status" name="status" required class="w-full rounded-xl border-slate-300 text-sm px-3.5 py-2.5 focus:ring-sky-500 focus:border-sky-500">
                        <option value="pending" @selected(old('status', 'pending') === 'pending')>Pending — Menunggu Berangkat</option>
                        <option value="in progress" @selected(old('status') === 'in progress')>In Progress — Sedang di Lapangan</option>
                        <option value="completed" @selected(old('status') === 'completed')>Completed — Tugas Selesai</option>
                    </select>
                </div>

                <div>
                    <label for="fa-instruction" class="block text-xs font-semibold text-slate-700 mb-1.5">Instruksi Tugas Lapangan</label>
                    <textarea id="fa-instruction" name="instruction" rows="4" required
                        placeholder="Tuliskan lokasi tujuan, langkah penanganan banjir, dan titik kumpul evakuasi..."
                        class="w-full rounded-xl border-slate-300 text-sm px-3.5 py-2.5 focus:ring-sky-500 focus:border-sky-500">{{ old('instruction') }}</textarea>
                </div>

                <button type="submit" id="assignment-submit-btn"
                    class="w-full bg-sky-600 hover:bg-sky-700 text-white font-semibold py-2.5 px-4 rounded-xl shadow-sm transition text-sm">
                    Kirim Penugasan Tim
                </button>
            </form>
        </div>

        <!-- Daftar & Tracking Status Penugasan -->
        <div class="lg:col-span-8 space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex flex-wrap gap-1.5">
                    <a href="{{ route('field-assignments.index') }}"
                       class="px-3 py-1.5 rounded-full text-xs font-semibold transition {{ $filters['status'] === '' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        Semua ({{ $stats['total'] }})
                    </a>
                    <a href="{{ route('field-assignments.index', ['status' => 'pending', 'search' => $filters['search']]) }}"
                       class="px-3 py-1.5 rounded-full text-xs font-semibold transition {{ $filters['status'] === 'pending' ? 'bg-amber-600 text-white' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
                        Pending ({{ $stats['pending'] }})
                    </a>
                    <a href="{{ route('field-assignments.index', ['status' => 'in progress', 'search' => $filters['search']]) }}"
                       class="px-3 py-1.5 rounded-full text-xs font-semibold transition {{ $filters['status'] === 'in progress' ? 'bg-sky-600 text-white' : 'bg-sky-50 text-sky-800 hover:bg-sky-100' }}">
                        In Progress ({{ $stats['in_progress'] }})
                    </a>
                    <a href="{{ route('field-assignments.index', ['status' => 'completed', 'search' => $filters['search']]) }}"
                       class="px-3 py-1.5 rounded-full text-xs font-semibold transition {{ $filters['status'] === 'completed' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
                        Completed ({{ $stats['completed'] }})
                    </a>
                </div>

                <form method="GET" action="{{ route('field-assignments.index') }}" class="flex items-center gap-2">
                    @if ($filters['status'])
                        <input type="hidden" name="status" value="{{ $filters['status'] }}">
                    @endif
                    <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari petugas / instruksi..."
                        class="rounded-xl border-slate-300 text-xs py-2 px-3 focus:ring-sky-500 focus:border-sky-500">
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">Cari</button>
                </form>
            </div>

            <div class="space-y-3.5">
                @forelse ($assignments as $item)
                    @php
                        $statusBadge = match($item->status) {
                            'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
                            'in progress' => 'bg-sky-100 text-sky-800 border-sky-200',
                            default => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                        };
                        $progressWidth = match($item->status) {
                            'pending' => 'w-1/3 bg-amber-400',
                            'in progress' => 'w-2/3 bg-sky-500',
                            default => 'w-full bg-emerald-500',
                        };
                        $initials = collect(explode(' ', $item->officer_name ?? 'TL'))
                            ->take(2)
                            ->map(fn ($p) => strtoupper(substr($p, 0, 1)))
                            ->implode('');
                    @endphp
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition p-5 space-y-3.5">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-slate-800 to-slate-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="text-[11px] font-bold text-sky-600 bg-sky-50 px-2 py-0.5 rounded-md">#TUGAS-{{ $item->id }}</span>
                                        <span class="font-bold text-sm text-slate-900">{{ $item->officer_name ?? 'Petugas #' . $item->user_id }}</span>
                                        @if ($item->officer_phone)
                                            <span class="text-xs text-slate-400">&bull; {{ $item->officer_phone }}</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-500 mt-1 flex flex-wrap gap-x-3 gap-y-1">
                                        <span>Peralatan: <b class="text-slate-700">{{ $item->inventory_name ?? '-' }}</b></span>
                                        @if ($item->report_title)
                                            <span>Laporan: <b class="text-rose-700">{{ $item->report_title }}</b></span>
                                        @endif
                                        @if ($item->sos_alert_id)
                                            <span>SOS: <b class="text-rose-700">#{{ $item->sos_alert_id }}</b></span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase border shrink-0 {{ $statusBadge }}">
                                {{ $item->status }}
                            </span>
                        </div>

                        <p class="text-sm text-slate-700 bg-slate-50 rounded-xl p-3.5 border border-slate-100 leading-relaxed">
                            {{ $item->instruction }}
                        </p>

                        <!-- Visual Stepper Progress -->
                        <div class="space-y-1.5">
                            <div class="flex justify-between text-[10px] font-bold text-slate-400 uppercase tracking-wide">
                                <span class="{{ $item->status === 'pending' ? 'text-amber-700' : 'text-slate-500' }}">1. Pending</span>
                                <span class="{{ $item->status === 'in progress' ? 'text-sky-700' : 'text-slate-500' }}">2. In Progress</span>
                                <span class="{{ $item->status === 'completed' ? 'text-emerald-700' : 'text-slate-500' }}">3. Completed</span>
                            </div>
                            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all {{ $progressWidth }}"></div>
                            </div>
                        </div>

                        <!-- Aksi Cepat Update Status & Edit/Hapus -->
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-2.5 border-t border-slate-100">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @if ($item->status === 'pending')
                                    <form method="POST" action="{{ route('field-assignments.update-status', $item->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="in progress">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold shadow-sm transition">
                                            Mulai Tugas (In Progress)
                                        </button>
                                    </form>
                                @endif
                                @if ($item->status !== 'completed')
                                    <form method="POST" action="{{ route('field-assignments.update-status', $item->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition">
                                            Tandai Selesai
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('field-assignments.update-status', $item->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="in progress">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                                            Buka Ulang Tugas
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="hidden sm:inline text-[11px] text-slate-400">
                                    {{ \Carbon\Carbon::parse($item->updated_at)->format('d M Y H:i') }}
                                </span>
                                <button type="button" data-edit-assignment='@json($item)'
                                    class="px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-semibold transition">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('field-assignments.destroy', $item->id) }}" onsubmit="return confirm('Hapus penugasan tim lapangan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-sm text-slate-400">
                        Belum ada penugasan tim lapangan yang cocok dengan filter.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('assignment-form');
    const methodField = document.getElementById('assignment-form-method');
    const titleEl = document.getElementById('assignment-form-title');
    const submitBtn = document.getElementById('assignment-submit-btn');
    const cancelBtn = document.getElementById('btn-cancel-assignment-edit');
    const storeAction = form.dataset.storeAction;

    function resetForm() {
        form.action = storeAction;
        methodField.value = 'POST';
        titleEl.textContent = 'Buat Penugasan Baru';
        submitBtn.textContent = 'Kirim Penugasan Tim';
        cancelBtn.classList.add('hidden');
        form.reset();
    }

    cancelBtn.addEventListener('click', resetForm);

    document.querySelectorAll('[data-edit-assignment]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const item = JSON.parse(btn.dataset.editAssignment);
            form.action = `/tim-lapangan/${item.id}`;
            methodField.value = 'PUT';
            titleEl.textContent = `Edit Penugasan #${item.id}`;
            submitBtn.textContent = 'Simpan Perubahan';
            cancelBtn.classList.remove('hidden');

            document.getElementById('fa-user').value = item.user_id || '';
            document.getElementById('fa-inventory').value = item.inventory_id || '';
            document.getElementById('fa-report').value = item.report_id || '';
            document.getElementById('fa-sos').value = item.sos_alert_id || '';
            document.getElementById('fa-status').value = item.status || 'pending';
            document.getElementById('fa-instruction').value = item.instruction || '';

            form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
});
</script>
@endpush
