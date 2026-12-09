<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\RfqStatusUpdatedMail;
use App\Models\RfqInquiry;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class RfqController extends Controller
{
    public function index(Request $request): View
    {
        $rfqs = RfqInquiry::with(['product:id,name', 'service:id,name', 'assignee:id,name'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->search, fn ($q, $s) => $q->where(function ($sub) use ($s) {
                $sub->where('reference_code', 'like', "%{$s}%")
                    ->orWhere('customer_name', 'like', "%{$s}%")
                    ->orWhere('company_name', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%");
            }))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.rfqs.index', [
            'rfqs' => $rfqs,
            'statuses' => RfqInquiry::STATUSES,
        ]);
    }

    public function show(RfqInquiry $rfq): View
    {
        $rfq->load(['product', 'service', 'assignee']);
        $salesUsers = User::whereIn('role', ['super_admin', 'sales'])->where('is_active', true)->get();

        return view('admin.rfqs.show', [
            'rfq' => $rfq,
            'salesUsers' => $salesUsers,
            'statuses' => RfqInquiry::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, RfqInquiry $rfq): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,contacted,proposal_sent,closed,rejected'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
            'notify_customer' => ['boolean'],
        ]);

        $rfq->update([
            'status' => $validated['status'],
            'assigned_to' => $validated['assigned_to'] ?? $rfq->assigned_to,
            'admin_notes' => $validated['admin_notes'] ?? $rfq->admin_notes,
        ]);

        if ($request->boolean('notify_customer')) {
            Mail::to($rfq->email)->queue(new RfqStatusUpdatedMail($rfq));
        }

        return back()->with('success', "Status RFQ {$rfq->reference_code} berhasil diperbarui.");
    }
}
