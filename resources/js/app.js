// Menu do celular, abas e máscaras simples: JavaScript mínimo, sem dependências.

// Menus recolhíveis ([data-toggle="id"]): abrem no botão e fecham no próprio botão,
// num clique fora, na tecla Esc, ao escolher um link ou ao passar para a tela larga.
const setOpen = (toggle, open) => {
    document.getElementById(toggle.dataset.toggle)?.classList.toggle('hidden', !open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.querySelector('[data-icon-open]')?.classList.toggle('hidden', open);
    toggle.querySelector('[data-icon-close]')?.classList.toggle('hidden', !open);
    const label = toggle.querySelector('.sr-only');
    if (label) label.textContent = open ? 'Fechar menu' : 'Abrir menu';
};
const openToggles = () => [...document.querySelectorAll('[data-toggle][aria-expanded="true"]')];

document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-toggle]');
    if (toggle) {
        setOpen(toggle, toggle.getAttribute('aria-expanded') !== 'true');
        return;
    }
    for (const t of openToggles()) {
        const panel = document.getElementById(t.dataset.toggle);
        // clique fora do menu, ou num link dentro dele: fecha
        if (!panel?.contains(event.target) || event.target.closest('a')) setOpen(t, false);
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    for (const t of openToggles()) {
        setOpen(t, false);
        t.focus();
    }
});

// Ao girar o celular ou alargar a janela até o menu de desktop (lg = 1024px), recolhe.
window.matchMedia('(min-width: 1024px)').addEventListener('change', (e) => {
    if (e.matches) openToggles().forEach((t) => setOpen(t, false));
});

// Máscaras: data-mask="cpf" | "phone"
const masks = {
    cpf: (v) => v.replace(/\D/g, '').slice(0, 11)
        .replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2'),
    phone: (v) => {
        const d = v.replace(/\D/g, '').slice(0, 11);
        if (d.length <= 10) return d.replace(/(\d{2})(\d)/, '($1) $2').replace(/(\d{4})(\d)/, '$1-$2');
        return d.replace(/(\d{2})(\d)/, '($1) $2').replace(/(\d{5})(\d)/, '$1-$2');
    },
};

document.addEventListener('input', (event) => {
    const mask = masks[event.target.dataset?.mask];
    if (mask) event.target.value = mask(event.target.value);
});

// UF → municípios (formulário de filiação).
const uf = document.querySelector('[data-cities-source]');
if (uf) {
    const city = document.getElementById(uf.dataset.citiesSource);
    const load = async () => {
        if (!uf.value) return;
        const selected = city.dataset.selected || city.value;
        city.disabled = true;
        try {
            const res = await fetch(uf.dataset.citiesUrl.replace('__UF__', uf.value));
            const names = await res.json();
            city.innerHTML = '<option value="">Selecione</option>' + names
                .map((n) => `<option${n === selected ? ' selected' : ''}>${n.replace(/</g, '&lt;')}</option>`).join('');
        } finally {
            city.disabled = false;
        }
    };
    uf.addEventListener('change', () => { city.dataset.selected = ''; load(); });
    load();
}

// Galeria: abre a foto em tela cheia (<dialog>), com setas do teclado.
const lightbox = document.getElementById('lightbox');
if (lightbox) {
    const photos = [...document.querySelectorAll('[data-lightbox]')];
    const img = lightbox.querySelector('img');
    const caption = lightbox.querySelector('figcaption');
    let index = 0;
    const show = (i) => {
        index = (i + photos.length) % photos.length;
        img.src = photos[index].href;
        img.alt = photos[index].dataset.caption || '';
        caption.textContent = photos[index].dataset.caption || '';
    };
    photos.forEach((a, i) => a.addEventListener('click', (e) => { e.preventDefault(); show(i); lightbox.showModal(); }));
    lightbox.querySelector('[data-prev]').addEventListener('click', () => show(index - 1));
    lightbox.querySelector('[data-next]').addEventListener('click', () => show(index + 1));
    lightbox.addEventListener('click', (e) => { if (e.target === lightbox) lightbox.close(); });
    document.addEventListener('keydown', (e) => {
        if (!lightbox.open) return;
        if (e.key === 'ArrowLeft') show(index - 1);
        if (e.key === 'ArrowRight') show(index + 1);
    });
}

// Nomes de pessoas em MAIÚSCULAS enquanto se digita (o servidor também grava assim).
document.addEventListener('input', (event) => {
    const field = event.target;
    if (!(field instanceof HTMLInputElement) || !field.hasAttribute('data-uppercase') || event.isComposing) {
        return;
    }
    const upper = field.value.toLocaleUpperCase('pt-BR');
    if (upper !== field.value) {
        const { selectionStart, selectionEnd } = field;
        field.value = upper;
        field.setSelectionRange(selectionStart, selectionEnd);
    }
});

// "Olhinho" dos campos de senha: alterna entre mostrar e esconder o texto digitado.
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-reveal]');
    if (!button) {
        return;
    }
    const input = document.getElementById(button.dataset.reveal);
    if (!input) {
        return;
    }
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    button.setAttribute('aria-pressed', String(show));
    button.setAttribute('aria-label', show ? 'Ocultar senha' : 'Mostrar senha');
    button.title = button.getAttribute('aria-label');
    button.querySelector('[data-icon-show]')?.classList.toggle('hidden', show);
    button.querySelector('[data-icon-hide]')?.classList.toggle('hidden', !show);
});

// Ao enviar o formulário, as senhas voltam a ficar ocultas (o navegador não as guarda como texto).
document.addEventListener('submit', (event) => {
    event.target.querySelectorAll('[data-reveal]').forEach((button) => {
        const input = document.getElementById(button.dataset.reveal);
        if (input && input.type === 'text') {
            button.click();
        }
    });
});

// Carteirinha digital: clique (ou Enter/Espaço) no cartão ou no botão "Virar" mostra o verso.
const card = document.querySelector('[data-card]');
if (card) {
    const flip = () => {
        const flipped = card.toggleAttribute('data-flipped');
        card.setAttribute('aria-pressed', String(flipped));
        card.setAttribute('aria-label', `Carteirinha digital. Clique para ver ${flipped ? 'a frente' : 'o verso'}.`);
    };
    card.addEventListener('click', flip);
    card.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            flip();
        }
    });
    document.querySelector('[data-card-flip]')?.addEventListener('click', flip);
}
