// Menu do celular, abas e máscaras simples: JavaScript mínimo, sem dependências.

document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-toggle]');
    if (toggle) {
        const target = document.getElementById(toggle.dataset.toggle);
        const open = target.classList.toggle('hidden') === false;
        toggle.setAttribute('aria-expanded', String(open));
    }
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
