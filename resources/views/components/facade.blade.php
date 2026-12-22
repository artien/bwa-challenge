@props(['total', 'occupied' => 0, 'large' => false])
{{-- Selalu empat lantai, jadi lebar gedung menunjukkan besar kecilnya properti. --}}
<span aria-hidden="true" @class(['facade', 'facade-lg' => $large])
    style="grid-template-columns: repeat({{ (int) ceil($total / 4) }}, auto)">
    @for ($unit = 1; $unit <= $total; $unit++)<i @class(['lit' => $unit <= $occupied])></i>@endfor
</span>
