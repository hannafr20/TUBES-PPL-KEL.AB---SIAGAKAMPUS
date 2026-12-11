<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Diri - SiagaKampus Tel-U</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-emerald-50 text-slate-800 font-sans min-h-screen">
    <div class="max-w-md mx-auto px-4 py-6 space-y-5">

        <header>
            <a href="{{ route('profile.show') }}" class="text-sm font-medium text-sky-700">← Kembali</a>
            <h1 class="mt-2 text-2xl font-extrabold text-slate-900">Edit data diri</h1>
            <p class="text-sm text-slate-500">Profil saya / Data pribadi</p>
        </header>

        <form action="{{ route('profile.update') }}" method="POST"
              class="bg-white rounded-2xl shadow-sm p-5 space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label for="name" class="block text-sm font-medium mb-1">Nama lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
                       class="w-full rounded-xl border border-slate-300 bg-emerald-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nim" class="block text-sm font-medium mb-1">NIM</label>
                <input id="nim" name="nim" type="text" value="{{ old('nim', $user->nim) }}"
                       class="w-full rounded-xl border border-slate-300 bg-emerald-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
                @error('nim')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email kampus</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                       class="w-full rounded-xl border border-slate-300 bg-emerald-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium mb-1">Nomor ponsel pribadi</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}"
                       class="w-full rounded-xl border border-slate-300 bg-emerald-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
                @error('phone')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full rounded-xl bg-sky-700 hover:bg-sky-800 text-white font-bold py-2.5 text-sm transition">
                Simpan perubahan
            </button>
        </form>
        {{-- Ganti password --}}
        <form action="{{ route('profile.password') }}" method="POST"
              class="bg-white rounded-2xl shadow-sm p-5 space-y-4">
            @csrf
            @method('PUT')

            <h2 class="font-bold">Ganti password</h2>

            <div>
                <label for="current_password" class="block text-sm font-medium mb-1">Password lama</label>
                <input id="current_password" name="current_password" type="password" autocomplete="current-password"
                       class="w-full rounded-xl border border-slate-300 bg-emerald-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
                @error('current_password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">Password baru</label>
                <input id="password" name="password" type="password" autocomplete="new-password"
                       class="w-full rounded-xl border border-slate-300 bg-emerald-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium mb-1">Ulangi password baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                       class="w-full rounded-xl border border-slate-300 bg-emerald-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
            </div>

            <button type="submit"
                    class="w-full rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold py-2.5 text-sm transition">
                Ganti password
            </button>
        </form>

    </div>
</body>
</html>