<?php

namespace Tests\Feature;

use App\Models\Subscription;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Js;
use Tests\TestCase;

class VendorXssTest extends TestCase
{
    use RefreshDatabase;

    public function test_hostile_vendor_name_is_json_escaped_in_confirm_dialog(): void
    {
        $user = User::factory()->create();
        $hostile = "x');alert(1);//";
        Vendor::factory()->create(['user_id' => $user->id, 'name' => $hostile]);

        $response = $this->actingAs($user)->get(route('vendors.index'));

        $response->assertOk();
        $response->assertSee(
            Js::from('Delete vendor "'.$hostile.'"? Associated subscriptions will be kept.')->toHtml(),
            false
        );
        $response->assertDontSee($hostile, false);
    }

    public function test_hostile_subscription_name_is_json_escaped_in_confirm_dialog(): void
    {
        $user = User::factory()->create();
        $vendor = Vendor::factory()->create(['user_id' => $user->id]);
        $hostile = "x');alert(1);//";
        Subscription::factory()->create([
            'user_id' => $user->id,
            'vendor_id' => $vendor->id,
            'name' => $hostile,
        ]);

        $response = $this->actingAs($user)->get(route('subscriptions.index'));

        $response->assertOk();
        $response->assertSee(
            Js::from('Delete "'.$hostile.'"? This cannot be undone.')->toHtml(),
            false
        );
        $response->assertDontSee($hostile, false);
    }
}
