@extends('layouts.app')
@section('title', $item['title'])
@section('content')
<main class="page__main" id="main-content">
      <nav class="breadcrumbs" aria-label="Хлібні крихти">
        <a class="breadcrumbs__link" href="{{ route('catalog.index') }}">Каталог</a>
        <span class="breadcrumbs__separator" aria-hidden="true">/</span>
        <span aria-current="page">{{ $item['title'] }}</span>
      </nav>

      <article class="listing">
        <div class="listing__media catalog-card__media--{{ $item['frame'] }}">
          <img
            class="listing__image catalog-card__image"
            src="{{ asset($item['image']) }}"
            width="1774"
            height="887"
            fetchpriority="high"
            alt="{{ $item['title'] }}"
          />
        </div>

        <div class="listing__content">
          <p class="listing__eyebrow">{{ $item['category'] }} · {{ $item['operation'] }}</p>
          <h1 class="listing__title">{{ $item['title'] }}</h1>
          <p class="listing__lead">
            {{ $item['description'] }} · {{ $item['status'] }} · {{ $item['published_at'] }}
          </p>
          <strong class="listing__price">{{ number_format($item['price'],0,',',' ') }} {{ $item['currency'] }}</strong>

          <dl class="attribute-list">
@foreach($item['attributes'] as $key=>$value)
<div class="attribute-list__item"><dt class="attribute-list__name">{{ $key }}</dt><dd class="attribute-list__value">{{ $value }}</dd></div>
@endforeach
</dl>

          <section
            class="contact-card"
            id="contact"
            aria-labelledby="contact-title"
          >
            <div>
              <p class="contact-card__eyebrow">Орендодавець</p>
              <h2 class="contact-card__title" id="contact-title">
                {{ $item['contact_name'] }}
              </h2>
              <p class="contact-card__line">{{ $item['contact_phone'] }}</p>
              <a class="contact-card__link" href="mailto:{{ $item['contact_email'] }}"
                >{{ $item['contact_email'] }}</a
              >
            </div>
            <a
              class="button button--light"
              href="mailto:{{ $item['contact_email'] }}"
              data-action="request"
              data-endpoint="/api/requests"
              data-item="{{ $item['slug'] }}"
              >Запитати про оренду</a
            >
          </section>
        </div>
      </article>
    </main>
@endsection
