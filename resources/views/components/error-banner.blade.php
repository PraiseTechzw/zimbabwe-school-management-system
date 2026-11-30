@props(['message' => ''])

@if (trim($message) !== '')
    <div {{ $attributes->merge(['class' => 'mt-2 text-red-700', 'role' => 'alert']) }}>
        {{ $message }}
        {{ $slot }}
    </div>
@endif