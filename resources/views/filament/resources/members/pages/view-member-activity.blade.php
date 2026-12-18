<x-filament-panels::page>
    <div class="grid gap-6">
        <div class="grid gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
            <div><p class="text-xs font-medium uppercase tracking-wide text-gray-500">Member</p><p class="mt-1 text-lg font-semibold">{{ $member->displayName() }}</p></div>
            <div><p class="text-xs font-medium uppercase tracking-wide text-gray-500">PSA ID</p><p class="mt-1 font-semibold">{{ $member->member_id_no }}</p></div>
            <div><p class="text-xs font-medium uppercase tracking-wide text-gray-500">Last successful login</p><p class="mt-1 font-semibold">{{ $lastLoginAt ? \Illuminate\Support\Carbon::parse($lastLoginAt)->format('M j, Y g:i A') : 'No recorded login' }}</p></div>
            <div><p class="text-xs font-medium uppercase tracking-wide text-gray-500">Last activity</p><p class="mt-1 font-semibold">{{ $lastActivityAt ? \Illuminate\Support\Carbon::parse($lastActivityAt)->format('M j, Y g:i A') : 'No recorded activity' }}</p></div>
        </div>
        {{ $this->table }}
    </div>
</x-filament-panels::page>
