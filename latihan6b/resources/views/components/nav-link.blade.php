@props(['active' => false])

<a  class="{{ $active ? 'bg-gray-900 dark:bg-gray-950/50 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white'}} not-odd:rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white"
aria-current="{{ $active ? 'page' : false }}" {{ $attributes }}>{{ $slot }}</a>
<!-- <a {{ $attributes }} aria-current="{{ $active ? 'page' : false }}" class="{{ $active ? 'bg-gray-900 dark:bg-gray-950/50 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white'}} not-odd:rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">{{ $slot }}</a> -->