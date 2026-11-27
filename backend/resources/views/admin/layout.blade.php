<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản trị Petopia') — Bảng điều khiển</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('vendor/bladewind/css/animate.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('vendor/bladewind/css/bladewind-ui-no-preflight.min.css') }}" rel="stylesheet" />
    <script src="{{ asset('vendor/bladewind/js/helpers.js') }}"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        canvas: '#F8FAFC',
                        surface: '#FFFFFF',
                        ink: '#0F172A',
                        muted: '#64748B',
                        line: '#E2E8F0',
                        accent: {
                            DEFAULT: '#2563EB',
                            hover: '#1D4ED8',
                            soft: '#EFF6FF',
                        },
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #F8FAFC; color: #0F172A; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        .bw-button {
            padding: 0.45rem 0.85rem !important;
            border-radius: 0.625rem !important;
            font-weight: 600 !important;
            font-size: 0.75rem !important;
            line-height: 1.25rem !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 0.375rem !important;
            white-space: nowrap !important;
            cursor: pointer !important;
        }
        .bw-button.tiny {
            padding: 0.35rem 0.7rem !important;
            font-size: 0.75rem !important;
        }
        .bw-button.small {
            padding: 0.45rem 0.85rem !important;
            font-size: 0.75rem !important;
        }
        .bw-button.secondary {
            border: 1px solid #CBD5E1 !important;
            background-color: #FFFFFF !important;
            color: #334155 !important;
        }
        .bw-button.secondary:hover {
            background-color: #F1F5F9 !important;
        }
        .bw-tag {
            white-space: nowrap !important;
        }
    </style>
