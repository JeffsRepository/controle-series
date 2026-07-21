<x-layout title="Adicionar séries">
    
    @auth
    <a href="{{ route('series.create') }}" class="btn btn-dark mb-2">
        Adicionar
    </a>
    @endauth

    @isset($mensagemSucesso)
        <div class="alert alert-success">
            {{ $mensagemSucesso }} 
        </div>        
    @endisset

    @foreach ($series as $serie)
        <ul class="list-group">
            <li class="list-group-item  d-flex justify-content-between align-items-center">

                <div class="d-flex align-items-center">
                    <img class="me-3" src="{{ asset('storage/' . $serie->cover) }}" alt="Capa da Serie" class="img-thumbnail" width="100">
                    <a href="{{ route('seasons.index', $serie->id) }}">
                        {{ $serie->nome }}
                    </a>
                </div>
                
                <span class="d-flex gap-2">
                    @auth
                    <a href="{{ route('series.edit', $serie->id) }}" class="btn btn-primary btn-sm">
                        Editar
                    </a>
                       
                    <form action="{{ route('series.destroy', $serie->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" type="submit">
                            Deletar
                        </button>
                    </form>
                    @endauth
                </span>
            </li>
        </ul>
    @endforeach
</x-layout>