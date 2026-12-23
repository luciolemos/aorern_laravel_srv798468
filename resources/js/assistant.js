/* Guardião, o assistente virtual: abre a janela, envia as perguntas e mostra as respostas. */

const MESSAGE_CLASSES = {
    assistant: 'assistant-message mr-8 rounded-sm border-l-2 border-gold-500 bg-white px-4 py-2.5 text-stone-800 shadow-sm whitespace-pre-line',
    visitor: 'assistant-message ml-8 rounded-sm bg-olive-700 px-4 py-2.5 text-white whitespace-pre-line',
};

const FALLBACK_ANSWER = 'Não consegui responder agora. Tente de novo em instantes ou fale com a AORE/RN pelo WhatsApp.';

/* Depois de rolar a página (ou com o rodapé à vista, em páginas curtas) o botão flutuante vira só o
   rosto do Guardião: continua à mão, mas não cobre o conteúdo nem os links do rodapé. No celular
   (abaixo do sm do Tailwind) ele já começa só com o rosto. */
const COMPACT_AFTER = 200;
const SMALL_SCREEN = window.matchMedia('(max-width: 639.98px)');

function compactLauncher(launcher) {
    const footer = document.querySelector('footer');
    let footerInView = false;

    const update = () => launcher.toggleAttribute('data-compact', SMALL_SCREEN.matches || footerInView || window.scrollY > COMPACT_AFTER);
    SMALL_SCREEN.addEventListener('change', update);

    if (footer && 'IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            footerInView = entry.isIntersecting;
            update();
        }).observe(footer);
    }

    window.addEventListener('scroll', update, { passive: true });
    update();
}

