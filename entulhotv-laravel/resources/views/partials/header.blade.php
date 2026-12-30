<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início · entulhoTV</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&family=Sora:wght@600;700&display=swap">
    <link rel="stylesheet" href="/css/movie/style.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">

</head>

<body>

    <header class="topo">
        <a class="logo" href="/home"><span class="marca"></span>entulho<b>TV</b></a>
        <nav>
            <a href="/home">Início</a>
            <a href="/populares">Reviews</a>
        </nav>
        <form class="busca" action="/watch" method="get">
            <input type="text" name="id" placeholder="ID do IMDb, ex.: tt0137523" aria-label="ID do filme" required>
            <button class="botao">Buscar</button>
        </form>
        <div class="usuario">
            <p>{{ Auth::user()?->nome }}</p>
            <a href="/profile">perfil</a>
            <span class="avatar">{{ mb_strtoupper(mb_substr(Auth::user()?->nome ?? '?', 0, 1)) }}</span>
        </div>
    </header>