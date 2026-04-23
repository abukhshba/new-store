<button {{ $attributes->merge(['type' => 'submit', 'class' => 'premium-btn']) }}>
    {{ $slot }}
</button>
