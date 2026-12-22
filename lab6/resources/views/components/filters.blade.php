@props(['categories', 'full' => false])
<form class="search-panel filters" action="{{ route('catalog.index') }}" method="get">
    <h2>Пошук авто</h2>
    <label>Назва або опис
        <input name="q" placeholder="Наприклад, Terra" value="{{ is_string(old('q', request('q'))) ? old('q', request('q')) : '' }}">
        @error('q')<span class="filters__error">{{ $message }}</span>@enderror
    </label>
    <label>Категорія
        <select name="category">
            <option value="">Усі категорії</option>
            @foreach($categories as $category)
                <option @selected(old('category', request('category')) === $category->name)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category')<span class="filters__error">{{ $message }}</span>@enderror
    </label>
    <label>Спосіб угоди
        <select name="operation">
            <option value="">Усі способи</option>
            @foreach(\App\Models\Product::OPERATIONS as $operation)
                <option @selected(old('operation', request('operation')) === $operation)>{{ $operation }}</option>
            @endforeach
        </select>
        @error('operation')<span class="filters__error">{{ $message }}</span>@enderror
    </label>
    @if($full)
        <label>Сортування
            <select name="sort" onchange="this.form.requestSubmit()">
                @foreach(['newest'=>'Спочатку нові','price_asc'=>'Від дешевших','price_desc'=>'Від дорожчих'] as $value=>$name)
                    <option value="{{ $value }}" @selected(old('sort', request('sort','newest')) === $value)>{{ $name }}</option>
                @endforeach
            </select>
            @error('sort')<span class="filters__error">{{ $message }}</span>@enderror
        </label>
        <label>Авто на сторінці
            <select name="per_page" onchange="this.form.requestSubmit()">
                @foreach([9,12,24] as $number)
                    <option @selected(old('per_page',request('per_page',9)) == $number)>{{ $number }}</option>
                @endforeach
            </select>
            @error('per_page')<span class="filters__error">{{ $message }}</span>@enderror
        </label>
        @error('page')<span class="filters__error">{{ $message }}</span>@enderror
    @endif
    <button class="search-panel__submit" type="submit">Знайти →</button>
    <a href="{{ route('catalog.index') }}">Скинути фільтри</a>
</form>
