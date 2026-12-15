<!DOCTYPE html>
<html lang="en" class="h-full bg-[#f5f5f7]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Sellorax Console</title>
    
    <!-- Favicon & PWA -->
    <link rel="icon" type="image/png" href="{{ asset('sellorax_logo.png') }}">
    @include('admin.partials.pwa-head')
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        apple: {
                            blue: '#0071e3',
                            text: '#1d1d1f',
                            subtle: '#86868b',
                            border: '#e5e5ea',
                        },
                        primary: '#055333',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        headline: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        };
    </script>
</head>
<body class="h-full flex items-center justify-center p-4 antialiased text-apple-text font-sans">

    <div class="w-full max-w-md">
        
        <!-- Brand Header with Official Sellorax Logo -->
        <div class="text-center mb-6 space-y-3">
            <div class="flex items-center justify-center">
                <img src="{{ asset('sellorax_logo.png') }}" onerror="this.onerror=null;this.src='{{ asset('sellorax_logo.jpg') }}';" alt="Sellorax Official Logo" class="h-14 sm:h-16 w-auto max-w-[240px] object-contain drop-shadow-sm transition-transform hover:scale-105" />
            </div>
            <div>
                <h1 class="font-headline text-xl sm:text-2xl font-extrabold text-apple-text tracking-tight flex items-center justify-center gap-1.5">
                    <span>Admin Operations Console</span>
                </h1>
                <p class="text-xs text-apple-subtle mt-0.5">Enter your verified phone number and password to sign in</p>
            </div>
        </div>

        <!-- Login Card -->
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl p-7 border border-apple-border shadow-xl space-y-5">
            
            @if(session('error'))
            <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">error</span>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @if(session('success'))
            <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Phone Field -->
                <div>
                    <label class="block text-xs font-bold font-headline text-slate-700 mb-1.5 uppercase tracking-wider">
                        Phone Number
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">phone_iphone</span>
                        <input type="text" name="phone" value="{{ old('phone', '') }}" required placeholder="9876543210" class="w-full pl-11 pr-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-semibold text-apple-text focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20 transition-all font-mono" />
                    </div>
                </div>

                <!-- Password Field -->
                <div>
                    <label class="block text-xs font-bold font-headline text-slate-700 mb-1.5 uppercase tracking-wider">
                        Password
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">lock</span>
                        <input type="password" name="password" value="" required placeholder="123456" class="w-full pl-11 pr-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-semibold text-apple-text focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20 transition-all" />
                    </div>
                </div>

                <div class="p-3 rounded-xl bg-slate-100 border border-slate-200/60 text-[11px] text-slate-600 flex items-center justify-between">
                   
                </div>

                <!-- Sign In Button -->
                <button type="submit" class="w-full py-3.5 rounded-2xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-sm transition-all shadow-md active:scale-95 flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">login</span>
                    <span>Sign In to Console</span>
                </button>
            </form>

        </div>

        <div class="text-center mt-5 space-y-3">
            <button type="button" onclick="openSelloraxInstallModal()" class="pwa-install-trigger hidden mx-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white hover:bg-emerald-50 text-primary border border-emerald-200 font-headline font-bold text-xs shadow-xs transition-all">
                <span class="material-symbols-outlined text-[16px]">install_mobile</span>
                <span>Install Sellorax Admin App</span>
            </button>
            <div class="text-xs text-apple-subtle font-medium">
                &copy; {{ date('Y') }} Sellorax India • Chennai Operations Console
            </div>
        </div>

    </div>

    @include('admin.partials.pwa-install-prompt')
</body>
</html>
