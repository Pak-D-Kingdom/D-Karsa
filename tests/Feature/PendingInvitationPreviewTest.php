<?php

namespace Tests\Feature;

use App\Models\Couple;
use App\Models\User;
use Tests\TestCase;

class PendingInvitationPreviewTest extends TestCase
{
    public function test_pending_invitation_is_hidden_from_public_visitors(): void
    {
        $couple = $this->makePendingCouple();

        $this->get(route('invitation.show', $couple->slug))
            ->assertOk()
            ->assertViewIs('invitations.pending');
    }

    public function test_pending_invitation_can_be_previewed_by_authenticated_admin_panel_user(): void
    {
        $couple = $this->makePendingCouple();
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('invitation.show', $couple->slug))
            ->assertOk()
            ->assertDontSee('Menunggu Persetujuan');
    }

    private function makePendingCouple(): Couple
    {
        return Couple::create([
            'slug' => 'pending-preview-'.fake()->unique()->slug(),
            'category' => 'Pernikahan',
            'groom_name' => 'Preview',
            'groom_fullname' => 'Preview Admin',
            'bride_name' => 'Undangan',
            'bride_fullname' => 'Undangan Internal',
            'customer_name' => 'Admin D Karsa',
            'customer_phone' => '081234567890',
            'wedding_date' => now()->addMonth()->toDateString(),
            'status' => 'pending',
        ]);
    }
}
