<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Login | Toko Pak Cik & Mas Aimar</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary-container": "#00174b",
                        "on-primary-container": "#497cff",
                        "on-surface": "#191c1e",
                        "outline": "#76777d",
                        "surface-container-low": "#f2f4f6",
                    },
                    fontFamily: {
                        "headline": ["Plus Jakarta Sans"],
                        "body": ["Manrope"],
                        "label": ["Inter"]
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#f7f9fb] font-body text-[#191c1e]">
<main class="min-h-screen w-full flex items-center justify-center relative px-4">
    <div class="relative z-10 w-full max-w-md">
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center p-4 bg-primary-container rounded-xl shadow-2xl mb-6">
                <span class="material-symbols-outlined text-white text-3xl" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
            </div>
            <h1 class="font-headline text-3xl font-extrabold tracking-tight text-primary-container mb-1">
                Amba Stock
            </h1>
            <p class="font-label text-sm uppercase tracking-[0.2em] text-outline font-medium">Sistem Inventari Toko Pak Cik & Mas Aimar</p>
        </div>
        
        <div class="bg-white/80 backdrop-blur-xl rounded-xl shadow-xl border border-white/50 overflow-hidden">
            <div class="p-8 md:p-10">
                <form action="{{ route('login') }}" method="POST" class="space-y-6">
                    @csrf 
                    
                    <div class="space-y-2">
                        <label class="font-label text-xs font-semibold uppercase tracking-wider text-outline">Alamat Email</label>
                        <div class="relative group">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-on-primary-container transition-colors text-xl">person</span>
                            <input class="w-full bg-surface-container-low border-0 border-b-2 border-outline/20 py-3 pl-11 pr-4 focus:ring-0 focus:border-on-primary-container transition-all" name="email" placeholder="admin@toko.com" required type="email"/>
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label class="font-label text-xs font-semibold uppercase tracking-wider text-outline">Password</label>
                        <div class="relative group">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-on-primary-container transition-colors text-xl">lock</span>
                            <input class="w-full bg-surface-container-low border-0 border-b-2 border-outline/20 py-3 pl-11 pr-4 focus:ring-0 focus:border-on-primary-container transition-all" name="password" placeholder="••••••••" required type="password"/>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="remember" class="rounded border-outline/20 text-primary-container focus:ring-0">
                        <label for="remember" class="ml-2 text-sm text-outline">Ingat saya</label>
                    </div>
                    
                    <button class="w-full bg-primary-container hover:bg-on-primary-container text-white py-4 px-6 rounded-lg font-headline font-bold text-sm tracking-widest uppercase transition-all duration-300 flex items-center justify-center gap-2" type="submit">
                        Masuk ke Sistem &rarr;
                    </button>
                </form>

                <div class="mt-10">
                    <p class="text-center text-xs font-bold text-outline uppercase tracking-widest mb-4">Info Akses</p>
                    <div class="bg-surface-container-low/50 p-5 rounded-lg border border-outline/10 text-xs text-outline space-y-2">
                        <p><strong>Admin:</strong> admin@toko.com | Sandi: password123</p>
                    </div>
                </div>
            </div>
            <div class="bg-surface-container-low py-4 px-8 text-center text-[10px] text-outline">
                <p>&copy; 2026 Inventory Stock</p>
            </div>
        </div>
    </div>
</main>
</body>
</html>