<?php

namespace App\Http\Controllers\Api;

use App\Models\AdoptionPost;
use App\Models\AdoptionRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdoptionRequestController extends ApiController
{
    public function store(Request $request, AdoptionPost $adoptionPost): JsonResponse
    {
        $me = $request->user();

        if ($adoptionPost->user_id === $me->id) {
            return $this->error('Bạn không thể gửi yêu cầu nhận nuôi cho bài đăng của chính mình.', 422);
        }

        if (!in_array($adoptionPost->status, ['available', 'pending'], true)) {
            return $this->error('Bài đăng này hiện không còn tiếp nhận yêu cầu nhận nuôi.', 422);
        }

        $hasPending = AdoptionRequest::where('adoption_post_id', $adoptionPost->id)
            ->where('requester_id', $me->id)
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            return $this->error('Bạn đã gửi yêu cầu đang chờ duyệt cho bài đăng này.', 422);
        }

        $validated = $request->validate([
            'message' => ['required', 'string'],
            'living_conditions' => ['nullable', 'string'],
            'experience' => ['nullable', 'string'],
            'contact_phone' => ['required', 'string', 'max:20'],
            'living_images' => ['nullable', 'array'],
            'living_images.*' => ['string', 'max:255'],
            'living_image_files' => ['nullable', 'array'],
            'living_image_files.*' => ['image', 'max:5120'],
        ]);

        $livingImages = $validated['living_images'] ?? [];
        if ($request->hasFile('living_image_files')) {
            foreach ($request->file('living_image_files') as $file) {
                if ($file && $file->isValid()) {
                    $livingImages[] = $this->storeUploadedFile($file, 'adoptions');
                }
            }
        }

        $adoptionRequest = AdoptionRequest::create([
            'adoption_post_id' => $adoptionPost->id,
            'requester_id' => $me->id,
            'message' => $validated['message'],
            'living_conditions' => $validated['living_conditions'] ?? null,
            'living_images' => $livingImages ?: null,
            'experience' => $validated['experience'] ?? null,
            'contact_phone' => $validated['contact_phone'],
            'status' => 'pending',
        ]);

        $adoptionRequest->load('requester:id,full_name,avatar,phone');

        $this->notifyUser(
            $adoptionPost->user_id,
            'adoption_request',
            'Yêu cầu nhận nuôi mới',
            "{$me->full_name} đã gửi yêu cầu nhận nuôi cho bài đăng \"{$adoptionPost->title}\".",
            ['adoption_post_id' => $adoptionPost->id, 'request_id' => $adoptionRequest->id]
        );

        return $this->success($adoptionRequest, 'Đã gửi yêu cầu nhận nuôi.', 201);
    }

    public function indexByPost(Request $request, AdoptionPost $adoptionPost): JsonResponse
    {
        if ($adoptionPost->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền xem danh sách đơn xin nhận nuôi của bài này.', 403);
        }

        $requests = $adoptionPost->requests()
            ->with('requester:id,full_name,avatar,phone,address')
            ->latest()
            ->paginate($this->perPage($request));

        return $this->paginated($requests);
    }

    public function myRequests(Request $request): JsonResponse
    {
        $requests = $request->user()->adoptionRequests()
            ->with('adoptionPost.user:id,full_name,avatar,phone')
            ->latest()
            ->paginate($this->perPage($request));

        return $this->paginated($requests);
    }

    public function updateStatus(Request $request, AdoptionRequest $adoptionRequest): JsonResponse
    {
        $adoptionRequest->load('adoptionPost');
        $post = $adoptionRequest->adoptionPost;
        $me = $request->user();

        $validated = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected', 'cancelled'])],
            'admin_note' => ['nullable', 'string'],
        ]);

        $newStatus = $validated['status'];

        if ($adoptionRequest->status !== 'pending') {
            return $this->error('Chỉ có thể xử lý yêu cầu đang ở trạng thái chờ duyệt.', 422);
        }

        if ($newStatus === 'cancelled') {
            if ($adoptionRequest->requester_id !== $me->id && !$this->isAdminOrMod($me)) {
                return $this->error('Chỉ người gửi yêu cầu mới được hủy đơn.', 403);
            }

            $adoptionRequest->update([
                'status' => 'cancelled',
                'admin_note' => $validated['admin_note'] ?? $adoptionRequest->admin_note,
            ]);

            return $this->success($adoptionRequest, 'Đã hủy yêu cầu nhận nuôi.');
        }

        if (!$post || ($post->user_id !== $me->id && !$this->isAdminOrMod($me))) {
            return $this->error('Bạn không có quyền duyệt yêu cầu nhận nuôi này.', 403);
        }

        DB::transaction(function () use ($adoptionRequest, $post, $newStatus, $validated) {
            $adoptionRequest->update([
                'status' => $newStatus,
                'admin_note' => $validated['admin_note'] ?? $adoptionRequest->admin_note,
            ]);

            if ($newStatus === 'approved') {
                $post->update(['status' => 'adopted']);

                $otherPending = AdoptionRequest::where('adoption_post_id', $post->id)
                    ->where('id', '!=', $adoptionRequest->id)
                    ->where('status', 'pending')
                    ->get();

                foreach ($otherPending as $other) {
                    $other->update([
                        'status' => 'rejected',
                        'admin_note' => 'Thú cưng đã được bàn giao cho người nhận nuôi khác.',
                    ]);

                    $this->notifyUser(
                        $other->requester_id,
                        'adoption_rejected',
                        'Cập nhật yêu cầu nhận nuôi',
                        "Yêu cầu nhận nuôi cho \"{$post->title}\" đã đóng vì thú cưng đã có chủ mới.",
                        ['adoption_post_id' => $post->id, 'request_id' => $other->id]
                    );
                }

                $this->notifyUser(
                    $adoptionRequest->requester_id,
                    'adoption_approved',
                    'Yêu cầu nhận nuôi được chấp thuận',
                    "Chúc mừng! Yêu cầu nhận nuôi cho \"{$post->title}\" đã được duyệt.",
                    ['adoption_post_id' => $post->id, 'request_id' => $adoptionRequest->id]
                );
            } else {
                $this->notifyUser(
                    $adoptionRequest->requester_id,
                    'adoption_rejected',
                    'Yêu cầu nhận nuôi bị từ chối',
                    "Yêu cầu nhận nuôi cho \"{$post->title}\" chưa được chấp thuận.",
                    ['adoption_post_id' => $post->id, 'request_id' => $adoptionRequest->id]
                );
            }
        });

        $adoptionRequest->refresh()->load(['requester:id,full_name,avatar,phone', 'adoptionPost']);

        return $this->success($adoptionRequest, 'Đã cập nhật trạng thái yêu cầu nhận nuôi.');
    }
}
