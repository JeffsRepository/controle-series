<x-layout title="Cadastrar usuário">
    <form method="POST">
        @csrf

        <div class="from -group">
            <label for="name" class="form-label">Nome:</label>
            <input type="text" id="name" name="name" class="form-control">
        </div>

        <div class="form -group">
            <label for="email" class="form-label">Email:</label>
            <input type="email" id="email" name="email" class="form-control">
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Senha:</label>
            <input type="password" id="password" name="password" class="form-control">
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirmar senha:</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
        </div>

        <div class="">
            <button type="submit" class="btn btn-primary mt-2 me-1">Salvar</button>
        </div>
    </form>
</x-layout>