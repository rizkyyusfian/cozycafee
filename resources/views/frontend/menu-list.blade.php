@forelse ($menu as $item)
    <article>
        <img src="{{ asset('images/menu/'.$item->image) }}" width="350" height="250" alt="">
        <div><p>{{ $item->category }}</p><h3>{{ $item->name }}</h3>
        <p class="price">Rp{{ number_format($item->price, 0, ',', '.') }}</p></div>
    </article>
@empty
    <p>Belum ada menu untuk pilihan ini.</p>
@endforelse
