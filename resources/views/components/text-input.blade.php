@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-96 border-1  border-amber-500   rounded-sm  p-3  focus:outline-none   focus:border-2 focus:border-amber-600']) }}>
