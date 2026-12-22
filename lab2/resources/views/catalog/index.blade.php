@extends('layouts.app')
@section('title', 'Каталог')
@section('content')
<main class="page__main" id="main-content">
      <section class="catalog-intro" aria-labelledby="catalog-title">
        <div class="catalog-intro__heading">
          <p class="catalog-intro__eyebrow">Автомобілі · {{ count($items) }} авто</p>
          <h1 class="catalog-intro__title" id="catalog-title">
            Оберіть авто
            <em>для свого ритму.</em>
          </h1>
        </div>
        <p class="catalog-intro__text">
          Автомобілі з цінами, характеристиками та зрозумілими
          умовами. Порівнюйте варіанти й переходьте до детального огляду.
        </p>
      </section>

      <div class="catalog-layout">
        <aside class="filter-panel"><h2>Кузов</h2>
@foreach([''=>'Усі авто','crossover'=>'Кросовер','sedan'=>'Седан','hatchback'=>'Хетчбек'] as $key=>$type)
<p><a href="{{ route('catalog.index',['body'=>$key]) }}">{{ $type }} →</a></p>
@endforeach
</aside><section><div class="catalog-grid">
@if(!count($items))<p>Збігів немає. <a href="{{ route('catalog.index') }}">Скинути фільтри</a></p>@endif
@foreach($items as $item)
<x-catalog-card :item="$item"/>
@endforeach</div></section></div></main>
@endsection
