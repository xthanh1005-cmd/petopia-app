<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\LostPetReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminLostPetController extends Controller
{
    public function index(Request $request): View
    {
        $query = LostPetReport::with(['user', 'pet']);

        if ($search = trim((string) $request->get('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('last_seen_address', 'like', "%{$search}%")
                    ->orWhere('breed', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $lostReports = $query->latest('lost_date')->paginate(10)->withQueryString();

        return view('admin.lost_pets.index', compact('lostReports'));
    }

    public function show(LostPetReport $report): View
    {
        $report->load(['user', 'pet.images']);

        return view('admin.lost_pets.show', compact('report'));
    }

    public function updateStatus(Request $request, LostPetReport $report): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:lost,found,closed'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $old = $report->status;
        $report->update(['status' => $data['status']]);

        AdminActivityLog::record(
            'Cập nhật trạng thái tin thất lạc',
            'lost_pet_report',
            $report->id,
            $data['reason'],
            ['from' => $old, 'to' => $data['status']]
        );

        return back()->with('success', "Đã cập nhật trạng thái tin thất lạc #{$report->id}.");
    }
}
