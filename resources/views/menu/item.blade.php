<div class="item">
    <div class="name">
        {{ $item->name }}
        @if ($item->is_new || $item->is_vegetarian)
            <span class="icons">
                @if ($item->is_new)
                    <svg class="icon new" viewBox="0 0 100 100"><use href="#icon-new" /></svg>
                @endif
                @if ($item->is_vegetarian)
                    <svg class="icon vegetarian" viewBox="0 0 100 100"><use href="#icon-vegetarian" /></svg>
                @endif
            </span>
        @endif
        @if ($item->allergens?->isNotEmpty())
            <span class="allergens">
                @foreach ($item->allergens as $allergen)
                    <svg class="allergen allergen-{{ $allergen->value }}" viewBox="0 0 24 24"><use href="#allergen-{{ $allergen->value }}" /></svg>
                @endforeach
            </span>
        @endif
        @if ($item->description)
            <div class="description">{{ $item->description }}</div>
        @endif
    </div>
    @if ($item->price_cents !== null || $item->bun_price_cents !== null)
        <div class="price">{{ $item->formattedPrice() }}@if ($item->bun_price_cents !== null)<span class="bun">Bolletje</span>{{ $item->formattedBunPrice() }}@endif</div>
    @endif
</div>
