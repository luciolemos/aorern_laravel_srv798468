// Menu do celular, abas e máscaras simples: JavaScript mínimo, sem dependências.

import { initAnalytics } from './analytics';
import { initAssistant } from './assistant';

// Menus recolhíveis ([data-toggle="id"]): abrem no botão e fecham no próprio botão,
// num clique fora, na tecla Esc, ao escolher um link ou ao passar para a tela larga.
const setOpen = (toggle, open) => {
    document.getElementById(toggle.dataset.toggle)?.classList.toggle('hidden', !open);
    toggle.setAttribute('aria-expanded', String(open));
    if (!open) delete toggle.dataset.hoverOpenedAt;
    toggle.querySelector('[data-icon-open]')?.classList.toggle('hidden', open);
    toggle.querySelector('[data-icon-close]')?.classList.toggle('hidden', !open);
    const label = toggle.querySelector('.sr-only');
    if (label) label.textContent = open ? 'Fechar menu' : 'Abrir menu';
};
const openToggles = () => [...document.querySelectorAll('[data-toggle][aria-expanded="true"]')];

document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-toggle]');
    if (toggle) {
        // Aberto há pouco pelo mouse: o clique que vem logo em seguida não deve fechá-lo.
        if (Date.now() - (Number(toggle.dataset.hoverOpenedAt) || 0) < 600) return;
        const open = toggle.getAttribute('aria-expanded') !== 'true';
        openToggles().filter((t) => t !== toggle).forEach((t) => setOpen(t, false));
        setOpen(toggle, open);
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

// Megamenu ([data-hover-menu]): com mouse, abre ao passar por cima e fecha ao sair do botão e do painel.
if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    for (const toggle of document.querySelectorAll('[data-hover-menu]')) {
        const panel = document.getElementById(toggle.dataset.toggle);
        let timer;
        const enter = () => {
            clearTimeout(timer);
            if (toggle.getAttribute('aria-expanded') === 'true') return;
            timer = setTimeout(() => {
                if (toggle.getAttribute('aria-expanded') === 'true') return;
                toggle.dataset.hoverOpenedAt = String(Date.now());
                setOpen(toggle, true);
            }, 120);
        };
        const leave = () => {
            clearTimeout(timer);
            timer = setTimeout(() => setOpen(toggle, false), 250);
        };
        for (const el of [toggle, panel]) {
            el?.addEventListener('mouseenter', enter);
            el?.addEventListener('mouseleave', leave);
        }
    }
}

// Máscaras: data-mask="cpf" | "phone"
const masks = {
    cpf: (v) => v.replace(/\D/g, '').slice(0, 11)
        .replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2'),
    phone: (v) => {
        // Só DDD + número: o +55 e o 0 de longa distância saem (o país já é o Brasil).
        let d = v.replace(/\D/g, '');
        if (d.length >= 12 && d.startsWith('55')) d = d.slice(2);
        if (d.length >= 11 && d.startsWith('0')) d = d.slice(1);
        d = d.slice(0, 11);
        if (d.length <= 10) return d.replace(/(\d{2})(\d)/, '($1) $2').replace(/(\d{4})(\d)/, '$1-$2');
        return d.replace(/(\d{2})(\d)/, '($1) $2').replace(/(\d{5})(\d)/, '$1-$2');
    },
    cep: (v) => v.replace(/\D/g, '').slice(0, 8).replace(/(\d{5})(\d)/, '$1-$2'),
};

// Na captura: a máscara roda antes dos ouvintes do próprio campo (ex.: a prévia da assinatura de e-mail).
document.addEventListener('input', (event) => {
    const mask = masks[event.target.dataset?.mask];
    if (mask) event.target.value = mask(event.target.value);
}, true);

