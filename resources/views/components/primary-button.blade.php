<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#ED1C24] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#c4141a] focus:bg-[#c4141a] active:bg-[#a01014] focus:outline-none focus:ring-2 focus:ring-[#ED1C24] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
