@extends('layouts.app')

@section('title', 'কাস্টমার রেজিস্ট্রেশন - TISTA INTERNATIONAL')

@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-xl border-2 border-amber-300/70 p-8">
        <div class="text-center mb-6">
            <span class="inline-block px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-bold mb-2">TISTA MEMBERSHIP &amp; GOLD CARD</span>
            <h1 class="text-2xl font-bold text-[#064e2b]">কাস্টমার রেজিস্ট্রেশন</h1>
            <p class="text-sm text-slate-600 mt-1">অ্যাডমিন থেকে প্রাপ্ত কার্ড নাম্বার, ফোন নাম্বার, আইডি এবং পাসওয়ার্ড দিয়ে রেজিস্ট্রেশন করুন।</p>
        </div>

        <form method="POST" action="{{ route('register.customer.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">কার্ড নাম্বার (অটো-জেনারেটেড) *</label>
                <input type="text" name="card_number" value="{{ old('card_number') }}" required
                    placeholder="যেমন: 202620500002"
                    class="w-full rounded-xl border border-amber-400 bg-amber-50/40 px-4 py-2.5 font-mono focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">আপনার নাম *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    placeholder="পূর্ণ নাম লিখুন"
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#0a5c2e]">
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ফোন নাম্বার *</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required
                        placeholder="017XXXXXXXX"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#0a5c2e]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ইউজার আইডি (ID) *</label>
                    <input type="text" name="customer_uid" value="{{ old('customer_uid') }}" required
                        placeholder="যেমন: TISTA101"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#0a5c2e]">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">ঠিকানা (ঐচ্ছিক)</label>
                <input type="text" name="address" value="{{ old('address') }}"
                    placeholder="আপনার বর্তমান ঠিকানা"
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#0a5c2e]">
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">পাসওয়ার্ড *</label>
                    <input type="password" name="password" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#0a5c2e]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">পাসওয়ার্ড নিশ্চিত করুন *</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#0a5c2e]">
                </div>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 font-bold transition shadow">
                রেজিস্ট্রেশন সম্পন্ন করুন
            </button>
        </form>

        <p class="text-center text-sm text-slate-600 mt-5">
            ইতিমধ্যে অ্যাকাউন্ট আছে? <a href="{{ route('login') }}" class="text-[#064e2b] font-bold hover:underline">লগইন করুন</a>
        </p>
    </div>
</div>
@endsection