// UF → municípios (formulário de filiação: naturalidade e endereço).
document.querySelectorAll('[data-cities-source]').forEach((uf) => {
    const city = document.getElementById(uf.dataset.citiesSource);
    if (!city) return;
    const load = async () => {
        if (!uf.value) {
            city.innerHTML = '<option value="">Selecione</option>';
            return;
        }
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
    // Troca feita pela pessoa limpa a cidade; a feita pelo CEP (evento sintético) mantém a escolhida.
    uf.addEventListener('change', (event) => { if (event.isTrusted) city.dataset.selected = ''; load(); });
    load();
});

// CEP → endereço (ViaCEP). Só o CEP sai do navegador; a pessoa pode corrigir o que vier.
let lastCep = '';
document.addEventListener('input', async (event) => {
    const input = event.target.closest?.('[data-cep-lookup]');
    if (!input) return;
    const cep = input.value.replace(/\D/g, '');
    const form = input.form;
    const status = form?.querySelector('[data-cep-status]');
    const say = (text, error = false) => {
        if (!status) return;
        status.textContent = text;
        status.classList.toggle('text-red-700', error);
        status.classList.toggle('text-stone-500', !error);
    };
    if (cep.length !== 8) {
        lastCep = '';
        return;
    }
    if (cep === lastCep) return;
    lastCep = cep;
    say('Buscando o endereço…');
    try {
        const res = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
        const data = await res.json();
        if (!res.ok || data.erro) {
            say('CEP não encontrado. Preencha o endereço à mão.', true);
            return;
        }
        const set = (name, value) => { if (value && form.elements[name]) form.elements[name].value = value; };
        set('street', data.logradouro);
        set('district', data.bairro);
        const state = form.elements.state;
        const city = form.elements.city;
        if (city?.tagName === 'SELECT' && state?.dataset.citiesSource) {
            city.dataset.selected = data.localidade;
            state.value = data.uf;
            state.dispatchEvent(new Event('change'));
        } else {
            set('state', data.uf);
            set('city', data.localidade);
        }
        say('Endereço preenchido pelo CEP. Confira e informe o número.');
        form.elements.address_number?.focus();
    } catch {
        say('Não foi possível buscar o CEP agora. Preencha o endereço à mão.', true);
    }
});

// Galeria: visualizador com legenda e miniaturas; "Ampliar" (Z ou duplo clique)
// mostra só a foto, com zoom por clique, roda do mouse ou pinça, e arrasto.
// O endereço acompanha a foto aberta (#foto-3), para compartilhar a foto certa.
const lightbox = document.getElementById('lightbox');
if (lightbox) {
    const photos = [...document.querySelectorAll('[data-lightbox]')];
    const stage = lightbox.querySelector('[data-stage]');
    const img = lightbox.querySelector('[data-photo]');
    const caption = lightbox.querySelector('[data-caption]');
    const counter = lightbox.querySelector('[data-counter]');
    const thumbs = [...lightbox.querySelectorAll('[data-goto]')];
    const zoomToggle = lightbox.querySelector('[data-zoom-toggle]');
    const pad = (n) => String(n).padStart(2, '0');
    let index = 0;

    // Zoom: escala e deslocamento aplicados por transform na foto.
    let scale = 1, tx = 0, ty = 0;
    const clamp = () => {
        const limitX = Math.max(0, (img.offsetWidth * scale - stage.clientWidth) / 2);
        const limitY = Math.max(0, (img.offsetHeight * scale - stage.clientHeight) / 2);
        tx = Math.min(limitX, Math.max(-limitX, tx));
        ty = Math.min(limitY, Math.max(-limitY, ty));
    };
    const apply = () => {
        clamp();
        img.style.transform = scale === 1 ? '' : `translate(${tx}px, ${ty}px) scale(${scale})`;
        img.toggleAttribute('data-zoomed', scale > 1);
    };
    const resetZoom = () => { scale = 1; tx = 0; ty = 0; apply(); };
    // Aproxima/afasta mantendo parado o ponto (clientX, clientY) sob o cursor.
    const zoomAt = (next, clientX, clientY) => {
        next = Math.min(4, Math.max(1, next));
        const r = stage.getBoundingClientRect();
        const dx = clientX - (r.left + r.width / 2);
        const dy = clientY - (r.top + r.height / 2);
        tx = dx - ((dx - tx) / scale) * next;
        ty = dy - ((dy - ty) / scale) * next;
        scale = next;
        apply();
    };
    const isZoom = () => lightbox.hasAttribute('data-zoom');
    const setZoomMode = (on) => {
        lightbox.toggleAttribute('data-zoom', on);
        zoomToggle.setAttribute('aria-pressed', String(on));
        zoomToggle.title = on ? 'Voltar à legenda (Z)' : 'Ampliar (Z)';
        resetZoom();
    };

    const show = (i) => {
        index = (i + photos.length) % photos.length;
        const link = photos[index];
        resetZoom();
        if (img.getAttribute('src') !== link.href) {
            img.setAttribute('data-loading', '');
            img.src = link.href;
        }
        img.alt = link.dataset.caption || `Foto ${index + 1} de ${photos.length}`;
        caption.textContent = link.dataset.caption || '';
        caption.parentElement.hidden = !link.dataset.caption;
        counter.textContent = `${pad(index + 1)} / ${pad(photos.length)}`;
        thumbs.forEach((t, n) => t.setAttribute('aria-current', String(n === index)));
        thumbs[index]?.scrollIntoView({ block: 'nearest', inline: 'center' });
        history.replaceState(null, '', `#foto-${index + 1}`);
        // Já carrega as vizinhas, para a troca ser instantânea.
        [index - 1, index + 1].forEach((n) => { new Image().src = photos[(n + photos.length) % photos.length].href; });
    };
    img.addEventListener('load', () => img.removeAttribute('data-loading'));

    const open = (i) => {
        show(i);
        if (!lightbox.open) {
            lightbox.showModal();
            document.documentElement.style.overflow = 'hidden';
        }
    };
    lightbox.addEventListener('close', () => {
        setZoomMode(false);
        document.documentElement.style.overflow = '';
        history.replaceState(null, '', location.pathname + location.search);
        photos[index]?.focus({ preventScroll: true });
    });

    photos.forEach((a, i) => a.addEventListener('click', (e) => { e.preventDefault(); open(i); }));
    lightbox.querySelectorAll('[data-prev]').forEach((b) => b.addEventListener('click', () => show(index - 1)));
    lightbox.querySelectorAll('[data-next]').forEach((b) => b.addEventListener('click', () => show(index + 1)));
    thumbs.forEach((t) => t.addEventListener('click', () => show(Number(t.dataset.goto))));
    zoomToggle.addEventListener('click', () => setZoomMode(!isZoom()));
    img.addEventListener('dblclick', () => { if (!isZoom()) setZoomMode(true); });

    document.addEventListener('keydown', (e) => {
        if (!lightbox.open) return;
        if (e.key === 'ArrowLeft') show(index - 1);
        else if (e.key === 'ArrowRight') show(index + 1);
        else if (e.key === 'z' || e.key === 'Z') setZoomMode(!isZoom());
        else if (e.key === 'Escape' && isZoom()) { e.preventDefault(); setZoomMode(false); }
        else return;
        e.preventDefault();
    });

    // Gestos: deslizar troca de foto; no modo ampliado, toque aproxima,
    // arrastar move e dois dedos fazem pinça.
    const pointers = new Map();
    let start = null, pinch = null, moved = false;
    stage.addEventListener('pointerdown', (e) => {
        if (e.target.closest('button')) return;
        pointers.set(e.pointerId, e);
        try { stage.setPointerCapture(e.pointerId); } catch {}
        moved = false;
        start = { x: e.clientX, y: e.clientY, tx, ty, onPhoto: e.target === img };
        if (pointers.size === 2) {
            const [a, b] = [...pointers.values()];
            pinch = { dist: Math.hypot(a.clientX - b.clientX, a.clientY - b.clientY), scale };
        }
    });
    stage.addEventListener('pointermove', (e) => {
        if (!pointers.has(e.pointerId) || !start) return;
        pointers.set(e.pointerId, e);
        if (Math.hypot(e.clientX - start.x, e.clientY - start.y) > 6) moved = true;
        if (!isZoom()) return;
        if (pinch && pointers.size === 2) {
            const [a, b] = [...pointers.values()];
            const dist = Math.hypot(a.clientX - b.clientX, a.clientY - b.clientY);
            zoomAt(pinch.scale * (dist / pinch.dist), (a.clientX + b.clientX) / 2, (a.clientY + b.clientY) / 2);
        } else if (scale > 1 && !pinch) {
            tx = start.tx + (e.clientX - start.x);
            ty = start.ty + (e.clientY - start.y);
            apply();
        }
    });
    const end = (e) => {
        if (!pointers.has(e.pointerId)) return;
        pointers.delete(e.pointerId);
        if (pinch) { if (pointers.size === 0) pinch = null; start = null; return; }
        if (!start) return;
        const dx = e.clientX - start.x, dy = e.clientY - start.y;
        if (!isZoom()) {
            if (e.type === 'pointerup' && Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) show(index + (dx < 0 ? 1 : -1));
        } else if (e.type === 'pointerup' && !moved && start.onPhoto) {
            scale > 1 ? resetZoom() : zoomAt(2.5, e.clientX, e.clientY);
        }
        start = null;
    };
    stage.addEventListener('pointerup', end);
    stage.addEventListener('pointercancel', end);
    stage.addEventListener('wheel', (e) => {
        if (!isZoom()) return;
        e.preventDefault();
        zoomAt(scale * (e.deltaY < 0 ? 1.2 : 1 / 1.2), e.clientX, e.clientY);
    }, { passive: false });
    window.addEventListener('resize', () => { if (lightbox.open) apply(); });

    // Link direto: /galeria/album#foto-3 já abre a terceira foto.
    const fromHash = location.hash.match(/^#foto-(\d+)$/);
    if (fromHash && photos[fromHash[1] - 1]) open(fromHash[1] - 1);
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

// Guardião, o assistente virtual (só existe na página quando ANTHROPIC_API_KEY está no .env).
initAnalytics();
initAssistant();

// Patrocinadores: a logo abre a ficha (banner, descrição e contatos); clicar fora fecha.
document.querySelectorAll('[data-sponsor-open]').forEach((button) => {
    const dialog = document.getElementById(button.dataset.sponsorOpen);
    if (!dialog) return;
    button.addEventListener('click', () => dialog.showModal());
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });
});

// Telefone e e-mail dos patrocinadores (data-copy): o clique copia o número/endereço e avisa, sem
// impedir o tel:/mailto: (no celular abre o discador ou o app de e-mail; no computador, muitas vezes
// nada abre, e o visitante já tem o contato copiado para colar).
document.querySelectorAll('[data-copy]').forEach((link) => {
    const label = link.querySelector('[data-copy-label]');
    const original = label?.textContent ?? '';
    let timer;
    link.addEventListener('click', () => {
        navigator.clipboard?.writeText(link.dataset.copy).then(() => {
            if (!label) return;
            label.textContent = link.dataset.copied || 'Copiado';
            link.setAttribute('aria-live', 'polite');
            clearTimeout(timer);
            timer = setTimeout(() => { label.textContent = original; }, 2500);
        }).catch(() => {});
    });
});

// Aviso flutuante: some depois de alguns segundos (pausa com o mouse em cima) ou no X.
document.querySelectorAll('[data-toast]').forEach((toast) => {
    const close = () => {
        toast.classList.add('is-leaving');
        setTimeout(() => toast.remove(), 320);
    };
    let timer = setTimeout(close, 7000);
    toast.addEventListener('mouseenter', () => clearTimeout(timer));
    toast.addEventListener('mouseleave', () => { timer = setTimeout(close, 3000); });
    toast.querySelector('[data-toast-close]')?.addEventListener('click', close);
});

// Área do associado: CPF e RG aparecem mascarados; o botão alterna entre mostrar e ocultar.
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-sensitive-toggle]');
    if (!button) {
        return;
    }
    const show = button.getAttribute('aria-pressed') !== 'true';
    button.closest('[data-sensitive-group]')?.querySelectorAll('[data-sensitive]').forEach((value) => {
        value.textContent = show ? value.dataset.full : value.dataset.masked;
    });
    button.setAttribute('aria-pressed', String(show));
    button.querySelector('[data-label]').textContent = show ? 'Ocultar documentos' : 'Mostrar documentos';
    button.querySelector('[data-icon-show]')?.classList.toggle('hidden', show);
    button.querySelector('[data-icon-hide]')?.classList.toggle('hidden', !show);
});

