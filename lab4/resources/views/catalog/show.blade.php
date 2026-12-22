@extends('layouts.app')
@section('title', $product->title)
@section('content')
<main class="page__main" id="main-content">
      <nav class="breadcrumbs" aria-label="Хлібні крихти">
        <a class="breadcrumbs__link" href="{{ route('catalog.index') }}">Каталог</a>
        <span class="breadcrumbs__separator" aria-hidden="true">/</span>
        <span aria-current="page">{{ $product->title }}</span>
      </nav>

      <article class="listing">
        <div class="listing__media catalog-card__media--{{ $product->frame() }}">
          <img
            class="listing__image catalog-card__image"
            src="{{ asset($product->image) }}"
            width="1774"
            height="887"
            fetchpriority="high"
            alt="{{ $product->title }}"
          />
        </div>

        <div class="listing__content">
          <p class="listing__eyebrow">{{ $product->category->name }} · {{ $product->operation }}</p>
          <h1 class="listing__title">{{ $product->title }}</h1>
          <p class="listing__lead">
            {{ $product->description }} · {{ $product->status }} · {{ $product->published_at->format('d.m.Y') }}
          </p>
          <strong class="listing__price">{{ number_format($product->price,0,',',' ') }} {{ $product->currency }}</strong>

          <dl class="attribute-list">
@foreach($product->attributes as $key=>$value)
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
                {{ $product->contact_name }}
              </h2>
              <p class="contact-card__line">{{ $product->contact_phone }}</p>
              <a class="contact-card__link" href="mailto:{{ $product->contact_email }}"
                >{{ $product->contact_email }}</a
              >
            </div>
            <a
              class="button button--light"
              href="mailto:{{ $product->contact_email }}"
              data-action="request"
              data-endpoint="/api/requests"
              data-item="{{ $product->slug }}"
              >Запитати про оренду</a
            >
          </section>
        </div>
      </article>
    </main>
@endsection
