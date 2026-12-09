(function() {
    'use strict';

    const form = document.getElementById('submissionForm');
    if (!form) return;

    const uploadArea = document.getElementById('imageUpload');
    const fileInput = document.getElementById('imageInput');
    const preview = document.getElementById('imagePreview');
    const uploadStatus = document.getElementById('imageUploadStatus');
    const alertBox = document.getElementById('formAlert');
    const strings = mcData.strings || {};
    let selectedFiles = [];

    if (uploadArea && fileInput) {
        uploadArea.addEventListener('click', () => fileInput.click());
        uploadArea.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                fileInput.click();
            }
        });
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            handleFiles(e.dataTransfer.files);
        });
        fileInput.addEventListener('change', (e) => {
            handleFiles(e.target.files);
            fileInput.value = '';
        });
    }

    function handleFiles(files) {
        const maxFiles = 10;
        const maxSize = 5 * 1024 * 1024;
        const allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        const warnings = [];

        Array.from(files).forEach(file => {
            if (selectedFiles.length >= maxFiles) {
                warnings.push(strings.maxFilesError || 'Maximum 10 photos autorisées.');
                return;
            }
            if (!allowed.includes(file.type)) {
                warnings.push(strings.fileTypeError || 'Format non pris en charge.');
                return;
            }
            if (file.size > maxSize) {
                warnings.push(strings.fileSizeError || 'Fichier trop volumineux (max 5 Mo).');
                return;
            }
            selectedFiles.push(file);
        });

        if (uploadStatus) {
            const uniqueWarnings = Array.from(new Set(warnings));
            uploadStatus.textContent = uniqueWarnings.length
                ? uniqueWarnings.join(' ')
                : `${selectedFiles.length} / ${maxFiles}`;
        }

        renderPreviews();
    }

    function renderPreviews() {
        if (!preview) return;
        preview.innerHTML = '';
        selectedFiles.forEach((file, i) => {
            const reader = new FileReader();
            reader.onload = (e) => {
                const div = document.createElement('div');
                div.className = 'image-preview-item';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = file.name;

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.setAttribute('aria-label', strings.remove || 'Retirer');
                removeBtn.textContent = '×';
                removeBtn.addEventListener('click', (ev) => {
                    ev.stopPropagation();
                    selectedFiles.splice(i, 1);
                    if (uploadStatus) {
                        uploadStatus.textContent = selectedFiles.length ? `${selectedFiles.length} / 10` : '';
                    }
                    renderPreviews();
                });

                div.appendChild(img);
                div.appendChild(removeBtn);
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }

    function clearFieldErrors() {
        form.querySelectorAll('.form-field.error').forEach(el => el.classList.remove('error'));
        form.querySelectorAll('.error-msg').forEach(el => el.remove());
    }

    function showFieldErrors(errors) {
        Object.keys(errors).forEach(fieldName => {
            const input = form.querySelector(`[name="${fieldName}"]`);
            if (!input) return;
            const field = input.closest('.form-field');
            if (!field) return;
            field.classList.add('error');
            const err = document.createElement('span');
            err.className = 'error-msg';
            err.textContent = errors[fieldName];
            field.appendChild(err);
        });
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        clearFieldErrors();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const btn = this.querySelector('button[type="submit"]');
        const text = document.getElementById('submitText');
        const loader = document.getElementById('submitLoader');
        const fallbackErr = strings.error || 'Erreur de connexion.';

        if (text) text.style.display = 'none';
        if (loader) loader.style.display = 'inline-block';
        if (btn) btn.disabled = true;
        if (alertBox) alertBox.innerHTML = '';

        const formData = new FormData(this);
        formData.delete('sub_images[]');
        formData.append('action', 'mc_submit_vehicle');
        selectedFiles.forEach(file => {
            formData.append('sub_images[]', file);
        });

        fetch(mcData.ajaxUrl, {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data && data.success) {
                alertBox.innerHTML = `<div class="alert alert-success" role="status">${data.data.message}</div>`;
                form.reset();
                if (preview) preview.innerHTML = '';
                if (uploadStatus) uploadStatus.textContent = '';
                selectedFiles = [];
                alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                const errObj = data && data.data && data.data.errors ? data.data.errors : null;
                if (errObj) {
                    showFieldErrors(errObj);
                }
                const msg = (data && data.data && data.data.message)
                    ? data.data.message
                    : (errObj ? Object.values(errObj).join('<br>') : fallbackErr);
                alertBox.innerHTML = `<div class="alert alert-error" role="alert">${msg}</div>`;
                alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        })
        .catch(() => {
            alertBox.innerHTML = `<div class="alert alert-error" role="alert">${fallbackErr}</div>`;
        })
        .finally(() => {
            if (text) text.style.display = 'inline';
            if (loader) loader.style.display = 'none';
            if (btn) btn.disabled = false;
        });
    });
})();
