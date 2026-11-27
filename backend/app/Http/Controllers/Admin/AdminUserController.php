<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\PetStore;
use App\Models\Report;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with('role')->withCount(['pets', 'posts', 'petStores']);

        if ($search = trim((string) $request->get('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($roleId = $request->get('role_id')) {
            $query->where('role_id', $roleId);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $users = $query->latest()->paginate(10)->withQueryString();
        $roles = Role::orderBy('id')->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function show(User $user): View
    {
        $roleSlug = $user->role?->slug ?? 'pet_owner';
        $user->load(['role', 'pets.images', 'posts.category', 'posts.images', 'petStores.category', 'petStores.images', 'comments.post']);

        $isAdmin = $roleSlug === 'admin';
        $activityLogs = $isAdmin
            ? AdminActivityLog::where('admin_id', $user->id)->latest('created_at')->take(20)->get()
            : collect();
        $approvedStoresCount = $isAdmin ? PetStore::where('approved_by', $user->id)->count() : 0;
        $handledReportsCount = $isAdmin ? Report::where('handled_by', $user->id)->count() : 0;

        $lostCount = $roleSlug === 'pet_owner' ? \App\Models\LostPetReport::where('user_id', $user->id)->count() : 0;
        $adoptionCount = $roleSlug === 'pet_owner' ? \App\Models\AdoptionPost::where('user_id', $user->id)->count() : 0;
        $careReminders = $roleSlug === 'caretaker'
            ? \App\Models\HealthReminder::with('pet')->where('user_id', $user->id)->latest('reminder_date')->get()
            : collect();

        return view('admin.users.show', compact(
            'user',
            'roleSlug',
            'isAdmin',
            'activityLogs',
            'approvedStoresCount',
            'handledReportsCount',
            'lostCount',
            'adoptionCount',
            'careReminders'
        ));
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:active,blocked,pending'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        if ($user->id === $request->user()->id && $data['status'] !== 'active') {
            return back()->with('error', 'Không thể tự khóa tài khoản đang đăng nhập.');
        }

        if ($user->role?->slug === 'admin' && $data['status'] !== 'active') {
            return back()->with('error', 'Không thể khóa tài khoản Quản trị viên.');
        }

        if ($data['status'] === 'blocked' && empty(trim((string) ($data['reason'] ?? '')))) {
            return back()->with('error', 'Vui lòng nhập lý do khi khóa tài khoản người dùng.');
        }

        $old = $user->status;
        $user->update(['status' => $data['status']]);

        $statusLabels = [
            'active' => 'Hoạt động',
            'blocked' => 'Đã khóa',
            'pending' => 'Chờ duyệt',
        ];
        $label = $statusLabels[$data['status']] ?? $data['status'];

        AdminActivityLog::record(
            $data['status'] === 'blocked' ? 'Khóa tài khoản' : 'Cập nhật trạng thái tài khoản',
            'user',
            $user->id,
            $data['reason'] ?? null,
            ['from' => $old, 'to' => $data['status']]
        );

        return back()->with('success', "Đã cập nhật trạng thái của {$user->full_name} thành {$label}.");
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Không thể tự thay đổi vai trò của chính mình.');
        }

        $oldRoleId = $user->role_id;
        DB::transaction(function () use ($user, $data) {
            $user->update(['role_id' => $data['role_id']]);
            DB::table('user_roles')->updateOrInsert(
                ['user_id' => $user->id, 'role_id' => $data['role_id']],
                ['created_at' => now()]
            );
        });

        AdminActivityLog::record(
            'Phân quyền vai trò người dùng',
            'user',
            $user->id,
            null,
            ['from_role_id' => $oldRoleId, 'to_role_id' => $data['role_id']]
        );

        return back()->with('success', "Đã cập nhật vai trò cho {$user->full_name}.");
    }
}
