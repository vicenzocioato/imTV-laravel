const update = document.getElementById('update')
update.addEventListener('submit', async function (e) {
    e.preventDefault()
    try {

        let nome = document.getElementById('nome').value
        let email = document.getElementById('email').value

        const resposta = await fetch('/profile/edit', {
            'method': 'PUT',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json', 
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },

            body: JSON.stringify({ nome, email })
        })

        if (!resposta.ok) {
            console.log('erro ao editar.', resposta.status);
            return;
        }

        console.log('deu certo neguinho')

    }
    catch {
        console.log('segura tuas telha viado')
    }
})

const deletar = document.getElementById('delete')

deletar.addEventListener('submit', async function (e) {
    e.preventDefault()
    try {

        const resposta = await fetch('/profile/delete', {
            'method': 'DELETE',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json', 
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
        })

        if (!resposta.ok) {
            console.log('erro ao deletar.', resposta.status);
            return;
        }

        window.location.href = '/';

    }
    catch {
        console.log('segura tuas telha viado')
    }
})
