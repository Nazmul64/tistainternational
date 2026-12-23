<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($siteSettings['site_name'] ?? 'TISTA INTERNATIONAL') . ' - সুস্থ জীবন, সমৃদ্ধ বাংলাদেশ')</title>
    @if(!empty($siteSettings['site_logo']))
        <link rel="icon" href="{{ asset($siteSettings['site_logo']) }}">
        <link rel="shortcut icon" href="{{ asset($siteSettings['site_logo']) }}">
        <link rel="apple-touch-icon" href="{{ asset($siteSettings['site_logo']) }}">
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        html, body { font-family: 'Hind Siliguri', 'Inter', sans-serif; overflow-x: clip; max-width: 100%; }
        .gold-gradient-text {
            background: linear-gradient(135deg, #fde047 0%, #eab308 45%, #fef08a 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .gold-btn {
            background: linear-gradient(135deg, #facc15 0%, #d97706 100%);
        }
        .gold-btn:hover {
            background: linear-gradient(135deg, #fde047 0%, #f59e0b 100%);
        }
    </style>
</head>
<body class="bg-[#fffdf7] text-slate-800 min-h-screen flex flex-col">
    <!-- Sticky Top Wrapper (Topbar + Main Navbar) -->
    <div class="sticky top-0 z-40 w-full">
    <!-- Dynamic Top Brand Ribbon with Marquee (Email hidden on mobile, shown in Drawer) -->
    <div class="bg-[#053b1f] text-white text-xs py-1.5 border-b border-amber-500/30">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex-1 min-w-0 overflow-hidden">
                <marquee behavior="scroll" direction="left" scrollamount="5" onmouseover="this.stop();" onmouseout="this.start();" class="font-semibold text-white block">
                    {{ $siteSettings['topbar_slogan'] ?? 'সুস্থ জীবন, সমৃদ্ধ বাংলাদেশ | মানুষের পাশে, সমাজের জন্য • Together for a Better Tomorrow' }}
                </marquee>
            </div>
            <div class="hidden lg:flex items-center gap-4 text-white flex-shrink-0">
                @if(!empty($siteSettings['topbar_email']))
                    <span class="text-white">{{ $siteSettings['topbar_email'] }}</span>
                @endif
                @if(!empty($siteSettings['topbar_website']))
                    <span class="text-white font-semibold">{{ $siteSettings['topbar_website'] }}</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <header class="bg-gradient-to-r from-[#064e2b] via-[#0a5c2e] to-[#064e2b] text-white shadow-xl border-b-2 border-amber-400/70">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between py-2.5 gap-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 min-w-0 flex-shrink-0">
                    @if(!empty($siteSettings['site_logo']))
                        <img src="{{ asset($siteSettings['site_logo']) }}" alt="{{ $siteSettings['site_name'] }}" class="h-11 sm:h-12 w-auto max-w-[180px] object-contain">
                    @else
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-300 via-yellow-400 to-amber-600 flex items-center justify-center text-[#064e2b] font-extrabold text-lg shadow-md border-2 border-white/60 flex-shrink-0">
                            {{ strtoupper(substr($siteSettings['site_name'] ?? 'T', 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="font-extrabold text-base sm:text-lg leading-tight tracking-wide gold-gradient-text truncate">{{ $siteSettings['site_name'] ?? 'TISTA INTERNATIONAL' }}</div>
                            <div class="text-[10px] sm:text-[11px] text-emerald-100 leading-tight truncate">{{ $siteSettings['site_tagline'] ?? '' }}</div>
                        </div>
                    @endif
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden lg:flex items-center gap-5 text-sm font-medium">
                    <a href="{{ route('home') }}#packages" class="hover:text-amber-300 transition">আমাদের প্যাকেজ</a>
                    <a href="{{ route('home') }}#offers" class="hover:text-amber-300 transition">স্পেশাল অফার</a>

                    <!-- Application Forms Dropdown -->
                    <div class="relative group">
                        <button type="button" class="flex items-center gap-1 hover:text-amber-300 transition py-2">
                            <span>আবেদন করুন</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="absolute left-0 top-full pt-1 w-64 hidden group-hover:block z-50">
                            <div class="bg-white text-slate-800 rounded-xl shadow-2xl border-2 border-amber-400/70 overflow-hidden py-1.5">
                                <a href="{{ route('apply.page', 'education') }}" class="block px-4 py-2.5 text-sm hover:bg-emerald-50 hover:text-[#064e2b] font-medium">বিনামূল্যে শিক্ষা সহায়তা আবেদন</a>
                                <a href="{{ route('apply.page', 'medical') }}" class="block px-4 py-2.5 text-sm hover:bg-emerald-50 hover:text-[#064e2b] font-medium">বিনামূল্যে চিকিৎসা সহায়তা আবেদন</a>
                                <a href="{{ route('apply.page', 'welfare') }}" class="block px-4 py-2.5 text-sm hover:bg-emerald-50 hover:text-[#064e2b] font-medium">সামাজিক কল্যাণ আবেদন</a>
                                <a href="{{ route('apply.page', 'overseas') }}" class="block px-4 py-2.5 text-sm hover:bg-amber-50 hover:text-amber-900 font-semibold border-t border-slate-100">বিদেশে কর্মসংস্থান ও স্কলারশিপ</a>
                                <a href="{{ route('register.supplier') }}" class="block px-4 py-2.5 text-sm hover:bg-emerald-50 hover:text-[#064e2b] font-semibold border-t border-slate-100">সাপ্লাইয়ার রেজিস্ট্রেশন</a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('home') }}#foods" class="hover:text-amber-300 transition">খাদ্যপণ্য</a>

                    <!-- About & Core Values Dropdown -->
                    <div class="relative group">
                        <button type="button" class="flex items-center gap-1 hover:text-amber-300 transition py-2">
                            <span>আমাদের সম্পর্কে</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="absolute left-0 top-full pt-1 w-56 hidden group-hover:block z-50">
                            <div class="bg-white text-slate-800 rounded-xl shadow-2xl border-2 border-amber-400/70 overflow-hidden py-1.5">
                                <a href="{{ route('about') }}#intro" class="block px-4 py-2.5 text-sm hover:bg-emerald-50 hover:text-[#064e2b] font-medium">প্রতিষ্ঠান পরিচিতি</a>
                                <a href="{{ route('about') }}#mission" class="block px-4 py-2.5 text-sm hover:bg-emerald-50 hover:text-[#064e2b] font-medium">আমাদের মিশন ও ভিশন</a>
                                <a href="{{ route('about') }}#values" class="block px-4 py-2.5 text-sm hover:bg-emerald-50 hover:text-[#064e2b] font-medium">আমাদের মূলনীতি (Core Values)</a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('home') }}#agents" class="hover:text-amber-300 transition">এজেন্ট পয়েন্ট</a>

                    @guest
                        <a href="{{ route('register.supplier') }}" class="hover:text-amber-300 transition">সাপ্লাইয়ার</a>
                        <a href="{{ route('register.customer') }}" class="px-4 py-2 rounded-lg gold-btn text-[#053b1f] font-bold shadow transition">রেজিস্ট্রেশন</a>
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg border border-amber-300/70 hover:bg-amber-400/15 text-amber-200 font-semibold transition">লগইন</a>
                    @else
                        <a href="{{ route('dashboard.redirect') }}" class="px-4 py-2 rounded-lg gold-btn text-[#053b1f] font-bold shadow transition">
                            ড্যাশবোর্ড ({{ auth()->user()->name }})
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">লগআউট</button>
                        </form>
                    @endguest
                </nav>

                <!-- Mobile Drawer Toggle Button (White) -->
                <button type="button" onclick="openMobileDrawer()" class="lg:hidden p-2 rounded-lg border border-white/70 text-white hover:bg-white/15 transition flex-shrink-0" aria-label="Open menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>
    </header>
    </div>

    <!-- Animated Slide-In Mobile Navigation Drawer -->
    <div id="mobile-drawer-backdrop" onclick="closeMobileDrawer()" class="fixed inset-0 z-50 bg-black/60 opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden"></div>
    <aside id="mobile-drawer" class="fixed top-0 right-0 z-50 h-full w-[260px] max-w-[85vw] box-border bg-gradient-to-b from-[#064e2b] to-[#042d18] text-white shadow-2xl border-l-2 border-amber-400/70 transform translate-x-full transition-transform duration-300 ease-out flex flex-col lg:hidden">
        <div class="px-3.5 py-3 border-b border-emerald-800 flex items-center justify-between gap-2">
            <div class="min-w-0 flex-1">
                @if(!empty($siteSettings['site_logo']))
                    <img src="{{ asset($siteSettings['site_logo']) }}" alt="{{ $siteSettings['site_name'] }}" class="h-8 w-auto max-w-[140px] object-contain">
                @else
                    <span class="font-extrabold text-amber-300 text-sm tracking-wide truncate block">{{ $siteSettings['site_name'] ?? 'TISTA INTERNATIONAL' }}</span>
                @endif
            </div>
            <button type="button" onclick="closeMobileDrawer()" class="w-8 h-8 rounded-lg bg-white/15 hover:bg-white/25 text-white text-xl font-bold flex items-center justify-center flex-shrink-0">&times;</button>
        </div>

        <div class="flex-1 overflow-y-auto p-4 space-y-2 text-sm">
            <a href="{{ route('home') }}#packages" onclick="closeMobileDrawer()" class="block px-3 py-2 rounded-lg hover:bg-emerald-800/70">আমাদের প্যাকেজ</a>
            <a href="{{ route('home') }}#offers" onclick="closeMobileDrawer()" class="block px-3 py-2 rounded-lg hover:bg-emerald-800/70">স্পেশাল অফার</a>
            <a href="{{ route('home') }}#foods" onclick="closeMobileDrawer()" class="block px-3 py-2 rounded-lg hover:bg-emerald-800/70">খাদ্যপণ্য</a>
            <a href="{{ route('home') }}#agents" onclick="closeMobileDrawer()" class="block px-3 py-2 rounded-lg hover:bg-emerald-800/70">এজেন্ট পয়েন্ট</a>

            <!-- Mobile Accordion: আবেদন করুন -->
            <div class="border-t border-emerald-800/80 pt-2">
                <button type="button" onclick="toggleDrawerSub('drawer-apply')" class="w-full flex items-center justify-between px-3 py-2 rounded-lg bg-emerald-900/60 text-amber-300 font-bold">
                    <span>আবেদন করুন</span>
                    <span>▾</span>
                </button>
                <div id="drawer-apply" class="hidden pl-4 mt-1 space-y-1 text-emerald-100">
                    <a href="{{ route('apply.page', 'education') }}" class="block py-1.5 hover:text-amber-300">• শিক্ষা সহায়তা আবেদন</a>
                    <a href="{{ route('apply.page', 'medical') }}" class="block py-1.5 hover:text-amber-300">• চিকিৎসা সহায়তা আবেদন</a>
                    <a href="{{ route('apply.page', 'welfare') }}" class="block py-1.5 hover:text-amber-300">• সামাজিক কল্যাণ আবেদন</a>
                    <a href="{{ route('apply.page', 'overseas') }}" class="block py-1.5 hover:text-amber-300">• বিদেশে কর্মসংস্থান ও স্কলারশিপ</a>
                    <a href="{{ route('register.supplier') }}" class="block py-1.5 hover:text-amber-300">• সাপ্লাইয়ার রেজিস্ট্রেশন</a>
                </div>
            </div>

            <!-- Mobile Accordion: আমাদের সম্পর্কে ও মূলনীতি -->
            <div class="pt-1">
                <button type="button" onclick="toggleDrawerSub('drawer-about')" class="w-full flex items-center justify-between px-3 py-2 rounded-lg bg-emerald-900/60 text-amber-300 font-bold">
                    <span>আমাদের সম্পর্কে ও মূলনীতি</span>
                    <span>▾</span>
                </button>
                <div id="drawer-about" class="hidden pl-4 mt-1 space-y-1 text-emerald-100">
                    <a href="{{ route('about') }}#intro" class="block py-1.5 hover:text-amber-300">• প্রতিষ্ঠান পরিচিতি</a>
                    <a href="{{ route('about') }}#mission" class="block py-1.5 hover:text-amber-300">• আমাদের মিশন ও ভিশন</a>
                    <a href="{{ route('about') }}#values" class="block py-1.5 hover:text-amber-300">• আমাদের মূলনীতি (Core Values)</a>
                </div>
            </div>

            <!-- Contact Info inside Mobile Drawer -->
            <div class="mt-4 pt-3 border-t border-emerald-800/80 text-xs text-emerald-200 space-y-1 px-2">
                @if(!empty($siteSettings['topbar_email']))
                    <div>ইমেইল: <span class="text-amber-300">{{ $siteSettings['topbar_email'] }}</span></div>
                @endif
                @if(!empty($siteSettings['topbar_website']))
                    <div>ওয়েবসাইট: <span class="text-amber-300">{{ $siteSettings['topbar_website'] }}</span></div>
                @endif
                @if(!empty($siteSettings['contact_phone']))
                    <div>ফোন: <span class="text-amber-300">{{ $siteSettings['contact_phone'] }}</span></div>
                @endif
            </div>
        </div>

        <div class="p-4 border-t border-emerald-800 space-y-2">
            @guest
                <a href="{{ route('register.customer') }}" class="block text-center py-2 rounded-lg gold-btn text-[#053b1f] font-bold text-sm">কাস্টমার রেজিস্ট্রেশন</a>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('register.supplier') }}" class="text-center py-2 rounded-lg bg-emerald-800 text-white text-xs font-semibold">সাপ্লাইয়ার</a>
                    <a href="{{ route('login') }}" class="text-center py-2 rounded-lg border border-amber-400 text-amber-200 text-xs font-semibold">লগইন</a>
                </div>
            @else
                <a href="{{ route('dashboard.redirect') }}" class="block text-center py-2 rounded-lg gold-btn text-[#053b1f] font-bold text-sm">ড্যাশবোর্ড ({{ auth()->user()->name }})</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold">লগআউট</button>
                </form>
            @endguest
        </div>
    </aside>

    <main class="flex-1 w-full overflow-x-hidden">
        @yield('content')
    </main>

    <!-- Dynamic Footer (All Texts Crisp White) -->
    <footer class="bg-gradient-to-b from-[#064e2b] to-[#042d18] text-white mt-10 border-t-4 border-amber-400 overflow-x-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid md:grid-cols-4 gap-8 text-sm">
            <div class="md:col-span-2 min-w-0">
                <div class="flex flex-wrap items-center gap-3 mb-2">
                    @if(!empty($siteSettings['site_logo']))
                        <img src="{{ asset($siteSettings['site_logo']) }}" alt="{{ $siteSettings['site_name'] }}" class="h-11 w-auto max-w-[180px] object-contain">
                    @else
                        <h3 class="text-white font-extrabold text-xl break-words">{{ $siteSettings['site_name'] ?? 'TISTA INTERNATIONAL' }}</h3>
                    @endif
                </div>
                <p class="text-white font-semibold text-xs mb-2">{{ $siteSettings['site_tagline'] ?? '' }}</p>
                <p class="text-white/95 leading-relaxed max-w-md text-xs sm:text-sm">{{ $siteSettings['footer_about'] ?? '' }}</p>
                @if(!empty($siteSettings['footer_tagline']))
                    <p class="mt-2 text-white font-medium text-xs">{{ $siteSettings['footer_tagline'] }}</p>
                @endif

                <div class="flex flex-wrap items-center gap-2 mt-4">
                    @if(!empty($siteSettings['social_facebook']))
                        <a href="{{ $siteSettings['social_facebook'] }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg bg-[#1877F2] hover:opacity-90 text-white text-xs font-bold transition shadow">Facebook</a>
                    @endif
                    @if(!empty($siteSettings['social_tiktok']))
                        <a href="{{ $siteSettings['social_tiktok'] }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg bg-black hover:opacity-90 text-white text-xs font-bold border border-white/20 transition shadow">TikTok</a>
                    @endif
                    @if(!empty($siteSettings['social_whatsapp']))
                        <a href="{{ $siteSettings['social_whatsapp'] }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg bg-[#25D366] hover:opacity-90 text-white text-xs font-bold transition shadow">WhatsApp</a>
                    @endif
                    @if(!empty($siteSettings['social_linkedin']))
                        <a href="{{ $siteSettings['social_linkedin'] }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg bg-[#0A66C2] hover:opacity-90 text-white text-xs font-bold transition shadow">LinkedIn</a>
                    @endif
                    @if(!empty($siteSettings['social_youtube']))
                        <a href="{{ $siteSettings['social_youtube'] }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg bg-[#FF0000] hover:opacity-90 text-white text-xs font-bold transition shadow">YouTube</a>
                    @endif
                </div>
            </div>
            <div>
                <h4 class="text-white font-bold mb-2.5">দ্রুত লিংক</h4>
                <ul class="space-y-1.5 text-xs sm:text-sm text-white">
                    <li><a href="{{ route('home') }}#packages" class="text-white hover:underline transition">আমাদের প্যাকেজসমূহ</a></li>
                    <li><a href="{{ route('home') }}#offers" class="text-white hover:underline transition">স্পেশাল অফার</a></li>
                    <li><a href="{{ route('about') }}" class="text-white hover:underline transition">আমাদের সম্পর্কে ও মূলনীতি</a></li>
                    <li><a href="{{ route('register.customer') }}" class="text-white hover:underline transition">কাস্টমার রেজিস্ট্রেশন</a></li>
                    <li><a href="{{ route('register.supplier') }}" class="text-white hover:underline transition">সাপ্লাইয়ার রেজিস্ট্রেশন</a></li>
                    <li><a href="{{ route('login') }}" class="text-white hover:underline transition">লগইন পোর্টাল</a></li>
                </ul>
            </div>
            <div class="min-w-0">
                <h4 class="text-white font-bold mb-2.5">যোগাযোগ</h4>
                <ul class="space-y-1.5 text-white text-xs sm:text-sm break-words">
                    @if(!empty($siteSettings['topbar_website']))
                        <li>ওয়েবসাইট: {{ $siteSettings['topbar_website'] }}</li>
                    @endif
                    @if(!empty($siteSettings['topbar_email']))
                        <li>ইমেইল: {{ $siteSettings['topbar_email'] }}</li>
                    @endif
                    @if(!empty($siteSettings['contact_phone']))
                        <li>ফোন: {{ $siteSettings['contact_phone'] }}</li>
                    @endif
                    @if(!empty($siteSettings['contact_address']))
                        <li>ঠিকানা: {{ $siteSettings['contact_address'] }}</li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="border-t border-emerald-800/80 py-3.5 px-4 text-center text-xs text-white flex flex-wrap items-center justify-center gap-x-2 gap-y-1">
            <span>{{ $siteSettings['footer_copyright'] ?? ('© ' . date('Y') . ' TISTA INTERNATIONAL. সর্বস্বত্ব সংরক্ষিত।') }}</span>
            @if(!empty($siteSettings['developed_by_name']))
                <span class="opacity-60">|</span>
                <span>Developed by
                    @if(!empty($siteSettings['developed_by_url']))
                        <a href="{{ $siteSettings['developed_by_url'] }}" target="_blank" rel="noopener" class="font-bold text-white underline hover:text-amber-300 transition">{{ $siteSettings['developed_by_name'] }}</a>
                    @else
                        <span class="font-bold text-white">{{ $siteSettings['developed_by_name'] }}</span>
                    @endif
                </span>
            @endif
        </div>
    </footer>

    <!-- Drawer & Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        function openMobileDrawer() {
            const drawer = document.getElementById('mobile-drawer');
            const backdrop = document.getElementById('mobile-drawer-backdrop');
            drawer.classList.remove('translate-x-full');
            backdrop.classList.remove('opacity-0', 'pointer-events-none');
            document.body.classList.add('overflow-hidden');
        }
        function closeMobileDrawer() {
            const drawer = document.getElementById('mobile-drawer');
            const backdrop = document.getElementById('mobile-drawer-backdrop');
            drawer.classList.add('translate-x-full');
            backdrop.classList.add('opacity-0', 'pointer-events-none');
            document.body.classList.remove('overflow-hidden');
        }
        function toggleDrawerSub(id) {
            document.getElementById(id).classList.toggle('hidden');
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
