<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\LostPetReport;
use App\Models\Pet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPetController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pet::with(['user', 'images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'), 'healthRecords', 'reminders', 'lostReports'])
            ->withCount(['healthRecords', 'reminders']);

        if ($search = trim((string) $request->get('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('breed', 'like', "%{$search}%")
                    ->orWhere('color', 'like', "%{$search}%");
            });
        }

        if ($species = $request->get('species')) {
            $query->where('species', $species);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $pets = $query->latest()->paginate(10)->withQueryString();
        $speciesList = Pet::select('species')->distinct()->pluck('species');

        return view('admin.pets.index', compact('pets', 'speciesList'));
    }

    public function show(Pet $pet): View
    {
        $pet->load(['user', 'images', 'healthRecords', 'reminders', 'lostReports']);

        return view('admin.pets.show', compact('pet'));
    }

    public function publishLostReport(Request $request, Pet $pet): RedirectResponse
    {
        if ($pet->status !== 'lost') {
            return back()->with('error', 'Chỉ có thể đăng tin tìm giúp chủ khi thú cưng đang ở trạng thái Thất lạc.');
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'last_seen_address' => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:20'],
            'description' => ['required', 'string'],
        ]);

        $pet->load('images');
        $images = $pet->images->pluck('image_url')->values()->all();
        if (empty($images) && $pet->avatar) {
            $images = [$pet->avatar];
        }

        $report = LostPetReport::create([
            'user_id' => $pet->user_id,
            'pet_id' => $pet->id,
            'title' => $data['title'],
            'description' => $data['description'],
            'images' => $images ?: null,
            'species' => $pet->species,
            'breed' => $pet->breed,
            'last_seen_address' => $data['last_seen_address'],
            'lost_date' => now(),
            'contact_phone' => $data['contact_phone'],
            'reward' => 0,
            'status' => 'lost',
        ]);

        AdminActivityLog::record(
            'Đăng tin tìm thú cưng giúp chủ nuôi',
            'lost_pet_report',
            $report->id,
            "Hỗ trợ đăng tin tìm bé {$pet->name} (#{$pet->id})"
        );

        return redirect()->route('admin.lost-pets.show', $report)
            ->with('success', "Đã đăng tin tìm kiếm bé {$pet->name} giúp chủ nuôi.");
    }

    public function updateStatus(Request $request, Pet $pet): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:active,lost,adopted,deceased'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $old = $pet->status;
        $pet->update(['status' => $data['status']]);

        AdminActivityLog::record(
            'Can thiệp trạng thái hồ sơ thú cưng',
            'pet',
            $pet->id,
            $data['reason'],
            ['from' => $old, 'to' => $data['status']]
        );

        return back()->with('success', "Đã cập nhật trạng thái thú cưng {$pet->name}.");
    }
}
