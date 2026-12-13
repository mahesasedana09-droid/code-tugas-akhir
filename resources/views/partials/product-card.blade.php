<a href="{{ route('product', $product) }}" class="card">
    <x-product-media :product="$product" />
    <div class="pc">
        @if (! empty($badge))
            <span class="badge">{{ $badge }}</span>
        @endif
        <div class="pn" @if (! empty($badge)) style="margin-top:4px" @endif>{{ $product->name }}</div>
        @if (($start = $product->startingPrice()) !== null)
            <div class="pp">Mulai <b>{{ rupiah($start) }}/{{ $product->unitLabel() }}</b></div>
        @else
            <div class="pp">Harga hubungi admin</div>
        @endif
    </div>
</a>
