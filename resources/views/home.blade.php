@extends('layouts.app')

@section('title', ($siteSettings['site_name'] ?? 'TISTA INTERNATIONAL') . ' - সুস্থ জীবন, সমৃদ্ধ বাংলাদেশ')

@section('content')
<!-- 1. Auto-Playing Hero Slider (IMAGE ONLY — ORIGINAL ASPECT, NO CROPPING) -->
<section class="relative overflow-hidden bg-[#053b1f]">
    @if($sliders->count() > 0)
        <div id="hero-slider" class="relative w-full overflow-hidden">
            <div id="hero-track" class="flex transition-transform duration-700 ease-in-out items-center">
                @foreach($sliders as $index => $slide)
                    <div class="w-full flex-shrink-0 flex items-center justify-center bg-[#053b1f]">
                        <img src="{{ asset($slide->image) }}" alt="Slider {{ $index + 1 }}" class="w-full h-auto max-h-[85vh] object-contain block mx-auto">
                    </div>
                @endforeach
            </div>

            @if($sliders->count() > 1)
                <button type="button" onclick="prevHeroSlide()" class="hidden md:flex absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-white/95 hover:bg-white text-[#064e2b] font-extrabold text-lg shadow-lg items-center justify-center transition">&lsaquo;</button>
                <button type="button" onclick="nextHeroSlide()" class="hidden md:flex absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-white/95 hover:bg-white text-[#064e2b] font-extrabold text-lg shadow-lg items-center justify-center transition">&rsaquo;</button>
                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 z-20 flex gap-2">
                    @foreach($sliders as $index => $slide)
                        <button type="button" onclick="goToHeroSlide({{ $index }})" class="hero-dot h-2 rounded-full transition-all {{ $index === 0 ? 'bg-amber-400 w-7' : 'bg-white/60 w-2' }}"></button>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</section>

<!-- 2. Our Packages — Tight, Compact, Borderless Image-Only Auto Slider (NO English badge, NO extra gaps) -->
<section id="packages" class="py-6 sm:py-8 bg-gradient-to-b from-[#064e2b] via-[#07582f] to-[#053b1f]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-white text-center mb-4">আমাদের প্যাকেজসমূহ</h2>

        @if($packages->count() > 0)
            <div class="relative max-w-3xl mx-auto" onmouseenter="pausePkgSlider()" onmouseleave="resumePkgSlider()">
                <div class="overflow-hidden rounded-2xl shadow-2xl">
                    <div id="package-track" class="flex transition-transform duration-700 ease-in-out">
                        @foreach($packages as $package)
                            <div class="w-full flex-shrink-0">
                                <img src="{{ asset($package->image) }}" alt="{{ $package->name }}"
                                     class="w-full h-auto block object-cover">
                            </div>
                        @endforeach
                    </div>
                </div>

                @if($packages->count() > 1)
                    <button type="button" onclick="prevPkgSlide()" class="hidden md:flex absolute left-2.5 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-white/95 hover:bg-white text-[#064e2b] font-extrabold text-lg shadow-lg items-center justify-center transition">&lsaquo;</button>
                    <button type="button" onclick="nextPkgSlide()" class="hidden md:flex absolute right-2.5 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-white/95 hover:bg-white text-[#064e2b] font-extrabold text-lg shadow-lg items-center justify-center transition">&rsaquo;</button>

                    <div class="flex justify-center gap-2 mt-3">
                        @foreach($packages as $index => $package)
                            <button type="button" onclick="goToPkgSlide({{ $index }})" class="pkg-dot h-2 rounded-full transition-all {{ $index === 0 ? 'bg-amber-400 w-7' : 'bg-white/40 w-2' }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </div>
</section>

