@props(['status'])
<span @class([
    'inline-block rounded-sm px-2 py-0.5 text-sm font-semibold',
    'bg-leaf-pale text-shade-deep' => $status === App\Enums\ReportStatus::Final,
    'bg-lamp-pale text-[#6b4a00]' => $status === App\Enums\ReportStatus::Draft,
])>{{ $status->label() }}</span>
