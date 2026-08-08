<?php

namespace Tests\Feature;

use App\Models\Subscription;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_a_vendor_keeps_its_subscriptions_with_null_vendor_id(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $vendor = Vendor::factory()->create(['user_id' => $userA->id]);
        $subscription = Subscription::factory()->create([
            'user_id' => $userA->id,
            'vendor_id' => $vendor->id,
        ]);

        $vendor->delete();

        $this->assertDatabaseMissing('vendors', ['id' => $vendor->id]);
        $this->assertDatabaseHas('subscriptions', [
            'id' => $subscription->id,
            'vendor_id' => null,
        ]);
    }

    public function test_owner_deleting_vendor_via_http_keeps_subscriptions(): void
    {
        $userA = User::factory()->create();
        $vendor = Vendor::factory()->create(['user_id' => $userA->id]);
        $subscription = Subscription::factory()->create([
            'user_id' => $userA->id,
            'vendor_id' => $vendor->id,
        ]);

        $this->actingAs($userA)
            ->delete(route('vendors.destroy', $vendor))
            ->assertRedirect();

        $this->assertDatabaseMissing('vendors', ['id' => $vendor->id]);
        $this->assertDatabaseHas('subscriptions', [
            'id' => $subscription->id,
            'vendor_id' => null,
        ]);
    }

    public function test_subscription_pages_render_after_vendor_is_deleted(): void
    {
        $userA = User::factory()->create();
        $vendor = Vendor::factory()->create(['user_id' => $userA->id]);
        $subscription = Subscription::factory()->create([
            'user_id' => $userA->id,
            'vendor_id' => $vendor->id,
        ]);

        $vendor->delete();

        $this->actingAs($userA)
            ->get(route('subscriptions.show', $subscription))
            ->assertOk();

        $this->actingAs($userA)
            ->get(route('subscriptions.index'))
            ->assertOk();
    }

    public function test_user_cannot_view_another_users_vendor(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $vendor = Vendor::factory()->create(['user_id' => $userA->id]);

        $this->actingAs($userB)
            ->get(route('vendors.show', $vendor))
            ->assertForbidden();
    }

    public function test_user_cannot_edit_another_users_vendor(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $vendor = Vendor::factory()->create(['user_id' => $userA->id]);

        $this->actingAs($userB)
            ->get(route('vendors.edit', $vendor))
            ->assertForbidden();
    }

    public function test_user_cannot_update_another_users_vendor(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $vendor = Vendor::factory()->create(['user_id' => $userA->id]);

        $this->actingAs($userB)
            ->put(route('vendors.update', $vendor), ['name' => 'Hijacked'])
            ->assertForbidden();

        $this->assertDatabaseHas('vendors', ['id' => $vendor->id, 'name' => $vendor->name]);
    }

    public function test_user_cannot_delete_another_users_vendor(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $vendor = Vendor::factory()->create(['user_id' => $userA->id]);

        $this->actingAs($userB)
            ->delete(route('vendors.destroy', $vendor))
            ->assertForbidden();

        $this->assertDatabaseHas('vendors', ['id' => $vendor->id]);
    }

    public function test_user_cannot_create_subscription_with_another_users_vendor(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $vendor = Vendor::factory()->create(['user_id' => $userA->id]);

        $this->actingAs($userB)
            ->post(route('subscriptions.store'), [
                'vendor_id' => $vendor->id,
                'name' => 'Netflix',
                'amount' => 15.99,
                'currency' => 'USD',
                'billing_period' => 'monthly',
                'start_date' => '2026-01-01',
            ])
            ->assertSessionHasErrors('vendor_id');

        $this->assertDatabaseCount('subscriptions', 0);
    }

    public function test_user_can_create_subscription_with_own_vendor(): void
    {
        $userA = User::factory()->create();
        $vendor = Vendor::factory()->create(['user_id' => $userA->id]);

        $this->actingAs($userA)
            ->post(route('subscriptions.store'), [
                'vendor_id' => $vendor->id,
                'name' => 'Netflix',
                'amount' => 15.99,
                'currency' => 'USD',
                'billing_period' => 'monthly',
                'start_date' => '2026-01-01',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $userA->id,
            'vendor_id' => $vendor->id,
        ]);
    }

    public function test_vendor_index_only_lists_own_vendors(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $vendorA = Vendor::factory()->create(['user_id' => $userA->id, 'name' => 'Alpha Corp']);
        $vendorB = Vendor::factory()->create(['user_id' => $userB->id, 'name' => 'Beta Inc']);

        $this->actingAs($userA)
            ->get(route('vendors.index'))
            ->assertOk()
            ->assertSee($vendorA->name)
            ->assertDontSee($vendorB->name);
    }

    public function test_vendor_show_page_does_not_leak_other_users_subscriptions(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $vendor = Vendor::factory()->create(['user_id' => $userA->id]);
        $subscriptionA = Subscription::factory()->create([
            'user_id' => $userA->id,
            'vendor_id' => $vendor->id,
            'name' => 'Secret A Plan',
            'amount' => 42.42,
        ]);
        $subscriptionB = Subscription::factory()->create([
            'user_id' => $userB->id,
            'vendor_id' => $vendor->id,
            'name' => 'Top Secret B Plan',
            'amount' => 99.99,
        ]);

        $response = $this->actingAs($userA)
            ->get(route('vendors.show', $vendor));

        $response->assertOk();
        $response->assertSee('Secret A Plan');
        $response->assertDontSee('Top Secret B Plan');
    }

    public function test_vendor_name_uniqueness_is_scoped_per_user(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        Vendor::factory()->create(['user_id' => $userA->id, 'name' => 'Netflix']);

        // User B can reuse the name…
        $this->actingAs($userB)
            ->post(route('vendors.store'), ['name' => 'Netflix'])
            ->assertRedirect();

        $this->assertDatabaseHas('vendors', ['user_id' => $userB->id, 'name' => 'Netflix']);

        // …but user A cannot create a duplicate.
        $this->actingAs($userA)
            ->post(route('vendors.store'), ['name' => 'Netflix'])
            ->assertSessionHasErrors('name');
    }
}
