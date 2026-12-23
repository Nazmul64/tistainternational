@extends('layouts.admin')

@section('page_title', 'ওয়েবসাইট লোগো, হেডার, ফুটার ও সোশ্যাল মিডিয়া সেটিংস')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6 max-w-5xl">
    @csrf

    <!-- Logo & Header Settings -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-[#064e2b] border-b pb-2">১. লোগো এবং হেডার / টপবার সেটিংস</h2>

        <div class="grid md:grid-cols-2 gap-4 items-center">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">ওয়েবসাইট ও অ্যাডমিন লোগো আপলোড</label>
                <input type="file" name="site_logo" accept="image/*" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <p class="text-xs text-slate-500 mt-1">PNG/JPG/WEBP ফরম্যাট (সর্বোচ্চ ৪MB)। আপলোড করলে ফ্রন্টএন্ড ও অ্যাডমিন উভয় জায়গায় দেখাবে।</p>
            </div>
            <div class="flex items-center gap-3">
                @if(!empty($siteSettings['site_logo']))
                    <img src="{{ asset($siteSettings['site_logo']) }}" alt="Current Logo" class="h-16 rounded-xl border p-1 bg-slate-50">
                    <span class="text-xs text-emerald-700 font-semibold">বর্তমান লোগো</span>
                @else
                    <span class="text-xs text-slate-400">এখনো কাস্টম লোগো আপলোড করা হয়নি</span>
                @endif
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">প্রতিষ্ঠানের নাম *</label>
                <input type="text" name="site_name" value="{{ old('site_name', $siteSettings['site_name'] ?? 'TISTA INTERNATIONAL') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">ট্যাগলাইন (লোগোর নিচে)</label>
                <input type="text" name="site_tagline" value="{{ old('site_tagline', $siteSettings['site_tagline'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">টপবার স্লোগান</label>
            <input type="text" name="topbar_slogan" value="{{ old('topbar_slogan', $siteSettings['topbar_slogan'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div class="grid md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">টপবার ও ফুটার ইমেইল</label>
                <input type="text" name="topbar_email" value="{{ old('topbar_email', $siteSettings['topbar_email'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">ওয়েবসাইট ঠিকানা</label>
                <input type="text" name="topbar_website" value="{{ old('topbar_website', $siteSettings['topbar_website'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">যোগাযোগ ফোন নাম্বার</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $siteSettings['contact_phone'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
    </div>

    <!-- Footer Text Settings -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-[#064e2b] border-b pb-2">২. ফুটার টেক্সট সেটিংস</h2>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">ফুটার বিবরণ (About Text)</label>
            <textarea name="footer_about" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('footer_about', $siteSettings['footer_about'] ?? '') }}</textarea>
        </div>

        <div class="grid md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">ফুটার ট্যাগলাইন</label>
                <input type="text" name="footer_tagline" value="{{ old('footer_tagline', $siteSettings['footer_tagline'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">অফিস ঠিকানা</label>
                <input type="text" name="contact_address" value="{{ old('contact_address', $siteSettings['contact_address'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">কপিরাইট টেক্সট</label>
                <input type="text" name="footer_copyright" value="{{ old('footer_copyright', $siteSettings['footer_copyright'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Developed By (ডেভেলপারের নাম)</label>
                <input type="text" name="developed_by_name" value="{{ old('developed_by_name', $siteSettings['developed_by_name'] ?? 'Nazmul Hossain') }}" placeholder="যেমন: Nazmul Hossain" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Developed By Link (Facebook / YouTube / WhatsApp URL)</label>
                <input type="text" name="developed_by_url" value="{{ old('developed_by_url', $siteSettings['developed_by_url'] ?? '') }}" placeholder="https://facebook.com/yourpage" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
    </div>

    <!-- Social Media Links -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-[#064e2b] border-b pb-2">৩. সোশ্যাল মিডিয়া লিংক (Facebook, TikTok, WhatsApp, LinkedIn, YouTube)</h2>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Facebook URL</label>
                <input type="text" name="social_facebook" value="{{ old('social_facebook', $siteSettings['social_facebook'] ?? '') }}" placeholder="https://facebook.com/tistainternational" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">TikTok URL</label>
                <input type="text" name="social_tiktok" value="{{ old('social_tiktok', $siteSettings['social_tiktok'] ?? '') }}" placeholder="https://tiktok.com/@tistainternational" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">WhatsApp Link</label>
                <input type="text" name="social_whatsapp" value="{{ old('social_whatsapp', $siteSettings['social_whatsapp'] ?? '') }}" placeholder="https://wa.me/8801700000000" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">LinkedIn URL</label>
                <input type="text" name="social_linkedin" value="{{ old('social_linkedin', $siteSettings['social_linkedin'] ?? '') }}" placeholder="https://linkedin.com/company/tistainternational" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">YouTube URL (ঐচ্ছিক)</label>
                <input type="text" name="social_youtube" value="{{ old('social_youtube', $siteSettings['social_youtube'] ?? '') }}" placeholder="https://youtube.com/@tistainternational" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
    </div>

    <button type="submit" class="px-8 py-3 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 font-bold text-sm shadow-lg transition">
        সব সেটিংস সেভ করুন
    </button>
</form>
@endsection
