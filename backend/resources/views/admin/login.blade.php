<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Quản trị — Petopia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('vendor/bladewind/css/animate.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('vendor/bladewind/css/bladewind-ui-no-preflight.min.css') }}" rel="stylesheet" />
    <script src="{{ asset('vendor/bladewind/js/helpers.js') }}"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bw-input {
            width: 100%;
            border: 1px solid #CBD5E1 !important;
            border-radius: 0.75rem !important;
            padding: 0.625rem 0.875rem !important;
            background-color: #F8FAFC !important;
            font-size: 0.875rem !important;
            color: #0F172A !important;
        }
        .bw-input:focus {
            outline: none !important;
            border-color: #2563EB !important;
            background-color: #FFFFFF !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15) !important;
        }
        .bw-button {
            padding: 0.625rem 1rem !important;
            border-radius: 0.75rem !important;
            font-weight: 600 !important;
            font-size: 0.8125rem !important;
            line-height: 1.25rem !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            white-space: nowrap !important;
        }
        .bw-button.secondary {
            border: 1px solid #CBD5E1 !important;
            background-color: #FFFFFF !important;
            color: #334155 !important;
        }
        .bw-button.secondary:hover {
            background-color: #F8FAFC !important;
        }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-900 min-h-screen flex items-center justify-center p-4">
<div class="w-full max-w-md">
    <x-bladewind::card class="p-3 shadow-sm">
        <div class="flex items-center gap-3.5 mb-6">
            <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-center text-2xl shadow-sm">
                🐾
            </div>
            <div>
                <h1 class="text-xl font-bold tracking-tight text-slate-900">Quản trị Petopia</h1>
                <p class="text-xs text-slate-500">Đăng nhập hệ thống quản trị cộng đồng thú cưng</p>
            </div>
        </div>

        @if(session('error'))
            <x-bladewind::alert type="error" shade="dark" class="mb-4">{{ session('error') }}</x-bladewind::alert>
        @endif

        @if(session('success'))
            <x-bladewind::alert type="success" shade="dark" class="mb-4">{{ session('success') }}</x-bladewind::alert>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email quản trị</label>
                <x-bladewind::input name="email" type="email" required="true" placeholder="admin@petopia.vn" selected_value="{{ old('email', 'admin@petopia.vn') }}" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Mật khẩu</label>
                <x-bladewind::input name="password" type="password" required="true" viewable="true" placeholder="Nhập mật khẩu" selected_value="password" />
            </div>

            <x-bladewind::checkbox name="remember" label="Ghi nhớ đăng nhập" />

            <x-bladewind::button can_submit="true" color="blue" class="w-full">
                Đăng nhập
            </x-bladewind::button>
        </form>
    </x-bladewind::card>
</div>
</body>
</html>
