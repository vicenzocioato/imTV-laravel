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
        <p>{{ Auth::user()?->nome }}<small>{{ Auth::user()?->email }}</small></p>
        <span class="avatar">{{ mb_strtoupper(mb_substr(Auth::user()?->nome ?? '?', 0, 1)) }}</span>
    </div>
</header>
