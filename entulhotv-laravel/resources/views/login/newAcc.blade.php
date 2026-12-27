<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta · entulhoTV</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&family=Sora:wght@600;700&display=swap">
    <link rel="stylesheet" href="/css/log/style.css">
</head>

<body class="entrada">
    <main class="card">
        <a class="logo" href="/"><span class="marca"></span>entulho<b>TV</b></a>
        <h1>Criar conta</h1>
        <form action="/register" method="POST">
            @csrf
            <input type="email" id="email" name="email" placeholder="E-mail" aria-label="E-mail" autocomplete="email" required>
            <input type="text" id="usuario" name="name" placeholder="Nome de usuário" aria-label="Nome de usuário" autocomplete="username" required>
            <input type="password" id="senha" name="password" placeholder="Senha" aria-label="Senha" autocomplete="new-password" required>
            <button class="botao">Cadastrar</button>
            <a href="/">Voltar para a página de login</a>
        </form>
    </main>
</body>

</html>
