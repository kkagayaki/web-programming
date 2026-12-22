@extends('layouts.app')
@section('title', 'Головна')
@section('content')
<main class="page__main" id="main-content">
      <section class="hero">
        <div class="hero__content">
          <p class="hero__eyebrow">АвтоДоба · подобова оренда</p>
          <h1 class="hero__title">
            Знайдіть авто,
            <em>яке підходить.</em>
          </h1>
          <p class="hero__text">
            Навчальний каталог автомобілів для міста, подорожей і щоденних справ. Чіткі
            характеристики, умови оренди та прямий контакт із власником.
          </p>
          <div class="hero__actions">
            <a class="button" href="{{ route('catalog.index') }}">Переглянути автомобілі</a>
            <a class="hero__secondary" href="#featured-title">Добірка</a>
          </div>
          <dl class="hero-stats">
            <div class="hero-stats__item">
              <dt class="hero-stats__value">{{ $total }}</dt>
              <dd class="hero-stats__label">автомобілів</dd>
            </div>
            <div class="hero-stats__item">
              <dt class="hero-stats__value">3</dt>
              <dd class="hero-stats__label">марок</dd>
            </div>
            <div class="hero-stats__item">
              <dt class="hero-stats__value">4</dt>
              <dd class="hero-stats__label">категорії оренди</dd>
            </div>
          </dl>
        </div>

        <x-filters :categories="$categories"/>
      </section>

      <section class="section" aria-labelledby="featured-title">
        <div class="section__heading">
          <div>
            <p class="section__eyebrow">Добірка</p>
            <h2 class="section__title" id="featured-title">
              Рекомендовані автомобілі
            </h2>
          </div>
          <a class="section__link" href="{{ route('catalog.index') }}"
            >Усі {{ $total }} автомобілів <span aria-hidden="true">→</span></a
          >
        </div>

        <div class="catalog-grid catalog-grid--home">
          @foreach($items as $product)
<x-catalog-card :product="$product"/>
@endforeach</div></section></main>

    <section class="partners" aria-labelledby="partners-title">
      <div class="partners__heading">
        <div>
          <p class="partners__eyebrow">Співпраця</p>
          <h2 class="partners__title" id="partners-title">Наші партнери</h2>
        </div>
        <p class="partners__text">
          Компанії, які допомагають перевіряти пропозиції, організовувати
          отримання та підтримувати якість сервісу.
        </p>
      </div>
      <div class="partners__slider" data-partners-slider>
        <button
          class="partners__control"
          type="button"
          data-action="partners-previous"
          aria-label="Показати попередні логотипи"
          aria-controls="partners-viewport"
          disabled
        >
          <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
            <path
              d="m15 5-7 7 7 7"
              fill="none"
              stroke="currentColor"
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
            />
          </svg>
        </button>
        <div
          class="partners__viewport"
          id="partners-viewport"
          data-partners-viewport
          role="region"
          aria-label="Логотипи партнерів"
          tabindex="0"
        >
          <div class="partners__track">
            <div class="partner-logo">
              <svg
                class="partner-logo__icon"
                width="76"
                height="76"
                aria-hidden="true"
              >
                <use href="{{ asset('images/partner-logos.svg') }}#logo-nova"></use>
              </svg>
              <span class="partner-logo__name">NOVA</span>
            </div>
            <div class="partner-logo">
              <svg
                class="partner-logo__icon"
                width="76"
                height="76"
                aria-hidden="true"
              >
                <use href="{{ asset('images/partner-logos.svg') }}#logo-orbit"></use>
              </svg>
              <span class="partner-logo__name">ORBIT</span>
            </div>
            <div class="partner-logo">
              <svg
                class="partner-logo__icon"
                width="76"
                height="76"
                aria-hidden="true"
              >
                <use href="{{ asset('images/partner-logos.svg') }}#logo-vector"></use>
              </svg>
              <span class="partner-logo__name">VECTOR</span>
            </div>
            <div class="partner-logo">
              <svg
                class="partner-logo__icon"
                width="76"
                height="76"
                aria-hidden="true"
              >
                <use href="{{ asset('images/partner-logos.svg') }}#logo-form"></use>
              </svg>
              <span class="partner-logo__name">FORMA</span>
            </div>
            <div class="partner-logo">
              <svg
                class="partner-logo__icon"
                width="76"
                height="76"
                aria-hidden="true"
              >
                <use href="{{ asset('images/partner-logos.svg') }}#logo-pulse"></use>
              </svg>
              <span class="partner-logo__name">PULSE</span>
            </div>
            <div class="partner-logo">
              <svg
                class="partner-logo__icon"
                width="76"
                height="76"
                aria-hidden="true"
              >
                <use href="{{ asset('images/partner-logos.svg') }}#logo-nexus"></use>
              </svg>
              <span class="partner-logo__name">NEXUS</span>
            </div>
          </div>
        </div>
        <button
          class="partners__control"
          type="button"
          data-action="partners-next"
          aria-label="Показати наступні логотипи"
          aria-controls="partners-viewport"
        >
          <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
            <path
              d="m9 5 7 7-7 7"
              fill="none"
              stroke="currentColor"
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
            />
          </svg>
        </button>
      </div>
    </section>

@endsection
