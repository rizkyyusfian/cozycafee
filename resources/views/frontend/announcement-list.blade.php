@forelse ($announcement as $item)
    <article>
        <div><h3>{{ $item->title }}</h3><p>{{ $item->text }}</p></div>
    </article>
@empty
    <p>Belum ada pengumuman untuk pilihan ini.</p>
@endforelse
