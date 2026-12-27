<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início · entulhoTV</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&family=Sora:wght@600;700&display=swap">
    <link rel="stylesheet" href="/css/movie/style.css">
</head>

<body>
    @include('partials.header')

    <main class="conteudo">
        <section class="destaque">
            <h1>Qual vai ser hoje?</h1>
            <p>Cole o ID de um filme na busca e aperte o play.</p>
        </section>

        <section class="passos" aria-label="Como usar">
            <article>
                <h2>1. Ache o filme no IMDb</h2>
                <p>Abra a página do filme em imdb.com.</p>
            </article>
            <article>
                <h2>2. Copie o ID</h2>
                <p>É o trecho do endereço que começa com tt. IDs do TMDB também servem.</p>
            </article>
            <article>
                <h2>3. Cole na busca</h2>
                <p>Clique em Buscar para abrir o player e os comentários.</p>
            </article>
        </section>

    </main>
</body>

</html>
