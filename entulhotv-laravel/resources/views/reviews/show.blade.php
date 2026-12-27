<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $filme['title'] }} · entulhoTV</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="/css/movie/style.css">
</head>

<body>
    @include('partials.header')

    <header class="info">
        @if (!empty($filme['poster_path']))
            <img src="https://image.tmdb.org/t/p/w342{{ $filme['poster_path'] }}" alt="Pôster de {{ $filme['title'] }}" width="200">
        @endif
        <div>
            <h1>{{ $filme['title'] }}</h1>
            <p>
                {{ substr($filme['release_date'] ?? '', 0, 4) }},
                nota {{ number_format($filme['vote_average'] ?? 0, 1, ',', '.') }} no TMDB
            </p>
            <p>{{ $filme['overview'] ?: 'Sem sinopse em português.' }}</p>
        </div>
    </header>

    <h2>Reviews</h2>

    @auth
        @unless ($minha)
            <button type="button" class="botao" id="escrever">Escrever review</button>
        @endunless

        <form id="form-review" data-filme="{{ $id }}" hidden>
            <label>Estrelas
                <select name="estrelas">
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </label>
            <textarea name="texto" rows="4" maxlength="1000" aria-label="Sua review" required></textarea>
            <button class="botao">Salvar review</button>
            <button type="button" class="botao" id="cancelar">Cancelar</button>
        </form>
    @else
        <p>Faça login para escrever uma review.</p>
    @endauth

    <div id="reviews">
        @forelse ($reviews as $review)
            <div class="review">
                <strong>{{ $review->user->nome ?? 'Usuário removido' }}</strong>
                <span>{{ str_repeat('★', $review->estrelas) }}{{ str_repeat('☆', 5 - $review->estrelas) }}</span>
                <p>{{ $review->texto }}</p>

                @if (auth()->id() === $review->user_id)
                    <button type="button" class="botao editar" data-id="{{ $review->id }}"
                        data-estrelas="{{ $review->estrelas }}" data-texto="{{ $review->texto }}">Editar</button>
                    <button type="button" class="botao excluir" data-id="{{ $review->id }}">Excluir</button>
                @endif
            </div>
        @empty
            <p>Esse filme ainda não tem reviews.</p>
        @endforelse
    </div>

    <style>
        .info { display: flex; flex-wrap: wrap; gap: 24px; }
        .info > div { flex: 1 1 280px; max-width: 70ch; }
        .info img { align-self: flex-start; }
        #form-review:not([hidden]) { display: grid; gap: 12px; max-width: 500px; }
        .review p { white-space: pre-line; }
    </style>

    <script src="/js/reviews/script.js"></script>

</body>

</html>