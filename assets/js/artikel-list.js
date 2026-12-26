document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('artikel-list');
    if (!root) return;

    const endpoint = root.dataset.endpoint;
    const editUrl = root.dataset.editUrl;
    const deleteUrl = root.dataset.deleteUrl;
    const csrf = root.dataset.csrf;
    const input = document.getElementById('artikel-search');
    const pageSize = document.getElementById('artikel-page-size');
    const status = document.getElementById('artikel-list-status');
    const rows = document.getElementById('artikel-list-rows');
    const pagination = document.getElementById('artikel-pagination');
    let currentPage = 1;
    let debounceTimer = null;
    let requestController = null;

    function makePageButton(label, page, disabled = false, current = false) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'button button-small';
        button.textContent = label;
        button.disabled = disabled;
        if (current) button.setAttribute('aria-current', 'page');
        button.addEventListener('click', () => loadArticles(page));
        return button;
    }

    function renderPagination(info) {
        pagination.replaceChildren();
        if (info.total_pages <= 1) return;
        pagination.append(makePageButton('Sebelumnya', info.current_page - 1, info.current_page <= 1));
        let start = Math.max(1, info.current_page - 2);
        let end = Math.min(info.total_pages, info.current_page + 2);
        if (info.current_page <= 3) end = Math.min(info.total_pages, 5);
        if (info.current_page > info.total_pages - 3) start = Math.max(1, info.total_pages - 4);
        for (let page = start; page <= end; page += 1) {
            pagination.append(makePageButton(String(page), page, page === info.current_page, page === info.current_page));
        }
        pagination.append(makePageButton('Berikutnya', info.current_page + 1, info.current_page >= info.total_pages));
    }

    function renderArticles(articles) {
        rows.replaceChildren();
        if (articles.length === 0) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 5;
            cell.className = 'empty-state';
            cell.textContent = input.value.trim()
                ? 'Artikel tidak ditemukan. Coba kata kunci lain.'
                : 'Belum ada artikel. Tambahkan artikel pertama.';
            row.append(cell);
            rows.append(row);
            return;
        }
        articles.forEach(article => {
            const row = document.createElement('tr');
            const titleCell = document.createElement('td');
            const title = document.createElement('strong');
            title.textContent = article.judul;
            const excerpt = document.createElement('small');
            excerpt.className = 'table-subtitle';
            excerpt.textContent = article.isi.length > 150 ? article.isi.slice(0, 147) + '...' : article.isi;
            titleCell.append(title, excerpt);
            const category = document.createElement('td');
            category.textContent = article.kategori;
            const state = document.createElement('td');
            const pill = document.createElement('span');
            pill.className = 'status-pill';
            pill.textContent = article.status;
            state.append(pill);
            const tag = document.createElement('td');
            tag.textContent = article.tag;
            const actions = document.createElement('td');
            actions.className = 'actions';
            const edit = document.createElement('a');
            edit.className = 'button button-small';
            edit.href = editUrl + '?id=' + encodeURIComponent(article.id);
            edit.textContent = 'Ubah';
            const form = document.createElement('form');
            form.method = 'post';
            form.action = deleteUrl + '?id=' + encodeURIComponent(article.id);
            form.addEventListener('submit', event => {
                if (!window.confirm('Hapus artikel ini?')) event.preventDefault();
            });
            const token = document.createElement('input');
            token.type = 'hidden';
            token.name = '_csrf';
            token.value = csrf;
            const remove = document.createElement('button');
            remove.type = 'submit';
            remove.className = 'button button-danger button-small';
            remove.textContent = 'Hapus';
            form.append(token, remove);
            actions.append(edit, form);
            row.append(titleCell, category, state, tag, actions);
            rows.append(row);
        });
    }

    async function loadArticles(page = 1) {
        if (requestController) requestController.abort();
        requestController = new AbortController();
        const controller = requestController;
        currentPage = page;
        status.textContent = 'Memuat artikel...';
        pagination.replaceChildren();
        const params = new URLSearchParams({ q: input.value.trim(), page: String(currentPage), per_page: pageSize.value });
        try {
            const response = await fetch(endpoint + '?' + params, {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
                credentials: 'same-origin',
            });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || 'HTTP ' + response.status);
            currentPage = result.pagination.current_page;
            renderArticles(result.data);
            renderPagination(result.pagination);
            status.textContent = result.pagination.total + ' artikel ditemukan. Halaman ' + result.pagination.current_page + ' dari ' + result.pagination.total_pages + '.';
        } catch (error) {
            if (error.name === 'AbortError') return;
            rows.replaceChildren();
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 5;
            cell.className = 'empty-state article-error';
            cell.textContent = 'Data gagal dimuat. ' + error.message;
            row.append(cell);
            rows.append(row);
            status.textContent = 'Request gagal. Periksa server dan Network.';
            pagination.replaceChildren();
        }
    }

    input.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        status.textContent = 'Menunggu pencarian...';
        debounceTimer = setTimeout(() => loadArticles(1), 350);
    });
    pageSize.addEventListener('change', () => loadArticles(1));
    loadArticles(1);
});
