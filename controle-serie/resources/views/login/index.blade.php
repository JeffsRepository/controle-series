<x-layout title="Login">

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <div class="from -group">
            <label for="email" class="form-label">Email:</label>
            <input type="email" id="email" name="email" class="form-control">
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Senha:</label>
            <input type="password" id="password" name="password" class="form-control">
        </div>

        <div class="">
            <button type="submit" class="btn btn-primary mt-2 me-1">Entrar</button>
            <a href="{{ route('users.register') }}" class="btn btn-dark mt-2 me-1">Cadastrar</a>
        </div>
    </form>
    
</x-layout>