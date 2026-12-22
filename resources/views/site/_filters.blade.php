@php
  $priceQuery = array_filter([
    'min_price' => request('min_price'),
    'max_price' => request('max_price'),
  ], fn ($value) => $value !== null && $value !== '');
  $allFiltersUrl = $baseUrl . ($priceQuery ? '?' . http_build_query($priceQuery) : '');
  $clearPriceUrl = $baseUrl . ($activeTag ? '?' . http_build_query(['tag' => $activeTag]) : '');
@endphp

<ul class="filter-list">
  <li><a href="{{ $allFiltersUrl }}" class="{{ !$activeTag ? 'active' : '' }}">All</a></li>
  @foreach($filters as $f)
    <li>
      <a href="{{ $baseUrl }}?{{ http_build_query(array_merge($priceQuery, ['tag' => $f->slug])) }}" class="{{ $activeTag === $f->slug ? 'active' : '' }}">{{ $f->title }}</a>
    </li>
  @endforeach
</ul>

<form action="{{ $baseUrl }}" method="GET" class="price-filter">
  @if($activeTag)
    <input type="hidden" name="tag" value="{{ $activeTag }}">
  @endif
  <h5>Price</h5>
  <label for="min_price">Minimum</label>
  <input id="min_price" name="min_price" type="number" min="0" step="0.01" value="{{ old('min_price', $activeMinPrice) }}">
  @error('min_price')
    <span class="price-filter-error">{{ $message }}</span>
  @enderror
  <label for="max_price">Maximum</label>
  <input id="max_price" name="max_price" type="number" min="0" step="0.01" value="{{ old('max_price', $activeMaxPrice) }}">
  @error('max_price')
    <span class="price-filter-error">{{ $message }}</span>
  @enderror
  <button type="submit">Apply</button>
  @if($activeMinPrice !== null || $activeMaxPrice !== null)
    <a class="clear-price-filter" href="{{ $clearPriceUrl }}">Clear price</a>
  @endif
</form>