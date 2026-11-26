@props([
    'label',
    'value',
    'icon' => 'cil-chart-line',
    'tone' => 'primary',
    'note' => null,
    'href' => null,
])

@php($cardTag = $href ? 'a' : 'div')
<{{ $cardTag }} @if($href) href="{{ $href }}" @endif class="card h-100 text-decoration-none border-start border-start-4 border-start-{{ $tone }}">
    <div class="card-body d-flex justify-content-between align-items-start">
        <div>
            <div class="text-body-secondary text-uppercase small fw-semibold mb-2">{{ $label }}</div>
            <div class="fs-4 fw-semibold text-body">{{ $value }}</div>
            @if($note)<div class="small text-body-secondary mt-2">{{ $note }}</div>@endif
        </div>
        <span class="avatar avatar-md bg-{{ $tone }}-subtle text-{{ $tone }} rounded-3 d-inline-flex align-items-center justify-content-center">
            <i class="icon {{ $icon }} fs-5" aria-hidden="true"></i>
        </span>
    </div>
</{{ $cardTag }}>
