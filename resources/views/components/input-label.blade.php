@props(['value'])

<label {{ $attributes->merge(['class' => 'ml-7']) }}>
    {{ $value ?? $slot }}
</label>
