<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assistir · entulhoTV</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&family=Sora:wght@600;700&display=swap">
    <link rel="stylesheet" href="/css/movie/style.css">
</head>

<body>
    @include('partials.header')

    <main class="conteudo estreito">
        <div class="player">
            <iframe src="https://myembed.biz/filme/{{ $id }}" allowfullscreen></iframe>
        </div>

        <div class="titulo">
            <h1>{{ $filme['title'] ?? "Assistindo $id" }}</h1> <button type="button" class="pilula" id="botao-review" aria-expanded="false"
                aria-controls="form-review">{{ $review ? 'Editar review' : 'Reviews' }}</button>
        </div>

        <form id="form-review" action="/reviews" method="post" hidden>
            @csrf
            <input type="hidden" name="filme_id" value="{{ $id }}">
            <fieldset class="estrelas">
                <legend>Sua nota</legend>
                <input type="radio" name="estrelas" id="estrela5" value="5" required @checked($review?->estrelas == 5)>
                <label for="estrela5" title="5 de 5"><span class="so-leitor">5 de 5 estrelas</span>★</label>
                <input type="radio" name="estrelas" id="estrela4" value="4" required @checked($review?->estrelas == 4)>
                <label for="estrela4" title="4 de 5"><span class="so-leitor">4 de 5 estrelas</span>★</label>
                <input type="radio" name="estrelas" id="estrela3" value="3" required @checked($review?->estrelas == 3)>
                <label for="estrela3" title="3 de 5"><span class="so-leitor">3 de 5 estrelas</span>★</label>
                <input type="radio" name="estrelas" id="estrela2" value="2" required @checked($review?->estrelas == 2)>
                <label for="estrela2" title="2 de 5"><span class="so-leitor">2 de 5 estrelas</span>★</label>
                <input type="radio" name="estrelas" id="estrela1" value="1" required @checked($review?->estrelas == 1)>
                <label for="estrela1" title="1 de 5"><span class="so-leitor">1 de 5 estrelas</span>★</label>
            </fieldset>
            <textarea name="texto" maxlength="1000" placeholder="Escreva sua review" aria-label="Review"
                required>{{ $review?->texto }}</textarea>
            <button class="botao" id="enviar-review">{{ $review ? 'Salvar alterações' : 'Publicar review' }}</button>
        </form>
        <p id="aviso-review" role="status"></p>

        <div id="comentarios">
            <h2>Comentários</h2>
            <form id="form-comentario" action="/comentar" method="post">
                @csrf
                <input type="hidden" name="id" value="{{ $id }}">
                <textarea name="texto" id="texto" maxlength="1000" placeholder="Escreva um comentário"
                    aria-label="Comentário" required></textarea>
                <button class="botao">Comentar</button>
            </form>

            <div id="comentarioRoot" data-user-id="{{ Auth::id() }}">Carregando...</div>
        </div>
    </main>

    <script src="/js/feed/script.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>

</html>