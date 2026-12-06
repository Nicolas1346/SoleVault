const formularioChat = document.getElementById('chat-form');
const campoChat = document.getElementById('chat-texto');
const areaMensagens = document.getElementById('chat-mensagens');
const botaoEnviar = document.getElementById('chat-enviar');
const historicoChat = [];

function adicionarMensagem(texto, tipo) {
    const mensagem = document.createElement('div');
    mensagem.classList.add('mensagem', tipo === 'user' ? 'mensagem-usuario' : 'mensagem-assistente');
    mensagem.textContent = texto;
    areaMensagens.appendChild(mensagem);
    areaMensagens.scrollTop = areaMensagens.scrollHeight;
    return mensagem;
}

formularioChat.addEventListener('submit', async (evento) => {
    evento.preventDefault();
    const texto = campoChat.value.trim();
    if (!texto || botaoEnviar.disabled) return;

    adicionarMensagem(texto, 'user');
    historicoChat.push({ role: 'user', content: texto });
    campoChat.value = '';
    botaoEnviar.disabled = true;
    botaoEnviar.textContent = 'Enviando...';
    const carregando = adicionarMensagem('Estou pensando...', 'assistant');

    try {
        const resposta = await fetch(window.SOLEVAULT_CHAT.endpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                csrf_token: window.SOLEVAULT_CHAT.csrfToken,
                messages: historicoChat.slice(-8)
            })
        });

        const dados = await resposta.json();
        carregando.remove();

        if (!resposta.ok) {
            throw new Error(dados.erro || 'Não foi possível obter uma resposta.');
        }

        adicionarMensagem(dados.resposta, 'assistant');
        historicoChat.push({ role: 'assistant', content: dados.resposta });
        if (historicoChat.length > 8) historicoChat.splice(0, historicoChat.length - 8);
    } catch (erro) {
        carregando.remove();
        adicionarMensagem(erro.message || 'Ocorreu um erro. Tente novamente.', 'assistant');
    } finally {
        botaoEnviar.disabled = false;
        botaoEnviar.textContent = 'Enviar';
        campoChat.focus();
    }
});

campoChat.addEventListener('keydown', (evento) => {
    if (evento.key === 'Enter' && !evento.shiftKey) {
        evento.preventDefault();
        formularioChat.requestSubmit();
    }
});
