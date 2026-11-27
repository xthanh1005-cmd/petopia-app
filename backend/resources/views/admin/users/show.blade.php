@extends('admin.layout')

@section('title', 'Chi tiết người dùng — Quản trị Petopia')
@section('header', ($isAdmin ? 'Hồ sơ quản trị viên #' : 'Chi tiết tài khoản #') . $user->id)
@section('subheader', $user->full_name . ' · ' . ($user->role?->name ?? 'Chưa phân quyền'))

@section('content')
<div class="flex items-center justify-between gap-3">
    <a href="{{ route('admin.users.index') }}">
        <x-bladewind::button type="secondary" size="small">&larr; Quay lại danh sách</x-bladewind::button>
    </a>
    @if($user->role?->slug !== 'admin' && $user->id !== auth()->id())
        @if($user->status === 'active')
            <x-bladewind::button color="red" size="small" onclick="openReasonModal({ action: '{{ route('admin.users.status', $user) }}', status: 'blocked', title: 'Khóa tài khoản người dùng', desc: '{{ addslashes($user->full_name) }}' })">
                Khóa tài khoản
            </x-bladewind::button>
        @else
            <form action="{{ route('admin.users.status', $user) }}" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="active">
                <x-bladewind::button can_submit="true" color="green" size="small">Mở khóa tài khoản</x-bladewind::button>
            </form>
        @endif
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <x-bladewind::card title="{{ $isAdmin ? 'Thông tin quản trị' : 'Thông tin cá nhân' }}">
        <div class="flex items-center gap-4 mb-4">
            @include('admin.partials.user_avatar', ['user' => $user, 'size' => 'w-14 h-14 text-lg'])
            <div class="min-w-0">
                <div class="font-bold text-slate-900">{{ $user->full_name }}</div>
                <div class="text-xs text-slate-500 truncate">{{ $user->email }}</div>
                <div class="mt-1.5 flex flex-wrap gap-1.5">
                    <x-bladewind::tag label="{{ $user->status === 'active' ? 'Hoạt động' : ($user->status === 'blocked' ? 'Đã khóa' : 'Chờ duyệt') }}"
                                      color="{{ $user->status === 'active' ? 'green' : ($user->status === 'blocked' ? 'red' : 'yellow') }}" />
                    @if($user->id === auth()->id() && $isAdmin)
                        <x-bladewind::tag label="Đang đăng nhập" color="blue" />
                    @endif
                </div>
            </div>
        </div>
        <dl class="space-y-2.5 text-xs border-t border-slate-100 pt-3">
            <div class="flex justify-between"><dt class="text-slate-500">Số điện thoại:</dt><dd class="font-mono font-semibold">{{ $user->phone ?? '—' }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Vai trò:</dt><dd class="font-semibold">{{ $user->role?->name ?? '—' }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Giới tính:</dt><dd>{{ $user->gender === 'male' ? 'Nam' : ($user->gender === 'female' ? 'Nữ' : 'Khác') }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Ngày sinh:</dt><dd class="font-mono">{{ $user->date_of_birth?->format('d/m/Y') ?? '—' }}</dd></div>
            <div><dt class="text-slate-500 mb-1">Địa chỉ:</dt><dd class="text-slate-800">{{ $user->address ?? '—' }}</dd></div>
        </dl>
    </x-bladewind::card>

    <div class="lg:col-span-2 space-y-5">
        @if($isAdmin)
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-bladewind::card>
                    <div class="text-xs text-slate-500">Cửa hàng đã duyệt</div>
                    <div class="text-2xl font-bold font-mono text-slate-900 mt-1">{{ $approvedStoresCount }}</div>
                </x-bladewind::card>
                <x-bladewind::card>
                    <div class="text-xs text-slate-500">Báo cáo đã xử lý</div>
                    <div class="text-2xl font-bold font-mono text-slate-900 mt-1">{{ $handledReportsCount }}</div>
                </x-bladewind::card>
                <x-bladewind::card>
                    <div class="text-xs text-slate-500">Thao tác ghi nhận</div>
                    <div class="text-2xl font-bold font-mono text-blue-600 mt-1">{{ $activityLogs->count() }}</div>
                </x-bladewind::card>
            </div>

            <x-bladewind::card title="Nhật ký hoạt động quản trị của {{ $user->full_name }}">
                @forelse($activityLogs as $log)
                    <div class="py-2.5 border-b border-slate-100 last:border-0 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-slate-900">{{ $log->action }} ({{ $log->target_type }} #{{ $log->target_id }})</span>
                            <span class="font-mono text-slate-500">{{ $log->created_at?->format('d/m/Y H:i') }}</span>
                        </div>
                        @if($log->reason)
                            <div class="text-slate-600 mt-0.5">Lý do: {{ $log->reason }}</div>
                        @endif
                    </div>
                @empty
                    <x-bladewind::empty-state message="Chưa có thao tác quản trị nào được ghi nhận." />
                @endforelse
            </x-bladewind::card>

        @elseif($roleSlug === 'caretaker')
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-bladewind::card>
                    <div class="text-xs text-slate-500">Lịch chăm sóc phụ trách</div>
                    <div class="text-2xl font-bold font-mono text-slate-900 mt-1">{{ $careReminders->count() }}</div>
                </x-bladewind::card>
                <x-bladewind::card>
                    <div class="text-xs text-slate-500">Đã hoàn thành</div>
                    <div class="text-2xl font-bold font-mono text-emerald-600 mt-1">{{ $careReminders->where('status', 'completed')->count() }}</div>
                </x-bladewind::card>
                <x-bladewind::card>
                    <div class="text-xs text-slate-500">Bài viết chia sẻ</div>
                    <div class="text-2xl font-bold font-mono text-blue-600 mt-1">{{ $user->posts->count() }}</div>
                </x-bladewind::card>
            </div>

            <x-bladewind::card title="Lịch chăm sóc thú cưng phụ trách ({{ $careReminders->count() }})">
                @forelse($careReminders as $rem)
                    <div class="flex items-center justify-between gap-3 py-3 border-b border-slate-100 last:border-0">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($rem->pet)
                                <img src="{{ $rem->pet->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($rem->pet->name) }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0">
                            @endif
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-slate-900">{{ $rem->title }}</div>
                                <div class="text-xs text-slate-500">Thú cưng: <strong>{{ $rem->pet?->name ?? '—' }}</strong> · {{ $rem->note }}</div>
                                <div class="text-[11px] font-mono text-slate-400 mt-0.5">{{ $rem->reminder_date }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <x-bladewind::tag label="{{ $rem->status === 'completed' ? 'Hoàn thành' : 'Đang chờ' }}" color="{{ $rem->status === 'completed' ? 'green' : 'yellow' }}" />
                            @if($rem->pet)
                                <a href="{{ route('admin.pets.show', $rem->pet) }}" class="text-xs font-semibold text-blue-600 hover:underline whitespace-nowrap">Xem thú cưng &rarr;</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <x-bladewind::empty-state message="Chưa có lịch chăm sóc nào được giao." />
                @endforelse
            </x-bladewind::card>

            <x-bladewind::card title="Bài viết chia sẻ kinh nghiệm chăm sóc ({{ $user->posts->count() }})">
                @forelse($user->posts as $post)
                    <div class="py-2.5 border-b border-slate-100 last:border-0 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($post->images->first())
                                <img src="{{ $post->images->first()->image_url }}" alt="Ảnh bài viết" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0">
                            @endif
                            <div class="min-w-0">
                                <div class="text-xs font-semibold text-blue-600">{{ $post->category?->name ?? 'Chăm sóc' }}</div>
                                <div class="text-sm text-slate-800 truncate">{{ $post->content }}</div>
                            </div>
                        </div>
                        <a href="{{ route('admin.posts.show', $post) }}" class="text-xs font-semibold text-blue-600 hover:underline whitespace-nowrap">Xem bài &rarr;</a>
                    </div>
                @empty
                    <x-bladewind::empty-state message="Chưa có bài viết chia sẻ nào." />
                @endforelse
            </x-bladewind::card>

        @elseif($roleSlug === 'store_owner')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-bladewind::card>
                    <div class="text-xs text-slate-500">Cửa hàng & Spa đang quản lý</div>
                    <div class="text-2xl font-bold font-mono text-slate-900 mt-1">{{ $user->petStores->count() }}</div>
                </x-bladewind::card>
                <x-bladewind::card>
                    <div class="text-xs text-slate-500">Bài viết cộng đồng</div>
                    <div class="text-2xl font-bold font-mono text-slate-900 mt-1">{{ $user->posts->count() }}</div>
                </x-bladewind::card>
            </div>

            <x-bladewind::card title="Cửa hàng & Spa đang quản lý ({{ $user->petStores->count() }})">
                @forelse($user->petStores as $store)
                    <div class="flex items-center justify-between gap-3 py-3 border-b border-slate-100 last:border-0">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($store->images->first())
                                <img src="{{ $store->images->first()->image_url }}" alt="{{ $store->name }}" class="w-14 h-14 rounded-xl object-cover border border-slate-200 shrink-0">
                            @else
                                <div class="w-14 h-14 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 text-xs shrink-0">Ảnh</div>
                            @endif
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-slate-900 truncate">{{ $store->name }}</div>
                                <div class="text-xs text-slate-500 truncate">{{ $store->category?->name ?? 'Cửa hàng' }} · {{ $store->address }}</div>
                                <div class="text-[11px] font-mono text-slate-400 mt-0.5">{{ $store->images->count() }} hình ảnh</div>
                            </div>
                        </div>
                        <a href="{{ route('admin.stores.show', $store) }}" class="text-xs font-semibold text-blue-600 hover:underline whitespace-nowrap ml-3">Xem cửa hàng &rarr;</a>
                    </div>
                @empty
                    <x-bladewind::empty-state message="Chủ cửa hàng chưa đăng ký cơ sở nào." />
                @endforelse
            </x-bladewind::card>

        @elseif($roleSlug === 'veterinarian')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-bladewind::card>
                    <div class="text-xs text-slate-500">Bài viết tư vấn sức khỏe</div>
                    <div class="text-2xl font-bold font-mono text-slate-900 mt-1">{{ $user->posts->count() }}</div>
                </x-bladewind::card>
                <x-bladewind::card>
                    <div class="text-xs text-slate-500">Bình luận giải đáp</div>
                    <div class="text-2xl font-bold font-mono text-blue-600 mt-1">{{ $user->comments->count() }}</div>
                </x-bladewind::card>
            </div>

            <x-bladewind::card title="Bài viết tư vấn chuyên môn ({{ $user->posts->count() }})">
                @forelse($user->posts as $post)
                    <div class="py-2.5 border-b border-slate-100 last:border-0 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($post->images->first())
                                <img src="{{ $post->images->first()->image_url }}" alt="Ảnh bài viết" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0">
                            @endif
                            <div class="min-w-0">
                                <div class="text-xs font-semibold text-blue-600">{{ $post->category?->name ?? 'Tư vấn' }}</div>
                                <div class="text-sm text-slate-800 truncate">{{ $post->content }}</div>
                            </div>
                        </div>
                        <a href="{{ route('admin.posts.show', $post) }}" class="text-xs font-semibold text-blue-600 hover:underline whitespace-nowrap">Xem bài &rarr;</a>
                    </div>
                @empty
                    <x-bladewind::empty-state message="Chưa có bài viết tư vấn nào." />
                @endforelse
            </x-bladewind::card>

            <x-bladewind::card title="Bình luận giải đáp gần đây ({{ $user->comments->count() }})">
                @forelse($user->comments->take(5) as $comment)
                    <div class="py-2.5 border-b border-slate-100 last:border-0 text-xs">
                        <div class="text-slate-800">{{ $comment->content }}</div>
                        @if($comment->post)
                            <a href="{{ route('admin.comments.index', ['post_id' => $comment->post_id]) }}" class="text-blue-600 hover:underline mt-0.5 inline-block">Tại bài viết #{{ $comment->post_id }} &rarr;</a>
                        @endif
                    </div>
                @empty
                    <x-bladewind::empty-state message="Chưa có bình luận giải đáp nào." />
                @endforelse
            </x-bladewind::card>

        @else
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-bladewind::card>
                    <div class="text-xs text-slate-500">Thú cưng đang nuôi</div>
                    <div class="text-2xl font-bold font-mono text-slate-900 mt-1">{{ $user->pets->count() }}</div>
                </x-bladewind::card>
                <x-bladewind::card>
                    <div class="text-xs text-slate-500">Bài viết cộng đồng</div>
                    <div class="text-2xl font-bold font-mono text-slate-900 mt-1">{{ $user->posts->count() }}</div>
                </x-bladewind::card>
                <x-bladewind::card>
                    <div class="text-xs text-slate-500">Tin thất lạc / Nhận nuôi</div>
                    <div class="text-2xl font-bold font-mono text-blue-600 mt-1">{{ $lostCount + $adoptionCount }}</div>
                </x-bladewind::card>
            </div>

            <x-bladewind::card title="Thú cưng đang sở hữu ({{ $user->pets->count() }})">
                @forelse($user->pets as $pet)
                    <div class="flex items-center justify-between py-2.5 border-b border-slate-100 last:border-0">
                        <div class="flex items-center gap-3">
                            <img src="{{ $pet->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($pet->name) }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0">
                            <div>
                                <div class="text-sm font-semibold text-slate-900">{{ $pet->name }}</div>
                                <div class="text-xs text-slate-500">{{ $pet->species }} · {{ $pet->breed ?? '—' }}</div>
                            </div>
                        </div>
                        <a href="{{ route('admin.pets.show', $pet) }}" class="text-xs font-semibold text-blue-600 hover:underline whitespace-nowrap">Xem hồ sơ &rarr;</a>
                    </div>
                @empty
                    <x-bladewind::empty-state message="Chủ nuôi chưa đăng ký thú cưng nào." />
                @endforelse
            </x-bladewind::card>

            <x-bladewind::card title="Bài viết cộng đồng gần đây ({{ $user->posts->count() }})">
                @forelse($user->posts->take(5) as $post)
                    <div class="py-2.5 border-b border-slate-100 last:border-0 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($post->images->first())
                                <img src="{{ $post->images->first()->image_url }}" alt="Ảnh bài viết" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0">
                            @endif
                            <div class="min-w-0">
                                <div class="text-xs font-semibold text-blue-600">{{ $post->category?->name ?? 'Chung' }}</div>
                                <div class="text-sm text-slate-800 truncate">{{ $post->content }}</div>
                            </div>
                        </div>
                        <a href="{{ route('admin.posts.show', $post) }}" class="text-xs font-semibold text-blue-600 hover:underline whitespace-nowrap">Xem bài &rarr;</a>
                    </div>
                @empty
                    <x-bladewind::empty-state message="Chưa có bài viết nào." />
                @endforelse
            </x-bladewind::card>
        @endif
    </div>
</div>
@endsection
