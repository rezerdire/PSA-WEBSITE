<dl class="grid gap-4 text-sm">
    <div><dt class="font-medium text-gray-500">Description</dt><dd class="mt-1">{{ $activity->description ?: $activity->action }}</dd></div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div><dt class="font-medium text-gray-500">Outcome</dt><dd class="mt-1 font-semibold">{{ ucfirst($activity->outcome) }}</dd></div>
        <div><dt class="font-medium text-gray-500">Actor</dt><dd class="mt-1">{{ $activity->actor?->name ?: 'System' }}</dd></div>
        <div><dt class="font-medium text-gray-500">Actor type</dt><dd class="mt-1">{{ match ($activity->actor_type) { 'administrator' => 'Administrator', 'member' => 'Member', default => 'System' } }}</dd></div>
        <div><dt class="font-medium text-gray-500">Timestamp</dt><dd class="mt-1">{{ $activity->created_at?->format('M j, Y g:i A') }}</dd></div>
        <div><dt class="font-medium text-gray-500">Source</dt><dd class="mt-1">{{ $activity->ip_address ?: 'System' }}</dd></div>
    </div>
    @if ($activity->old_values)<div><dt class="font-medium text-gray-500">Before</dt><dd class="mt-1 rounded-xl bg-gray-50 p-3">@foreach ($activity->old_values as $key => $value)<div><span class="font-medium">{{ $key }}:</span> {{ is_scalar($value) || $value === null ? ($value ?? '—') : '[redacted]' }}</div>@endforeach</dd></div>@endif
    @if ($activity->new_values)<div><dt class="font-medium text-gray-500">After</dt><dd class="mt-1 rounded-xl bg-gray-50 p-3">@foreach ($activity->new_values as $key => $value)<div><span class="font-medium">{{ $key }}:</span> {{ is_scalar($value) || $value === null ? ($value ?? '—') : '[redacted]' }}</div>@endforeach</dd></div>@endif
</dl>
