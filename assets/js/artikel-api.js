document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('artikel-api');
    if (!root) return;
    const endpoint = root.dataset.endpoint;
    const csrf = root.dataset.csrf;
    const list = document.getElementById('daftar-artikel');
    const log = document.getElementById('api-log');
    const message = document.getElementById('pesan-api');
    const form = document.getElementById('form-artikel-api');
    const save = document.getElementById('api-save');
    const cancel = document.getElementById('api-cancel');
    let editingId = null;

    function notify(text, error = false) {
        message.textContent = text;
        message.classList.toggle('api-error', error);
    }

    function record(method, url, status, payload, result) {
        const item = document.createElement('details');
        const title = document.createElement('summary');
        title.textContent = `${method} ${url} | ${status}`;
        const body = document.createElement('pre');
        body.textContent = JSON.stringify({ request: payload, response: result }, null, 2);
        item.append(title, body);
        log.prepend(item);
        while (log.children.length > 12) log.lastElementChild.remove();
    }

    async function request(method = 'GET', id = null, payload = null) {
        const url = endpoint + (id === null ? '' : `?id=${encodeURIComponent(id)}`);
        const options = { method, credentials: 'same-origin', headers: { Accept: 'application/json' } };
        if (method !== 'GET') options.headers['X-CSRF-Token'] = csrf || '';
        if (payload !== null) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(payload);
        }
        let response;
        try {
            response = await fetch(url, options);
        } catch (error) {
            record(method, url, 'Network error', payload, { message: error.message });
            throw new Error('Koneksi jaringan gagal. Periksa server lokal.');
        }
        let result;
        try {
            result = await response.json();
        } catch {
            record(method, url, response.status, payload, { message: 'Respons bukan JSON.' });
            throw new Error('Respons server bukan JSON.');
        }
        record(method, url, response.status, payload, result);
        if (!response.ok || !result.success) throw new Error(result.message || `HTTP ${response.status}`);
        return result;
    }

    function resetForm() {
        if (!form) return;
        editingId = null;
        form.reset();
        save.textContent = 'Simpan artikel';
        cancel.hidden = true;
    }

    function edit(article) {
        editingId = article.id;
        for (const key of ['judul', 'kategori', 'status', 'tag', 'isi']) form.elements[key].value = article[key] || '';
        save.textContent = 'Simpan perubahan';
        cancel.hidden = false;
        notify('Form siap untuk diubah.');
        form.elements.judul.focus();
    }

    function button(label, action, danger = false) {
        const el = document.createElement('button');
        el.type = 'button';
        el.className = `button button-small${danger ? ' button-danger' : ''}`;
        el.textContent = label;
        el.addEventListener('click', action);
        return el;
    }

    async function loadArticles() {
        list.classList.remove('api-error');
        list.textContent = 'Memuat data...';
        try {
            const result = await request();
            if (form) {
                const select = form.elements.kategori;
                const previous = select.value;
                select.replaceChildren(new Option('Pilih kategori', ''));
                result.categories.forEach(name => select.add(new Option(name, name)));
                select.value = previous;
            }
            list.replaceChildren();
            if (!result.data.length) {
                list.textContent = 'Belum ada artikel.';
                return;
            }
            result.data.forEach(article => {
                const card = document.createElement('article');
                const title = document.createElement('h3');
                title.textContent = article.judul;
                const meta = document.createElement('p');
                meta.className = 'api-meta';
                meta.textContent = `${article.kategori} | ${article.status}${article.tag ? ' | ' + article.tag : ''}`;
                const content = document.createElement('p');
                content.textContent = article.isi;
                card.append(title, meta, content);
                if (form) {
                    const actions = document.createElement('div');
                    actions.className = 'api-actions';
                    actions.append(button('Ubah', () => edit(article)), button('Hapus', async () => {
                        if (!window.confirm('Hapus artikel ini?')) return;
                        try {
                            const result = await request('DELETE', article.id);
                            notify(result.message);
                            if (editingId === article.id) resetForm();
                            await loadArticles();
                        } catch (error) { notify(error.message, true); }
                    }, true));
                    card.append(actions);
                }
                list.append(card);
            });
        } catch (error) {
            list.textContent = 'Gagal memuat data: ' + error.message;
            list.classList.add('api-error');
            return;
        }
    }

    document.getElementById('api-refresh').addEventListener('click', loadArticles);
    if (form) {
        form.addEventListener('submit', async event => {
            event.preventDefault();
            const payload = Object.fromEntries(new FormData(form).entries());
            notify('Mengirim data...');
            save.disabled = true;
            try {
                const result = await request(editingId === null ? 'POST' : 'PATCH', editingId, payload);
                notify(result.message);
                resetForm();
                await loadArticles();
            } catch (error) { notify(error.message, true); }
            finally { save.disabled = false; }
        });
        cancel.addEventListener('click', resetForm);
        document.getElementById('api-validation').addEventListener('click', async () => {
            try { await request('POST', null, { judul: '', isi: '' }); }
            catch (error) { notify(error.message, true); }
        });
    } else {
        document.getElementById('api-guest-test').addEventListener('click', async () => {
            try { await request('POST', null, {}); }
            catch (error) { notify(error.message, true); }
        });
    }
    loadArticles();
});
