<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Sistem Inventaris - Toko Pak Cik & Mas Aimar</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700&family=Inter:wght@400;500;600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-primary-fixed": "#00174b",
                        "outline": "#76777d",
                        "outline-variant": "#c6c6cd",
                        "error-container": "#ffdad6",
                        "error": "#ba1a1a",
                        "primary": "#000000",
                        "primary-container": "#00174b",
                        "background": "#f7f9fb",
                        "on-surface": "#191c1e",
                        "on-surface-variant": "#45464d",
                        "on-primary": "#ffffff",
                        "surface-container-highest": "#e0e3e5",
                        "surface": "#f7f9fb",
                        "on-error": "#ffffff",
                        "surface-container-low": "#f2f4f6",
                    },
                    "fontFamily": {
                        "headline": ["Plus Jakarta Sans"],
                        "body": ["Manrope"],
                        "label": ["Inter"],
                        "poppins": ["Poppins"]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .sidebar-gradient { background: linear-gradient(to bottom, #00174b 0%, #000a21 100%); }
    </style>
</head>
<body class="bg-background text-on-surface">

    <aside class="h-screen w-64 fixed left-0 top-0 overflow-y-auto sidebar-gradient shadow-2xl flex flex-col py-8 px-4 z-50">
        <div class="mb-10 px-2">
            <h1 class="text-white font-['Plus_Jakarta_Sans'] font-extrabold uppercase tracking-widest text-sm">Toko Pak Cik</h1>
            <p class="text-slate-400 font-['Plus_Jakarta_Sans'] font-bold text-lg tracking-tight">& Mas Aimar</p>
        </div>
        <nav class="flex-1 space-y-2">
            <a class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:text-white transition-all duration-300 hover:bg-white/5 rounded-lg group scale-[0.98] active:scale-95" href="#">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-['Plus_Jakarta_Sans'] font-medium">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 bg-white/10 text-white rounded-lg font-semibold transition-all duration-300 group scale-[0.98] active:scale-95" href="{{ route('products.index') }}">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
                <span class="font-['Plus_Jakarta_Sans'] font-medium">Inventory</span>
            </a>
        </nav>
        
        <div class="mt-auto pt-6 border-t border-white/10 px-2">
            <div class="flex items-center justify-between gap-3">
                
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="w-10 h-10 rounded-full overflow-hidden bg-white/10 shrink-0">
                        <img alt="Admin" class="w-full h-full object-cover" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=0D8ABC&color=fff"/>
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                        <p class="text-[10px] text-slate-400 truncate">Administrator</p>
                    </div>
                </div>

                <a href="{{ route('logout') }}" class="p-2 text-slate-400 hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-all duration-200 group" title="Keluar dari Sistem">
                    <span class="material-symbols-outlined text-xl group-hover:scale-110 transition-transform">logout</span>
                </a>

            </div>
        </div>
    </aside>

    <header class="fixed top-0 right-0 w-[calc(100%-16rem)] h-16 z-40 bg-[#f7f9fb]/80 backdrop-blur-xl flex items-center justify-between px-8 border-b border-outline-variant/10">
        <div class="flex items-center gap-4 flex-1">
            <div class="relative w-full max-w-md">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">search</span>
                <input class="w-full bg-surface-container-low border-none focus:ring-0 rounded-lg pl-10 pr-4 py-2 text-sm font-['Manrope']" placeholder="Search product name or SKU..." type="text"/>
            </div>
        </div>
    </header>

    <main class="ml-64 pt-20 px-8 pb-12 min-h-screen">
        @if(session('success'))
            <div class="mb-4 bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>