</head>
<body class="font-sans antialiased min-h-screen flex">
@php
    $pendingStoresCount = \App\Models\PetStore::where('status', 'pending')->count();
    $pendingReportsCount = \App\Models\Report::where('status', 'pending')->count();
    $pendingPostsCount = \App\Models\Post::where('status', 'pending')->count();
    $activeLostCount = \App\Models\LostPetReport::where('status', 'lost')->count();
    $currentUser = auth()->user();
    $isSuperAdmin = $currentUser?->role?->slug === 'admin';

    $navGroups = [
        [
            'title' => 'TỔNG QUAN',
            'items' => [
                ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Tổng quan hệ thống'],
            ],
        ],
        [
            'title' => 'QUẢN LÝ CỘNG ĐỒNG',
            'items' => array_filter([
                ['route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'label' => 'Người dùng'],
                ['route' => 'admin.pets.index', 'pattern' => 'admin.pets.*', 'label' => 'Hồ sơ thú cưng'],
                ['route' => 'admin.posts.index', 'pattern' => 'admin.posts.*', 'label' => 'Bài viết cộng đồng', 'badge' => $pendingPostsCount],
                ['route' => 'admin.comments.index', 'pattern' => 'admin.comments.*', 'label' => 'Bình luận'],
                $isSuperAdmin ? ['route' => 'admin.post-categories.index', 'pattern' => 'admin.post-categories.*', 'label' => 'Danh mục bài viết'] : null,
            ]),
        ],
        [
            'title' => 'QUẢN LÝ DỊCH VỤ',
            'items' => array_filter([
                ['route' => 'admin.stores.index', 'pattern' => 'admin.stores.*', 'label' => 'Cửa hàng & Spa', 'badge' => $pendingStoresCount],
                $isSuperAdmin ? ['route' => 'admin.store-categories.index', 'pattern' => 'admin.store-categories.*', 'label' => 'Danh mục cửa hàng'] : null,
                ['route' => 'admin.store-reviews.index', 'pattern' => 'admin.store-reviews.*', 'label' => 'Đánh giá cửa hàng'],
            ]),
        ],
        [
            'title' => 'HOẠT ĐỘNG CỘNG ĐỒNG',
            'items' => [
                ['route' => 'admin.lost-pets.index', 'pattern' => 'admin.lost-pets.*', 'label' => 'Thú cưng thất lạc', 'badge' => $activeLostCount],
                ['route' => 'admin.adoptions.index', 'pattern' => 'admin.adoptions.*', 'label' => 'Nhận nuôi thú cưng'],
                ['route' => 'admin.reports.index', 'pattern' => 'admin.reports.*', 'label' => 'Báo cáo vi phạm', 'badge' => $pendingReportsCount, 'badgeColor' => 'bg-rose-100 text-rose-700'],
            ],
        ],
    ];
@endphp

<div id="admin-sidebar-overlay" onclick="toggleAdminSidebar()" class="fixed inset-0 bg-slate-900/40 z-30 hidden lg:hidden"></div>

<aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 shadow-sm">
    <div class="h-16 px-5 flex items-center justify-between border-b border-slate-200">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-center text-lg shadow-sm">
                🐾
            </div>
            <div>
                <div class="font-bold text-base tracking-tight text-slate-900 leading-none">Petopia</div>
                <div class="text-[11px] font-semibold text-blue-600 mt-0.5 uppercase tracking-wider">Trang Quản Trị</div>
            </div>
        </a>
        <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-slate-100">
            <x-bladewind::icon name="x-mark" class="w-5 h-5" />
        </button>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-2 overflow-y-auto">
        @foreach($navGroups as $groupIndex => $group)
            @php
                $isGroupActive = collect($group['items'])->contains(fn ($item) => request()->routeIs($item['pattern']));
                $groupBadge = collect($group['items'])->sum(fn ($item) => $item['badge'] ?? 0);
            @endphp

            @if($groupIndex === 0)
                <div class="mb-2">
                    <div class="px-3 mb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        {{ $group['title'] }}
                    </div>
                    @foreach($group['items'] as $item)
                        @php $active = request()->routeIs($item['pattern']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center justify-between px-3 py-2 rounded-xl text-[13px] font-medium transition-colors {{ $active ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="border-t border-slate-100 pt-2">
                    <button type="button"
                            onclick="toggleNavGroup('nav-group-{{ $groupIndex }}', 'nav-chevron-{{ $groupIndex }}')"
                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-[11px] font-bold uppercase tracking-wider transition-colors {{ $isGroupActive ? 'text-blue-700 bg-blue-50/70' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                        <span>{{ $group['title'] }}</span>
                        <span class="flex items-center gap-1.5">
                            @if($groupBadge > 0)
                                <span class="px-1.5 py-0.5 text-[10px] font-mono font-semibold rounded-full bg-amber-100 text-amber-800">
                                    {{ $groupBadge }}
                                </span>
                            @endif
                            <svg id="nav-chevron-{{ $groupIndex }}" class="w-3.5 h-3.5 transition-transform duration-200 {{ $isGroupActive ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>

                    <div id="nav-group-{{ $groupIndex }}" class="mt-1 space-y-0.5 pl-2 {{ $isGroupActive ? '' : 'hidden' }}">
                        @foreach($group['items'] as $item)
                            @php $active = request()->routeIs($item['pattern']); @endphp
                            <a href="{{ route($item['route']) }}"
                               class="flex items-center justify-between px-3 py-2 rounded-xl text-[13px] font-medium transition-colors {{ $active ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <span>{{ $item['label'] }}</span>
                                @if(!empty($item['badge']) && $item['badge'] > 0)
                                    <span class="px-2 py-0.5 text-[11px] font-mono font-semibold rounded-full {{ $item['badgeColor'] ?? 'bg-amber-100 text-amber-800' }}">
                                        {{ $item['badge'] }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </nav>

    <div class="p-3 border-t border-slate-200">
        <div class="flex items-center gap-3 px-2.5 py-2 rounded-xl bg-slate-50 border border-slate-100">
            @include('admin.partials.user_avatar', ['user' => $currentUser, 'size' => 'w-9 h-9 text-xs'])
            <div class="min-w-0 flex-1">
                <div class="text-xs font-semibold text-slate-900 truncate">{{ $currentUser->full_name }}</div>
                <div class="text-[11px] text-slate-500 truncate">{{ $currentUser->role?->name ?? 'Quản trị viên' }}</div>
            </div>
        </div>
        <form action="{{ route('admin.logout') }}" method="POST" class="mt-2">
            @csrf
            <x-bladewind::button can_submit="true" type="secondary" size="small" class="w-full">
                Đăng xuất
            </x-bladewind::button>
        </form>
    </div>
</aside>

<div class="flex-1 lg:pl-64 flex flex-col min-w-0">
    <header class="h-16 bg-white/95 backdrop-blur border-b border-slate-200 sticky top-0 z-20 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
                <x-bladewind::icon name="bars-3" class="w-5 h-5" />
            </button>
            <div>
                <h1 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">@yield('header', 'Bảng điều khiển')</h1>
                @hasSection('subheader')
                    <p class="text-xs text-slate-500 hidden sm:block">@yield('subheader')</p>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-2.5">
            <x-bladewind::tag label="{{ $currentUser->role?->name }}" color="{{ $isSuperAdmin ? 'blue' : 'gray' }}" />
            <x-bladewind::tag label="CSDL Trực tuyến" color="green" class="hidden sm:inline-flex" />
        </div>
    </header>

    <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-5">
        @if(session('success'))
            <x-bladewind::alert type="success" shade="dark">
                {{ session('success') }}
            </x-bladewind::alert>
        @endif

        @if(session('error'))
            <x-bladewind::alert type="error" shade="dark">
                {{ session('error') }}
            </x-bladewind::alert>
        @endif

        @if($errors->any())
            <x-bladewind::alert type="error" shade="dark">
                {{ $errors->first() }}
            </x-bladewind::alert>
        @endif

        @yield('content')
    </main>
</div>

<!-- Modal nhập lý do thao tác kiểm duyệt -->
<div id="reason-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-md w-full p-6 shadow-xl">
        <h3 id="reason-modal-title" class="text-base font-bold text-slate-900">Xác nhận thao tác</h3>
        <p id="reason-modal-desc" class="text-xs text-slate-500 mt-1"></p>
        <form id="reason-modal-form" method="POST" class="mt-4 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="reason-modal-method" value="PATCH">
            <input type="hidden" name="status" id="reason-modal-status" value="">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Lý do thực hiện <span class="text-rose-600">*</span></label>
                <textarea name="reason" id="reason-modal-input" rows="3" required
                          placeholder="Nhập lý do cụ thể để lưu nhật ký kiểm duyệt..."
                          class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:border-blue-500"></textarea>
            </div>
            <div class="flex items-center justify-end gap-2">
                <x-bladewind::button type="secondary" size="small" onclick="closeReasonModal()">Hủy</x-bladewind::button>
                <x-bladewind::button can_submit="true" color="blue" size="small">Xác nhận</x-bladewind::button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleAdminSidebar() {
        document.getElementById('admin-sidebar').classList.toggle('-translate-x-full');
        document.getElementById('admin-sidebar-overlay').classList.toggle('hidden');
    }

    function toggleNavGroup(groupId, chevronId) {
        const group = document.getElementById(groupId);
        const chevron = document.getElementById(chevronId);
        group.classList.toggle('hidden');
        chevron.classList.toggle('rotate-180');
    }

    function openReasonModal({ action, method = 'PATCH', status = '', title, desc }) {
        const modal = document.getElementById('reason-modal');
        document.getElementById('reason-modal-form').action = action;
        document.getElementById('reason-modal-method').value = method;
        document.getElementById('reason-modal-status').value = status;
        document.getElementById('reason-modal-title').textContent = title;
        document.getElementById('reason-modal-desc').textContent = desc || '';
        document.getElementById('reason-modal-input').value = '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeReasonModal() {
        const modal = document.getElementById('reason-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    let filterDebounceTimer;
    function debouncedFilterSubmit(form) {
        clearTimeout(filterDebounceTimer);
        filterDebounceTimer = setTimeout(() => form.submit(), 380);
    }
</script>
</body>
</html>
