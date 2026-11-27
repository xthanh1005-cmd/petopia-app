<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = Report::with(['reporter', 'handler']);

        if ($search = trim((string) $request->get('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('reason', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($targetType = $request->get('target_type')) {
            $query->where('target_type', $targetType);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $reports = $query->latest()->paginate(10)->withQueryString();
        $targetTypes = Report::select('target_type')->distinct()->pluck('target_type');

        return view('admin.reports.index', compact('reports', 'targetTypes'));
    }

    public function show(Report $report): View
    {
        $report->load(['reporter', 'handler']);

        return view('admin.reports.show', compact('report'));
    }

    public function handle(Request $request, Report $report): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,resolved,rejected'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        if ($report->status === 'resolved' && $data['status'] === 'rejected') {
            return back()->with('error', 'Báo cáo đã xử lý không thể chuyển thẳng sang Từ chối.');
        }

        if ($report->status === 'rejected' && $data['status'] === 'resolved') {
            return back()->with('error', 'Báo cáo đã từ chối cần được Mở lại chờ xử lý trước khi chuyển sang Đã xử lý.');
        }

        $old = $report->status;
        $report->update([
            'status' => $data['status'],
            'handled_by' => $data['status'] === 'pending' ? null : $request->user()->id,
            'handled_at' => $data['status'] === 'pending' ? null : now(),
        ]);

        AdminActivityLog::record(
            $data['status'] === 'resolved' ? 'Xử lý báo cáo vi phạm' : 'Từ chối báo cáo vi phạm',
            'report',
            $report->id,
            $data['reason'],
            ['from' => $old, 'to' => $data['status']]
        );

        return back()->with('success', "Đã cập nhật báo cáo vi phạm #{$report->id}.");
    }
}
