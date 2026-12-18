(() => {
    const baseUrl = document.body.dataset.baseUrl || '';
    const listUrl = `${baseUrl}/data_json.php`;
    const apiUrl = `${baseUrl}/api/users.php`;
    const importUrl = `${baseUrl}/import_data.php`;
    const usersBody = document.getElementById('users-body');
    const pagination = document.getElementById('pagination');
    const searchInput = document.getElementById('search-input');
    const dialog = document.getElementById('user-dialog');
    const form = document.getElementById('user-form');
    const importButton = document.getElementById('import-button');
    const addButton = document.getElementById('add-button');
    const toastRegion = document.getElementById('toast-region');
    const state = { page: 1, pages: 1, total: 0, search: '', requestId: 0 };

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (character) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
        })[character]);
    }

    async function request(url, options = {}) {
        const response = await fetch(url, {
            headers: { Accept: 'application/json', ...(options.body ? { 'Content-Type': 'application/json' } : {}) },
            ...options,
        });
        let payload;
        try {
            payload = await response.json();
        } catch {
            throw new Error('Server mengirim response yang tidak dapat dibaca.');
        }
        if (!response.ok || !payload.success) {
            throw new Error(payload.message || 'Permintaan gagal diproses.');
        }
        return payload;
    }

    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `<span class="toast-symbol">${type === 'success' ? '✓' : '!'}</span><span>${escapeHtml(message)}</span>`;
        toastRegion.append(toast);
        requestAnimationFrame(() => toast.classList.add('is-visible'));
        window.setTimeout(() => {
            toast.classList.remove('is-visible');
            window.setTimeout(() => toast.remove(), 220);
        }, 3600);
    }

    function addressText(address) {
        if (!address || typeof address !== 'object') return '—';
        return ['street', 'suite', 'city', 'zipcode'].map((key) => address[key]).filter(Boolean).join(', ') || '—';
    }

    function renderRows(users) {
        if (!users.length) {
            usersBody.innerHTML = `<tr><td class="table-message empty-message" colspan="6"><span class="empty-mark">∅</span><strong>Tidak ada pengguna ditemukan</strong><span>Coba kata kunci lain atau tambahkan data baru.</span></td></tr>`;
            return;
        }

        usersBody.innerHTML = users.map((user, index) => `
            <tr class="user-row" style="--row-index:${index}">
                <td class="id-cell"><span class="id-dot"></span>${escapeHtml(user.id)}</td>
                <td><div class="user-name-cell"><span class="user-avatar">${escapeHtml((user.name || '?').trim().charAt(0).toUpperCase())}</span><span class="user-name">${escapeHtml(user.name)}</span></div></td>
                <td><span class="username-cell">@${escapeHtml(user.username)}</span></td>
                <td><a class="email-cell" href="mailto:${escapeHtml(user.email)}">${escapeHtml(user.email)}</a></td>
                <td><span class="address-cell" title="${escapeHtml(addressText(user.address))}">${escapeHtml(addressText(user.address))}</span></td>
                <td><div class="row-actions"><button class="row-action edit-action" type="button" data-action="edit" data-id="${escapeHtml(user.id)}" aria-label="Edit ${escapeHtml(user.name)}" title="Edit pengguna"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 5 5 5M4 20l4.5-1 10.2-10.2a2.1 2.1 0 0 0-3-3L5.5 16z"/></svg></button><button class="row-action delete-action" type="button" data-action="delete" data-id="${escapeHtml(user.id)}" aria-label="Hapus ${escapeHtml(user.name)}" title="Hapus pengguna"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16m-10 4v6m4-6v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg></button></div></td>
            </tr>`).join('');
    }

    function renderPagination() {
        const pages = state.pages;
        const start = Math.max(1, Math.min(state.page - 2, pages - 4));
        const end = Math.min(pages, start + 4);
        const buttons = [`<button class="page-button page-arrow" data-page="${state.page - 1}" aria-label="Halaman sebelumnya" ${state.page <= 1 ? 'disabled' : ''}>‹</button>`];
        for (let page = start; page <= end; page += 1) {
            buttons.push(`<button class="page-button ${page === state.page ? 'is-current' : ''}" data-page="${page}" ${page === state.page ? 'aria-current="page"' : ''}>${page}</button>`);
        }
        buttons.push(`<button class="page-button page-arrow" data-page="${state.page + 1}" aria-label="Halaman selanjutnya" ${state.page >= pages ? 'disabled' : ''}>›</button>`);
        pagination.innerHTML = buttons.join('');
    }

    async function loadUsers(page = 1) {
        const requestId = ++state.requestId;
        usersBody.innerHTML = `<tr><td class="table-message" colspan="6"><span class="loader"></span> Memuat data pengguna...</td></tr>`;
        try {
            const params = new URLSearchParams({ page: String(page), limit: '15', search: state.search });
            const result = await request(`${listUrl}?${params}`);
            if (requestId !== state.requestId) return;
            state.page = Number(result.pagination.page);
            state.pages = Number(result.pagination.pages);
            state.total = Number(result.pagination.total);
            renderRows(result.data);
            renderPagination();
            document.getElementById('total-users').textContent = state.total.toLocaleString('id-ID');
            document.getElementById('visible-users').textContent = result.data.length.toLocaleString('id-ID');
            document.getElementById('current-page').textContent = state.page;
            document.getElementById('total-pages').textContent = state.pages;
            document.getElementById('sidebar-count').textContent = state.total > 99 ? '99+' : state.total;
            const first = state.total === 0 ? 0 : (state.page - 1) * 15 + 1;
            const last = Math.min(state.page * 15, state.total);
            document.getElementById('range-copy').textContent = `Menampilkan ${first}–${last} dari ${state.total} pengguna`;
        } catch (error) {
            if (requestId !== state.requestId) return;
            usersBody.innerHTML = `<tr><td class="table-message error-message" colspan="6"><strong>Data gagal dimuat</strong><span>${escapeHtml(error.message)}</span><button class="text-button" type="button" data-action="retry">Coba lagi</button></td></tr>`;
            document.getElementById('range-copy').textContent = 'Koneksi data belum tersedia';
            showToast(error.message, 'error');
        }
    }

    function openCreateDialog() {
        form.reset();
        document.getElementById('user-id').value = '';
        document.getElementById('dialog-kicker').textContent = 'NEW RECORD';
        document.getElementById('dialog-title').textContent = 'Tambah pengguna';
        document.getElementById('save-button').querySelector('span').textContent = 'Simpan pengguna';
        dialog.showModal();
        form.elements.name.focus();
    }

    async function openEditDialog(id) {
        try {
            const result = await request(`${apiUrl}?id=${encodeURIComponent(id)}`);
            const user = result.data;
            form.reset();
            document.getElementById('user-id').value = user.id;
            for (const field of ['name', 'username', 'email']) form.elements[field].value = user[field] || '';
            for (const field of ['street', 'suite', 'city', 'zipcode']) form.elements[field].value = user.address?.[field] || '';
            document.getElementById('dialog-kicker').textContent = `EDIT RECORD / ${user.id}`;
            document.getElementById('dialog-title').textContent = 'Edit pengguna';
            document.getElementById('save-button').querySelector('span').textContent = 'Simpan perubahan';
            dialog.showModal();
            form.elements.name.focus();
        } catch (error) {
            showToast(error.message, 'error');
        }
    }

    usersBody.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-action]');
        if (!button) return;
        if (button.dataset.action === 'retry') return loadUsers(state.page);
        if (button.dataset.action === 'edit') return openEditDialog(button.dataset.id);
        if (button.dataset.action === 'delete') {
            const userName = button.getAttribute('aria-label').replace('Hapus ', '');
            if (!window.confirm(`Hapus pengguna ${userName}? Tindakan ini tidak dapat dibatalkan.`)) return;
            try {
                const result = await request(`${apiUrl}?id=${encodeURIComponent(button.dataset.id)}`, { method: 'DELETE' });
                showToast(result.message);
                await loadUsers(state.page);
            } catch (error) {
                showToast(error.message, 'error');
            }
        }
    });

    pagination.addEventListener('click', (event) => {
        const button = event.target.closest('[data-page]');
        if (!button || button.disabled) return;
        loadUsers(Number(button.dataset.page));
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!form.reportValidity()) return;
        const userId = document.getElementById('user-id').value;
        const values = new FormData(form);
        const payload = {
            name: values.get('name').trim(),
            username: values.get('username').trim(),
            email: values.get('email').trim(),
            address: {
                street: values.get('street').trim(),
                suite: values.get('suite').trim(),
                city: values.get('city').trim(),
                zipcode: values.get('zipcode').trim(),
            },
        };
        const saveButton = document.getElementById('save-button');
        saveButton.disabled = true;
        try {
            const result = await request(userId ? `${apiUrl}?id=${encodeURIComponent(userId)}` : apiUrl, {
                method: userId ? 'PUT' : 'POST',
                body: JSON.stringify(payload),
            });
            dialog.close();
            showToast(result.message);
            const lastPage = !userId && !state.search ? Math.ceil((state.total + 1) / 15) : state.page;
            await loadUsers(lastPage);
        } catch (error) {
            showToast(error.message, 'error');
        } finally {
            saveButton.disabled = false;
        }
    });

    let searchTimer;
    searchInput.addEventListener('input', () => {
        window.clearTimeout(searchTimer);
        searchTimer = window.setTimeout(() => {
            state.search = searchInput.value.trim();
            loadUsers(1);
        }, 280);
    });

    importButton.addEventListener('click', async () => {
        importButton.disabled = true;
        importButton.classList.add('is-loading');
        try {
            const result = await request(importUrl, { method: 'POST' });
            showToast(result.message);
            state.search = '';
            searchInput.value = '';
            await loadUsers(1);
        } catch (error) {
            showToast(error.message, 'error');
        } finally {
            importButton.disabled = false;
            importButton.classList.remove('is-loading');
        }
    });

    addButton.addEventListener('click', openCreateDialog);
    document.getElementById('close-dialog').addEventListener('click', () => dialog.close());
    document.getElementById('cancel-dialog').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });
    document.addEventListener('keydown', (event) => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            searchInput.focus();
        }
    });

    loadUsers();
})();