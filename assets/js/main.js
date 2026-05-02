/* BISINDO Learning — main.js */
document.addEventListener('DOMContentLoaded', function () {

    // ── Dark Mode ──────────────────────────────────────
    const html   = document.documentElement;
    const toggle = document.getElementById('darkModeToggle');
    const saved  = localStorage.getItem('bisindo_theme') || 'light';

    html.dataset.theme = saved;
    updateToggleIcon(saved);

    if (toggle) {
        toggle.addEventListener('click', function () {
            const isDark = html.dataset.theme === 'dark';
            const next   = isDark ? 'light' : 'dark';
            html.dataset.theme = next;
            localStorage.setItem('bisindo_theme', next);
            updateToggleIcon(next);
        });
    }

    function updateToggleIcon(theme) {
        if (!toggle) return;
        toggle.innerHTML = theme === 'dark'
            ? '<i class="fas fa-sun"></i>'
            : '<i class="fas fa-moon"></i>';
        toggle.title = theme === 'dark' ? 'Light Mode' : 'Dark Mode';
    }

    // ── Load Lessons (Dashboard & Index) ──────────────
    const dashGrid  = document.getElementById('dashboardLessons');
    const indexGrid = document.getElementById('lessonGrid');
    const searchIn  = document.getElementById('searchInput');

    let allLessons = [];

    const isInPages = window.location.pathname.includes('/pages/');
    const apiBase   = isInPages ? 'get_lessons.php' : 'pages/get_lessons.php';

    if (dashGrid || indexGrid) {
        fetch(apiBase)
            .then(r => r.json())
            .then(lessons => {
                allLessons = lessons;
                if (dashGrid)  renderDashboard(lessons.slice(0, 8));
                if (indexGrid) renderIndex(lessons);
            })
            .catch(() => {
                if (dashGrid)  dashGrid.innerHTML  = errorMsg();
                if (indexGrid) indexGrid.innerHTML = errorMsg();
            });
    }

    // ── Search (Index Page) ──────────────────────────
    if (searchIn) {
        searchIn.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            const filtered = q
                ? allLessons.filter(l =>
                    l.name.toLowerCase().includes(q) ||
                    l.indonesian.toLowerCase().includes(q) ||
                    (l.english || '').toLowerCase().includes(q)
                  )
                : allLessons;
            renderIndex(filtered);
        });
    }

    // ── Render: Dashboard Grid ─────────────────────────
    function renderDashboard(lessons) {
        if (!lessons.length) {
            dashGrid.innerHTML = '<p class="text-muted text-center">No lessons available yet.</p>';
            return;
        }
        dashGrid.innerHTML = lessons.map(l => `
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 lesson-card" onclick="window.location.href='lesson-detail.php?id=${l.id}'">
                    ${lessonImgHtml(l)}
                    <div class="card-body">
                        <span class="badge-type badge-${l.type} mb-2 d-inline-block">${typeLabel(l.type)}</span>
                        <h6 class="card-title mb-1">${esc(l.name)} — ${esc(l.indonesian)}</h6>
                        ${l.english ? `<small class="text-muted">${esc(l.english)}</small>` : ''}
                    </div>
                </div>
            </div>`).join('');
    }

    // ── Render: Index/Search Grid ──────────────────────
    function renderIndex(lessons) {
        if (!lessons.length) {
            indexGrid.innerHTML = '<div class="col-12 text-center text-muted py-5"><i class="fas fa-search fa-2x mb-3 d-block"></i>No lessons match your search.</div>';
            return;
        }
        indexGrid.innerHTML = lessons.map(l => `
            <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100 lesson-card" onclick="window.location.href='pages/lesson-detail.php?id=${l.id}'">
                    ${lessonImgHtml(l)}
                    <div class="card-body">
                        <span class="badge-type badge-${l.type} mb-2 d-inline-block">${typeLabel(l.type)}</span>
                        <h6 class="card-title mb-1">${esc(l.name)} — ${esc(l.indonesian)}</h6>
                        ${l.english ? `<small class="text-muted">${esc(l.english)}</small>` : ''}
                    </div>
                </div>
            </div>`).join('');
    }

    // ── Helpers ────────────────────────────────────────
    function lessonImgHtml(l) {
        if (l.image) {
            const imgPath = isInPages ? `../${l.image}` : l.image;
            return `<img src="${imgPath}" class="card-img-top" style="height:160px;object-fit:cover;" loading="lazy" alt="${esc(l.indonesian)}" onerror="this.parentNode.innerHTML=fallbackImg()">`;
        }
        return `<div class="lesson-icon-wrap">${typeEmoji(l.type)}</div>`;
    }

    function fallbackImg() {
        return `<div class="lesson-icon-wrap">🖐️</div>`;
    }

    function typeEmoji(type) {
        return { letter: '🔤', number: '🔢', word: '💬', sentence: '📝' }[type] || '🖐️';
    }

    function typeLabel(type) {
        return { letter: 'Letters', number: 'Numbers', word: 'Words', sentence: 'Sentences' }[type] || type;
    }

    function esc(str) {
        const d = document.createElement('div');
        d.textContent = str || '';
        return d.innerHTML;
    }

    function errorMsg() {
        return '<div class="col-12 text-center text-muted py-4">Failed to load lessons. Please make sure the server is running.</div>';
    }
});
