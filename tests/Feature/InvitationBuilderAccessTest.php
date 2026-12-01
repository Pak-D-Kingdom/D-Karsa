<?php

namespace Tests\Feature;

use App\Filament\Resources\CoupleResource\Pages\EditCouple;
use App\Models\Couple;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class InvitationBuilderAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_visitor_is_redirected_from_invitation_builder(): void
    {
        $this->get(route('invitation.create'))
            ->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_superadmin_can_open_invitation_builder(): void
    {
        $superadmin = User::factory()->create();

        $this->actingAs($superadmin)
            ->get(route('invitation.create'))
            ->assertOk()
            ->assertViewIs('builder.index');
    }

    public function test_superadmin_can_save_a_template_from_the_catalog(): void
    {
        $superadmin = User::factory()->create();
        $invitation = Couple::create([
            'slug' => 'catalog-template-test',
            'category' => 'Pernikahan',
            'groom_name' => 'Andi',
            'groom_fullname' => 'Andi Pratama',
            'bride_name' => 'Sinta',
            'bride_fullname' => 'Sinta Lestari',
            'wedding_date' => '2027-01-01',
            'status' => 'published',
        ]);

        Livewire::actingAs($superadmin)
            ->test(EditCouple::class, ['record' => $invitation->getRouteKey()])
            ->set('data.theme', 'chibi-red')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('couples', [
            'id' => $invitation->id,
            'theme' => 'chibi-red',
        ]);
    }
}
