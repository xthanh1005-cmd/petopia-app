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
        $this->get('/admin/login')->assertOk()->assertSee('Petopia Admin');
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
            ->assertSee('Happy Paws Grooming & Pet Coffee');

        $this->actingAs($admin)->get('/admin/users')
            ->assertOk()
            ->assertSee('Nguyễn Hoàng Long');

        $this->actingAs($admin)->get('/admin/pets')
            ->assertOk()
            ->assertSee('Poodle Tiny');

        $this->actingAs($admin)->get('/admin/posts')
            ->assertOk()
            ->assertSee('Kinh nghiệm trị nấm da');

        $this->actingAs($admin)->get('/admin/stores')
            ->assertOk()
            ->assertSee('Paws & Claws Pet Spa & Grooming');

        $this->actingAs($admin)->get('/admin/lost-and-adoption')
            ->assertOk()
            ->assertSee('Tìm chó Poodle lông nâu lạc');

        $this->actingAs($admin)->get('/admin/lost-and-adoption?tab=adoption')
            ->assertOk()
            ->assertSee('Tìm chủ yêu thương cho bé mèo mướp cứu hộ');

        $this->actingAs($admin)->get('/admin/lost-and-adoption?tab=requests')
            ->assertOk()
            ->assertSee('Chung cư 80m2');

        $this->actingAs($admin)->get('/admin/reports')
            ->assertOk()
            ->assertSee('Thông tin địa chỉ sai lệch');
    }

    public function test_admin_can_approve_store_and_handle_report(): void
    {
        $admin = User::where('email', 'admin@petopia.vn')->firstOrFail();
        $pendingStore = PetStore::where('status', 'pending')->firstOrFail();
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
            ->patch("/admin/reports/{$pendingReport->id}/handle", ['status' => 'resolved'])
            ->assertRedirect();

        $this->assertDatabaseHas('reports', [
            'id' => $pendingReport->id,
            'status' => 'resolved',
            'handled_by' => $admin->id,
        ]);
    }
}