<!-- 3. Special Offers & Facilities — Auto-Sliding Carousel (2 on Desktop, 1 on Mobile, Compact Spacing) -->
<section id="offers" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <div class="text-center max-w-2xl mx-auto mb-5">
        <span class="inline-block px-3.5 py-1 rounded-full bg-red-600 text-white font-bold text-xs shadow">
            মেম্বারশিপদের জন্য দারুণ অফার
        </span>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#064e2b] mt-2">স্পেশাল অফার ও মেম্বারশিপ সুবিধাসমূহ</h2>
        <p class="text-slate-600 text-xs sm:text-sm mt-1">গোল্ড ও মেম্বারশিপ কার্ডধারীদের বিনামূল্যে চিকিৎসা, শিক্ষা, বিদেশে কর্মসংস্থান, স্কলারশিপ ও স্বল্পমূল্যে খাদ্য সুবিধা।</p>
    </div>

    @if($specialOffers->count() > 0)
        <div class="relative" onmouseenter="pauseOfferSlider()" onmouseleave="resumeOfferSlider()">
            <div class="overflow-hidden">
                <div id="offer-slider-track" class="flex gap-5 transition-transform duration-700 ease-in-out items-start">
                    @foreach($specialOffers as $offer)
                        <div class="offer-slide-card flex-shrink-0 w-full lg:w-[calc(50%-10px)] bg-white rounded-2xl p-2 shadow-lg border-2 border-amber-400/70 hover:shadow-xl transition cursor-pointer"
                             onclick="openLightbox('{{ asset($offer->image) }}')">
                            <img src="{{ asset($offer->image) }}" alt="{{ $offer->title ?: 'Tista Special Offer' }}"
                                 class="w-full h-auto rounded-xl object-contain block">
                        </div>
                    @endforeach
                </div>
            </div>

            @if($specialOffers->count() > 1)
                <button type="button" onclick="prevOfferSlide()" class="hidden md:flex absolute left-2 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white/95 hover:bg-white text-[#064e2b] font-extrabold text-lg shadow-lg border border-slate-200 items-center justify-center transition">&lsaquo;</button>
                <button type="button" onclick="nextOfferSlide()" class="hidden md:flex absolute right-2 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white/95 hover:bg-white text-[#064e2b] font-extrabold text-lg shadow-lg border border-slate-200 items-center justify-center transition">&rsaquo;</button>
            @endif
        </div>
    @endif

    <div class="mt-5 text-center">
        <a href="{{ route('apply.page', 'overseas') }}"
           class="inline-block px-6 py-2.5 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-white font-bold text-sm shadow transition">
            সুবিধার জন্য আবেদন করুন
        </a>
    </div>
</section>

