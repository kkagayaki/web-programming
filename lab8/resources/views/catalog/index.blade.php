@extends('layouts.app')
@section('title','Каталог')
@section('content')
<main class="page__main" id="main-content">
    <section class="catalog-intro">
        <div>
            <p class="catalog-intro__eyebrow">Знайдено авто: {{ $items->total() }}</p>
            <h1 class="catalog-intro__title">Каталог <em>автомобілів</em></h1>
        </div>
    </section>
    <div class="catalog-layout">
        <aside><x-filters :categories="$categories" :full="true"/></aside>
        <section>
            <div class="catalog-grid">
                @forelse($items as $product)
                    <x-catalog-card :product="$product"/>
                @empty
                    <div><h2>Нічого не знайдено</h2><a href="{{ route('catalog.index') }}">Скинути фільтри</a></div>
                @endforelse
            </div>
            @if($items->hasPages())
                <nav class="pages" aria-label="Сторінки каталогу">
                    @foreach($items->getUrlRange(1,$items->lastPage()) as $num=>$url)
                        <a href="{{ $url }}" @class(['pages__link','pages__link--active'=>$num===$items->currentPage()])>{{ $num }}</a>
                    @endforeach
                </nav>
            @endif
        </section>
    </div>
</main>
@endsection
