<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    @vite(['resources/css/app.scss', 'resources/js/app.js'])

    <title>{{ $title }}</title>
</head>
<body>

    @if (Route::currentRouteName() !== 'login')
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('series.index') }}">
                    Home
                </a>

                <div class="d-flex">
                    <span class="mt-2 me-3">
                        @auth
                            {{ auth()->user()->name }}
                        @endauth
                    </span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        @auth
                            <button type="submit" class="btn btn-dark">
                                    Sair
                            </button>
                        @endauth
                    </form>

                    @guest
                        <a href="{{ route('login') }}" class="btn btn-dark">
                            Entrar    
                        </a>  
                    @endguest
                </div>
            </div>
        </nav>
    @endif

    <div class="container">


        <h1>{{ $title }}</h1>

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{ $slot }}
        
    </div>
</body>
</html>