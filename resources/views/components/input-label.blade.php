@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-display font-medium text-xs text-slate-400 uppercase tracking-widest mb-2 ml-1']) }}>
    {{ $value ?? $slot }}
</label>
