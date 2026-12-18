<?php

namespace App\Http\Controllers\Api;

use App\Models\Role;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends ApiController
{
    public function roles(): JsonResponse
    {
        $roles = Role::query()->orderBy('id')->get();

        return $this->success($roles);
    }

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:191', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'address' => ['nullable', 'string', 'max:255'],
            'role_slug' => ['nullable', Rule::in(['pet_owner', 'store_owner'])],
        ]);

        $roleSlug = $validated['role_slug'] ?? 'pet_owner';
        $role = Role::where('slug', $roleSlug)->first();
        if (!$role) {
            return $this->error('Vai trò đăng ký không hợp lệ hoặc chưa được khởi tạo.', 422);
        }

        $user = DB::transaction(function () use ($validated, $role) {
            $user = User::create([
                'role_id' => $role->id,
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => $validated['password'],
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'] ?? 'other',
                'address' => $validated['address'] ?? null,
                'status' => 'active',
            ]);

            UserRole::create([
                'user_id' => $user->id,
                'role_id' => $role->id,
            ]);

            return $user;
        });

        $token = $user->createToken('mobile-app')->plainTextToken;
        $user->load(['role', 'roles'])->loadCount(['pets', 'posts', 'followers', 'following']);

        return $this->success([
            'user' => $user,
            'token' => $token,
        ], 'Đăng ký tài khoản thành công.', 201);
    }

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::with(['role', 'roles'])->where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return $this->error('Email hoặc mật khẩu không chính xác.', 401);
        }

        if ($user->status !== 'active') {
            return $this->error('Tài khoản hiện đang bị khóa hoặc chưa được kích hoạt.', 403);
        }

        $token = $user->createToken('mobile-app')->plainTextToken;
        $user->loadCount(['pets', 'posts', 'followers', 'following']);

        return $this->success([
            'user' => $user,
            'token' => $token,
        ], 'Đăng nhập thành công.');
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return $this->success(null, 'Đã đăng xuất.');
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user()
            ->load(['role', 'roles'])
            ->loadCount(['pets', 'posts', 'followers', 'following']);

        return $this->success($user);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();

        $avatarRules = $request->hasFile('avatar')
            ? ['nullable', 'image', 'max:5120']
            : ['nullable', 'string', 'max:255'];

        $validated = $request->validate([
            'full_name' => ['sometimes', 'required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($user->id)],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'address' => ['nullable', 'string', 'max:255'],
            'avatar' => $avatarRules,
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $this->storeUploadedFile($request->file('avatar'), 'avatars');
        }

        $user->update($validated);
        $user->load(['role', 'roles'])->loadCount(['pets', 'posts', 'followers', 'following']);

        return $this->success($user, 'Cập nhật hồ sơ thành công.');
    }

    public function uploadAvatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'max:5120'],
        ]);

        $url = $this->storeUploadedFile($request->file('avatar'), 'avatars');
        $user = $request->user();
        $user->update(['avatar' => $url]);

        return $this->success([
            'avatar' => $url,
            'user' => $user->fresh(['role', 'roles']),
        ], 'Cập nhật ảnh đại diện thành công.');
    }

    public function changePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = $request->user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return $this->error('Mật khẩu hiện tại không chính xác.', 422, [
                'current_password' => ['Mật khẩu hiện tại không chính xác.'],
            ]);
        }

        $user->update([
            'password' => $validated['password'],
        ]);

        return $this->success(null, 'Đổi mật khẩu thành công.');
    }
}
