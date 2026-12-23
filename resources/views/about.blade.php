@extends('layouts.app')

@section('title', 'আমাদের সম্পর্কে - ' . ($siteSettings['site_name'] ?? 'TISTA INTERNATIONAL'))

@section('content')
<div class="bg-gradient-to-r from-[#064e2b] to-[#0a5c2e] text-white py-10 border-b-4 border-amber-400">
    <div class="max-w-5xl mx-auto px-4 text-center">
        <span class="inline-block px-4 py-1 rounded-full bg-amber-400/20 border border-amber-300/60 text-amber-300 font-bold text-xs uppercase tracking-wider mb-2">
            COMPANY PROFILE
        </span>
        <h1 class="text-3xl md:text-4xl font-extrabold gold-gradient-text">{{ $siteSettings['site_name'] ?? 'TISTA INTERNATIONAL' }}</h1>
        <p class="text-emerald-100 mt-2 text-sm md:text-base">সুস্থ জীবন, সমৃদ্ধ বাংলাদেশ • মানুষের পাশে, সমাজের জন্য • Together for a Better Tomorrow</p>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <!-- Intro -->
    <section id="intro" class="bg-white p-6 sm:p-8 rounded-2xl border border-amber-200 shadow-sm">
        <h2 class="text-2xl font-extrabold text-[#064e2b] mb-3">প্রতিষ্ঠান পরিচিতি (About Us)</h2>
        <p class="text-slate-700 leading-relaxed text-sm sm:text-base">
            TISTA INTERNATIONAL একটি বহুমুখী সামাজিক ও ব্যবসায়িক উদ্যোগ। প্রতিষ্ঠানটি খাদ্য উৎপাদন ও বিপণন, সামাজিক কল্যাণ, মানবিক সহায়তা, কর্মসংস্থান এবং আন্তর্জাতিক ভ্রমণ ও বৈদেশিক কর্মসংস্থান সেবার মাধ্যমে মানুষের জীবনমান উন্নয়নে কাজ করার লক্ষ্য নিয়ে পরিচালিত। প্রতিষ্ঠানটির কার্যক্রম দুটি প্রধান ধারায় বিভক্ত: প্রথমত, সদস্যদের কল্যাণ ও সামাজিক উন্নয়নমূলক কার্যক্রম এবং দ্বিতীয়ত, উৎপাদন, বাণিজ্য ও আন্তর্জাতিক সেবামূলক ব্যবসায়িক কার্যক্রম।
        </p>
    </section>

    <!-- Mission & Vision -->
    <section id="mission" class="grid md:grid-cols-2 gap-5">
        <div class="bg-gradient-to-br from-[#064e2b] to-[#0a5c2e] text-white p-6 rounded-2xl border-2 border-amber-400/60 shadow">
            <h3 class="text-xl font-extrabold text-amber-300 mb-2">আমাদের মিশন (Our Mission)</h3>
            <p class="text-emerald-100 text-sm leading-relaxed">
                মানুষের মৌলিক চাহিদা পূরণ, খাদ্য নিরাপত্তা নিশ্চিতকরণ, শিক্ষা ও চিকিৎসায় সহযোগিতা, কর্মসংস্থান সৃষ্টি এবং আন্তর্জাতিক কর্মসংস্থানের সুযোগ সম্প্রসারণের মাধ্যমে একটি মানবিক, ন্যায়ভিত্তিক ও অর্থনৈতিকভাবে স্বাবলম্বী সমাজ গঠন করা।
            </p>
        </div>
        <div class="bg-gradient-to-br from-amber-500 to-amber-600 text-[#053b1f] p-6 rounded-2xl border-2 border-amber-300 shadow">
            <h3 class="text-xl font-extrabold mb-2">আমাদের ভিশন (Our Vision)</h3>
            <p class="text-emerald-950 text-sm leading-relaxed font-medium">
                TISTA INTERNATIONAL-কে একটি বিশ্বস্ত, আধুনিক, বহুমুখী ও আন্তর্জাতিক মানসম্পন্ন প্রতিষ্ঠান হিসেবে প্রতিষ্ঠিত করা, যা খাদ্য উৎপাদন, সামাজিক উন্নয়ন, মানবিক সহায়তা এবং বৈদেশিক কর্মসংস্থানের মাধ্যমে দেশ ও মানুষের সমৃদ্ধিতে অবদান রাখবে।
            </p>
        </div>
    </section>

    <!-- Activities -->
    <div class="grid md:grid-cols-2 gap-5">
        <div class="bg-white p-6 rounded-2xl border-2 border-emerald-200 shadow-sm">
            <span class="inline-block px-3 py-1 rounded-full bg-emerald-100 text-[#064e2b] text-xs font-bold mb-2">সামাজিক ও মানবিক কার্যক্রম</span>
            <h3 class="text-lg font-bold text-[#064e2b] mb-3">সদস্য কল্যাণ ও সামাজিক উন্নয়ন</h3>
            <ul class="space-y-2 text-sm text-slate-700">
                <li>✔ স্বল্পমূল্যে মানসম্মত খাদ্যপণ্য বিতরণ</li>
                <li>✔ সদস্যদের বিনামূল্যে শিক্ষা সহায়তা ও স্কলারশিপ</li>
                <li>✔ বিনামূল্যে চিকিৎসা ও স্বাস্থ্যসেবা সহায়তা</li>
                <li>✔ বেকার যুবকদের কর্মসংস্থান ও দক্ষতা উন্নয়ন</li>
                <li>✔ অসহায় ও সুবিধাবঞ্চিত মানুষের জরুরি মানবিক সহায়তা</li>
            </ul>
        </div>
        <div class="bg-white p-6 rounded-2xl border-2 border-amber-200 shadow-sm">
            <span class="inline-block px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-bold mb-2">ব্যবসায়িক ও আন্তর্জাতিক কার্যক্রম</span>
            <h3 class="text-lg font-bold text-[#064e2b] mb-3">খাদ্য উৎপাদন, বৈদেশিক কর্মসংস্থান ও ট্রাভেলস</h3>
            <ul class="space-y-2 text-sm text-slate-700">
                <li>✔ চাল, মসুর ডাল, আটা, ময়দা, চিনি, লবণ, সয়াবিন ও সরিষার তেল এবং মসলা উৎপাদন ও বিপণন</li>
                <li>✔ বৈধ প্রক্রিয়ায় বৈদেশিক কর্মসংস্থান (Work Permit ও Employment Visa)</li>
                <li>✔ Student Visa, Visit Visa, Air Ticketing ও Travel &amp; Tours</li>
                <li>✔ যোগ্য গোল্ডেন কার্ডধারীদের জন্য নিজস্ব অর্থায়নে ভিসা ও টিকেট প্রসেসিং এবং মাসিক কিস্তিতে পরিশোধ সুবিধা*</li>
            </ul>
        </div>
    </div>

    <!-- Core Values -->
    <section id="values" class="bg-[#064e2b] text-white rounded-2xl p-6 sm:p-8 text-center border-2 border-amber-400/60 shadow-lg">
        <h3 class="text-xl font-extrabold text-amber-300 mb-4">আমাদের মূলনীতি (Our Core Values)</h3>
        <div class="flex flex-wrap justify-center gap-2.5 text-xs sm:text-sm font-semibold">
            @foreach(['সততা (Integrity)', 'ন্যায় (Justice)', 'প্রতিশ্রুতি (Commitment)', 'মানবিকতা (Humanity)', 'বিশ্বাসযোগ্যতা (Trust)', 'স্বচ্ছতা (Transparency)', 'টেকসই উন্নয়ন (Sustainable Development)'] as $value)
                <span class="px-4 py-2 rounded-full bg-white/10 border border-amber-300/40 text-amber-100">{{ $value }}</span>
            @endforeach
        </div>
    </section>
</div>
@endsection
