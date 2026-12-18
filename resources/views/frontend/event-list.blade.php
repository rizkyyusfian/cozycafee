@forelse ($event as $item)
    <article>
        @if (basename(DB::connection()->getDatabaseName()) !== 'p5_demo.sqlite')
        <img src="{{ asset('images/event/'.$item->image) }}" width="350" height="250" alt="">
        @endif
        <div><p>{{ $item->category }}</p><h3>{{ $item->name }}</h3>
        <p>{{ \Carbon\Carbon::parse($item->time)->locale('id')->translatedFormat('d F Y, H.i') }}</p></div>
    </article>
@empty
    <p>Belum ada acara untuk pilihan ini.</p>
@endforelse
