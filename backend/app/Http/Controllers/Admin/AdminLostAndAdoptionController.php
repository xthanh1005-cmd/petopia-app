<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdoptionPost;
use App\Models\AdoptionRequest;
use App\Models\LostPetReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminLostAndAdoptionController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->get('tab', 'lost');
        $search = trim((string) $request->get('q', ''));
        $status = $request->get('status');

        $lostQuery = LostPetReport::with(['user', 'pet']);
        if ($tab === 'lost' && $search) {
            $lostQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('last_seen_address', 'like', "%{$search}%")
                    ->orWhere('breed', 'like', "%{$search}%");
            });
        }
        if ($tab === 'lost' && $status) {
            $lostQuery->where('status', $status);
        }
        $lostReports = $lostQuery->latest('lost_date')->paginate(10, ['*'], 'lost_page')->withQueryString();

        $adoptionQuery = AdoptionPost::with(['user', 'pet'])->withCount('requests');
        if ($tab === 'adoption' && $search) {
            $adoptionQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('breed', 'like', "%{$search}%");
            });
        }
        if ($tab === 'adoption' && $status) {
            $adoptionQuery->where('status', $status);
        }
        $adoptionPosts = $adoptionQuery->latest()->paginate(10, ['*'], 'adoption_page')->withQueryString();

        $requestsQuery = AdoptionRequest::with(['adoptionPost', 'requester']);
        if ($tab === 'requests' && $status) {
            $requestsQuery->where('status', $status);
        }
        $adoptionRequests = $requestsQuery->latest()->paginate(10, ['*'], 'requests_page')->withQueryString();

        return view('admin.lost_adoption.index', compact(
            'tab',
            'lostReports',
            'adoptionPosts',
            'adoptionRequests'
        ));
    }

    public function updateLostStatus(Request $request, LostPetReport $report): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:lost,found,closed'],
        ]);

        $report->update(['status' => $data['status']]);

        return back()->with('success', "Đã cập nhật trạng thái tin thất lạc #{$report->id}.");
    }

    public function updateAdoptionPostStatus(Request $request, AdoptionPost $post): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:available,pending,adopted,closed'],
        ]);

        $post->update(['status' => $data['status']]);

        return back()->with('success', "Đã cập nhật trạng thái tin nhận nuôi #{$post->id}.");
    }

    public function updateAdoptionRequestStatus(Request $request, AdoptionRequest $adoptionRequest): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected,cancelled'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $adoptionRequest->update([
            'status' => $data['status'],
            'admin_note' => $data['admin_note'] ?? $adoptionRequest->admin_note,
        ]);

        return back()->with('success', "Đã cập nhật đơn nhận nuôi #{$adoptionRequest->id}.");
    }
}
