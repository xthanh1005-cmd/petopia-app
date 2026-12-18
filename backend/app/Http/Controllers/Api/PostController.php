<?php

namespace App\Http\Controllers\Api;

use App\Models\Follow;
use App\Models\Post;
use App\Models\PostLike;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PostController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $viewer = $request->user('sanctum');
        $feed = trim((string) $request->query('feed', 'all'));

        if ($feed === 'following' && !$viewer) {
            return $this->error('Vui lòng đăng nhập để xem bảng tin đang theo dõi.', 401);
        }

        $followingIds = $viewer
            ? Follow::where('follower_id', $viewer->id)->pluck('following_id')->all()
            : [];

        $query = Post::query()
            ->where('status', 'active')
            ->with([
                'user:id,full_name,avatar,role_id',
                'category:id,name,slug',
                'images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
            ])
            ->withCount([
                'likes',
                'comments' => fn ($q) => $q->where('status', 'active'),
            ]);

        if (!$viewer) {
            $query->where('visibility', 'public');
        } elseif (!$this->isAdminOrMod($viewer)) {
            $query->where(function ($q) use ($viewer, $followingIds) {
                $q->where('visibility', 'public')
                    ->orWhere('user_id', $viewer->id)
                    ->orWhere(function ($f) use ($followingIds) {
                        $f->where('visibility', 'friends')
                            ->whereIn('user_id', $followingIds ?: [-1]);
                    });
            });
        }

        if ($feed === 'following' && $viewer) {
            $ids = array_values(array_unique(array_merge($followingIds, [$viewer->id])));
            $query->whereIn('user_id', $ids);
        }

        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', (int) $categoryId);
        }

        if ($userId = $request->query('user_id')) {
            $query->where('user_id', (int) $userId);
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where('content', 'like', "%{$search}%");
        }

        $posts = $query->latest()->paginate($this->perPage($request));

        $likedIds = $viewer
            ? PostLike::where('user_id', $viewer->id)
                ->whereIn('post_id', $posts->getCollection()->pluck('id'))
                ->pluck('post_id')
                ->all()
            : [];

        $posts->getCollection()->transform(function (Post $post) use ($likedIds) {
            $post->setAttribute('is_liked', in_array($post->id, $likedIds, true));
            return $post;
        });

        return $this->paginated($posts);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:post_categories,id'],
            'content' => ['required', 'string'],
            'visibility' => ['nullable', Rule::in(['public', 'friends', 'private'])],
            'images' => ['nullable', 'array'],
            'images.*' => ['string', 'max:255'],
            'image_files' => ['nullable', 'array'],
            'image_files.*' => ['image', 'max:5120'],
        ]);

        $post = DB::transaction(function () use ($request, $validated) {
            $post = Post::create([
                'user_id' => $request->user()->id,
                'category_id' => $validated['category_id'] ?? null,
                'content' => $validated['content'],
                'visibility' => $validated['visibility'] ?? 'public',
                'status' => 'active',
            ]);

            $sortOrder = 1;
            foreach ($validated['images'] ?? [] as $url) {
                $post->images()->create([
                    'image_url' => $url,
                    'sort_order' => $sortOrder++,
                ]);
            }

            if ($request->hasFile('image_files')) {
                foreach ($request->file('image_files') as $file) {
                    if ($file && $file->isValid()) {
                        $post->images()->create([
                            'image_url' => $this->storeUploadedFile($file, 'posts'),
                            'sort_order' => $sortOrder++,
                        ]);
                    }
                }
            }

            return $post;
        });

        $post->load([
            'user:id,full_name,avatar,role_id',
            'category:id,name,slug',
            'images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
        ])->loadCount(['likes', 'comments']);
        $post->setAttribute('is_liked', false);

        return $this->success($post, 'Đăng bài viết thành công.', 201);
    }

    public function show(Request $request, Post $post): JsonResponse
    {
        $viewer = $request->user('sanctum');

        if ($post->status !== 'active' && (!$viewer || ($viewer->id !== $post->user_id && !$this->isAdminOrMod($viewer)))) {
            return $this->error('Không tìm thấy bài viết.', 404);
        }

        if ($post->visibility === 'private' && (!$viewer || ($viewer->id !== $post->user_id && !$this->isAdminOrMod($viewer)))) {
            return $this->error('Bạn không có quyền xem bài viết riêng tư này.', 403);
        }

        if ($post->visibility === 'friends') {
            $canView = $viewer && (
                $viewer->id === $post->user_id
                || $this->isAdminOrMod($viewer)
                || Follow::where('follower_id', $viewer->id)->where('following_id', $post->user_id)->exists()
            );
            if (!$canView) {
                return $this->error('Bạn không có quyền xem bài viết này.', 403);
            }
        }

        $post->load([
            'user:id,full_name,avatar,role_id',
            'category:id,name,slug',
            'images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
        ])->loadCount([
            'likes',
            'comments' => fn ($q) => $q->where('status', 'active'),
        ]);

        $isLiked = $viewer
            ? PostLike::where('post_id', $post->id)->where('user_id', $viewer->id)->exists()
            : false;
        $post->setAttribute('is_liked', $isLiked);

        return $this->success($post);
    }

    public function update(Request $request, Post $post): JsonResponse
    {
        if ($post->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền chỉnh sửa bài viết này.', 403);
        }

        $validated = $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:post_categories,id'],
            'content' => ['sometimes', 'required', 'string'],
            'visibility' => ['nullable', Rule::in(['public', 'friends', 'private'])],
            'remove_image_ids' => ['nullable', 'array'],
            'remove_image_ids.*' => ['integer'],
            'images' => ['nullable', 'array'],
            'images.*' => ['string', 'max:255'],
            'image_files' => ['nullable', 'array'],
            'image_files.*' => ['image', 'max:5120'],
        ]);

        DB::transaction(function () use ($request, $post, $validated) {
            $post->update(array_intersect_key($validated, array_flip(['category_id', 'content', 'visibility'])));

            if (!empty($validated['remove_image_ids'])) {
                $post->images()->whereIn('id', $validated['remove_image_ids'])->delete();
            }

            $nextOrder = (int) $post->images()->max('sort_order') + 1;
            foreach ($validated['images'] ?? [] as $url) {
                $post->images()->create([
                    'image_url' => $url,
                    'sort_order' => $nextOrder++,
                ]);
            }

            if ($request->hasFile('image_files')) {
                foreach ($request->file('image_files') as $file) {
                    if ($file && $file->isValid()) {
                        $post->images()->create([
                            'image_url' => $this->storeUploadedFile($file, 'posts'),
                            'sort_order' => $nextOrder++,
                        ]);
                    }
                }
            }
        });

        $post->load([
            'user:id,full_name,avatar,role_id',
            'category:id,name,slug',
            'images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
        ])->loadCount(['likes', 'comments']);

        return $this->success($post, 'Cập nhật bài viết thành công.');
    }

    public function destroy(Request $request, Post $post): JsonResponse
    {
        if ($post->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền xóa bài viết này.', 403);
        }

        $post->delete();

        return $this->success(null, 'Đã xóa bài viết.');
    }

    public function toggleLike(Request $request, Post $post): JsonResponse
    {
        $me = $request->user();

        $existing = PostLike::where('post_id', $post->id)
            ->where('user_id', $me->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
            $message = 'Đã bỏ thích bài viết.';
        } else {
            PostLike::create([
                'post_id' => $post->id,
                'user_id' => $me->id,
            ]);
            $liked = true;
            $message = 'Đã thích bài viết.';

            if ($post->user_id !== $me->id) {
                $this->notifyUser(
                    $post->user_id,
                    'post_like',
                    'Có người thích bài viết',
                    "{$me->full_name} đã thích bài viết của bạn.",
                    ['post_id' => $post->id, 'user_id' => $me->id]
                );
            }
        }

        $likesCount = PostLike::where('post_id', $post->id)->count();

        return $this->success([
            'liked' => $liked,
            'likes_count' => $likesCount,
        ], $message);
    }

    public function likes(Post $post, Request $request): JsonResponse
    {
        $users = User::query()
            ->whereIn('id', PostLike::where('post_id', $post->id)->select('user_id'))
            ->select(['id', 'full_name', 'avatar', 'role_id'])
            ->with('role:id,name,slug')
            ->paginate($this->perPage($request));

        return $this->paginated($users);
    }
}
