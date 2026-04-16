@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-[#00AEEF] focus:ring-[#00AEEF] rounded-md shadow-sm']) }}>
