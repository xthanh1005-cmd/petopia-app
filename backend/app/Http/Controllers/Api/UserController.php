<?php

namespace App\Http\Controllers\Api;

use App\Models\Follow;
use App\Models\PostLike;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = User::query()
            ->where('status', 'active')
            ->with('role')
            ->withCount(['pets', 'posts', 'followers', 'following']);

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($roleSlug = trim((string) $request->query('role', ''))) {
            $query->where(function ($q) use ($roleSlug) {
                $q->whereHas('role', fn ($r) => $r->where('slug', $roleSlug))
                    ->orWhereHas('roles', fn ($r) => $r->where('slug', $roleSlug));
            });
        }

        $users = $query->orderBy('full_name')->paginate($this->perPage($request));

        return $this->paginated($users);
    }

    public function show(Request $request, User $user): JsonResponse
    {
        $user->load('role')
            ->loadCount(['pets', 'posts', 'followers', 'following']);

        $viewer = $request->user('sanctum');
        $isFollowing = $viewer
            ? Follow::where('follower_id', $viewer->id)->where('following_id', $user->id)->exists()
            : false;

        $data = $user->toArray();
        $data['is_following'] = $isFollowing;

        return $this->success($data);
    }

    public function toggleFollow(Request $request, User $user): JsonResponse
    {
        $me = $request->user();

        if ($me->id === $user->id) {
            return $this->error('Không thể tự theo dõi chính mình.', 422);
        }

        $existing = Follow::where('follower_id', $me->id)
            ->where('following_id', $user->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $following = false;
            $message = 'Đã hủy theo dõi.';
        } else {
            Follow::create([
                'follower_id' => $me->id,
                'following_id' => $user->id,
            ]);
            $following = true;
            $message = 'Đã theo dõi người dùng.';

            $this->notifyUser(
                $user->id,
                'follow',
                'Có người theo dõi mới',
                "{$me->full_name} đã bắt đầu theo dõi bạn.",
                ['user_id' => $me->id]
            );
        }

        $followersCount = Follow::where('following_id', $user->id)->count();

        return $this->success([
            'following' => $following,
            'followers_count' => $followersCount,
        ], $message);
    }

    public function followers(User $user, Request $request): JsonResponse
    {
        $followers = User::query()
            ->whereIn('id', Follow::where('following_id', $user->id)->select('follower_id'))
            ->with('role')
            ->withCount(['followers', 'following'])
            ->orderBy('full_name')
            ->paginate($this->perPage($request));

        return $this->paginated($followers);
    }

    public function following(User $user, Request $request): JsonResponse
    {
        $following = User::query()
            ->whereIn('id', Follow::where('follower_id', $user->id)->select('following_id'))
            ->with('role')
            ->withCount(['followers', 'following'])
            ->orderBy('full_name')
            ->paginate($this->perPage($request));

        return $this->paginated($following);
    }

    public function pets(User $user, Request $request): JsonResponse
    {
        $pets = $user->pets()
            ->where('status', 'active')
            ->with(['images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')])
            ->latest()
            ->paginate($this->perPage($request));

        return $this->paginated($pets);
    }

    public function posts(Request $request, User $user): JsonResponse
    {
        $viewer = $request->user('sanctum');

        $query = $user->posts()
            ->where('status', 'active')
            ->with([
                'user:id,full_name,avatar,role_id',
                'category:id,name,slug',
                'images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
            ])
            ->withCount(['likes', 'comments']);

        if (!$viewer || ($viewer->id !== $user->id && !$this->isAdminOrMod($viewer))) {
            $query->where('visibility', 'public');
        }

        $posts = $query->latest()->paginate($this->perPage($request));

        $likedIds = $viewer
            ? PostLike::where('user_id', $viewer->id)
                ->whereIn('post_id', $posts->getCollection()->pluck('id'))
                ->pluck('post_id')
                ->all()
            : [];

        $posts->getCollection()->transform(function ($post) use ($likedIds) {
            $post->setAttribute('is_liked', in_array($post->id, $likedIds, true));
            return $post;
        });

        return $this->paginated($posts);
    }
}
