<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - SiagaKampus Tel-U</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-emerald-50 text-slate-800 font-sans min-h-screen">
    <div class="max-w-md mx-auto px-4 py-6 space-y-5">

        <header>
            <span class="px-2 py-0.5 text-[10px] font-bold uppercase bg-sky-700 text-white rounded-full">PBI 1</span>
            <h1 class="mt-2 text-2xl font-extrabold text-slate-900">Profil saya</h1>
            <p class="text-sm text-slate-500">Identitas yang siap membantu saat dibutuhkan</p>
        </header>

        @if (session('status'))
            <div class="rounded-xl bg-emerald-100 border border-emerald-300 text-emerald-800 text-sm px-4 py-3">
                {{ session('status') }}
            </div>
        @endif

        {{-- Kartu identitas --}}
        <section class="bg-white rounded-2xl shadow-sm p-5">
            <div class="flex items-center gap-4">
                @if ($user->photo_path)
                    <img src="{{ asset('storage/' . $user->photo_path) }}" alt="Foto profil"
                         class="h-16 w-16 rounded-full object-cover">
                @else
                    <div class="h-16 w-16 rounded-full bg-sky-200 text-sky-900 flex items-center justify-center text-xl font-bold">
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <p class="text-lg font-bold">{{ $user->name }}</p>
                    <p class="text-sm text-slate-500">{{ $user->nim ? 'NIM ' . $user->nim : 'NIM belum diisi' }}</p>
                </div>
            </div>
        </section>

        {{-- Informasi pribadi --}}
        <section class="bg-white rounded-2xl shadow-sm p-5 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="font-bold">Informasi pribadi</h2>
                <a href="{{ route('profile.edit') }}"
                   class="text-xs font-bold px-3 py-1.5 rounded-lg bg-sky-700 hover:bg-sky-800 text-white transition">
                    Edit data diri
                </a>
            </div>
            <dl class="text-sm space-y-2">
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Email</dt>
                    <dd class="font-medium text-right">{{ $user->email }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Nomor telepon</dt>
                    <dd class="font-medium text-right">{{ $user->phone ?? '-' }}</dd>
                </div>
            </dl>
        </section>

        {{-- Kontak darurat --}}
        <section class="bg-white rounded-2xl shadow-sm p-5 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="font-bold">Kontak darurat</h2>
                <span class="text-xs text-slate-500">{{ $user->emergencyContacts->count() }} kontak</span>
            </div>

            @forelse ($user->emergencyContacts as $contact)
                <div class="flex items-center gap-3 rounded-xl bg-emerald-50 p-3">
                    <div class="h-10 w-10 rounded-full bg-sky-200 text-sky-900 flex items-center justify-center text-sm font-bold">
                        {{ strtoupper(mb_substr($contact->name, 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-bold">{{ $contact->name }}</p>
                        <p class="text-xs text-slate-500">
                            {{ $contact->relationship }}{{ $contact->is_primary ? ' · Utama' : '' }}
                        </p>
                    </div>
                    <p class="text-xs font-medium">{{ $contact->phone }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada kontak darurat.</p>
            @endforelse
        </section>

    </div>
</body>
</html>