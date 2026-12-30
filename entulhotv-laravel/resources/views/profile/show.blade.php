@include('partials.header')
<link rel="stylesheet" href="/css/profile/style.css">

<main class="perfil">
    <h1>Meu perfil</h1>

    @if (session('ok'))
        <p role="status">{{ session('ok') }}</p>
    @endif

    <h2>Dados da conta</h2>
    <form id="update">
        @csrf
        @method('PUT')
        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome" value="{{ old('nome', auth()->user()->nome) }}" maxlength="255"
            required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>

        <button class="botao">Salvar alterações</button>
    </form>

    <h2>Excluir conta</h2>
    <p>Sua conta e suas reviews serão apagadas. Não dá para desfazer.</p>
    <form onsubmit="return confirm('Excluir sua conta de vez?')" id="delete">
        @csrf
        @method('DELETE')
        @error('senha_exclusao')
        <p class="erro">{{ $message }}</p> @enderror
        <button class="botao">Excluir conta</button>
    </form>
</main>

<script src="/js/profile/script.js"></script>
</body>

</html>