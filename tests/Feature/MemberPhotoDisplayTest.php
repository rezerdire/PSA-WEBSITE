<?php

use App\Models\Member;
use App\Models\MemberPhoto;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('members and administrators can view approved profile photos', function (): void {
    Storage::fake('local');
    $member = Member::factory()->create();
    $memberUser = User::factory()->create(['member_id' => $member->id]);
    $image = UploadedFile::fake()->image('profile.jpg', 64, 64);
    Storage::disk('local')->put('member-photos/'.$member->id.'/profile.jpg', $image->get());
    MemberPhoto::factory()->create([
        'member_id' => $member->id,
        'disk' => 'local',
        'path' => 'member-photos/'.$member->id.'/profile.jpg',
        'mime_type' => 'image/jpeg',
        'size' => strlen($image->get()),
        'width' => 64,
        'height' => 64,
        'version' => 1,
        'approved_at' => now(),
    ]);

    $this->actingAs($memberUser)
        ->get(route('member.photo', ['member' => $member]))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/jpeg');

    $this->actingAs(User::factory()->create())
        ->get(route('member.photo', ['member' => $member]))
        ->assertOk();
});

test('members cannot view another member profile photo', function (): void {
    $member = Member::factory()->create();
    $otherMember = Member::factory()->create();
    $otherUser = User::factory()->create(['member_id' => $otherMember->id]);
    $otherUser->roles()->sync([Role::query()->where('name', 'member')->value('id')]);

    $this->actingAs($otherUser)
        ->get(route('member.photo', ['member' => $member]))
        ->assertForbidden();
});
