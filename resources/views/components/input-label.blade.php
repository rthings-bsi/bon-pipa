@props(['value', 'required' => false])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium text-stone-700 mb-2 tracking-wide']) }}>
    <span class="flex items-center gap-2">
        {{ $value ?? $slot }}
        @if($required)
            <span class="text-xs text-rose-400 font-light">*</span>
        @endif
    </span>
</label>
