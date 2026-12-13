@props(['product'])
@if ($product->imageUrl())
    <div {{ $attributes->merge(['class' => 'pimg']) }}><img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy"></div>
@else
    <x-art :type="$product->category?->artKey() ?? 'spanduk'" {{ $attributes }} />
@endif