// Listas com busca e filtros (Links úteis, Documentos): busca que ignora acentos e maiúsculas,
// filtro por grupo (data-link-filter) e listas de seleção (data-link-select="year" compara com
// data-year de cada item). data-link-noun="documento|documentos" muda a palavra da contagem.
document.querySelectorAll('[data-link-list]').forEach((list) => {
    const search = list.querySelector('[data-link-search]');
    const chips = [...list.querySelectorAll('[data-link-filter]')];
    const selects = [...list.querySelectorAll('[data-link-select]')];
    const groups = [...list.querySelectorAll('[data-link-group]')];
    const empty = list.querySelector('[data-link-empty]');
    const [singular, plural] = (list.dataset.linkNoun || 'link|links').split('|');
    const normalize = (text) => text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    let group = '';

    const apply = () => {
        const terms = normalize(search.value).split(/\s+/).filter(Boolean);
        const picks = selects.filter((select) => select.value !== '');
        let shown = 0;
        groups.forEach((section) => {
            let count = 0;
            section.querySelectorAll('[data-link-item]').forEach((item) => {
                // O grupo vem do item (lista única, ex.: Hinos e canções) ou da seção (Galeria, Links úteis).
                const match = (group === '' || (item.dataset.group ?? section.dataset.linkGroup) === group)
                    && terms.every((term) => item.dataset.search.includes(term))
                    && picks.every((select) => item.dataset[select.dataset.linkSelect] === select.value);
                item.hidden = !match;
                count += match ? 1 : 0;
            });
            section.hidden = count === 0;
            section.querySelector('[data-link-count]').textContent = `${count} ${count === 1 ? singular : plural}`;
            shown += count;
        });
        empty.hidden = shown > 0;
        list.dispatchEvent(new CustomEvent('link-list:filtered'));
    };

    // data-link-param="grupo": o filtro fica no endereço (?grupo=militar), para mandar o link já filtrado.
    const param = list.dataset.linkParam;
    const pick = (chip, remember) => {
        group = chip.dataset.linkFilter;
        chips.forEach((other) => other.setAttribute('aria-pressed', String(other === chip)));
        if (param && remember) {
            const url = new URL(window.location.href);
            group === '' ? url.searchParams.delete(param) : url.searchParams.set(param, group);
            history.replaceState(null, '', url);
        }
        apply();
    };

    search.addEventListener('input', apply);
    selects.forEach((select) => select.addEventListener('change', apply));
    chips.forEach((chip) => chip.addEventListener('click', () => pick(chip, true)));
    const initial = param && chips.find((chip) => chip.dataset.linkFilter !== '' && chip.dataset.linkFilter === new URLSearchParams(window.location.search).get(param));
    if (initial) pick(initial, false);
});

