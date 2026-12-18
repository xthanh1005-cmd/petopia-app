<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\AdoptionPost;
use App\Models\AdoptionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminAdoptionController extends Controller
{
    private function isAdminOwned(AdoptionPost $post): bool
    {
        return $post->user_id === auth()->id() || $post->user?->role?->slug === 'admin';
    }

    private function collectImages(Request $request, array $existing = []): array
    {
        $images = collect($existing)->filter()->values();

        if ($request->hasFile('image_files')) {
            $dir = public_path('uploads/adoptions');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            foreach ($request->file('image_files') as $file) {
                if ($file && $file->isValid()) {
                    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $file->move($dir, $filename);
                    $images->push(asset('uploads/adoptions/' . $filename));
                }
            }
        }

        return $images->unique()->values()->all();
    }

    public function index(Request $request): View
    {
        $tab = $request->get('tab', 'posts');
        $isTrash = $request->boolean('trash') && $tab === 'posts';
        $search = trim((string) $request->get('q', ''));
        $status = $request->get('status');

        $postsQuery = ($isTrash ? AdoptionPost::onlyTrashed() : AdoptionPost::query())->with(['user.role', 'pet'])->withCount('requests');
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
        if ($tab === 'requests' && $search) {
            $requestsQuery->where(function ($q) use ($search) {
                $q->where('message', 'like', "%{$search}%")
                    ->orWhere('contact_phone', 'like', "%{$search}%")
                    ->orWhereHas('requester', fn ($uq) => $uq->where('full_name', 'like', "%{$search}%"))
                    ->orWhereHas('adoptionPost', fn ($pq) => $pq->where('title', 'like', "%{$search}%"));
            });
        }
        if ($tab === 'requests' && $status) {
            $requestsQuery->where('status', $status);
        }
        $adoptionRequests = $requestsQuery->latest()->paginate(10, ['*'], 'requests_page')->withQueryString();

        return view('admin.adoptions.index', compact('tab', 'adoptionPosts', 'adoptionRequests', 'isTrash'));
    }

    public function trash(Request $request): View
    {
        $request->merge(['trash' => '1', 'tab' => 'posts']);
        return $this->index($request);
    }

    public function restorePost(int $id): RedirectResponse
    {
        AdoptionPost::onlyTrashed()->findOrFail($id)->restore();
        AdminActivityLog::record('Khôi phục bài đăng nhận nuôi', 'adoption_post', $id, 'Khôi phục từ thùng rác');
        return redirect()->route('admin.adoptions.trash')->with('success', "Đã khôi phục bài nhận nuôi #{$id}.");
    }

    public function forceDeletePost(int $id): RedirectResponse
    {
        AdoptionPost::onlyTrashed()->findOrFail($id)->forceDelete();
        AdminActivityLog::record('Xóa vĩnh viễn bài đăng nhận nuôi', 'adoption_post', $id, 'Xóa khỏi thùng rác');
        return redirect()->route('admin.adoptions.trash')->with('success', "Đã xóa vĩnh viễn bài nhận nuôi #{$id}.");
    }

    public function createPost(): View
    {
        return view('admin.adoptions.form', ['post' => null]);
    }

    public function storePost(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'species' => ['required', 'string', 'max:50'],
            'breed' => ['nullable', 'string', 'max:100'],
            'age_description' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', 'in:male,female,unknown'],
            'contact_phone' => ['required', 'string', 'max:20'],
            'health_status' => ['nullable', 'string'],
            'adoption_conditions' => ['nullable', 'string'],
            'description' => ['required', 'string'],
            'image_urls' => ['nullable', 'string'],
            'image_files.*' => ['nullable', 'image', 'max:5120'],
        ]);

        $images = $this->collectImages($request);

        $post = AdoptionPost::create([
            'user_id' => auth()->id(),
            'title' => $data['title'],
            'species' => $data['species'],
            'breed' => $data['breed'] ?? null,
            'age_description' => $data['age_description'] ?? null,
            'gender' => $data['gender'],
            'contact_phone' => $data['contact_phone'],
            'health_status' => $data['health_status'] ?? null,
            'adoption_conditions' => $data['adoption_conditions'] ?? null,
            'description' => $data['description'],
            'images' => $images ?: null,
            'status' => 'available',
        ]);

        AdminActivityLog::record(
            'Đăng bài cho nhận nuôi mới',
            'adoption_post',
            $post->id,
            'Quản trị viên tạo bài đăng nhận nuôi mới'
        );

        return redirect()->route('admin.adoptions.posts.show', $post)
            ->with('success', "Đã tạo bài đăng nhận nuôi #{$post->id}.");
    }

    public function showPost(AdoptionPost $post): View
    {
        $post->load(['user.role', 'pet.images', 'requests.requester']);
        $isAdminOwned = $this->isAdminOwned($post);

        return view('admin.adoptions.show', compact('post', 'isAdminOwned'));
    }

    public function editPost(AdoptionPost $post): View|RedirectResponse
    {
        $post->load('user.role');
        if (!$this->isAdminOwned($post)) {
            return redirect()->route('admin.adoptions.posts.show', $post)
                ->with('error', 'Không thể chỉnh sửa bài đăng của người dùng.');
        }

        return view('admin.adoptions.form', compact('post'));
    }

    public function updatePost(Request $request, AdoptionPost $post): RedirectResponse
    {
        $post->load('user.role');
        if (!$this->isAdminOwned($post)) {
            return redirect()->route('admin.adoptions.posts.show', $post)
                ->with('error', 'Không thể chỉnh sửa bài đăng của người dùng.');
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'species' => ['required', 'string', 'max:50'],
            'breed' => ['nullable', 'string', 'max:100'],
            'age_description' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', 'in:male,female,unknown'],
            'contact_phone' => ['required', 'string', 'max:20'],
            'health_status' => ['nullable', 'string'],
            'adoption_conditions' => ['nullable', 'string'],
            'description' => ['required', 'string'],
            'status' => ['required', 'in:available,pending,adopted,closed'],
            'existing_images' => ['nullable', 'array'],
            'image_urls' => ['nullable', 'string'],
            'image_files.*' => ['nullable', 'image', 'max:5120'],
        ]);

        $images = $this->collectImages($request, $request->input('existing_images', []));

        $post->update([
            'title' => $data['title'],
            'species' => $data['species'],
            'breed' => $data['breed'] ?? null,
            'age_description' => $data['age_description'] ?? null,
            'gender' => $data['gender'],
            'contact_phone' => $data['contact_phone'],
            'health_status' => $data['health_status'] ?? null,
            'adoption_conditions' => $data['adoption_conditions'] ?? null,
            'description' => $data['description'],
            'status' => $data['status'],
            'images' => $images ?: null,
        ]);

        AdminActivityLog::record(
            'Chỉnh sửa bài đăng nhận nuôi',
            'adoption_post',
            $post->id,
            'Quản trị viên cập nhật bài đăng của admin'
        );

        return redirect()->route('admin.adoptions.posts.show', $post)
            ->with('success', "Đã cập nhật bài đăng nhận nuôi #{$post->id}.");
    }

    public function destroyPost(AdoptionPost $post): RedirectResponse
    {
        $post->load('user.role');
        $isAdminOwned = $this->isAdminOwned($post);
        $canDelete = $isAdminOwned || $post->status === 'closed';

        if (!$canDelete) {
            return back()->with('error', 'Chỉ có thể xóa bài đăng của người dùng khi bài đăng đã bị đóng (vi phạm hoặc người dùng tự đóng).');
        }

        $postId = $post->id;
        $post->delete();

        AdminActivityLog::record(
            'Xóa bài đăng nhận nuôi',
            'adoption_post',
            $postId,
            $isAdminOwned ? 'Quản trị viên xóa bài đăng của admin' : 'Xóa bài đăng đã đóng'
        );

        return redirect()->route('admin.adoptions.index')
            ->with('success', "Đã xóa bài đăng nhận nuôi #{$postId}.");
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

    public function showRequest(AdoptionRequest $adoptionRequest): View
    {
        $adoptionRequest->load(['adoptionPost.user', 'requester']);

        return view('admin.adoptions.request_show', compact('adoptionRequest'));
    }

    public function closeRequest(Request $request, AdoptionRequest $adoptionRequest): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $old = $adoptionRequest->status;
        $adoptionRequest->update([
            'status' => 'closed',
            'admin_note' => $data['reason'],
        ]);

        AdminActivityLog::record(
            'Đóng yêu cầu nhận nuôi',
            'adoption_request',
            $adoptionRequest->id,
            $data['reason'],
            ['from' => $old, 'to' => 'closed']
        );

        return back()->with('success', "Đã đóng yêu cầu nhận nuôi #{$adoptionRequest->id}.");
    }
}
