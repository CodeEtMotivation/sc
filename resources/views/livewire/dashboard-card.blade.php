<div class="dashboard-card">
    <div class="card-icon-wrapper">
        <i class="{{ $icon }} card-icon"></i>
    </div>
    <div class="card-content">
        <h3 class="card-title">{{ $title }}</h3>
        <p class="card-value">{{ $value }}</p>
        <p class="card-description">
            @if($trend == 'up')
                <span class="trend-up"><i class="fas fa-arrow-up"></i> {{ $trendValue }}</span>
            @elseif($trend == 'down')
                <span class="trend-down"><i class="fas fa-arrow-down"></i> {{ $trendValue }}</span>
            @endif
            {{ $description }}
        </p>
    </div>
</div>