// Carômetro no celular: cada turma é uma faixa que desliza para o lado (data-roster-strip). O contador
// "3 / 25" (data-roster-position) mostra o card à vista entre os que a busca e os filtros deixam visíveis.
document.querySelectorAll('[data-roster-strip]').forEach((strip) => {
    const position = strip.closest('[data-link-group]')?.querySelector('[data-roster-position]');
    if (!position) {
        return;
    }
    const update = () => {
        const items = [...strip.querySelectorAll('[data-link-item]')].filter((item) => !item.hidden);
        const left = strip.getBoundingClientRect().left;
        const current = items.findIndex((item) => {
            const box = item.getBoundingClientRect();
            return box.left - left >= -box.width / 2;
        });
        position.textContent = items.length ? `${(current === -1 ? items.length - 1 : current) + 1} / ${items.length}` : '';
    };
    let frame = 0;
    strip.addEventListener('scroll', () => {
        cancelAnimationFrame(frame);
        frame = requestAnimationFrame(update);
    }, { passive: true });
    strip.closest('[data-link-list]')?.addEventListener('link-list:filtered', () => {
        strip.scrollLeft = 0;
        update();
    });
    update();
});

// Prévia da foto escolhida num campo de arquivo (data-image-preview): mostra o recorte quadrado
// usado na carteirinha (o servidor corta no centro), o nome e o tamanho, e avisa na hora se o
// arquivo passa do limite (data-max-mb) ou não é JPG, PNG ou WebP. Nada é enviado antes do formulário.
document.querySelectorAll('input[type=file][data-image-preview]').forEach((input) => {
    const maxBytes = Number(input.dataset.maxMb || 4) * 1024 * 1024;
    const accepted = ['image/jpeg', 'image/png', 'image/webp'];
    const box = document.createElement('div');
    box.className = 'mt-3 flex items-start gap-4';
    box.hidden = true;
    box.setAttribute('aria-live', 'polite');
    box.innerHTML = `
        <div class="relative size-28 shrink-0 overflow-hidden rounded-md bg-stone-100 ring-1 ring-stone-300">
            <img alt="Prévia da foto escolhida" class="size-full object-cover">
        </div>
        <div class="min-w-0 text-xs">
            <p class="font-semibold break-all text-stone-700" data-name></p>
            <p class="mt-0.5 text-stone-500" data-size></p>
            <p class="mt-2 text-stone-500" data-tip>Assim a foto aparece na carteirinha (recorte quadrado, centralizado). Confira se o rosto está inteiro e de frente.</p>
            <p class="mt-2 font-semibold text-red-700" data-problem hidden></p>
        </div>`;
    input.insertAdjacentElement('afterend', box);
    const img = box.querySelector('img');
    let url = null;

    input.addEventListener('change', () => {
        if (url) URL.revokeObjectURL(url);
        url = null;
        const file = input.files && input.files[0];
        box.hidden = !file;
        if (!file) return;

        const problem = !accepted.includes(file.type)
            ? 'Formato não aceito: envie JPG, PNG ou WebP.'
            : file.size > maxBytes
                ? `A foto tem ${(file.size / 1024 / 1024).toFixed(1).replace('.', ',')} MB; o limite é ${input.dataset.maxMb || 4} MB. Escolha outra ou reduza o tamanho.`
                : '';
        box.querySelector('[data-name]').textContent = file.name;
        box.querySelector('[data-size]').textContent = file.size < 1024 * 1024
            ? `${Math.max(1, Math.round(file.size / 1024))} KB`
            : `${(file.size / 1024 / 1024).toFixed(1).replace('.', ',')} MB`;
        box.querySelector('[data-problem]').textContent = problem;
        box.querySelector('[data-problem]').hidden = !problem;
        box.querySelector('[data-tip]').hidden = Boolean(problem);
        input.setCustomValidity(problem);

        if (accepted.includes(file.type)) {
            url = URL.createObjectURL(file);
            img.src = url;
            img.hidden = false;
        } else {
            img.removeAttribute('src');
            img.hidden = true;
        }
    });
});

