<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\AdoptionPost;
use App\Models\AdoptionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAdoptionController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->get('tab', 'posts');
        $search = trim((string) $request->get('q', ''));
        $status = $request->get('status');

        $postsQuery = AdoptionPost::with(['user', 'pet'])->withCount('requests');
        if ($tab === 'posts' && $search) {
            $postsQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('breed', 'like', "%{$search}%");
            });
        }
        if ($tab === 'posts' && $status) {
            $postsQuery->where('status', $status);
        }
        $adoptionPosts = $postsQuery->latest()->paginate(10, ['*'], 'posts_page')->withQueryString();

        $requestsQuery = AdoptionRequest::with(['adoptionPost.user', 'requester']);
        if ($tab === 'requests' && $status) {
            $requestsQuery->where('status', $status);
        }
        $adoptionRequests = $requestsQuery->latest()->paginate(10, ['*'], 'requests_page')->withQueryString();

        return view('admin.adoptions.index', compact('tab', 'adoptionPosts', 'adoptionRequests'));
    }

    public function showPost(AdoptionPost $post): View
    {
        $post->load(['user', 'pet.images', 'requests.requester']);

        return view('admin.adoptions.show', compact('post'));
    }

    public function updatePostStatus(Request $request, AdoptionPost $post): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:available,pending,adopted,closed'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $old = $post->status;
        $post->update(['status' => $data['status']]);

        AdminActivityLog::record(
            'Cập nhật trạng thái bài đăng nhận nuôi',
            'adoption_post',
            $post->id,
            $data['reason'],
            ['from' => $old, 'to' => $data['status']]
        );

        return back()->with('success', "Đã cập nhật trạng thái tin nhận nuôi #{$post->id}.");
    }

    public function interveneRequest(Request $request, AdoptionRequest $adoptionRequest): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected,cancelled'],
            'admin_note' => ['required', 'string', 'max:500'],
        ]);

        $old = $adoptionRequest->status;
        $adoptionRequest->update([
            'status' => $data['status'],
            'admin_note' => $data['admin_note'],
        ]);

        AdminActivityLog::record(
            'Can thiệp ngoại lệ yêu cầu nhận nuôi',
            'adoption_request',
            $adoptionRequest->id,
            $data['admin_note'],
            ['from' => $old, 'to' => $data['status']]
        );

        return back()->with('success', "Đã ghi nhận can thiệp cho yêu cầu nhận nuôi #{$adoptionRequest->id}.");
    }
}