export function initAssistant() {
    const panel = document.querySelector('[data-assistant-panel]');

    if (!panel) {
        return;
    }

    const floating = document.querySelector('[data-assistant-launcher]');
    if (floating) {
        compactLauncher(floating);
    }

    const assistant = panel.querySelector('[data-assistant]');
    const form = assistant.querySelector('[data-assistant-form]');
    const log = assistant.querySelector('[data-assistant-log]');
    const field = form.querySelector('textarea');
    const submit = form.querySelector('button[type="submit"]');
    const resetButton = assistant.querySelector('[data-assistant-reset]');
    const suggestions = assistant.querySelector('[data-assistant-suggestions]');
    const showSuggestions = (show) => {
        if (suggestions) suggestions.hidden = !show;
    };
    const launchers = document.querySelectorAll('[data-assistant-open]');
    let waiting = false;
    let startNewConversation = false;
    let historyLoaded = false;
    let openedBy = null;

    /* O campo cresce com o texto (até o limite do CSS) e o botão só fica ativo com algo escrito. */
    const refreshComposer = () => {
        field.style.height = 'auto';
        field.style.height = `${field.scrollHeight}px`;
        submit.disabled = waiting || field.value.trim() === '';
    };

    const addMessage = (text, author) => {
        const message = document.createElement('p');
        message.className = MESSAGE_CLASSES[author];
        message.textContent = text;
        log.append(message);
        log.scrollTop = log.scrollHeight;

        return message;
    };

    /* Só os endereços do próprio site e das demonstrações (aorern.org) viram links; o resto é texto puro. */
    const isOwnAddress = (address) => {
        try {
            const { hostname, protocol } = new URL(address);

            return protocol === 'https:' && (hostname === window.location.hostname || hostname === 'aorern.org' || hostname === 'www.aorern.org');
        } catch {
            return false;
        }
    };

    const showAnswer = (message, text) => {
        message.replaceChildren();

        text.split(/(https?:\/\/[^\s)]+)/g).forEach((part) => {
            const address = part.replace(/[.,;:!?]+$/, '');

            if (/^https?:\/\//.test(part) && isOwnAddress(address)) {
                const link = document.createElement('a');
                link.href = address;
                link.textContent = address.replace(/^https?:\/\//, '').replace(/\/$/, '');
                link.className = 'font-medium underline underline-offset-2';

                if (new URL(address).hostname !== window.location.hostname) {
                    link.target = '_blank';
                    link.rel = 'noopener';
                }

                message.append(link, part.slice(address.length));
            } else {
                message.append(part);
            }
        });
    };

    const loadHistory = async () => {
        historyLoaded = true;

        try {
            const response = await fetch(assistant.dataset.history, { headers: { Accept: 'application/json' } });
            const { messages = [] } = await response.json();

            messages.forEach(({ role, content }) => {
                const author = role === 'user' ? 'visitor' : 'assistant';
                const message = addMessage('', author);

                if (author === 'assistant') {
                    showAnswer(message, content);
                } else {
                    message.textContent = content;
                }
            });
            resetButton.hidden = messages.length === 0;
            showSuggestions(messages.length === 0);
        } catch {
            /* Sem histórico: a conversa começa do zero. */
        }
    };

    const focusableElements = () => [...panel.querySelectorAll('a[href], button:not([hidden]):not(:disabled), textarea')];

    const openPanel = (trigger) => {
        openedBy = trigger;
        panel.hidden = false;
        launchers.forEach((launcher) => launcher.setAttribute('aria-expanded', 'true'));
        field.focus();

        if (!historyLoaded) {
            loadHistory();
        }
    };

    const closePanel = () => {
        panel.hidden = true;
        launchers.forEach((launcher) => launcher.setAttribute('aria-expanded', 'false'));
        openedBy?.focus();
    };

    const ask = async () => {
        const question = field.value.trim();

        if (question === '' || waiting) {
            return;
        }

        showSuggestions(false);
        addMessage(question, 'visitor');
        field.value = '';
        waiting = true;
        assistant.setAttribute('aria-busy', 'true');
        refreshComposer();
        const pending = addMessage('Pensando…', 'assistant');
        pending.classList.add('animate-pulse');

        try {
            const response = await fetch(assistant.dataset.endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': assistant.dataset.token },
                body: JSON.stringify({ question, reset: startNewConversation }),
            });
            const data = await response.json().catch(() => ({}));
            const errors = data.errors ? Object.values(data.errors).flat() : [];

            if (response.status === 419) {
                pending.textContent = 'A página ficou aberta por muito tempo. Recarregue a página e pergunte de novo.';
            } else {
                showAnswer(pending, data.answer ?? errors[0] ?? FALLBACK_ANSWER);
                startNewConversation = false;
                resetButton.hidden = false;
            }
        } catch {
            pending.textContent = 'Sem conexão no momento. Verifique a internet e tente de novo.';
        } finally {
            pending.classList.remove('animate-pulse');
            waiting = false;
            assistant.removeAttribute('aria-busy');
            refreshComposer();
            log.scrollTop = log.scrollHeight;
            field.focus();
        }
    };

    launchers.forEach((trigger) => {
        trigger.setAttribute('aria-expanded', 'false');
        trigger.addEventListener('click', () => (panel.hidden ? openPanel(trigger) : closePanel()));
    });

    panel.querySelector('[data-assistant-close]').addEventListener('click', closePanel);

    panel.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closePanel();
        }

        if (event.key === 'Tab') {
            const elements = focusableElements();
            const first = elements[0];
            const last = elements[elements.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    field.addEventListener('input', refreshComposer);

    suggestions?.addEventListener('click', (event) => {
        const button = event.target.closest('[data-assistant-suggestion]');
        if (!button || waiting) return;
        field.value = button.textContent.trim();
        ask();
    });

    field.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            ask();
        }
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        ask();
    });

    resetButton.addEventListener('click', () => {
        log.querySelectorAll('.assistant-message:not(:first-child)').forEach((message) => message.remove());
        startNewConversation = true;
        resetButton.hidden = true;
        showSuggestions(true);
        field.focus();
    });
}
