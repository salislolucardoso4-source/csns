<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\RfqInquiry;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_products' => Product::count(),
            'hardware_count' => Product::where('product_type', 'hardware')->count(),
            'software_count' => Product::where('product_type', 'software')->count(),
            'active_services' => Service::where('is_active', true)->count(),
            'rfq_pending' => RfqInquiry::where('status', 'pending')->count(),
            'rfq_total' => RfqInquiry::count(),
            'rfq_closed' => RfqInquiry::where('status', 'closed')->count(),
        ];

        $leadTrend = RfqInquiry::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subDays(14))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $latestRfqs = RfqInquiry::with(['product:id,name', 'service:id,name', 'assignee:id,name'])
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'leadTrend', 'latestRfqs'));
    }
}
