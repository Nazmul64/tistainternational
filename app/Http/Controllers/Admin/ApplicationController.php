<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceApplication;
use App\Models\WelfareApplication;
use App\Services\WelfareService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(): View
    {
        $welfareApplications = WelfareApplication::with(['member.user', 'category', 'disbursement'])
            ->latest()
            ->get();

        $overseasApplications = ServiceApplication::with(['member.user', 'category', 'overseasCase'])
            ->latest()
            ->get();

        return view('admin.applications.index', compact('welfareApplications', 'overseasApplications'));
    }

    public function updateWelfareStatus(Request $request, WelfareApplication $application, WelfareService $welfareService): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'approved_amount' => ['nullable', 'numeric', 'min:0'],
            'disbursement_method' => ['nullable', 'string', 'max:50'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['action'] === 'reject') {
            $welfareService->verifyApplication($application, $request->user(), 'failed', $data['remarks'] ?? 'Rejected by Admin');

            return back()->with('success', "আবেদন ({$application->application_number}) বাতিল করা হয়েছে।");
        }

        $amount = (float) ($data['approved_amount'] ?? $application->requested_amount);
        $welfareService->verifyApplication($application, $request->user(), 'passed', $data['remarks'] ?? 'Approved by Admin');

        if ($amount > 0) {
            $welfareService->approveAndDisburse(
                $application,
                $request->user(),
                $amount,
                $data['disbursement_method'] ?? 'bKash'
            );
        } else {
            $application->update(['application_status' => 'approved']);
        }

        return back()->with('success', "সামাজিক কল্যাণ আবেদন ({$application->application_number}) অনুমোদিত হয়েছে!");
    }

    public function updateOverseasStatus(Request $request, ServiceApplication $application): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:submitted,under_review,document_required,approved,processing,visa_applied,visa_approved,completed,rejected'],
        ]);

        $application->update([
            'status' => $data['status'],
            'assigned_officer' => $request->user()->id,
        ]);

        $application->overseasCase?->update(['case_status' => $data['status']]);

        return back()->with('success', "বিদেশ/স্কলারশিপ আবেদন ({$application->application_number}) স্ট্যাটাস আপডেট হয়েছে!");
    }
}
