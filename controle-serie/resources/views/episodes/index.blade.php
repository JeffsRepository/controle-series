<x-layout title="Episodios">

    @isset($mensagemSucesso)
    <div class="alert alert-success">
        {{ $mensagemSucesso }}
    </div>
    @endisset
    
    <form action="" method="post">
        @csrf
        @foreach ($episodes as $episode)
            <ul class="list-group">
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    Episodios {{ $episode->number }}
                    <input type="checkbox"
                           name="episodes[]"
                           value="{{ $episode->id }}"
                        @if($episode->watched)
                            checked
                        @endif/>
                </li>
            </ul>
        @endforeach
        <button class="btn btn-primary mt-2 mb-2">
            Salvar
        </button>
    </form>
</x-layout>