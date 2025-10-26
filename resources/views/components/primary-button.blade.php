<button {{ $attributes->merge(['type' => 'submit', 'class' => 'p-3 mt-10 w-4/6 text-white bg-sky-500 rounded-full transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
