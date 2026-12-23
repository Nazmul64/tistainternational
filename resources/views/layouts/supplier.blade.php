<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'সাপ্লাইয়ার ড্যাশবোর্ড') - {{ $siteSettings['site_name'] ?? 'TISTA INTERNATIONAL' }}</title>
    @if(!empty($siteSettings['site_logo']))
        <link rel="icon" href="{{ asset($siteSettings['site_logo']) }}">
        <link rel="shortcut icon" href="{{ asset($siteSettings['site_logo']) }}">
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        body { font-family: 'Hind Siliguri', 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#fffdf7] text-slate-800 min-h-screen flex">
    <!-- Mobile Backdrop -->
    <div id="sup-drawer-backdrop" onclick="closeSupDrawer()" class="fixed inset-0 z-40 bg-black/60 opacity-0 pointer-events-none transition-opacity duration-300 md:hidden"></div>

    <!-- Dedicated Supplier Sidebar -->
    <aside id="sup-sidebar" class="fixed md:static inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-[#064e2b] to-[#042d18] text-emerald-100 flex-shrink-0 flex flex-col border-r-2 border-amber-400/60 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-out">
        <div class="p-4 border-b border-emerald-800 flex items-center justify-between gap-2">
            <a href="{{ route('supplier.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                @if(!empty($siteSettings['site_logo']))
                    <img src="{{ asset($siteSettings['site_logo']) }}" alt="Logo" class="h-10 w-auto max-w-[170px] object-contain">
                @else
                    <div class="w-10 h-10 rounded-full bg-amber-400 text-[#053b1f] font-extrabold flex items-center justify-center shadow">S</div>
                    <div>
                        <div class="font-bold text-amber-300 text-sm">সাপ্লাইয়ার প্যানেল</div>
                        <div class="text-xs text-emerald-300">{{ $siteSettings['site_name'] ?? 'TISTA' }}</div>
                    </div>
                @endif
            </a>
            <button type="button" onclick="closeSupDrawer()" class="md:hidden w-8 h-8 rounded-lg bg-white/10 text-white text-xl flex items-center justify-center">&times;</button>
        </div>

        <nav class="flex-1 overflow-y-auto p-4 space-y-1 text-sm">
            <a href="{{ route('supplier.dashboard') }}" class="block px-3 py-2.5 rounded-lg bg-amber-400 text-[#053b1f] font-bold shadow">সাপ্লাইয়ার ড্যাশবোর্ড</a>
            <a href="#supply-form" onclick="closeSupDrawer()" class="block px-3 py-2.5 rounded-lg hover:bg-emerald-800/70">নতুন মাল সাবমিট করুন</a>
            <a href="#submitted-list" onclick="closeSupDrawer()" class="block px-3 py-2.5 rounded-lg hover:bg-emerald-800/70">আমার সাবমিটকৃত মাল</a>
            <a href="#dispatch-history" onclick="closeSupDrawer()" class="block px-3 py-2.5 rounded-lg hover:bg-emerald-800/70">এজেন্ট পয়েন্ট ডিসপ্যাচ</a>
        </nav>

        <div class="p-4 border-t border-emerald-800 space-y-2">
            <a href="{{ route('home') }}" class="block text-center px-3 py-2 rounded-lg bg-emerald-800 hover:bg-emerald-700 text-amber-200 text-xs font-semibold">ওয়েবসাইট দেখুন</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full px-3 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold">লগআউট</button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b-2 border-amber-300/60 px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3 shadow-sm sticky top-0 z-30">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="openSupDrawer()" class="md:hidden p-2 rounded-lg bg-[#064e2b] text-amber-300 hover:bg-[#0a5c2e] transition flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-base sm:text-xl font-bold text-[#064e2b] truncate">@yield('page_title', 'সাপ্লাইয়ার ড্যাশবোর্ড')</h1>
            </div>
            <div class="flex items-center gap-2 text-xs sm:text-sm flex-shrink-0">
                <span class="hidden sm:inline text-slate-600">{{ auth()->user()->business_name ?: auth()->user()->name }}</span>
                <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-900 border border-amber-300 text-xs font-bold">Supplier</span>
            </div>
        </header>

        <div class="p-4 sm:p-6 space-y-6 flex-1">
            @yield('content')
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        function openSupDrawer() {
            document.getElementById('sup-sidebar').classList.remove('-translate-x-full');
            document.getElementById('sup-drawer-backdrop').classList.remove('opacity-0', 'pointer-events-none');
            document.body.classList.add('overflow-hidden');
        }
        function closeSupDrawer() {
            document.getElementById('sup-sidebar').classList.add('-translate-x-full');
            document.getElementById('sup-drawer-backdrop').classList.add('opacity-0', 'pointer-events-none');
            document.body.classList.remove('overflow-hidden');
        }
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4500" };
        @if(session('success')) toastr.success(@json(session('success'))); @endif
        @if(session('error')) toastr.error(@json(session('error'))); @endif
        @if($errors->any())
            @foreach($errors->all() as $error) toastr.error(@json($error)); @endforeach
        @endif
    </script>
</body>
</html>
