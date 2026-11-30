@props(['warna' => 'secondary', 'label' => ''])
<span {{ $attributes->merge(['class' => "status bg-{$warna}-subtle text-{$warna}-emphasis"]) }}>{{ $label }}</span>
