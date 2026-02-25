@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-kreasi-500 focus:ring-kreasi-500 rounded-xl shadow-sm']) }}>
