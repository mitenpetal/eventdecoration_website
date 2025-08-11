/* -------------------------------------------------
   main.js – navigation, carousel, and dynamic text loading
--------------------------------------------------- */

document.addEventListener('DOMContentLoaded', () => {
    // ----------- NAVIGATION (hamburger) -------------
    const navToggle = document.getElementById('nav-toggle');
    const navMenu   = document.getElementById('nav-menu');

    navToggle?.addEventListener('click', () => {
        navMenu.classList.toggle('show');
    });

    // ----------- CAROUSEL (simple vanilla) ----------
    const carousel = document.querySelector('.carousel');
    if (carousel) {
        const slides = carousel.querySelectorAll('img');
        const dots   = carousel.querySelectorAll('.dot');
        let index = 0;
        const showSlide = (i) => {
            slides.forEach((s, idx) => s.style.display = idx===i ? 'block' : 'none');
            dots.forEach((d, idx) => d.classList.toggle('active', idx===i));
        };
        const next = () => { index = (index+1) % slides.length; showSlide(index); };
        showSlide(index);
        setInterval(next, 5000); // 5‑second auto‑slide

        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => { index=i; showSlide(index); });
        });
    }

    // ----------- LOAD TEXT CONTENT ------------------
    // Landing page text
    fetch('../data/content.txt')
        .then(r => r.text())
        .then(txt => {
            const parser = new DOMParser();
            const mdHTML = markdownToHTML(txt); // simple conversion (see below)
            const container = document.querySelector('.landing-content');
            if (container) container.innerHTML = mdHTML;
        });

    // Contact details (used on contact page)
    fetch('../data/contact.txt')
        .then(r => r.text())
        .then(txt => {
            const lines = txt.split('\n').filter(l=>l.trim());
            const data = {};
            lines.forEach(l => {
                const [key, ...rest] = l.split('=');
                data[key.trim()] = rest.join('=').trim();
            });
            // Populate placeholders
            document.querySelectorAll('[data-contact]').forEach(el => {
                const field = el.dataset.contact;
                if (data[field]) el.textContent = data[field];
            });
            // WhatsApp button link
            const waBtn = document.getElementById('whatsapp-btn');
            if (waBtn) {
                const base = `https://wa.me/${data['WhatsApp']}?text=`;
                const msg = encodeURIComponent(
                    "Hello, I would like to inquire about event decoration services for my upcoming event."
                );
                waBtn.href = base + msg;
            }
        });
});

/* -------------------------------------------------
   Very tiny markdown‑to‑HTML helper (supports #, ##, and plain paragraphs)
--------------------------------------------------- */
function markdownToHTML(md){
    const lines = md.split('\n');
    let html = '';
    lines.forEach(l => {
        if (l.startsWith('###')) html += `<h3>${l.replace(/^###\s*/, '')}</h3>`;
        else if (l.startsWith('##')) html += `<h2>${l.replace(/^##\s*/, '')}</h2>`;
        else if (l.startsWith('#'))  html += `<h1>${l.replace(/^#\s*/, '')}</h1>`;
        else if (l.trim())           html += `<p>${l.trim()}</p>`;
    });
    return html;
}