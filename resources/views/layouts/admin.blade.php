<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'অ্যাডমিন প্যানেল') - {{ $siteSettings['site_name'] ?? 'TISTA INTERNATIONAL' }}</title>
    @if(!empty($siteSettings['site_logo']))
        <link rel="icon" href="{{ asset($siteSettings['site_logo']) }}">
        <link rel="shortcut icon" href="{{ asset($siteSettings['site_logo']) }}">
        <link rel="apple-touch-icon" href="{{ asset($siteSettings['site_logo']) }}">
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
    <div id="admin-drawer-backdrop" onclick="closeAdminDrawer()" class="fixed inset-0 z-40 bg-black/60 opacity-0 pointer-events-none transition-opacity duration-300 md:hidden"></div>

    <!-- Responsive Sidebar (Fixed Slide-In Drawer on Mobile, Static Sidebar on Desktop) -->
    <aside id="admin-sidebar" class="fixed md:static inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-[#064e2b] to-[#042d18] text-emerald-100 flex-shrink-0 flex flex-col border-r-2 border-amber-400/60 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-out">
        <div class="p-4 border-b border-emerald-800 flex items-center justify-between gap-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                @if(!empty($siteSettings['site_logo']))
                    <img src="{{ asset($siteSettings['site_logo']) }}" alt="Logo" class="h-10 w-auto max-w-[170px] object-contain">
                @else
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-300 to-amber-500 text-[#053b1f] font-extrabold flex items-center justify-center shadow flex-shrink-0">
                        {{ strtoupper(substr($siteSettings['site_name'] ?? 'T', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="font-bold text-amber-300 text-sm tracking-wide truncate">{{ $siteSettings['site_name'] ?? 'TISTA INTERNATIONAL' }}</div>
                        <div class="text-xs text-emerald-300">অ্যাডমিন প্যানেল</div>
                    </div>
                @endif
            </a>
            <button type="button" onclick="closeAdminDrawer()" class="md:hidden w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xl flex items-center justify-center flex-shrink-0">&times;</button>
        </div>

        <nav class="flex-1 overflow-y-auto p-4 space-y-1 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-amber-400 text-[#053b1f] font-bold shadow' : 'hover:bg-emerald-800/70' }}">ড্যাশবোর্ড</a>
            <a href="{{ route('admin.settings.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.settings.*') ? 'bg-amber-400 text-[#053b1f] font-bold shadow' : 'hover:bg-emerald-800/70' }}">লোগো, ফুটার ও সেটিংস</a>
            <a href="{{ route('admin.sliders.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.sliders.*') ? 'bg-amber-400 text-[#053b1f] font-bold shadow' : 'hover:bg-emerald-800/70' }}">স্লাইডার ম্যানেজমেন্ট</a>
            <a href="{{ route('admin.offers.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.offers.*') ? 'bg-amber-400 text-[#053b1f] font-bold shadow' : 'hover:bg-emerald-800/70' }}">স্পেশাল অফার ইমেজ</a>
            <a href="{{ route('admin.packages.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.packages.*') ? 'bg-amber-400 text-[#053b1f] font-bold shadow' : 'hover:bg-emerald-800/70' }}">আমাদের প্যাকেজ (কার্ড আপলোড)</a>
            <a href="{{ route('admin.cards.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.cards.*') ? 'bg-amber-400 text-[#053b1f] font-bold shadow' : 'hover:bg-emerald-800/70' }}">অটো কার্ড নাম্বার জেনারেটর</a>
            <a href="{{ route('admin.users.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-amber-400 text-[#053b1f] font-bold shadow' : 'hover:bg-emerald-800/70' }}">কাস্টমার ও ইউজার তালিকা</a>
            <a href="{{ route('admin.agents.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.agents.*') ? 'bg-amber-400 text-[#053b1f] font-bold shadow' : 'hover:bg-emerald-800/70' }}">এজেন্ট পয়েন্ট তৈরি ও তালিকা</a>
            <a href="{{ route('admin.suppliers.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.suppliers.*') ? 'bg-amber-400 text-[#053b1f] font-bold shadow' : 'hover:bg-emerald-800/70' }}">সাপ্লাইয়ার তৈরি ও তালিকা</a>
            <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-amber-400 text-[#053b1f] font-bold shadow' : 'hover:bg-emerald-800/70' }}">মালের ক্যাটাগরি</a>
            <a href="{{ route('admin.foods.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.foods.*') ? 'bg-amber-400 text-[#053b1f] font-bold shadow' : 'hover:bg-emerald-800/70' }}">খাদ্যপণ্য অনুমোদন ও ডিসপ্যাচ</a>
            <a href="{{ route('admin.accounts.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.accounts.*') ? 'bg-amber-400 text-[#053b1f] font-bold shadow' : 'hover:bg-emerald-800/70' }}">সাপ্লাইয়ার ও এজেন্ট হিসাব</a>
            <a href="{{ route('admin.payment-settings.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.payment-settings.*') ? 'bg-amber-400 text-[#053b1f] font-bold shadow' : 'hover:bg-emerald-800/70' }}">পেমেন্ট ও অ্যাডভান্স সেটিংস</a>
            <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-amber-400 text-[#053b1f] font-bold shadow' : 'hover:bg-emerald-800/70' }}">কাস্টমার অর্ডারসমূহ</a>
            <a href="{{ route('admin.applications.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.applications.*') ? 'bg-amber-400 text-[#053b1f] font-bold shadow' : 'hover:bg-emerald-800/70' }}">চিকিৎসা, শিক্ষা ও বিদেশ আবেদন</a>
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
                <button type="button" onclick="openAdminDrawer()" class="md:hidden p-2 rounded-lg bg-[#064e2b] text-amber-300 hover:bg-[#0a5c2e] transition flex-shrink-0" aria-label="Open admin menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-base sm:text-xl font-bold text-[#064e2b] truncate">@yield('page_title', 'অ্যাডমিন ড্যাশবোর্ড')</h1>
            </div>
            <div class="flex items-center gap-2 sm:gap-3 text-xs sm:text-sm flex-shrink-0">
                <span class="hidden sm:inline text-slate-600">{{ auth()->user()->name }}</span>
                <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-900 border border-amber-300 text-xs font-bold">Admin</span>
            </div>
        </header>

        <div class="p-4 sm:p-6 space-y-6 flex-1">
            @yield('content')
        </div>
    </div>

    <!-- Admin Drawer & Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        function openAdminDrawer() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-drawer-backdrop');
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('opacity-0', 'pointer-events-none');
            document.body.classList.add('overflow-hidden');
        }
        function closeAdminDrawer() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-drawer-backdrop');
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('opacity-0', 'pointer-events-none');
            document.body.classList.remove('overflow-hidden');
        }

        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: "toast-top-right",
            timeOut: "4500"
        };
        @if(session('success'))
            toastr.success(@json(session('success')));
        @endif
        @if(session('error'))
            toastr.error(@json(session('error')));
        @endif
        @if($errors->any())
            @foreach($errors->all() as $error)
                toastr.error(@json($error));
            @endforeach
        @endif
    </script>
</body>
</html>
