<x-layout title="Temporadas de: {{ $series->nome }}">

    <div class="d-flex justify-center">
        <img class="mb-3" src="{{ asset('storage/' . $series->cover) }}"
             style="height: 200px"
             alt="Capa Serie"
             class="img-fluid">
    </div>

    @foreach ($seasons as $season)
        <ul class="list-group">
            <li class="list-group-item  d-flex justify-content-between align-items-center">

                    
                @auth<a href="{{ route('episodes.index', $season->id) }}">@endauth
                    Temporada {{ $season->number }}
                @auth</a>@endauth

                @auth
                <div class="badge bg-secondary">
                    {{ $season->numberOfWatchedEpisodes() }} / {{ $season->episodes->count() }}
                </div>
                @endauth
            </li>
        </ul>
    @endforeach
</x-layout>