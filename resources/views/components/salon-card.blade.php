@props(['salon'])
<a href="{{ route('salons.show', $salon) }}" class="salon-card bezel spot">
    <div class="bezel__core">
        <div class="salon-card__media">
            @if ($salon->cover_url)
                <img src="{{ $salon->cover_url }}" alt="{{ $salon->name }}" loading="lazy">
            @else
                <span class="salon-card__initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($salon->name, 0, 1)) }}</span>
            @endif
        </div>
        <div class="salon-card__body">
            <h3>{{ $salon->name }}</h3>
            <p class="meta">{{ $salon->location }}</p>
            <div class="salon-card__foot">
                <x-stars :rating="$salon->reviews_avg_rating ?? 0" :count="$salon->reviews_count ?? null" />
                @if (! is_null($salon->services_min_price))
                    <span class="price">from <x-money :amount="$salon->services_min_price" :decimals="0" /></span>
                @endif
            </div>
        </div>
    </div>
</a>
