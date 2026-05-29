<div class="card">
    <div class="card-body d-flex px-4 justify-content-between">
        <div>
            <div class="">
                <h2 class="fs-32 font-w700 counter">{{ $value }}</h2>
                <h4 class="mb-0 text-nowrap">{{ $title }}</h4>
                @if(isset($trend))
                    <p class="mb-0">
                        <strong class="{{ $trend['direction'] === 'up' ? 'text-success' : 'text-danger' }}">
                            {{ $trend['percentage'] }}
                        </strong> than last month
                    </p>
                @endif
            </div>
        </div>
        @if(isset($chartId))
            <div id="{{ $chartId }}"></div>
        @endif
    </div>
</div>