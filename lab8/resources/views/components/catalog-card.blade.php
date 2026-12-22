@props(['product'])
<article class="catalog-card catalog-card--featured">
            <div class="catalog-card__media catalog-card__media--{{ $product->frame() }}">
              <span class="catalog-card__badge">{{ $product->published_at->format('d.m.Y') }}</span>
              <img
                class="catalog-card__image"
                src="{{ asset($product->image) }}"
                width="1774"
                height="887"
                loading="lazy"
                alt="{{ $product->title }}"
              />
            </div>
            <div class="catalog-card__body">
              <p class="catalog-card__eyebrow">{{ $product->category->name }} · {{ $product->operation }}</p>
              <h3 class="catalog-card__title">{{ $product->title }}</h3>
              <p class="catalog-card__description">
                {{ $product->short_description }}
              </p>
              <div class="catalog-card__footer">
                <strong class="catalog-card__price">{{ number_format($product->price,0,',',' ') }} {{ $product->currency }}</strong>
                <a class="catalog-card__link" href="{{ route('catalog.show', $product->slug) }}"
                  >Переглянути <span aria-hidden="true">↗</span></a
                >
              </div>
            </div>
          </article>
