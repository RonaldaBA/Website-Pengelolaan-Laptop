<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center gap-2 rounded-xl border bg-white px-3 py-2 text-sm font-medium text-gray-600 shadow-sm transition hover:text-gray-800 hover:shadow']) }}>
    {{ $slot }}
</button>