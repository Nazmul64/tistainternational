@extends('layouts.app')

@section('title', 'সাপ্লাইয়ার রেজিস্ট্রেশন - TISTA INTERNATIONAL')

@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-xl border-2 border-amber-300/70 p-8">
        <div class="text-center mb-6">
            <span class="inline-block px-3 py-1 rounded-full bg-emerald-100 text-[#064e2b] text-xs font-bold mb-2">TISTA FOOD SUPPLIER PARTNER</span>
            <h1 class="text-2xl font-bold text-[#064e2b]">সাপ্লাইয়ার রেজিস্ট্রেশন</h1>
            <p class="text-sm text-slate-600 mt-1">রেজিস্ট্রেশন করে আপনার খাদ্যপণ্য অ্যাডমিনের অনুমোদনের জন্য পাঠান।</p>
        </div>

        <form method="POST" action="{{ route('register.supplier.submit') }}" class="space-y-4">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">সাপ্লাইয়ারের নাম *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#0a5c2e]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">প্রতিষ্ঠানের নাম *</label>
                    <input type="text" name="business_name" value="{{ old('business_name') }}" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#0a5c2e]">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ফোন নাম্বার *</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#0a5c2e]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ইমেইল *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#0a5c2e]">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">ঠিকানা *</label>
                <input type="text" name="address" value="{{ old('address') }}" required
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

            <button type="submit" class="w-full py-3 rounded-xl gold-btn text-[#053b1f] font-bold transition shadow">
                সাপ্লাইয়ার রেজিস্ট্রেশন করুন
            </button>
        </form>
    </div>
</div>
@endsection
