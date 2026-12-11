const audioNav = new Audio("audio_nav (1).mp3")
audioNav.preload = "auto"
const audioStart = new Audio("audio_startup.mp3")
audioStart.preload = "auto"

const root = document.getElementById("root")
const aviso = document.getElementById("aviso")
const logo = document.getElementById("logo")
const data = document.getElementById("data")
const hora = document.getElementById("hora")
const itens = Array.from(document.querySelectorAll(".item-xmb"))

let indice = 6
let emSub = false
let xmbPronto = false
let overlayAtivo = null

function pad(n) {
    return String(n).padStart(2, "0")
}

function atualizarRelogio() {
    const agora = new Date()
    data.textContent = pad(agora.getDate()) + "/" + pad(agora.getMonth() + 1)
    hora.textContent = pad(agora.getHours()) + ":" + pad(agora.getMinutes())
}

function tocarNav() {
    audioNav.currentTime = 0
    audioNav.play().catch(() => { })
}

function atualizar() {
    root.style.setProperty("--i", indice)
    itens.forEach((item, k) => {
        item.classList.toggle("selecionado", k === indice)
        item.classList.toggle("sub-ativo", k === indice && emSub)
    })
}

function abrirJogo() {
    const overlay = document.createElement("div")
    overlay.id = "overlay-jogo"

    const jogo = document.createElement("iframe")
    jogo.src = "https://classicosps1.com.br/crash-bandicoot/"
    jogo.allowFullscreen = true

    const botao = document.createElement("button")
    botao.innerHTML = `<i class="fa-solid fa-xmark"></i>`
    botao.addEventListener("click", fecharOverlay)

    overlay.append(jogo, botao)
    document.body.appendChild(overlay)
    overlayAtivo = overlay
}

function fecharOverlay() {
    if (!overlayAtivo) return
    overlayAtivo.remove()
    overlayAtivo = null
}

function mudarCategoria(delta) {
    const novo = indice + delta
    if (novo < 0 || novo >= itens.length) return
    indice = novo
    emSub = false
    tocarNav()
    atualizar()
}

document.addEventListener("keydown", event => {
    if (!xmbPronto) return

    if (overlayAtivo) {
        if (event.key === "Escape" || event.key === "Backspace") fecharOverlay()
        return
    }

    switch (event.key) {
        case "ArrowRight":
            mudarCategoria(1)
            break
        case "ArrowLeft":
            mudarCategoria(-1)
            break
        case "ArrowDown":
            if (!emSub) {
                emSub = true
                tocarNav()
                atualizar()
            }
            break
        case "ArrowUp":
            if (emSub) {
                emSub = false
                tocarNav()
                atualizar()
            }
            break
        case "Enter":
            if (emSub) {
                const sub = itens[indice].querySelector(".sub-item")
                if (sub.dataset.acao === "crash") abrirJogo()
            }
            break
    }
})

function showLogo() {
    logo.style.opacity = "1"
}

function showAviso() {
    logo.style.opacity = "0"
    aviso.style.opacity = "1"
}

function showXMB() {
    aviso.style.opacity = "0"
    root.classList.add("visivel")
    xmbPronto = true
}

function sequencia() {
    setTimeout(() => {
        showLogo()
        setTimeout(() => {
            showAviso()
            setTimeout(showXMB, 5000)
        }, 9000)
    }, 500)
}

function intro() {
    let iniciado = false

    const iniciar = () => {
        if (iniciado) return
        iniciado = true
        sequencia()
    }

    const liberar = () => {
        audioStart.currentTime = 0
        audioStart.play().catch(() => { })
        iniciar()
    }

    audioStart.play().then(iniciar).catch(() => {
        document.addEventListener("keydown", liberar, { once: true })
        document.addEventListener("pointerdown", liberar, { once: true })
    })
}

atualizarRelogio()
setInterval(atualizarRelogio, 1000)
atualizar()
intro()