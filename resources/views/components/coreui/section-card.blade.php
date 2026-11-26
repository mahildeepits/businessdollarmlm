@props([
    'title',
    'subtitle' => null,
])

<section class="card h-100">
    <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fs-6 fw-semibold mb-0">{{ $title }}</h2>
            @if($subtitle)<div class="small text-body-secondary mt-1">{{ $subtitle }}</div>@endif
        </div>
        @isset($action){{ $action }}@endisset
    </div>
    <div class="card-body">{{ $slot }}</div>
</section>
