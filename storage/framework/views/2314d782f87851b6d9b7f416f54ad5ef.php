<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'SiagaKampus Tel-U — Zona & Rute Banjir, Tim Lapangan'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')->fonts(); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="font-sans bg-[#f6f7f9] text-slate-900 antialiased min-h-screen flex flex-col selection:bg-red-100 selection:text-red-900">
    <!-- Top Navigation -->
    <header class="bg-white border-t-[3px] border-t-red-700 border-b border-slate-200 sticky top-0 z-40 print:hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-6">
                <!-- Brand -->
                <a href="<?php echo e(route('beranda')); ?>" class="flex items-center gap-3 shrink-0 group">
                    <div class="w-9 h-9 rounded-md bg-slate-900 text-white flex items-center justify-center group-hover:bg-red-700 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <div class="font-bold text-[15px] tracking-tight text-slate-900">
                            SiagaKampus <span class="text-red-700">Tel-U</span>
                        </div>
                        <div class="text-[11px] font-medium text-slate-500">
                            Mitigasi Banjir &amp; Tim Lapangan
                        </div>
                    </div>
                </a>

                <!-- Clean Underline Navigation (No Button Style on Active) -->
                <nav class="flex items-center h-16 gap-5 sm:gap-7 overflow-x-auto" aria-label="Navigasi Utama">
                    <a href="<?php echo e(route('beranda')); ?>"
                       class="inline-flex items-center h-full text-xs sm:text-[13px] whitespace-nowrap border-b-2 transition-colors <?php echo e(request()->routeIs('beranda') ? 'border-red-700 text-slate-950 font-semibold' : 'border-transparent text-slate-500 hover:text-slate-900 hover:border-slate-300 font-medium'); ?>">
                        <span>Beranda</span>
                    </a>
                    <a href="<?php echo e(route('map.index')); ?>"
                       class="inline-flex items-center h-full text-xs sm:text-[13px] whitespace-nowrap border-b-2 transition-colors <?php echo e(request()->routeIs('map.*') || request()->routeIs('map') ? 'border-red-700 text-slate-950 font-semibold' : 'border-transparent text-slate-500 hover:text-slate-900 hover:border-slate-300 font-medium'); ?>">
                        <span>Peta &amp; Rute</span>
                    </a>
                    <a href="<?php echo e(route('zones.index')); ?>"
                       class="inline-flex items-center h-full text-xs sm:text-[13px] whitespace-nowrap border-b-2 transition-colors <?php echo e(request()->routeIs('zones.*') ? 'border-red-700 text-slate-950 font-semibold' : 'border-transparent text-slate-500 hover:text-slate-900 hover:border-slate-300 font-medium'); ?>">
                        <span>Zona Banjir</span>
                    </a>
                    <a href="<?php echo e(route('field-assignments.index')); ?>"
                       class="inline-flex items-center h-full text-xs sm:text-[13px] whitespace-nowrap border-b-2 transition-colors <?php echo e(request()->routeIs('field-assignments.*') ? 'border-red-700 text-slate-950 font-semibold' : 'border-transparent text-slate-500 hover:text-slate-900 hover:border-slate-300 font-medium'); ?>">
                        <span>Tim Lapangan</span>
                    </a>
                    <a href="<?php echo e(route('flood-dashboard.index')); ?>"
                       class="inline-flex items-center h-full text-xs sm:text-[13px] whitespace-nowrap border-b-2 transition-colors <?php echo e(request()->routeIs('flood-dashboard.*') ? 'border-red-700 text-slate-950 font-semibold' : 'border-transparent text-slate-500 hover:text-slate-900 hover:border-slate-300 font-medium'); ?>">
                        <span>Monitoring</span>
                    </a>
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(auth()->user()->hasAnyRole(['admin', 'superadmin']) ? route('admin.dashboard') : route('dashboard')); ?>"
                           class="inline-flex items-center h-full text-xs sm:text-[13px] whitespace-nowrap border-b-2 transition-colors <?php echo e(request()->routeIs('dashboard', 'admin.*', 'superadmin.*') ? 'border-red-700 text-slate-950 font-semibold' : 'border-transparent text-slate-500 hover:text-slate-900 hover:border-slate-300 font-medium'); ?>">
                            <span>Portal</span>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>"
                           class="inline-flex items-center h-full text-xs sm:text-[13px] whitespace-nowrap border-b-2 border-transparent text-slate-500 hover:text-slate-900 hover:border-slate-300 font-medium transition-colors">
                            <span>Masuk</span>
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 <?php echo $__env->yieldContent('main_class', 'max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8'); ?>">
        <?php if (! empty(trim($__env->yieldContent('header')))): ?>
            <div class="mb-6 pb-4 border-b border-slate-200">
                <h1 class="text-xl font-bold text-slate-950 tracking-tight"><?php echo $__env->yieldContent('header'); ?></h1>
            </div>
        <?php endif; ?>

        <?php if(session('success')): ?>
            <div class="mb-6 rounded-md border border-emerald-200 border-l-4 border-l-emerald-600 bg-white px-4 py-3 text-sm text-slate-800 flex items-center justify-between shadow-sm print:hidden">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="font-medium"><?php echo e(session('success')); ?></span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-slate-400 hover:text-slate-800 font-semibold text-base leading-none px-1.5 py-0.5 rounded transition">&times;</button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="mb-6 rounded-md border border-red-200 border-l-4 border-l-red-600 bg-white px-4 py-3 text-sm text-red-900 flex items-center justify-between shadow-sm print:hidden">
                <span class="font-medium"><?php echo e(session('error')); ?></span>
                <button type="button" onclick="this.parentElement.remove()" class="text-slate-400 hover:text-slate-800 font-semibold text-base leading-none px-1.5 py-0.5 rounded transition">&times;</button>
            </div>
        <?php endif; ?>

        <?php if(session('sos_sent')): ?>
            <div class="mb-6 rounded-md border border-red-700 bg-red-700 text-white px-4 py-3 text-sm font-semibold shadow-sm print:hidden">
                <?php echo e(session('sos_sent')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="mb-6 rounded-md border border-red-200 border-l-4 border-l-red-600 bg-white px-4 py-3.5 text-sm text-slate-800 shadow-sm print:hidden">
                <div class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                    </svg>
                    <div class="flex-1">
                        <div class="font-semibold text-red-800 mb-1">Periksa kembali input berikut:</div>
                        <ul class="space-y-0.5 text-xs text-slate-700">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>— <?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                    <button type="button" onclick="this.closest('.mb-6').remove()" class="text-slate-400 hover:text-slate-800 font-semibold text-base leading-none px-1.5 py-0.5 rounded transition">&times;</button>
                </div>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php if (! (request()->routeIs('map.*', 'map'))): ?>
        <footer class="border-t border-slate-200 bg-white mt-12 print:hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                <div>
                    <span class="font-semibold text-slate-800">SiagaKampus Tel-U</span>
                    <span class="mx-2 text-slate-300">|</span>
                    <span>Sistem Informasi Mitigasi Banjir Kampus Telkom University</span>
                </div>
                <div class="text-slate-400">Modul Zona &amp; Rute Banjir, Tim Lapangan</div>
            </div>
        </footer>
    <?php endif; ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Zona & Rute Banjir, Tim Lapangan - PPL\TubesPPL-AB-4805\TubesPPL-AB-4805\siagakampus-app\resources\views/layouts/siagakampus.blade.php ENDPATH**/ ?>