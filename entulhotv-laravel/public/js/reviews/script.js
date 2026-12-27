const form = document.querySelector('#form-review');
const token = document.querySelector('meta[name="csrf-token"]').content;
let editando = null; // id da review em edição; null = nova

async function enviar(url, method, dados) {
    const resposta = await fetch(url, {
        method,
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token,
        },
        body: dados ? JSON.stringify(dados) : undefined,
    });

    if (resposta.ok) return location.reload();

    const erro = await resposta.json().catch(() => ({}));
    alert(erro.message || 'Não foi possível concluir. Tente de novo.');
}

function abrirForm(id = null, estrelas = 5, texto = '') {
    editando = id;
    form.estrelas.value = estrelas;
    form.texto.value = texto;
    form.hidden = false;
    form.texto.focus();
}

document.querySelector('#escrever')?.addEventListener('click', () => abrirForm());
document.querySelector('#cancelar')?.addEventListener('click', () => form.hidden = true);

document.querySelectorAll('.editar').forEach(botao => botao.addEventListener('click', () => {
    const { id, estrelas, texto } = botao.dataset;
    abrirForm(id, estrelas, texto);
}));

document.querySelectorAll('.excluir').forEach(botao => botao.addEventListener('click', () => {
    if (confirm('Excluir sua review?')) enviar(`/reviews/delete/${botao.dataset.id}`, 'DELETE');
}));

form?.addEventListener('submit', evento => {
    evento.preventDefault();
    const dados = {
        filme_id: form.dataset.filme,
        estrelas: form.estrelas.value,
        texto: form.texto.value,
    };
    enviar(editando ? `/reviews/edit/${editando}` : '/reviews/create', 'POST', dados);
});