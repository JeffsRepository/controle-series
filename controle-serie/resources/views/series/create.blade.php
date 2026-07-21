<x-layout title="Nova Serie">
    <form action="{{ route('series.store') }}" method="post" enctype="multipart/form-data">
        @csrf

        <div class="d-flex gap-2">

            <div class="col-5">
                
                <label for="nome" class="form-label">Nome:</label>
                <input autofocus type="text" id="nome" name="nome" value="{{ old('nome') }}" class="form-control">
            </div>

            <div class="col-2">
                <label for="seasonsQty" class="form-label">N° Temporadas:</label>
                <input type="text" id="seasonsQty" name="seasonsQty" class="form-control">
            </div>

            <div class="col-2">
                <label for="episodesPerSeason" class="form-label">Ep / Temporadas:</label>
                <input type="text" id="episodesPerSeason" name="episodesPerSeason" class="form-control">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-5">
                <label for="cover" class="form-label">Capa:</label>
                <input type="file"
                       id="cover"
                       name="cover"
                       class="form-control"
                       accept="image/gif, image/jpeg, image/png">
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-2">Adicionar</button>
    </form>
</x-layout>