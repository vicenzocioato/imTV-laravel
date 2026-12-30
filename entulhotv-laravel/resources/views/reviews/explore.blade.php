@include('partials.header')
<link rel="stylesheet" href="/css/review/style.css">

<h1>Filmes populares</h1>

<div id="filmes">
    @forelse ($filmes as $filme)
        <a class="filme" href="{{ url('/reviews') }}?id={{ $filme['imdb_id'] }}"
            style="color: inherit; text-decoration: none;">
            @if ($filme['poster_path'])
                <img src="https://image.tmdb.org/t/p/w342{{ $filme['poster_path'] }}" alt="" width="200">
            @endif
            <h2>{{ $filme['title'] }}</h2>
        </a>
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