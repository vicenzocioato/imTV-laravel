<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Populares · entulhoTV</title>
    <link rel="stylesheet" href="/css/movie/style.css">
</head>

<body>
    @include('partials.header')

    <h1>Filmes populares</h1>

    <div id="filmes">
        @forelse ($filmes as $filme)
            <div class="filme" data-id="{{ $filme['imdb_id'] }}">
                @if ($filme['poster_path'])
                    <img src="https://image.tmdb.org/t/p/w342{{ $filme['poster_path'] }}" alt="" width="200">
                @endif
                <h2>{{ $filme['title'] }}</h2>
            </div>
        @empty
            <p>Não foi possível carregar os filmes.</p>
        @endforelse
    </div>

    <form class="busca" action="/reviews" method="get">
        <input type="text" name="id" placeholder="ID do IMDb, ex.: tt0137523" aria-label="ID do filme" required>
        <button class="botao">Buscar</button>
    </form>
</body>

</html>