<!-- 4. Approved Food Products Showcase — Responsive Auto-Slider (1 on Mobile, 2 on Tablet, 3 on Desktop) -->
<section id="foods" class="bg-gradient-to-b from-amber-50/70 to-white py-8 sm:py-10 border-y border-amber-200 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-6 gap-3">
            <div>
                <span class="text-red-600 font-bold text-xs uppercase tracking-wider">১০০% প্রাকৃতিক ও বিশুদ্ধ</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#064e2b] mt-0.5">তিস্তা ইন্টারন্যাশনাল খাদ্যপণ্য</h2>
                <p class="text-slate-600 text-xs sm:text-sm mt-0.5">মেম্বারশিপ কাস্টমাররা লগইন করে স্বল্পমূল্যে খাদ্যপণ্য ও নিকটস্থ এজেন্ট পয়েন্ট সিলেক্ট করে অর্ডার করতে পারবেন।</p>
            </div>
            <a href="{{ auth()->check() && auth()->user()->isCustomer() ? route('customer.dashboard') : route('login') }}"
               class="px-4 py-2 rounded-xl gold-btn text-[#053b1f] font-bold text-xs sm:text-sm shadow transition self-start">
                অর্ডার করতে লগইন করুন
            </a>
        </div>

        @if($foods->count() > 0)
            <div class="relative" onmouseenter="pauseFoodSlider()" onmouseleave="resumeFoodSlider()">
                <div class="overflow-hidden">
                    <div id="food-slider-track" class="flex gap-5 transition-transform duration-700 ease-in-out">
                        @foreach($foods as $food)
                            <div class="food-slide-card flex-shrink-0 w-full sm:w-[calc(50%-10px)] lg:w-[calc(33.333%-14px)] bg-white rounded-2xl overflow-hidden border border-amber-200 shadow-sm hover:shadow-lg transition flex flex-col">
                                <div class="h-52 bg-amber-50/50 overflow-hidden p-2">
                                    @if($food->image)
                                        <img src="{{ asset($food->image) }}" alt="{{ $food->name }}" class="w-full h-full object-contain rounded-xl">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-400">ছবি নেই</div>
                                    @endif
                                </div>
                                <div class="p-4 flex-1 flex flex-col justify-between border-t border-amber-100">
                                    <div>
                                        <h3 class="text-base font-bold text-[#064e2b]">{{ $food->name }}</h3>
                                        @if($food->description)
                                            <p class="text-xs sm:text-sm text-slate-600 mt-1 line-clamp-2">{{ $food->description }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-center justify-between pt-3 mt-3 border-t border-slate-100">
                                        <span class="text-lg font-extrabold text-[#064e2b]">৳{{ number_format($food->price, 0) }}</span>
                                        <a href="{{ auth()->check() && auth()->user()->isCustomer() ? route('customer.dashboard') : route('login') }}"
                                           class="px-3.5 py-1.5 rounded-lg bg-[#064e2b] hover:bg-[#0a5c2e] text-white text-xs font-bold transition">
                                            অর্ডার করুন
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if($foods->count() > 1)
                    <button type="button" onclick="prevFoodSlide()" class="absolute left-1 sm:left-2 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white/95 hover:bg-white text-[#064e2b] font-extrabold text-lg shadow-lg border border-slate-200 flex items-center justify-center transition">&lsaquo;</button>
                    <button type="button" onclick="nextFoodSlide()" class="absolute right-1 sm:right-2 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white/95 hover:bg-white text-[#064e2b] font-extrabold text-lg shadow-lg border border-slate-200 flex items-center justify-center transition">&rsaquo;</button>
                @endif
            </div>
        @endif
    </div>
</section>

<!-- 5. Compact Company Summary (Core Values moved to Navbar Dropdown -> /about) -->
<section id="about" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-6">
    <div class="text-center max-w-3xl mx-auto">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#064e2b]">{{ $siteSettings['site_name'] ?? 'TISTA INTERNATIONAL' }} পরিচিতি</h2>
        <p class="text-slate-600 text-sm mt-2 leading-relaxed">
            TISTA INTERNATIONAL একটি বহুমুখী সামাজিক ও ব্যবসায়িক উদ্যোগ—খাদ্য উৎপাদন ও বিপণন, সামাজিক কল্যাণ, বিনামূল্যে শিক্ষা ও চিকিৎসা সহায়তা এবং বৈদেশিক কর্মসংস্থান সেবার মাধ্যমে মানুষের জীবনমান উন্নয়নে কাজ করছে।
        </p>
    </div>

    <div class="grid md:grid-cols-2 gap-5">
        <div class="bg-white p-6 rounded-2xl border-2 border-emerald-200 shadow-sm">
            <span class="inline-block px-3 py-1 rounded-full bg-emerald-100 text-[#064e2b] text-xs font-bold mb-2">সামাজিক ও মানবিক কার্যক্রম</span>
            <h3 class="text-lg font-bold text-[#064e2b] mb-2">সদস্য কল্যাণ ও সামাজিক উন্নয়ন</h3>
            <ul class="space-y-1.5 text-sm text-slate-700">
                <li>✔ স্বল্পমূল্যে মানসম্মত খাদ্যপণ্য বিতরণ</li>
                <li>✔ সদস্যদের বিনামূল্যে শিক্ষা সহায়তা ও স্কলারশিপ</li>
                <li>✔ বিনামূল্যে চিকিৎসা ও স্বাস্থ্যসেবা সহায়তা</li>
                <li>✔ বেকার যুবকদের কর্মসংস্থান ও জরুরি মানবিক সহায়তা</li>
            </ul>
        </div>
        <div class="bg-white p-6 rounded-2xl border-2 border-amber-200 shadow-sm">
            <span class="inline-block px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-bold mb-2">ব্যবসায়িক ও আন্তর্জাতিক কার্যক্রম</span>
            <h3 class="text-lg font-bold text-[#064e2b] mb-2">খাদ্য উৎপাদন, বৈদেশিক কর্মসংস্থান ও ট্রাভেলস</h3>
            <ul class="space-y-1.5 text-sm text-slate-700">
                <li>✔ চাল, ডাল, আটা, ময়দা, চিনি, লবণ, সয়াবিন ও সরিষার তেল এবং মসলা</li>
                <li>✔ বৈধ প্রক্রিয়ায় বৈদেশিক কর্মসংস্থান (Work Permit ও Employment Visa)</li>
                <li>✔ Student Visa, Visit Visa, Air Ticketing ও Travel &amp; Tours</li>
                <li>✔ গোল্ডেন কার্ডধারীদের মাসিক কিস্তিতে ভিসা ও টিকেট প্রসেসিং সুবিধা*</li>
            </ul>
        </div>
    </div>
</section>

<!-- 6. Active Agent Points — Auto-Sliding Horizontal Carousel -->
<section id="agents" class="bg-emerald-50/70 py-8 sm:py-10 border-t border-emerald-200 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-6">
            <span class="text-emerald-800 font-bold text-xs uppercase tracking-wider">এজেন্ট পয়েন্ট নেটওয়ার্ক</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#064e2b] mt-0.5">আমাদের সক্রিয় এজেন্ট পয়েন্টসমূহ</h2>
            <p class="text-slate-600 text-xs sm:text-sm mt-1">অর্ডার করার সময় আপনার নিকটস্থ এজেন্ট পয়েন্ট সিলেক্ট করুন এবং সেখান থেকে সহজেই খাদ্যপণ্য সংগ্রহ করুন।</p>
        </div>

        @if($agentPoints->count() > 0)
            <div class="relative" onmouseenter="pauseAgentSlider()" onmouseleave="resumeAgentSlider()">
                <div class="overflow-hidden">
                    <div id="agent-slider-track" class="flex gap-5 transition-transform duration-700 ease-in-out">
                        @foreach($agentPoints as $point)
                            <div class="agent-slide-card flex-shrink-0 w-full sm:w-[calc(50%-10px)] lg:w-[calc(33.333%-14px)] bg-white p-5 rounded-2xl border-2 border-amber-200/80 shadow-sm hover:shadow-md transition">
                                <div class="mb-2.5">
                                    <h3 class="font-bold text-[#064e2b] text-base">{{ $point->name }}</h3>
                                    <p class="text-xs text-emerald-700 font-semibold">সক্রিয় এজেন্ট পয়েন্ট</p>
                                </div>
                                <p class="text-xs sm:text-sm text-slate-600">লোকেশন: {{ $point->location }}</p>
                                @if($point->phone)
                                    <p class="text-xs sm:text-sm text-slate-600 mt-1">ফোন: {{ $point->phone }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                @if($agentPoints->count() > 1)
                    <button type="button" onclick="prevAgentSlide()" class="absolute left-1 sm:left-2 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white/95 hover:bg-white text-[#064e2b] font-extrabold text-lg shadow-lg border border-slate-200 flex items-center justify-center transition">&lsaquo;</button>
                    <button type="button" onclick="nextAgentSlide()" class="absolute right-1 sm:right-2 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white/95 hover:bg-white text-[#064e2b] font-extrabold text-lg shadow-lg border border-slate-200 flex items-center justify-center transition">&rsaquo;</button>
                @endif
            </div>
        @endif
    </div>
</section>

<!-- Lightbox Modal for Offer Images -->
<div id="offer-lightbox" class="fixed inset-0 z-50 bg-black/85 hidden items-center justify-center p-4" onclick="closeLightbox()">
    <button type="button" onclick="closeLightbox()" class="absolute top-4 right-5 text-white text-3xl font-bold hover:text-amber-300">&times;</button>
    <img id="lightbox-img" src="" alt="Offer Preview" class="max-h-[92vh] max-w-[95vw] rounded-2xl shadow-2xl border-2 border-amber-400" onclick="event.stopPropagation()">
</div>

<script>
    // 1. Hero Slider
    let currentHero = 0;
    const heroTrack = document.getElementById('hero-track');
    const heroDots = document.querySelectorAll('.hero-dot');
    const totalHero = heroDots.length;
    function showHeroSlide(index) {
        if (!heroTrack || totalHero <= 0) return;
        currentHero = (index + totalHero) % totalHero;
        heroTrack.style.transform = `translateX(-${currentHero * 100}%)`;
        heroDots.forEach((dot, i) => {
            dot.classList.toggle('bg-amber-400', i === currentHero);
            dot.classList.toggle('w-7', i === currentHero);
            dot.classList.toggle('bg-white/60', i !== currentHero);
            dot.classList.toggle('w-2', i !== currentHero);
        });
    }
    function nextHeroSlide() { showHeroSlide(currentHero + 1); }
    function prevHeroSlide() { showHeroSlide(currentHero - 1); }
    function goToHeroSlide(i) { showHeroSlide(i); }
    if (totalHero > 1) setInterval(nextHeroSlide, 4000);

    // 2. Packages Slider
    let currentPkg = 0;
    const pkgTrack = document.getElementById('package-track');
    const pkgDots = document.querySelectorAll('.pkg-dot');
    const totalPkg = pkgDots.length;
    let pkgTimer = null;
    function showPkgSlide(index) {
        if (!pkgTrack || totalPkg <= 0) return;
        currentPkg = (index + totalPkg) % totalPkg;
        pkgTrack.style.transform = `translateX(-${currentPkg * 100}%)`;
        pkgDots.forEach((dot, i) => {
            dot.classList.toggle('bg-amber-400', i === currentPkg);
            dot.classList.toggle('w-7', i === currentPkg);
            dot.classList.toggle('bg-white/40', i !== currentPkg);
            dot.classList.toggle('w-2', i !== currentPkg);
        });
    }
    function nextPkgSlide() { showPkgSlide(currentPkg + 1); }
    function prevPkgSlide() { showPkgSlide(currentPkg - 1); }
    function goToPkgSlide(i) { showPkgSlide(i); }
    function startPkgSlider() { if (totalPkg > 1) pkgTimer = setInterval(nextPkgSlide, 3500); }
    function pausePkgSlider() { if (pkgTimer) clearInterval(pkgTimer); }
    function resumePkgSlider() { pausePkgSlider(); startPkgSlider(); }
    startPkgSlider();

    // 3. Special Offers Carousel (2 on Desktop, 1 on Mobile)
    let currentOfferIdx = 0;
    const offerTrack = document.getElementById('offer-slider-track');
    const offerCards = document.querySelectorAll('.offer-slide-card');
    let offerTimer = null;
    function updateOfferSlider() {
        if (!offerTrack || offerCards.length === 0) return;
        const visible = window.innerWidth >= 1024 ? 2 : 1;
        const maxIdx = Math.max(0, offerCards.length - visible);
        if (currentOfferIdx > maxIdx) currentOfferIdx = 0;
        const step = offerCards[0].offsetWidth + 20;
        offerTrack.style.transform = `translateX(-${currentOfferIdx * step}px)`;
    }
    function nextOfferSlide() {
        const visible = window.innerWidth >= 1024 ? 2 : 1;
        const maxIdx = Math.max(0, offerCards.length - visible);
        if (maxIdx === 0) return;
        currentOfferIdx = currentOfferIdx >= maxIdx ? 0 : currentOfferIdx + 1;
        updateOfferSlider();
    }
    function prevOfferSlide() {
        const visible = window.innerWidth >= 1024 ? 2 : 1;
        const maxIdx = Math.max(0, offerCards.length - visible);
        if (maxIdx === 0) return;
        currentOfferIdx = currentOfferIdx <= 0 ? maxIdx : currentOfferIdx - 1;
        updateOfferSlider();
    }
    function startOfferSlider() { if (offerCards.length > 1) offerTimer = setInterval(nextOfferSlide, 3800); }
    function pauseOfferSlider() { if (offerTimer) clearInterval(offerTimer); }
    function resumeOfferSlider() { pauseOfferSlider(); startOfferSlider(); }
    window.addEventListener('resize', updateOfferSlider);
    startOfferSlider();

    // 4. Food Products Carousel (Slides on Mobile/Tablet/Desktop)
    let currentFoodIdx = 0;
    const foodTrack = document.getElementById('food-slider-track');
    const foodCards = document.querySelectorAll('.food-slide-card');
    let foodTimer = null;
    function updateFoodSlider() {
        if (!foodTrack || foodCards.length === 0) return;
        const visible = window.innerWidth >= 1024 ? 3 : (window.innerWidth >= 640 ? 2 : 1);
        const maxIdx = Math.max(0, foodCards.length - visible);
        if (currentFoodIdx > maxIdx) currentFoodIdx = 0;
        const step = foodCards[0].offsetWidth + 20;
        foodTrack.style.transform = `translateX(-${currentFoodIdx * step}px)`;
    }
    function nextFoodSlide() {
        const visible = window.innerWidth >= 1024 ? 3 : (window.innerWidth >= 640 ? 2 : 1);
        const maxIdx = Math.max(0, foodCards.length - visible);
        if (maxIdx === 0) return;
        currentFoodIdx = currentFoodIdx >= maxIdx ? 0 : currentFoodIdx + 1;
        updateFoodSlider();
    }
    function prevFoodSlide() {
        const visible = window.innerWidth >= 1024 ? 3 : (window.innerWidth >= 640 ? 2 : 1);
        const maxIdx = Math.max(0, foodCards.length - visible);
        if (maxIdx === 0) return;
        currentFoodIdx = currentFoodIdx <= 0 ? maxIdx : currentFoodIdx - 1;
        updateFoodSlider();
    }
    function startFoodSlider() { if (foodCards.length > 1) foodTimer = setInterval(nextFoodSlide, 3500); }
    function pauseFoodSlider() { if (foodTimer) clearInterval(foodTimer); }
    function resumeFoodSlider() { pauseFoodSlider(); startFoodSlider(); }
    window.addEventListener('resize', updateFoodSlider);
    startFoodSlider();

    // 5. Agent Points Seamless Infinite Loop Carousel (No Empty Gap Ever)
    const agentTrack = document.getElementById('agent-slider-track');
    let agentOriginals = Array.from(document.querySelectorAll('.agent-slide-card'));
    let agentTimer = null;
    let isAgentSliding = false;

    if (agentTrack && agentOriginals.length > 0) {
        // Ensure at least 6 cards in DOM so 3-column desktop view is always 100% full during infinite sliding
        while (agentTrack.children.length < Math.max(6, agentOriginals.length * 2)) {
            agentOriginals.forEach(card => {
                agentTrack.appendChild(card.cloneNode(true));
            });
        }
    }

    function nextAgentSlide() {
        if (!agentTrack || agentTrack.children.length <= 1 || isAgentSliding) return;
        isAgentSliding = true;
        const firstCard = agentTrack.children[0];
        const step = firstCard.offsetWidth + 20;
        agentTrack.style.transition = 'transform 600ms ease-in-out';
        agentTrack.style.transform = `translateX(-${step}px)`;
        setTimeout(() => {
            agentTrack.style.transition = 'none';
            agentTrack.appendChild(firstCard);
            agentTrack.style.transform = 'translateX(0)';
            isAgentSliding = false;
        }, 620);
    }

    function prevAgentSlide() {
        if (!agentTrack || agentTrack.children.length <= 1 || isAgentSliding) return;
        isAgentSliding = true;
        const lastCard = agentTrack.children[agentTrack.children.length - 1];
        const step = lastCard.offsetWidth + 20;
        agentTrack.style.transition = 'none';
        agentTrack.insertBefore(lastCard, agentTrack.firstChild);
        agentTrack.style.transform = `translateX(-${step}px)`;
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                agentTrack.style.transition = 'transform 600ms ease-in-out';
                agentTrack.style.transform = 'translateX(0)';
                setTimeout(() => { isAgentSliding = false; }, 620);
            });
        });
    }

    function startAgentSlider() { if (agentTrack && agentTrack.children.length > 1) agentTimer = setInterval(nextAgentSlide, 3000); }
    function pauseAgentSlider() { if (agentTimer) clearInterval(agentTimer); }
    function resumeAgentSlider() { pauseAgentSlider(); startAgentSlider(); }
    startAgentSlider();

    // 6. Offer Lightbox
    function openLightbox(src) {
        const lb = document.getElementById('offer-lightbox');
        document.getElementById('lightbox-img').src = src;
        lb.classList.remove('hidden'); lb.classList.add('flex');
    }
    function closeLightbox() {
        const lb = document.getElementById('offer-lightbox');
        lb.classList.add('hidden'); lb.classList.remove('flex');
    }
</script>
@endsection
