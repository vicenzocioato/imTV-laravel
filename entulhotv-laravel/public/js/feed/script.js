const formComentario = document.getElementById('form-comentario');
const listaComentarios = document.getElementById('comentarioRoot');
const filmeId = formComentario.querySelector('[name="id"]').value;

formComentario.addEventListener('submit', async function (e) {
    e.preventDefault();

    const form = this;
    const dados = new FormData(form);

    try {
        const resposta = await fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: dados
        });

        if (resposta.ok) {
            form.reset();
            console.log('comentario enviado!');
            await carregarComentarios();
        } else {
            console.log('deu erro.', resposta.status);
        }
    } catch (erro) {
        console.log('falha na conexão', erro);
    }
});

async function carregarComentarios() {
    try {
        const resposta = await fetch(`/comentarios/${encodeURIComponent(filmeId)}`, {
            headers: { 'Accept': 'application/json' }
        });

        if (!resposta.ok) {
            listaComentarios.textContent = 'Não foi possível carregar os comentários.';
            return;
        }

        const comentarios = await resposta.json();

        if (comentarios.length === 0) {
            listaComentarios.textContent = 'Nenhum comentário ainda.';
            return;
        }

        listaComentarios.replaceChildren(...comentarios.map(criarComentario));
    } catch (erro) {
        listaComentarios.textContent = 'Falha na conexão.';
        console.log(erro);
    }
}

function criarComentario(comentario) {
    const paragrafo = document.createElement('p');
    paragrafo.dataset.id = comentario.id;

    const autor = document.createElement('strong');
    autor.textContent = `${comentario.user?.nome ?? 'Usuário'}: `;

    const texto = document.createElement('span');
    texto.classList.add('texto');
    texto.textContent = comentario.texto;

    paragrafo.append(autor, texto);

    if (String(comentario.user?.id) === listaComentarios.dataset.userId) {
        paragrafo.append(
            ' ',
            criarBotao('editar', 'create-outline', 'Editar comentário'),
            ' ',
            criarBotao('deletar', 'trash-outline', 'Deletar comentário')
        );
    }

    return paragrafo;
}

function criarBotao(acao, nomeIcone, descricao) {
    const botao = document.createElement('button');
    botao.type = 'button';
    botao.dataset.acao = acao;
    botao.title = descricao;
    botao.setAttribute('aria-label', descricao);

    const icone = document.createElement('ion-icon');
    icone.setAttribute('name', nomeIcone);
    botao.append(icone);

    return botao;
}

listaComentarios.addEventListener('click', function (e) {
    const botao = e.target.closest('button[data-acao]');
    if (!botao) return;

    const id = botao.closest('p[data-id]').dataset.id;

    if (botao.dataset.acao === 'editar') {
        editarComentario(id);
    } else if (botao.dataset.acao === 'deletar') {
        deletarComentario(id);
    }
});

function editarComentario(id) {
    const paragrafo = listaComentarios.querySelector(`p[data-id="${id}"]`);
    const texto = paragrafo.querySelector('.texto');

    if (!texto) return;

    const campo = document.createElement('textarea');
    campo.classList.add('campo-edicao');
    campo.maxLength = 1000;
    campo.value = texto.textContent;

    campo.name = 'texto';
    campo.required = true;

    const botaoSalvar = document.createElement('button');
    botaoSalvar.type = 'submit';
    botaoSalvar.textContent = 'Salvar';

    const form = document.createElement('form');
    form.append(campo, botaoSalvar);
    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const dados = new FormData(form);
        dados.append('_method', 'PUT'); 

        try {
            const resposta = await fetch(`/comentarios/edit/${encodeURIComponent(id)}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: dados
            });

            if (!resposta.ok) {
                console.log('erro ao editar.', resposta.status);
                return;
            }

            await carregarComentarios();
        } catch (erro) {
            console.log('falha na conexão', erro);
        }
    });

    texto.replaceWith(form);
    campo.focus();
}

async function deletarComentario(id) {
    try {
        const resposta = await fetch(`/comentarios/delete/${encodeURIComponent(id)}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (!resposta.ok) {
            console.log('erro ao deletar.', resposta.status);
            return;
        }

        await carregarComentarios();
    } catch (erro) {
        console.log('falha na conexão', erro);
    }
}

carregarComentarios();

const botaoReview = document.getElementById('botao-review');
const formReview = document.getElementById('form-review');
const avisoReview = document.getElementById('aviso-review');

function mostrarReview(mostrar) {
    formReview.hidden = !mostrar;
    botaoReview.setAttribute('aria-expanded', String(mostrar));
}

botaoReview.addEventListener('click', function () {
    avisoReview.textContent = '';
    mostrarReview(formReview.hidden);
});

formReview.addEventListener('submit', async function (e) {
    e.preventDefault();

    try {
        const resposta = await fetch(formReview.action, {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: new FormData(formReview)
        });

        if (!resposta.ok) {
            avisoReview.textContent = 'Não foi possível salvar a review.';
            console.log('erro na review.', resposta.status);
            return;
        }

        mostrarReview(false);
        botaoReview.textContent = 'Editar review';
        document.getElementById('enviar-review').textContent = 'Salvar alterações';
        avisoReview.textContent = 'Review salva!';
    } catch (erro) {
        avisoReview.textContent = 'Falha na conexão.';
        console.log(erro);
    }
});