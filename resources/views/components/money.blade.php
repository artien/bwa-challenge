@props(['amount', 'debt' => false])
<span {{ $attributes->class(['whitespace-nowrap', 'font-semibold text-brick' => $debt && $amount > 0]) }}>{{ App\Support\Format::rupiah($amount) }}</span>
