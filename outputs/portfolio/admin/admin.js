const menu = document.querySelector('.menu');
menu?.addEventListener('click', () => {
    const open = menu.getAttribute('aria-expanded') !== 'true';
    menu.setAttribute('aria-expanded', String(open));
    menu.textContent = open ? 'Close ×' : 'Menu ☰';
});
const toggle = document.querySelector('[data-show]');
toggle?.addEventListener('click', () => {
    const password = document.getElementById('password');
    const show = password.type === 'password';
    password.type = show ? 'text' : 'password';
    toggle.setAttribute('aria-label',show ? 'Hide password' : 'Show password');
    toggle.setAttribute('aria-pressed', String(show));
});
const confirmForms = document.querySelectorAll('form[data-confirm]');
if (confirmForms.length) {
    const modal = document.createElement('dialog');
    modal.className = 'confirm-modal';
    modal.setAttribute('aria-labelledby', 'confirm-title');
    modal.setAttribute('aria-describedby', 'confirm-body');
    modal.innerHTML = `
        <div class="confirm-card">
            <div class="confirm-head">
                <span class="confirm-emblem" aria-hidden="true">✦</span>
                <span class="confirm-eyebrow">Permanent action</span>
            </div>
            <h2 id="confirm-title"></h2>
            <p class="confirm-target" hidden></p>
            <p id="confirm-body"></p>
            <div class="confirm-actions">
                <button type="button" class="btn" data-confirm-cancel>Cancel</button>
                <button type="button" class="btn danger danger-solid" data-confirm-ok></button>
            </div>
        </div>`;
    document.body.append(modal);
    const titleEl = modal.querySelector('#confirm-title');
    const targetEl = modal.querySelector('.confirm-target');
    const bodyEl = modal.querySelector('#confirm-body');
    const cancelBtn = modal.querySelector('[data-confirm-cancel]');
    const okBtn = modal.querySelector('[data-confirm-ok]');
    let pending = null;

    function closeConfirm(restore = true) {
        const trigger = pending?.trigger;
        pending = null;
        if (modal.open) modal.close();
        if (restore) trigger?.focus();
    }

    cancelBtn.addEventListener('click', () => closeConfirm(true));
    modal.addEventListener('cancel', event => {
        event.preventDefault();
        closeConfirm(true);
    });
    modal.addEventListener('click', event => {
        if (event.target === modal) closeConfirm(true);
    });
    okBtn.addEventListener('click', () => {
        const active = pending;
        if (!active) return;
        closeConfirm(false);
        active.form.dataset.confirmed = '1';
        if (typeof active.form.requestSubmit === 'function') {
            active.form.requestSubmit(active.submitter || undefined);
        } else {
            if (active.submitter?.name) {
                const extra = document.createElement('input');
                extra.type = 'hidden';
                extra.name = active.submitter.name;
                extra.value = active.submitter.value;
                active.form.append(extra);
            }
            active.form.submit();
        }
    });

    confirmForms.forEach(form => {
        form.addEventListener('submit', event => {
            if (form.dataset.confirmed === '1') {
                delete form.dataset.confirmed;
                return;
            }
            event.preventDefault();
            pending = { form, submitter: event.submitter, trigger: event.submitter || form.querySelector('button') };
            titleEl.textContent = form.dataset.confirmTitle || 'Confirm removal';
            const itemName = form.dataset.confirmItem || '';
            targetEl.textContent = itemName;
            targetEl.hidden = !itemName;
            bodyEl.textContent = form.dataset.confirm;
            okBtn.textContent = form.dataset.confirmAction || 'Delete';
            modal.showModal();
            cancelBtn.focus();
        });
    });
}
const search = document.querySelector('[data-search]');
search?.addEventListener('input', () => {
    let found = 0;
    for (const row of document.querySelectorAll('tbody tr')) {
        row.hidden = !row.textContent.toLowerCase().includes(search.value.trim().toLowerCase());
        if (!row.hidden) found++;
    }
    document.querySelector('#no-results').hidden = found > 0;
});


for (const control of document.querySelectorAll('[data-upload]')) {
    const zone = control.querySelector('.drop-area');
    const picker = control.querySelector('input[type=file]');
    const link = control.querySelector('input[type=text]');
    const preview = control.querySelector('[data-preview]');
    const placeholder = control.querySelector('[data-placeholder]');
    const status = control.querySelector('[data-file-status]');
    const undo = control.querySelector('[data-undo]');
    const remove = control.querySelector('[data-remove]');
    const original = link.value;
    const initialPreview = preview.getAttribute('src');
    const initialText = status.textContent;
    let objectUrl;
    function refresh(message = '') {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        objectUrl = null;
        const file = picker.files[0];
        const unchanged = link.value === original;
        if (file?.type.startsWith('image/')) objectUrl = URL.createObjectURL(file);
        const src = objectUrl || (!file && unchanged && initialPreview);
        if (src) preview.src = src;
        else preview.removeAttribute('src');
        preview.hidden = !src;
        placeholder.toggleAttribute('hidden',!!src);
        status.textContent = message || file?.name || (unchanged ? initialText : link.value ? 'New link selected' : 'Drag and drop a file here');
        zone.classList.toggle('invalid', !!message);
        undo.hidden = !file && unchanged;
        if (remove) remove.hidden = !file && !link.value;
    }
    function selectFile() {
        const file = picker.files[0];
        if (file && (file.size > Number(control.dataset.limit) || !picker.accept.split(',').includes(file.type))) {
            picker.value = '';
            refresh('Choose a supported file up to 12 MB.');
            return;
        }
        refresh();
    }
    picker.addEventListener('change',selectFile);
    link.addEventListener('input',() => { picker.value = ''; refresh(); });
    undo.addEventListener('click',() => { picker.value = ''; link.value = original; refresh(); });
    remove?.addEventListener('click',() => { picker.value = ''; link.value = ''; refresh(); });
    zone.addEventListener('dragover',event => {
        event.preventDefault();
        event.dataTransfer.dropEffect = 'copy';
        zone.classList.add('dragging');
    });
    zone.addEventListener('dragleave',event => {
        if (!zone.contains(event.relatedTarget)) zone.classList.remove('dragging');
    });
    zone.addEventListener('drop',event => {
        event.preventDefault();
        zone.classList.remove('dragging');
        if (event.dataTransfer.files.length !== 1) {
            refresh('Drop one file at a time.');
            return;
        }
        picker.files = event.dataTransfer.files;
        selectFile();
    });
    refresh();
}