// Gerador da assinatura de e-mail (Identidade visual → Arquivos): a prévia acompanha os campos e o
// botão copia a assinatura como HTML (para colar no Gmail), sem os atributos data-* e sem as linhas vazias.
document.querySelectorAll('[data-signature]').forEach((box) => {
    const preview = box.querySelector('[data-signature-preview]');
    const status = box.querySelector('[data-signature-status]');
    const fields = Object.fromEntries([...box.querySelectorAll('[data-signature-field]')].map((f) => [f.dataset.signatureField, f]));
    const out = (key) => preview.querySelector(`[data-signature-out="${key}"]`);

    const update = () => {
        out('name').textContent = fields.name.value.trim() || 'Seu nome';
        out('role').textContent = fields.role.value.trim();
        out('role').hidden = fields.role.value.trim() === '';
        out('phone').textContent = fields.phone.value.trim();
        preview.querySelector('[data-signature-line="phone"]').hidden = fields.phone.value.trim() === '';
        // Sem e-mail, vale o da secretaria (o valor inicial do campo).
        const email = fields.email.value.trim() || fields.email.defaultValue;
        out('email').textContent = email;
        out('email').href = `mailto:${email}`;
        // Instagram: aceita @usuario, usuario ou o endereço do perfil; vazio tira a linha.
        const handle = fields.instagram.value.trim()
            .replace(/^(https?:\/\/)?(www\.)?instagram\.com\//i, '').replace(/^@/, '').replace(/[/?#].*$/, '')
            .replace(/[^A-Za-z0-9._]/g, '').slice(0, 30);
        preview.querySelector('[data-signature-line="instagram"]').hidden = handle === '';
        out('instagram').textContent = `Instagram @${handle}`;
        out('instagram').href = `https://www.instagram.com/${handle}/`;
        status.textContent = '';
    };

    const cleanHtml = () => {
        const copy = preview.cloneNode(true);
        copy.querySelectorAll('[hidden]').forEach((el) => el.remove());
        copy.querySelectorAll('*').forEach((el) => [...el.attributes].forEach((attr) => {
            if (attr.name.startsWith('data-')) el.removeAttribute(attr.name);
        }));
        return copy.innerHTML.trim();
    };

    Object.values(fields).forEach((field) => field.addEventListener('input', update));

    box.querySelector('[data-signature-copy]').addEventListener('click', async () => {
        const html = cleanHtml();
        const text = preview.innerText.trim();
        try {
            await navigator.clipboard.write([new ClipboardItem({
                'text/html': new Blob([html], { type: 'text/html' }),
                'text/plain': new Blob([text], { type: 'text/plain' }),
            })]);
        } catch {
            // Navegadores sem ClipboardItem: copia a prévia selecionada, que já vem formatada.
            const range = document.createRange();
            range.selectNodeContents(preview);
            const selection = window.getSelection();
            selection.removeAllRanges();
            selection.addRange(range);
            document.execCommand('copy');
            selection.removeAllRanges();
        }
        status.textContent = 'Copiada! Agora cole nas configurações do Gmail.';
    });

    update();
});

// Botão "Copiar" de um texto da página (ex.: kit do Perfil do Google): data-copy="#id do elemento".
document.querySelectorAll('[data-copy]').forEach((button) => {
    const label = button.textContent;
    button.addEventListener('click', async () => {
        const source = document.querySelector(button.dataset.copy);
        if (!source) {
            return;
        }
        const text = source.textContent.trim();
        try {
            await navigator.clipboard.writeText(text);
        } catch {
            const area = Object.assign(document.createElement('textarea'), { value: text });
            document.body.append(area);
            area.select();
            document.execCommand('copy');
            area.remove();
        }
        button.textContent = 'Copiado!';
        setTimeout(() => { button.textContent = label; }, 2000);
    });
});

// Estatuto Social: busca que ignora acentos (ou o número do artigo), sumário que acompanha a
// busca, link de cada artigo copiado no ícone e impressão sempre com o texto inteiro.
document.querySelectorAll('[data-statute]').forEach((page) => {
    const search = page.querySelector('[data-statute-search]');
    const count = page.querySelector('[data-statute-count]');
    const empty = page.querySelector('[data-statute-empty]');
    const closing = page.querySelector('[data-statute-closing]');
    const articles = [...page.querySelectorAll('[data-statute-article]')];
    const chapters = [...page.querySelectorAll('[data-statute-chapter]')];
    const normalize = (text) => text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();

    const apply = () => {
        const query = normalize(search.value);
        const number = query.match(/^(?:art(?:igo)?\.?\s*)?(\d+)[ºo°]?$/);
        const terms = query.split(/\s+/).filter(Boolean);
        let shown = 0;
        articles.forEach((article) => {
            const match = number ? article.dataset.number === number[1] : terms.every((term) => article.dataset.search.includes(term));
            article.hidden = !match;
            shown += match ? 1 : 0;
        });
        chapters.forEach((chapter) => {
            const visible = chapter.querySelector('[data-statute-article]:not([hidden])') !== null;
            chapter.hidden = !visible;
            page.querySelectorAll(`[data-toc-for="${chapter.dataset.statuteChapter}"]`).forEach((toc) => { toc.hidden = !visible; });
        });
        if (closing) closing.hidden = query !== '';
        empty.classList.toggle('hidden', shown > 0);
        count.textContent = query === '' ? `${articles.length} artigos` : `${shown} de ${articles.length} artigos`;
    };

    search.addEventListener('input', apply);
    window.addEventListener('beforeprint', () => {
        if (search.value !== '') {
            search.value = '';
            apply();
        }
    });

    page.addEventListener('click', async (event) => {
        // Celular: escolher um capítulo no sumário recolhe a lista.
        if (event.target.closest('[data-statute-toc] a')) {
            page.querySelector('[data-statute-toc]').open = false;
            return;
        }
        const link = event.target.closest('[data-copy-link]');
        if (!link) return;
        event.preventDefault();
        const url = new URL(link.getAttribute('href'), window.location.href);
        url.search = window.location.search;
        history.replaceState(null, '', url.hash);
        try {
            await navigator.clipboard.writeText(url.href);
            link.title = 'Link copiado';
            link.classList.add('text-olive-700', 'opacity-100');
            setTimeout(() => {
                link.title = link.getAttribute('aria-label');
                link.classList.remove('text-olive-700', 'opacity-100');
            }, 1800);
        } catch {
            // Sem acesso à área de transferência: o endereço da barra já aponta para o artigo.
        }
    });
});

// Turmas do NPOR (/turmas): link com #turma-2010 abre a linha daquela turma.
const openTurmaFromHash = () => {
    const item = location.hash.startsWith('#turma-') ? document.getElementById(location.hash.slice(1)) : null;
    const details = item?.querySelector('details[data-turma]');
    if (details) {
        details.open = true;
        item.scrollIntoView({ block: 'start' });
    }
};
openTurmaFromHash();
window.addEventListener('hashchange', openTurmaFromHash);

// Ficha de identificação da página inicial "se digitando" (data-typewriter). Só roda se o script em linha da
// ficha armou o efeito (.tw-armed: computador, sem "reduzir animações", primeira vez na sessão). O texto real fica
// no lugar, transparente; uma camada aria-hidden por cima recebe as letras, com o cursor dourado no fim.
document.querySelectorAll('[data-typewriter].tw-armed').forEach((fig) => {
    const parts = [...fig.querySelectorAll('[data-tw]')];
    const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));
    const cursor = document.createElement('span');
    cursor.className = 'tw-cursor';
    cursor.setAttribute('aria-hidden', 'true');
    let skipped = false;

    const finish = () => {
        parts.forEach((part) => part.classList.add('tw-done'));
        fig.querySelectorAll('.tw-ghost').forEach((ghost) => ghost.remove());
        cursor.remove();
        try { sessionStorage.setItem('ficha-digitada', '1'); } catch (e) { /* navegação privada */ }
        document.dispatchEvent(new CustomEvent('ficha:pronta'));
    };

    const type = async (part, speed) => {
        // innerText respeita o <br> do rodapé; a cor é a do texto real, lida antes de escondê-lo.
        const text = part.innerText.trim();
        const ghost = document.createElement('span');
        ghost.className = 'tw-ghost';
        ghost.setAttribute('aria-hidden', 'true');
        ghost.style.color = part.dataset.twColor;
        part.append(ghost);
        const out = document.createTextNode('');
        ghost.append(out, cursor);
        for (const char of text) {
            if (skipped) return;
            out.data += char;
            await wait(char === ' ' ? speed / 2 : speed);
        }
        part.classList.add('tw-done');
        ghost.remove();
    };

    // A cor de cada parte digitada é lida antes de escondê-la (a classe .tw-armed já a deixou transparente).
    fig.classList.remove('tw-armed');
    parts.forEach((part) => { part.dataset.twColor = getComputedStyle(part).color; });
    fig.classList.add('tw-armed');

    // Clicar na ficha completa na hora.
    fig.addEventListener('click', () => { skipped = true; finish(); }, { once: true });

    (async () => {
        // Ritmo: uns 4 segundos ao todo (rótulos mais rápidos que os valores; rodapé num sopro).
        await wait(200);
        for (const part of parts) {
            if (skipped) return;
            const kind = part.dataset.tw;
            if (kind === 'type') {
                await type(part, part.tagName === 'DT' ? 10 : part.tagName === 'DD' ? 17 : 6);
                await wait(part.tagName === 'DD' ? 70 : 15);
            } else {
                part.classList.add('tw-done');
                await wait(kind === 'glitch' ? 280 : kind === 'line' ? 60 : 200);
            }
        }
        finish();
    })();
});

// PCot 62 da página inicial (data-radar): os anéis do pulso de radar começam quando a ficha termina de se digitar
// (ou logo, se ela já veio pronta). Com "reduzir animações", o CSS deixa só o ponto e a cota.
document.querySelectorAll('[data-radar]').forEach((radar) => {
    const start = () => setTimeout(() => radar.classList.add('is-on'), 400);
    if (document.querySelector('[data-typewriter].tw-armed')) {
        document.addEventListener('ficha:pronta', start, { once: true });
    } else {
        start();
    }
});
