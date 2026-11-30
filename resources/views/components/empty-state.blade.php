@props(['message' => 'No records found.', 'icon' => null])

<div {{ $attributes->merge(['class' => 'mt-6 text-gray-500', 'role' => 'status']) }}>
    @if ($icon)
        <span aria-hidden="true">{{ $icon }}</span>
    @endif
    <p>{{ $message }}</p>
    {{ $slot }}
</div>