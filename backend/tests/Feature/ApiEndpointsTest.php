<?php

namespace Tests\Feature;

use App\Models\AdoptionPost;
use App\Models\Comment;
use App\Models\LostPetReport;
use App\Models\Notification;
use App\Models\Pet;
use App\Models\PetStore;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\PetopiaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiEndpointsTest extends TestCase
{
    use RefreshDatabase;

    private array $createdUploadPaths = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PetopiaSeeder::class);
    }

    protected function tearDown(): void
    {
        foreach ($this->createdUploadPaths as $path) {
            if (is_string($path) && file_exists($path)) {
                File::delete($path);
            }
        }
        parent::tearDown();
    }

    private function trackUploadedUrl(?string $url): void
    {
        if (!$url) {
            return;
        }
        $parsed = parse_url($url, PHP_URL_PATH);
        if ($parsed && str_starts_with($parsed, '/uploads/')) {
            $this->createdUploadPaths[] = public_path(ltrim($parsed, '/'));
        }
    }

    public function test_auth_register_login_me_profile_password_logout(): void
    {
        $this->getJson('/api/roles')
            ->assertOk()
            ->assertJsonPath('success', true);

        $registerRes = $this->postJson('/api/auth/register', [
            'full_name' => 'Test Pet Owner',
            'email' => 'newuser@petopia.vn',
            'phone' => '0999888777',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $registerRes->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'newuser@petopia.vn')
            ->assertJsonStructure(['data' => ['user', 'token']]);

        $token = $registerRes->json('data.token');

        $this->withToken($token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'newuser@petopia.vn');

        $this->withToken($token)
            ->putJson('/api/auth/profile', [
                'full_name' => 'Updated Pet Owner',
                'address' => 'Quận 1, TP.HCM',
            ])
            ->assertOk()
            ->assertJsonPath('data.full_name', 'Updated Pet Owner');

        $this->withToken($token)
            ->putJson('/api/auth/password', [
                'current_password' => 'secret123',
                'password' => 'newsecret123',
                'password_confirmation' => 'newsecret123',
            ])
            ->assertOk();

        $this->withToken($token)
            ->postJson('/api/auth/logout')
            ->assertOk();

        $this->postJson('/api/auth/login', [
            'email' => 'newuser@petopia.vn',
            'password' => 'newsecret123',
        ])->assertOk()->assertJsonStructure(['data' => ['user', 'token']]);
    }

    public function test_users_and_follow_endpoints(): void
    {
        $long = User::where('email', 'long.nguyen@gmail.com')->firstOrFail();
        $bao = User::where('email', 'bao.pham@gmail.com')->firstOrFail();

        $this->getJson('/api/users')->assertOk()->assertJsonPath('success', true);
        $this->getJson("/api/users/{$long->id}")->assertOk()->assertJsonPath('data.id', $long->id);
        $this->getJson("/api/users/{$long->id}/followers")->assertOk();
        $this->getJson("/api/users/{$long->id}/following")->assertOk();
        $this->getJson("/api/users/{$long->id}/pets")->assertOk();
        $this->getJson("/api/users/{$long->id}/posts")->assertOk();

        Sanctum::actingAs($long);

        $this->postJson("/api/users/{$long->id}/follow")->assertStatus(422);

        $this->postJson("/api/users/{$bao->id}/follow")
            ->assertOk()
            ->assertJsonPath('data.following', true);

        $this->postJson("/api/users/{$bao->id}/follow")
            ->assertOk()
            ->assertJsonPath('data.following', false);
    }

    public function test_pets_images_health_records_and_reminders(): void
    {
        $long = User::where('email', 'long.nguyen@gmail.com')->firstOrFail();
        $mai = User::where('email', 'mai.tran@gmail.com')->firstOrFail();

        Sanctum::actingAs($long);

        $petRes = $this->postJson('/api/pets', [
            'name' => 'Cà Phê',
            'species' => 'Chó',
            'breed' => 'Shiba Inu',
            'gender' => 'male',
            'weight' => 9.5,
            'height' => 38.0,
        ])->assertCreated()->assertJsonPath('data.name', 'Cà Phê');

        $petId = $petRes->json('data.id');

        $this->getJson('/api/pets')->assertOk();
        $showPet = $this->getJson("/api/pets/{$petId}")->assertOk();
        $this->assertEquals(38.0, (float) $showPet->json('data.height'));
        $this->putJson("/api/pets/{$petId}", ['weight' => 10.2])->assertOk();

        $imgRes = $this->postJson("/api/pets/{$petId}/images", [
            'image_url' => 'https://example.com/shiba.jpg',
            'caption' => 'Cà Phê cười',
        ])->assertCreated();
        $imgId = $imgRes->json('data.id');

        $this->getJson("/api/pets/{$petId}/images")->assertOk();
        $this->deleteJson("/api/pets/{$petId}/images/{$imgId}")->assertOk();

        $recordRes = $this->postJson("/api/pets/{$petId}/health-records", [
            'record_type' => 'vaccination',
            'title' => 'Tiêm dại',
            'record_date' => '2026-01-10',
            'next_due_date' => '2027-01-10',
        ])->assertCreated();
        $recordId = $recordRes->json('data.id');

        $this->getJson("/api/pets/{$petId}/health-records")->assertOk();
        $this->getJson("/api/health-records/{$recordId}")->assertOk();
        $this->putJson("/api/health-records/{$recordId}", ['clinic_name' => 'VetCare'])->assertOk();

        $reminderRes = $this->postJson('/api/health-reminders', [
            'pet_id' => $petId,
            'title' => 'Tẩy giun định kỳ',
            'reminder_type' => 'deworming',
            'reminder_date' => '2026-12-25 09:00:00',
            'repeat_type' => 'monthly',
        ])->assertCreated();
        $reminderId = $reminderRes->json('data.id');

        $this->getJson('/api/health-reminders?upcoming=1')->assertOk();
        $this->patchJson("/api/health-reminders/{$reminderId}/status", ['status' => 'completed'])
            ->assertOk()
            ->assertJsonPath('data.status', 'completed');

        // Ownership enforcement
        Sanctum::actingAs($mai);
        $this->putJson("/api/pets/{$petId}", ['name' => 'Hack'])->assertForbidden();
        $this->deleteJson("/api/health-records/{$recordId}")->assertForbidden();

        Sanctum::actingAs($long);
        $this->deleteJson("/api/health-reminders/{$reminderId}")->assertOk();
        $this->deleteJson("/api/health-records/{$recordId}")->assertOk();
        $this->deleteJson("/api/pets/{$petId}")->assertOk();
    }

    public function test_posts_likes_and_nested_comments(): void
    {
        $long = User::where('email', 'long.nguyen@gmail.com')->firstOrFail();
        $mai = User::where('email', 'mai.tran@gmail.com')->firstOrFail();

        $this->getJson('/api/post-categories')->assertOk();
        $this->getJson('/api/posts')->assertOk();

        Sanctum::actingAs($long);

        $postRes = $this->postJson('/api/posts', [
            'category_id' => 1,
            'content' => 'Bài viết test cộng đồng Petopia',
            'visibility' => 'public',
            'images' => ['https://example.com/p1.jpg'],
        ])->assertCreated();
        $postId = $postRes->json('data.id');

        $this->getJson("/api/posts/{$postId}")->assertOk();
        $this->putJson("/api/posts/{$postId}", ['content' => 'Bài viết đã sửa'])->assertOk();

        Sanctum::actingAs($mai);
        $this->postJson("/api/posts/{$postId}/like")
            ->assertOk()
            ->assertJsonPath('data.liked', true)
            ->assertJsonPath('data.likes_count', 1);

        $this->getJson("/api/posts/{$postId}/likes")->assertOk();

        $commentRes = $this->postJson("/api/posts/{$postId}/comments", [
            'content' => 'Bài viết rất hay!',
        ])->assertCreated();
        $commentId = $commentRes->json('data.id');

        Sanctum::actingAs($long);
        $replyRes = $this->postJson("/api/posts/{$postId}/comments", [
            'parent_id' => $commentId,
            'content' => 'Cảm ơn bạn nhé!',
        ])->assertCreated();

        $this->getJson("/api/posts/{$postId}/comments")
            ->assertOk()
            ->assertJsonPath('data.0.replies.0.id', $replyRes->json('data.id'));

        $this->deleteJson("/api/posts/{$postId}")->assertOk();
    }

    public function test_lost_pets_nearby_and_adoption_request_approval_transaction(): void
    {
        $long = User::where('email', 'long.nguyen@gmail.com')->firstOrFail();
        $mai = User::where('email', 'mai.tran@gmail.com')->firstOrFail();
        $bao = User::where('email', 'bao.pham@gmail.com')->firstOrFail();

        // Lost pets with GPS filter
        $this->getJson('/api/lost-pets?lat=10.7937&lng=106.7218&radius_km=5')->assertOk();

        Sanctum::actingAs($long);
        $lostRes = $this->postJson('/api/lost-pets', [
            'title' => 'Tìm cún lạc Q2',
            'description' => 'Cún lông trắng',
            'species' => 'Chó',
            'last_seen_address' => 'Thảo Điền, Thủ Đức',
            'latitude' => 10.8041,
            'longitude' => 106.7352,
            'lost_date' => '2026-12-10 18:00:00',
            'contact_phone' => '0912345678',
            'images' => ['https://example.com/lost.jpg'],
        ])->assertCreated();
        $lostId = $lostRes->json('data.id');

        $this->patchJson("/api/lost-pets/{$lostId}/status", ['status' => 'found'])
            ->assertOk()
            ->assertJsonPath('data.status', 'found');

        // Adoption post + multiple requests + approval
        $adoptRes = $this->postJson('/api/adoptions', [
            'title' => 'Cho nhận nuôi bé mèo cam',
            'description' => 'Rất ngoan',
            'species' => 'Mèo',
            'contact_phone' => '0912345678',
        ])->assertCreated();
        $adoptId = $adoptRes->json('data.id');

        // Owner cannot request own adoption post
        $this->postJson("/api/adoptions/{$adoptId}/requests", [
            'message' => 'Self request',
            'contact_phone' => '0912345678',
        ])->assertStatus(422);

        Sanctum::actingAs($mai);
        $req1 = $this->postJson("/api/adoptions/{$adoptId}/requests", [
            'message' => 'Nhà mình có lưới an toàn',
            'contact_phone' => '0923456789',
            'living_images' => ['https://example.com/living1.jpg'],
        ])->assertCreated()->json('data.id');

        $this->getJson('/api/my-adoption-requests')->assertOk();

        Sanctum::actingAs($bao);
        $req2 = $this->postJson("/api/adoptions/{$adoptId}/requests", [
            'message' => 'Mình rất thích mèo',
            'contact_phone' => '0934567890',
        ])->assertCreated()->json('data.id');

        // Owner approves req1 -> post becomes adopted, req2 auto-rejected
        Sanctum::actingAs($long);
        $this->getJson("/api/adoptions/{$adoptId}/requests")->assertOk();
        $this->patchJson("/api/adoption-requests/{$req1}/status", [
            'status' => 'approved',
            'admin_note' => 'Phù hợp nhất',
        ])->assertOk()->assertJsonPath('data.status', 'approved');

        $this->assertDatabaseHas('adoption_posts', ['id' => $adoptId, 'status' => 'adopted']);
        $this->assertDatabaseHas('adoption_requests', ['id' => $req2, 'status' => 'rejected']);
    }

    public function test_chat_notifications_and_reports(): void
    {
        $long = User::where('email', 'long.nguyen@gmail.com')->firstOrFail();
        $bao = User::where('email', 'bao.pham@gmail.com')->firstOrFail();

        Sanctum::actingAs($long);

        // Create direct conversation (201), then verify second call reuses existing (200)
        $convRes = $this->postJson('/api/conversations', [
            'conversation_type' => 'direct',
            'participant_id' => $bao->id,
        ])->assertCreated();
        $convId = $convRes->json('data.id');

        $this->postJson('/api/conversations', [
            'conversation_type' => 'direct',
            'participant_id' => $bao->id,
        ])->assertOk()->assertJsonPath('data.id', $convId);

        $msgRes = $this->postJson("/api/conversations/{$convId}/messages", [
            'message_type' => 'text',
            'content' => 'Tin nhắn API test',
        ])->assertCreated();
        $msgId = $msgRes->json('data.id');

        $this->getJson('/api/conversations')->assertOk();
        $this->getJson("/api/conversations/{$convId}/messages")->assertOk();

        Sanctum::actingAs($bao);
        $this->postJson("/api/conversations/{$convId}/read")->assertOk();

        // Notifications
        $this->getJson('/api/notifications')->assertOk();
        $this->getJson('/api/notifications/unread-count')->assertOk();
        $this->postJson('/api/notifications/read-all')->assertOk();

        // Reports
        $this->postJson('/api/reports', [
            'target_type' => 'post',
            'target_id' => 1,
            'reason' => 'Kiểm thử báo cáo',
        ])->assertCreated();
        $this->getJson('/api/reports/my')->assertOk();

        Sanctum::actingAs($long);
        $this->deleteJson("/api/messages/{$msgId}")->assertOk();
    }

    public function test_stores_services_reviews_and_upload(): void
    {
        $storeOwner = User::where('email', 'hung.petspa@gmail.com')->firstOrFail();
        $long = User::where('email', 'long.nguyen@gmail.com')->firstOrFail();

        // Public pets directory returns all 50 seeded pets with valid upload image files
        $publicPetsRes = $this->getJson('/api/pets/public?per_page=50')->assertOk();
        $this->assertSame(50, $publicPetsRes->json('meta.total'));
        foreach ($publicPetsRes->json('data') as $petRow) {
            $parsedPath = parse_url((string) ($petRow['avatar'] ?? ''), PHP_URL_PATH);
            $this->assertNotEmpty($parsedPath);
            $this->assertFileExists(public_path(ltrim($parsedPath, '/')));
        }

        // Multi-species filter for "Thú nhỏ & cá" (Hamster=10, Sóc=5, Cá=5 => 20)
        $this->getJson('/api/pets/public?species=' . urlencode('Hamster,Sóc,Cá') . '&per_page=50')
            ->assertOk()
            ->assertJsonPath('meta.total', 20);

        // Public stores directory returns all 20 seeded stores with valid upload image files
        $storesRes = $this->getJson('/api/stores?per_page=20')->assertOk();
        $this->assertSame(20, $storesRes->json('meta.total'));
        foreach ($storesRes->json('data') as $storeRow) {
            $imgUrl = $storeRow['images'][0]['image_url'] ?? '';
            $parsedPath = parse_url((string) $imgUrl, PHP_URL_PATH);
            $this->assertNotEmpty($parsedPath);
            $this->assertFileExists(public_path(ltrim($parsedPath, '/')));
        }

        $this->getJson('/api/store-categories')->assertOk();
        $this->getJson('/api/stores?lat=10.792299&lng=106.6793074&radius_km=10&sort=distance')->assertOk();
        $this->getJson('/api/stores/1')->assertOk();
        $this->getJson('/api/stores/1/services')->assertOk();
        $this->getJson('/api/stores/1/reviews')->assertOk();

        // Pending store hidden from public
        $pendingStore = PetStore::findOrFail(20);
        $pendingStore->update(['status' => 'pending', 'approved_by' => null, 'approved_at' => null]);
        $this->getJson('/api/stores/20')->assertNotFound();

        Sanctum::actingAs($storeOwner);
        $this->getJson('/api/my-stores')->assertOk();

        $newStoreRes = $this->postJson('/api/stores', [
            'category_id' => 2,
            'name' => 'Petopia Test Shop',
            'phone' => '0909111222',
            'address' => '123 Lê Lợi, Quận 1',
            'province_code' => '79',
            'district_code' => '760',
            'ward_code' => '26734',
        ])->assertCreated()->assertJsonPath('data.status', 'pending');

        $newStoreId = $newStoreRes->json('data.id');

        $svcRes = $this->postJson("/api/stores/{$newStoreId}/services", [
            'service_name' => 'Tắm gội cơ bản',
            'price_from' => 100000,
            'price_to' => 200000,
        ])->assertCreated();
        $svcId = $svcRes->json('data.id');

        $this->putJson("/api/store-services/{$svcId}", ['price_to' => 250000])->assertOk();
        $this->deleteJson("/api/store-services/{$svcId}")->assertOk();

        // Approved store id=5 can be reviewed by non-owner (long)
        Sanctum::actingAs($long);
        $revRes = $this->postJson('/api/stores/5/reviews', [
            'rating' => 5,
            'content' => 'Dịch vụ rất tốt!',
        ])->assertCreated();
        $revId = $revRes->json('data.id');

        $this->putJson("/api/store-reviews/{$revId}", ['rating' => 4])->assertOk();
        $this->deleteJson("/api/store-reviews/{$revId}")->assertOk();

        // Upload endpoint
        $uploadRes = $this->post('/api/uploads', [
            'file' => UploadedFile::fake()->image('pet.jpg', 100, 100),
            'folder' => 'pets',
        ])->assertCreated()->assertJsonPath('success', true);

        $this->trackUploadedUrl($uploadRes->json('data.url'));
    }
}
