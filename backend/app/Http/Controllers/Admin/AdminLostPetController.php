<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\LostPetReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminLostPetController extends Controller
{
    private function isAdminOwned(LostPetReport $report): bool
    {
        return $report->user_id === auth()->id() || $report->user?->role?->slug === 'admin';
    }

    private function collectImages(Request $request, array $existing = []): array
    {
        $images = collect($existing)->filter()->values();

        if ($request->hasFile('image_files')) {
            $dir = public_path('uploads/lost_pets');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            foreach ($request->file('image_files') as $file) {
                if ($file && $file->isValid()) {
                    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $file->move($dir, $filename);
                    $images->push(asset('uploads/lost_pets/' . $filename));
                }
            }
        }

        return $images->unique()->values()->all();
    }

    public function index(Request $request): View
    {
        $isTrash = $request->boolean('trash');
        $query = ($isTrash ? LostPetReport::onlyTrashed() : LostPetReport::query())->with(['user.role', 'pet']);

        if ($search = trim((string) $request->get('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('last_seen_address', 'like', "%{$search}%")
                    ->orWhere('breed', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $lostReports = $query->latest('lost_date')->paginate(10)->withQueryString();

        return view('admin.lost_pets.index', compact('lostReports', 'isTrash'));
    }

    public function trash(Request $request): View
    {
        $request->merge(['trash' => '1']);
        return $this->index($request);
    }

    public function restore(int $id): RedirectResponse
    {
        LostPetReport::onlyTrashed()->findOrFail($id)->restore();
        AdminActivityLog::record('Khôi phục tin thú cưng thất lạc', 'lost_pet_report', $id, 'Khôi phục từ thùng rác');
        return redirect()->route('admin.lost-pets.trash')->with('success', "Đã khôi phục tin thất lạc #{$id}.");
    }

    public function forceDelete(int $id): RedirectResponse
    {
        LostPetReport::onlyTrashed()->findOrFail($id)->forceDelete();
        AdminActivityLog::record('Xóa vĩnh viễn tin thất lạc', 'lost_pet_report', $id, 'Xóa khỏi thùng rác');
        return redirect()->route('admin.lost-pets.trash')->with('success', "Đã xóa vĩnh viễn tin thất lạc #{$id}.");
    }

    public function create(): View
    {
        return view('admin.lost_pets.form', ['report' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'species' => ['required', 'string', 'max:50'],
            'breed' => ['nullable', 'string', 'max:100'],
            'last_seen_address' => ['required', 'string', 'max:255'],
            'lost_date' => ['required', 'date'],
            'contact_phone' => ['required', 'string', 'max:20'],
            'reward_type' => ['required', 'in:none,negotiable,amount'],
            'reward' => ['nullable', 'numeric', 'min:0'],
            'description' => ['required', 'string'],
            'image_files.*' => ['nullable', 'image', 'max:5120'],
        ]);

        $reward = match ($data['reward_type']) {
            'negotiable' => null,
            'amount' => (float) ($data['reward'] ?? 0),
            default => 0,
        };

        $images = $this->collectImages($request);

        $report = LostPetReport::create([
            'user_id' => auth()->id(),
            'title' => $data['title'],
            'species' => $data['species'],
            'breed' => $data['breed'] ?? null,
            'last_seen_address' => $data['last_seen_address'],
            'lost_date' => $data['lost_date'],
            'contact_phone' => $data['contact_phone'],
            'reward' => $reward,
            'description' => $data['description'],
            'images' => $images ?: null,
            'status' => 'lost',
        ]);

        AdminActivityLog::record(
            'Đăng tin thú cưng thất lạc mới',
            'lost_pet_report',
            $report->id,
            'Quản trị viên tạo tin báo thú cưng thất lạc mới'
        );

        return redirect()->route('admin.lost-pets.show', $report)
            ->with('success', "Đã tạo tin thú cưng thất lạc #{$report->id}.");
    }

    public function show(LostPetReport $report): View
    {
        $report->load(['user.role', 'pet.images']);
        $isAdminOwned = $this->isAdminOwned($report);

        return view('admin.lost_pets.show', compact('report', 'isAdminOwned'));
    }

    public function edit(LostPetReport $report): View|RedirectResponse
    {
        $report->load('user.role');
        if (!$this->isAdminOwned($report)) {
            return redirect()->route('admin.lost-pets.show', $report)
                ->with('error', 'Không thể chỉnh sửa bài đăng của người dùng.');
        }

        return view('admin.lost_pets.form', compact('report'));
    }

    public function update(Request $request, LostPetReport $report): RedirectResponse
    {
        $report->load('user.role');
        if (!$this->isAdminOwned($report)) {
            return redirect()->route('admin.lost-pets.show', $report)
                ->with('error', 'Không thể chỉnh sửa bài đăng của người dùng.');
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'species' => ['required', 'string', 'max:50'],
            'breed' => ['nullable', 'string', 'max:100'],
            'last_seen_address' => ['required', 'string', 'max:255'],
            'lost_date' => ['required', 'date'],
            'contact_phone' => ['required', 'string', 'max:20'],
            'reward_type' => ['required', 'in:none,negotiable,amount'],
            'reward' => ['nullable', 'numeric', 'min:0'],
            'description' => ['required', 'string'],
            'status' => ['required', 'in:lost,found,closed'],
            'existing_images' => ['nullable', 'array'],
            'image_files.*' => ['nullable', 'image', 'max:5120'],
        ]);

        $reward = match ($data['reward_type']) {
            'negotiable' => null,
            'amount' => (float) ($data['reward'] ?? 0),
            default => 0,
        };

        $images = $this->collectImages($request, $request->input('existing_images', []));

        $report->update([
            'title' => $data['title'],
            'species' => $data['species'],
            'breed' => $data['breed'] ?? null,
            'last_seen_address' => $data['last_seen_address'],
            'lost_date' => $data['lost_date'],
            'contact_phone' => $data['contact_phone'],
            'reward' => $reward,
            'description' => $data['description'],
            'status' => $data['status'],
            'images' => $images ?: null,
        ]);

        AdminActivityLog::record(
            'Chỉnh sửa tin thú cưng thất lạc',
            'lost_pet_report',
            $report->id,
            'Quản trị viên cập nhật tin thất lạc của admin'
        );

        return redirect()->route('admin.lost-pets.show', $report)
            ->with('success', "Đã cập nhật tin thú cưng thất lạc #{$report->id}.");
    }

    public function destroy(LostPetReport $report): RedirectResponse
    {
        $report->load('user.role');
        $isAdminOwned = $this->isAdminOwned($report);
        $canDelete = $isAdminOwned || $report->status === 'closed';

        if (!$canDelete) {
            return back()->with('error', 'Chỉ có thể xóa bài đăng của người dùng khi bài đăng đã bị đóng (vi phạm hoặc người dùng tự đóng).');
        }

        $reportId = $report->id;
        $report->delete();

        AdminActivityLog::record(
            'Xóa tin thú cưng thất lạc',
            'lost_pet_report',
            $reportId,
            $isAdminOwned ? 'Quản trị viên xóa bài đăng của admin' : 'Xóa bài đăng đã đóng'
        );

        return redirect()->route('admin.lost-pets.index')
            ->with('success', "Đã xóa tin thú cưng thất lạc #{$reportId}.");
    }

    public function updateStatus(Request $request, LostPetReport $report): RedirectResponse
    {
        $report->load('user.role');
        $data = $request->validate([
            'status' => ['required', 'in:lost,found,closed'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        if ($data['status'] !== 'closed' && !$this->isAdminOwned($report)) {
            return back()->with('error', 'Chỉ chủ bài đăng mới có quyền xác nhận đã tìm thấy hoặc mở lại tin.');
        }

        $old = $report->status;
        $report->update(['status' => $data['status']]);

        AdminActivityLog::record(
            'Cập nhật trạng thái tin thất lạc',
            'lost_pet_report',
            $report->id,
            $data['reason'],
            ['from' => $old, 'to' => $data['status']]
        );

        return back()->with('success', "Đã cập nhật trạng thái tin thất lạc #{$report->id}.");
    }
}
