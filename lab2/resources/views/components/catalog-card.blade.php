@props(['item'])
<article class="catalog-card catalog-card--featured">
            <div class="catalog-card__media catalog-card__media--{{ $item['frame'] }}">
              <span class="catalog-card__badge">{{ $item['published_at'] }}</span>
              <img
                class="catalog-card__image"
                src="{{ asset($item['image']) }}"
                width="1774"
                height="887"
                loading="lazy"
                alt="{{ $item['title'] }}"
              />
            </div>
            <div class="catalog-card__body">
              <p class="catalog-card__eyebrow">{{ $item['category'] }} · {{ $item['operation'] }}</p>
              <h3 class="catalog-card__title">{{ $item['title'] }}</h3>
              <p class="catalog-card__description">
                {{ $item['short_description'] }}
              </p>
              <div class="catalog-card__footer">
                <strong class="catalog-card__price">{{ number_format($item['price'],0,',',' ') }} {{ $item['currency'] }}</strong>
                <a class="catalog-card__link" href="{{ route('catalog.show', $item['slug']) }}"
                  >Переглянути <span aria-hidden="true">↗</span></a
                >
              </div>
            </div>
          </article>
