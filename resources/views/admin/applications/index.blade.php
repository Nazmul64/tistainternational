@extends('layouts.admin')

@section('page_title', 'সদস্যদের চিকিৎসা, শিক্ষা ও বিদেশে কর্মসংস্থান আবেদনসমূহ')

@section('content')
<!-- Welfare Applications (Medical, Education, Food, Emergency) -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 font-bold text-[#064e2b]">
        সামাজিক কল্যাণ, বিনামূল্যে চিকিৎসা ও শিক্ষা সহায়তা আবেদন ({{ $welfareApplications->count() }})
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                <tr>
                    <th class="px-4 py-3">আবেদন নং</th>
                    <th class="px-4 py-3">সদস্য</th>
                    <th class="px-4 py-3">ক্যাটাগরি ও বিবরণ</th>
                    <th class="px-4 py-3">চাহিত সহায়তা</th>
                    <th class="px-4 py-3">স্ট্যাটাস</th>
                    <th class="px-4 py-3">অ্যাকশন</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($welfareApplications as $app)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold">{{ $app->application_number }}</td>
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ $app->member?->user?->name }}</div>
                            <div class="text-xs text-slate-500">{{ $app->member?->user?->phone }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-xs font-semibold">{{ $app->category?->name }}</span>
                            <div class="font-semibold mt-1">{{ $app->application_title }}</div>
                            <div class="text-xs text-slate-500">{{ $app->application_details }}</div>
                        </td>
                        <td class="px-4 py-3 font-bold text-[#064e2b]">৳{{ number_format($app->requested_amount, 0) }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                @if(in_array($app->application_status, ['approved', 'distributed'])) bg-emerald-100 text-emerald-800
                                @elseif($app->application_status === 'rejected') bg-red-100 text-red-800
                                @else bg-amber-100 text-amber-800 @endif">
                                {{ $app->application_status }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if(!in_array($app->application_status, ['distributed', 'rejected']))
                                <form method="POST" action="{{ route('admin.applications.welfare.update', $app) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="action" value="approve">
                                    <input type="number" name="approved_amount" value="{{ $app->requested_amount }}" min="0" class="w-24 rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                    <button class="px-3 py-1 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold">এপ্রুভ</button>
                                </form>
                                <form method="POST" action="{{ route('admin.applications.welfare.update', $app) }}" class="mt-1">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="action" value="reject">
                                    <button class="px-3 py-1 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold">বাতিল</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">কোনো কল্যাণ আবেদন পাওয়া যায়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Overseas Employment / Scholarship / Visa Applications -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 font-bold text-[#064e2b]">
        বিদেশে কর্মসংস্থান, স্কলারশিপ ও ভিসা আবেদন ({{ $overseasApplications->count() }})
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                <tr>
                    <th class="px-4 py-3">আবেদন নং</th>
                    <th class="px-4 py-3">সদস্য</th>
                    <th class="px-4 py-3">সার্ভিস ও দেশ</th>
                    <th class="px-4 py-3">পাসপোর্ট ও বিবরণ</th>
                    <th class="px-4 py-3">স্ট্যাটাস</th>
                    <th class="px-4 py-3">আপডেট</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($overseasApplications as $app)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold">{{ $app->application_number }}</td>
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ $app->member?->user?->name }}</div>
                            <div class="text-xs text-slate-500">{{ $app->member?->user?->phone }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-[#064e2b]">{{ $app->category?->name }}</div>
                            <div class="text-xs text-slate-500">দেশ: {{ $app->destination_country }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <div>পাসপোর্ট: {{ $app->passport_number ?: 'N/A' }}</div>
                            <div class="text-slate-500">{{ $app->application_details }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">{{ $app->status }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.applications.overseas.update', $app) }}" class="flex items-center gap-2">
                                @csrf @method('PATCH')
                                <select name="status" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                    @foreach(['submitted', 'under_review', 'document_required', 'approved', 'processing', 'visa_applied', 'visa_approved', 'completed', 'rejected'] as $st)
                                        <option value="{{ $st }}" @selected($app->status === $st)>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <button class="px-3 py-1 rounded-lg bg-[#064e2b] text-amber-300 text-xs font-semibold">সেভ</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">কোনো বিদেশ/স্কলারশিপ আবেদন পাওয়া যায়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
