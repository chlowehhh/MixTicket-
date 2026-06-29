@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-700 bg-gray-800 text-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md shadow-sm']) }}>
