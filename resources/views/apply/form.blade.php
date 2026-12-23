@extends('layouts.app')

@section('title', $pageTitle . ' - ' . ($siteSettings['site_name'] ?? 'TISTA INTERNATIONAL'))

@section('content')
<div class="bg-gradient-to-r from-[#064e2b] to-[#0a5c2e] text-white py-12 border-b-4 border-amber-400">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <span class="inline-block px-4 py-1 rounded-full bg-amber-400/20 border border-amber-300/60 text-amber-300 font-bold text-xs uppercase tracking-wider mb-2">
            {{ $badgeText }}
        </span>
        <h1 class="text-3xl md:text-4xl font-extrabold gold-gradient-text">{{ $pageTitle }}</h1>
        <p class="text-emerald-100 mt-2 text-sm md:text-base">{{ $pageSubtitle }}</p>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 py-12">
    <!-- Quick Switch Tabs -->
    <div class="flex flex-wrap justify-center gap-2 mb-8">
        <a href="{{ route('apply.page', 'education') }}" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition {{ $type === 'education' ? 'bg-[#064e2b] text-amber-300 shadow' : 'bg-white border border-slate-200 text-slate-700 hover:bg-emerald-50' }}">শিক্ষা সহায়তা</a>
        <a href="{{ route('apply.page', 'medical') }}" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition {{ $type === 'medical' ? 'bg-[#064e2b] text-amber-300 shadow' : 'bg-white border border-slate-200 text-slate-700 hover:bg-emerald-50' }}">চিকিৎসা সহায়তা</a>
        <a href="{{ route('apply.page', 'welfare') }}" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition {{ $type === 'welfare' ? 'bg-[#064e2b] text-amber-300 shadow' : 'bg-white border border-slate-200 text-slate-700 hover:bg-emerald-50' }}">সামাজিক কল্যাণ</a>
        <a href="{{ route('apply.page', 'overseas') }}" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition {{ $type === 'overseas' ? 'gold-btn text-[#053b1f] shadow' : 'bg-white border border-slate-200 text-slate-700 hover:bg-amber-50' }}">বিদেশে কর্মসংস্থান ও স্কলারশিপ</a>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border-2 {{ $type === 'overseas' ? 'border-amber-400/80' : 'border-emerald-300/80' }} p-6 sm:p-10">
        @if($type === 'overseas')
            <form method="POST" action="{{ route('public.overseas.store') }}" class="space-y-4">
                @csrf
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">আবেদনকারীর নাম *</label>
                        <input type="text" name="applicant_name" value="{{ old('applicant_name', auth()->user()?->name) }}" required placeholder="পূর্ণ নাম লিখুন" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">মোবাইল নাম্বার *</label>
                        <input type="text" name="applicant_phone" value="{{ old('applicant_phone', auth()->user()?->phone) }}" required placeholder="017XXXXXXXX" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">গোল্ড / মেম্বারশিপ কার্ড নাম্বার</label>
                        <input type="text" name="card_number" value="{{ old('card_number', auth()->user()?->card?->card_number) }}" placeholder="যেমন: 202620500001" class="w-full rounded-xl border border-amber-300 bg-amber-50/40 px-4 py-2.5 text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">সার্ভিসের ধরন *</label>
                        <select name="service_category_id" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                            <option value="">-- সার্ভিস বাছাই করুন --</option>
                            @foreach($serviceCategories as $scat)
                                <option value="{{ $scat->id }}">{{ $scat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">গন্তব্য দেশ *</label>
                        <input type="text" name="destination_country" value="{{ old('destination_country') }}" required placeholder="যেমন: Malaysia / UK / Canada" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">পাসপোর্ট নাম্বার (ঐচ্ছিক)</label>
                        <input type="text" name="passport_number" value="{{ old('passport_number') }}" placeholder="A01234567" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-mono">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">শিক্ষাগত যোগ্যতা / কাজের অভিজ্ঞতা ও বিবরণ *</label>
                    <textarea name="application_details" rows="4" required placeholder="আপনার শিক্ষাগত যোগ্যতা, অভিজ্ঞতা ও পছন্দের কোর্স/চাকরি সম্পর্কে বিস্তারিত লিখুন..." class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('application_details') }}</textarea>
                </div>
                <button type="submit" class="w-full py-3.5 rounded-xl gold-btn text-[#053b1f] font-extrabold text-sm shadow-lg transition">
                    বিদেশে কর্মসংস্থান / স্কলারশিপ আবেদন জমা দিন
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('public.welfare.store') }}" class="space-y-4">
                @csrf
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">আবেদনকারীর নাম *</label>
                        <input type="text" name="applicant_name" value="{{ old('applicant_name', auth()->user()?->name) }}" required placeholder="পূর্ণ নাম লিখুন" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">মোবাইল নাম্বার *</label>
                        <input type="text" name="applicant_phone" value="{{ old('applicant_phone', auth()->user()?->phone) }}" required placeholder="017XXXXXXXX" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">মেম্বারশিপ / গোল্ড কার্ড নাম্বার</label>
                        <input type="text" name="card_number" value="{{ old('card_number', auth()->user()?->card?->card_number) }}" placeholder="যেমন: 202620500001" class="w-full rounded-xl border border-amber-300 bg-amber-50/40 px-4 py-2.5 text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">সহায়তার ধরন *</label>
                        <select name="category_id" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                            <option value="">-- ক্যাটাগরি সিলেক্ট করুন --</option>
                            @foreach($welfareCategories as $cat)
                                <option value="{{ $cat->id }}" @selected($defaultCategoryId == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">আবেদনের বিষয় *</label>
                        <input type="text" name="application_title" value="{{ old('application_title', $defaultTitle) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">প্রয়োজনীয় সহায়তা (৳, ঐচ্ছিক)</label>
                        <input type="number" name="requested_amount" min="0" value="{{ old('requested_amount', 0) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">বিস্তারিত বিবরণ *</label>
                    <textarea name="application_details" rows="4" required placeholder="আপনার প্রয়োজনের বিস্তারিত লিখুন..." class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('application_details') }}</textarea>
                </div>
                <button type="submit" class="w-full py-3.5 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 font-extrabold text-sm shadow-lg transition">
                    আবেদন জমা দিন
                </button>
            </form>
        @endif
    </div>
</div>
@endsection
