<?php

namespace App\Livewire\Member;

use Illuminate\View\View;
use Livewire\Component;

class Dashboard extends Component
{
    public function render(): View
    {
        $member = auth()->user()->member;

        return view('livewire.member.dashboard', [
            'member' => $member,
            'pendingRequest' => $member?->changeRequests()->with('items')->where('status', 'pending')->latest()->first(),
            'history' => $member?->changeRequests()->latest()->limit(10)->get() ?? collect(),
        ])->layout('components.layouts.member', ['title' => 'Dashboard', 'active' => 'dashboard']);
    }
}
