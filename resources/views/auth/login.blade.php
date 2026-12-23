@extends('layouts.app')

@section('title', 'লগইন - TISTA INTERNATIONAL')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-2xl shadow-xl border-2 border-amber-300/70 p-8">
        @php
            $portalTitle = match($portal ?? 'general') {
                'supplier' => 'সাপ্লাইয়ার লগইন প্যানেল',
                'agent' => 'এজেন্ট পয়েন্ট লগইন প্যানেল',
                'admin' => 'অ্যাডমিন লগইন প্যানেল',
                default => 'অ্যাকাউন্ট লগইন',
            };
        @endphp
        <div class="text-center mb-6">
            <span class="inline-block px-3 py-1 rounded-full bg-emerald-100 text-[#064e2b] text-xs font-bold mb-2">{{ $siteSettings['site_name'] ?? 'TISTA INTERNATIONAL' }}</span>
            <h1 class="text-2xl font-bold text-[#064e2b]">{{ $portalTitle }}</h1>
            <p class="text-sm text-slate-600 mt-1">আপনার ইমেইল / ফোন নাম্বার ও পাসওয়ার্ড দিয়ে লগইন করুন</p>
        </div>

        <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">ইমেইল / ফোন নাম্বার / আইডি / কার্ড নাম্বার</label>
                <input type="text" name="login" value="{{ old('login') }}" required autofocus
                    placeholder="যেমন: admin@gmail.com অথবা 017XXXXXXXX"
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#0a5c2e]">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">পাসওয়ার্ড</label>
                <input type="password" name="password" required
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#0a5c2e]">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300">
                    মনে রাখুন
                </label>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 font-bold transition shadow">
                লগইন করুন
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-slate-200 text-center text-sm space-y-2">
            <p class="text-slate-600">নতুন কাস্টমার? <a href="{{ route('register.customer') }}" class="text-[#064e2b] font-bold hover:underline">কার্ড নাম্বার দিয়ে রেজিস্ট্রেশন করুন</a></p>
            <p class="text-slate-600">খাদ্যপণ্য সাপ্লাইয়ার হতে চান? <a href="{{ route('register.supplier') }}" class="text-amber-700 font-bold hover:underline">সাপ্লাইয়ার রেজিস্ট্রেশন</a></p>
        </div>
    </div>
</div>
@endsection
