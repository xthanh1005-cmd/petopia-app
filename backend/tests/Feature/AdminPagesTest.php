<?php

namespace Tests\Feature;

use App\Models\PetStore;
use App\Models\Report;
use App\Models\User;
use Database\Seeders\PetopiaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PetopiaSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('Quản trị Petopia');
    }

    public function test_non_admin_user_cannot_access_admin_panel(): void
    {
        $petOwner = User::where('email', 'long.nguyen@gmail.com')->firstOrFail();

        $this->actingAs($petOwner)
            ->get('/admin')
            ->assertRedirect('/admin/login');
    }

    public function test_admin_can_view_all_admin_pages_with_database_data(): void
    {
        $admin = User::where('email', 'admin@petopia.vn')->firstOrFail();

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee('Tìm bé Corgi Mông Đào');

        $this->actingAs($admin)->get('/admin/users')
            ->assertOk()
            ->assertSee('Nguyễn Hoàng Long');

        $this->actingAs($admin)->get('/admin/pets')
            ->assertOk()
            ->assertSee('Vẹt Yến Phụng')
            ->assertSee('/uploads/pets/');

        $this->actingAs($admin)->get('/admin/posts')
            ->assertOk()
            ->assertSee('Kinh nghiệm trị nấm da');

        $this->actingAs($admin)->get('/admin/stores')
            ->assertOk()
            ->assertSee('VC Pet Shop')
            ->assertSee('/uploads/stores/');

        $this->actingAs($admin)->get('/admin/stores?q=Chaien')
            ->assertOk()
            ->assertSee('Chaien Pet Shop')
            ->assertSee('/uploads/stores/chaien-pet-shop.jpg');

        $this->actingAs($admin)->get('/admin/lost-pets')
            ->assertOk()
            ->assertSee('Tìm bé Corgi Mông Đào');

        $this->actingAs($admin)->get('/admin/lost-pets/1')
            ->assertOk()
            ->assertSee('/uploads/pets/');

        $this->actingAs($admin)->get('/admin/adoptions')
            ->assertOk()
            ->assertSee('Tìm chủ mới cho bé Sóc Bông Đuôi Xù');

        $this->actingAs($admin)->get('/admin/adoptions/posts/1')
            ->assertOk()
            ->assertSee('/uploads/pets/');

        $this->actingAs($admin)->get('/admin/adoptions?tab=requests')
            ->assertOk()
            ->assertSee('Căn hộ chung cư 85m2');

        $this->actingAs($admin)->get('/admin/reports')
            ->assertOk()
            ->assertSee('Thông tin địa chỉ sai lệch');
    }

    public function test_admin_can_approve_store_and_handle_report(): void
    {
        $admin = User::where('email', 'admin@petopia.vn')->firstOrFail();
        $pendingStore = PetStore::findOrFail(20);
        $pendingStore->update(['status' => 'pending', 'approved_by' => null, 'approved_at' => null]);
        $pendingReport = Report::where('status', 'pending')->firstOrFail();

        $this->actingAs($admin)
            ->patch("/admin/stores/{$pendingStore->id}/status", ['status' => 'approved'])
            ->assertRedirect();

        $this->assertDatabaseHas('pet_stores', [
            'id' => $pendingStore->id,
            'status' => 'approved',
            'approved_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->patch("/admin/reports/{$pendingReport->id}/handle", [
                'status' => 'resolved',
                'reason' => 'Đã xác minh vi phạm',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('reports', [
            'id' => $pendingReport->id,
            'status' => 'resolved',
            'handled_by' => $admin->id,
        ]);
    }
}
