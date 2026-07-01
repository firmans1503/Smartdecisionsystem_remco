<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartDecisionSystem - <?php echo $__env->yieldContent('title'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Animasi sidebar geser */
        #sidebar {
            transition: width 0.3s ease, opacity 0.3s ease;
            overflow: hidden;
        }
        #sidebar.collapsed {
            width: 0 !important;
            opacity: 0;
        }
        /* Animasi fade-in */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeIn {
            animation: fadeIn 0.5s ease-out forwards;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">

        
        <aside id="sidebar" class="w-64 bg-blue-600 text-white flex-shrink-0 flex flex-col shadow-2xl relative z-20">
            
            <div class="px-4 py-3 flex items-center gap-3 border-b border-white/10 mb-1">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo" class="w-12 h-12 object-contain rounded-full bg-white shadow-md p-1">
                <div class="flex flex-col">
                    <span class="text-[11px] font-black text-white uppercase leading-tight tracking-wide">
                        PT Remco Rubber<br>Indonesia
                    </span>
                    <span class="text-[8px] font-bold text-blue-200 mt-0.5 uppercase tracking-widest">
                        (SDQ) PALEMBANG
                    </span>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto px-4 pb-4 space-y-2.5">
                <?php if(Auth::check()): ?>
                    <?php if(Auth::user()->role === 'admin'): ?>
                        <!-- Menu Admin -->
                        <div class="px-4 mt-5 mb-2 text-[9px] font-black text-blue-200 uppercase tracking-widest">Utama</div>
                        <a href="<?php echo e(url('/admin')); ?>" class="block px-4 py-2.5 text-sm rounded-lg hover:bg-blue-700 transition <?php echo e(request()->is('admin') ? 'bg-white text-blue-600 font-bold shadow-md' : 'text-blue-50'); ?>">Dashboard</a>
                        
                        <div class="px-4 mt-5 mb-2 text-[9px] font-black text-blue-200 uppercase tracking-widest">Master Data</div>
                        <a href="<?php echo e(url('/admin/users')); ?>" class="block px-4 py-2.5 text-sm rounded-lg hover:bg-blue-700 transition <?php echo e(request()->is('admin/users') ? 'bg-white text-blue-600 font-bold shadow-md' : 'text-blue-50'); ?>">Kelola Pengguna</a>
                        <a href="<?php echo e(url('/admin/pemasok')); ?>" class="block px-4 py-2.5 text-sm rounded-lg hover:bg-blue-700 transition <?php echo e(request()->is('admin/pemasok') ? 'bg-white text-blue-600 font-bold shadow-md' : 'text-blue-50'); ?>">Data Pemasok</a>
                        <a href="<?php echo e(url('/admin/kriteria')); ?>" class="block px-4 py-2.5 text-sm rounded-lg hover:bg-blue-700 transition <?php echo e(request()->is('admin/kriteria') ? 'bg-white text-blue-600 font-bold shadow-md' : 'text-blue-50'); ?>">Kriteria & Bobot</a>
                        
                        <div class="px-4 mt-5 mb-2 text-[9px] font-black text-blue-200 uppercase tracking-widest">Operasional</div>
                        <a href="<?php echo e(url('/admin/transaksi')); ?>" class="block px-4 py-2.5 text-sm rounded-lg hover:bg-blue-700 transition <?php echo e(request()->is('admin/transaksi') ? 'bg-white text-blue-600 font-bold shadow-md' : 'text-blue-50'); ?>">Data Transaksi</a>
                        
                        <div class="px-4 mt-5 mb-2 text-[9px] font-black text-blue-200 uppercase tracking-widest">Laporan</div>
                        <a href="<?php echo e(url('/laporan/evaluasi')); ?>" class="block px-4 py-2.5 text-sm rounded-lg hover:bg-blue-700 transition <?php echo e(request()->is('laporan/evaluasi') ? 'bg-white text-blue-600 font-bold shadow-md' : 'text-blue-50'); ?>">Evaluasi Pemasok</a>
                        <a href="<?php echo e(url('/laporan/arsip')); ?>" class="block px-4 py-2.5 text-sm rounded-lg hover:bg-blue-700 transition <?php echo e(request()->is('laporan/arsip*') ? 'bg-white text-blue-600 font-bold shadow-md' : 'text-blue-50'); ?>">Arsip</a>

                    <?php elseif(Auth::user()->role === 'timbangan'): ?>
                        <!-- Menu Juru Timbang -->
                        <div class="px-4 mt-5 mb-2 text-[9px] font-black text-blue-200 uppercase tracking-widest">Utama</div>
                        <a href="<?php echo e(url('/timbangan/dashboard')); ?>" class="block px-4 py-2.5 text-sm rounded-lg hover:bg-blue-700 transition <?php echo e(request()->is('timbangan/dashboard') ? 'bg-white text-blue-600 font-bold shadow-md' : 'text-blue-50'); ?>">Dashboard Visual</a>
                        
                        <div class="px-4 mt-5 mb-2 text-[9px] font-black text-blue-200 uppercase tracking-widest">Operasional</div>
                        <a href="<?php echo e(url('/timbangan/input')); ?>" class="block px-4 py-2.5 text-sm rounded-lg hover:bg-blue-700 transition <?php echo e(request()->is('timbangan/input') ? 'bg-white text-blue-600 font-bold shadow-md' : 'text-blue-50'); ?>">Input Transaksi Harian</a>
                        <a href="<?php echo e(url('/timbangan/riwayat')); ?>" class="block px-4 py-2.5 text-sm rounded-lg hover:bg-blue-700 transition <?php echo e(request()->is('timbangan/riwayat') ? 'bg-white text-blue-600 font-bold shadow-md' : 'text-blue-50'); ?>">Riwayat Transaksi</a>
                        
                        <div class="px-4 mt-5 mb-2 text-[9px] font-black text-blue-200 uppercase tracking-widest">Informasi</div>
                        <a href="<?php echo e(url('/timbangan/pemasok')); ?>" class="block px-4 py-2.5 text-sm rounded-lg hover:bg-blue-700 transition <?php echo e(request()->is('timbangan/pemasok') ? 'bg-white text-blue-600 font-bold shadow-md' : 'text-blue-50'); ?>">Daftar Pemasok</a>

                    <?php elseif(Auth::user()->role === 'pembelian' || Auth::user()->role === 'pimpinan'): ?>
                        <!-- Menu Pembelian & Pimpinan -->
                        <div class="px-4 mt-5 mb-2 text-[9px] font-black text-blue-200 uppercase tracking-widest">Utama</div>
                        <a href="<?php echo e(url('/' . Auth::user()->role)); ?>" class="block px-4 py-2.5 text-sm rounded-lg hover:bg-blue-700 transition <?php echo e(request()->is(Auth::user()->role) ? 'bg-white text-blue-600 font-bold shadow-md' : 'text-blue-50'); ?>">Dashboard</a>
                        
                        <div class="px-4 mt-5 mb-2 text-[9px] font-black text-blue-200 uppercase tracking-widest">Pemantauan</div>
                        <a href="<?php echo e(url('/timbangan/riwayat')); ?>" class="block px-4 py-2.5 text-sm rounded-lg hover:bg-blue-700 transition <?php echo e(request()->is('timbangan/riwayat') ? 'bg-white text-blue-600 font-bold shadow-md' : 'text-blue-50'); ?>">Riwayat Transaksi</a>
                        
                        <div class="px-4 mt-5 mb-2 text-[9px] font-black text-blue-200 uppercase tracking-widest">Evaluasi & Penilaian</div>
                        <a href="<?php echo e(url('/laporan/evaluasi')); ?>" class="block px-4 py-2.5 text-sm rounded-lg hover:bg-blue-700 transition <?php echo e(request()->is('laporan/evaluasi') ? 'bg-white text-blue-600 font-bold shadow-md' : 'text-blue-50'); ?>">Hitung Pemeringkatan</a>
                        <a href="<?php echo e(url('/laporan/arsip')); ?>" class="block px-4 py-2.5 text-sm rounded-lg hover:bg-blue-700 transition <?php echo e(request()->is('laporan/arsip*') ? 'bg-white text-blue-600 font-bold shadow-md' : 'text-blue-50'); ?>">Arsip</a>
                    <?php endif; ?>
                <?php else: ?>
                    <?php echo $__env->yieldContent('sidebar-menu'); ?>
                <?php endif; ?>
                
                <div class="pt-4 mt-auto mb-2">
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full py-1.5 px-4 rounded-lg text-white hover:bg-red-600 transition border border-white/20 text-center text-xs font-bold uppercase tracking-widest">
                            LOGOUT SYSTEM
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        
        <div class="flex-1 flex flex-col overflow-hidden">

            
            <header class="bg-white shadow-sm h-16 flex items-center justify-between px-4 md:px-8 z-10">
                <div class="flex items-center gap-3">
                    
                    <button id="toggle-btn" onclick="toggleSidebar()"
                        class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-800 transition-all focus:outline-none"
                        title="Sembunyikan / Tampilkan Menu">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h2 class="text-gray-700 font-semibold uppercase tracking-wider text-sm md:text-base">
                        <?php echo $__env->yieldContent('header', 'PT Remco Rubber Indonesia (SDQ)'); ?>
                    </h2>
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-sm text-gray-500 italic hidden md:inline">PT. Remco Rubber</span>
                    <div class="flex items-center gap-2 cursor-pointer group">
                        <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-xs font-bold text-white">
                            <?php echo e(Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 1)) : 'U'); ?>

                        </div>
                        <span class="text-sm text-gray-700 font-medium hidden md:inline">
                            <?php echo e(Auth::check() ? ucfirst(Auth::user()->name) : 'User'); ?>

                        </span>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 md:p-8 animate-fadeIn">
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <script>
        let sidebarOpen = true;

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebarOpen = !sidebarOpen;

            if (sidebarOpen) {
                sidebar.classList.remove('collapsed');
            } else {
                sidebar.classList.add('collapsed');
            }
        }
    </script>
</body>
</html><?php /**PATH D:\laragon\www\SmartDecisionSystemm\resources\views/layouts/app.blade.php ENDPATH**/ ?>