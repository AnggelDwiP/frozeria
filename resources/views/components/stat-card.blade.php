{{--
    Stat Card
    Props: $label, $value, $icon, $color (blue|green|yellow|red)
--}}
@props(['label', 'value', 'icon' => 'box', 'color' => 'blue'])

@php
$colors = [
    'blue'   => ['bg' => 'bg-blue-50',   'text' => 'text-blue-700',  'icon' => 'text-blue-400'],
    'green'  => ['bg' => 'bg-green-50',  'text' => 'text-green-700', 'icon' => 'text-green-400'],
    'yellow' => ['bg' => 'bg-amber-50',  'text' => 'text-amber-700', 'icon' => 'text-amber-400'],
    'red'    => ['bg' => 'bg-red-50',    'text' => 'text-red-700',   'icon' => 'text-red-400'],
];
$c = $colors[$color] ?? $colors['blue'];
@endphp

<div class="{{ $c['bg'] }} rounded-xl p-4 flex flex-col gap-1 border border-gray-100 shadow-sm">
    <div class="flex items-center justify-between">
        <span class="text-xs text-gray-500">{{ $label }}</span>
        <i data-lucide="{{ $icon }}" class="w-4 h-4 {{ $c['icon'] }}"></i>
    </div>
    <span class="{{ $c['text'] }} text-2xl font-bold">{{ $value }}</span>
</div>
