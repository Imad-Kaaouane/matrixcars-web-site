(function($) {
    'use strict';

    const form = document.getElementById('submissionForm');
    if (!form) return;

    // Image upload
    const uploadArea = document.getElementById('imageUpload');
    const fileInput = document.getElementById('imageInput');
    const preview = document.getElementById('imagePreview');
    let selectedFiles = [];

    uploadArea.addEventListener('click', () => fileInput.click());
    uploadArea.addEventListener('dragover', (e) => { e.preventDefault(); uploadArea.style.borderColor = 'var(--red)'; });
    uploadArea.addEventListener('dragleave', () => { uploadArea.style.borderColor = ''; });
    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.style.borderColor = '';
        handleFiles(e.dataTransfer.files);
    });

    fileInput.addEventListener('change', (e) => handleFiles(e.target.files));

    function handleFiles(files) {
        const maxFiles = 10;
        const maxSize = 5 * 1024 * 1024;
        const allowed = ['image/jpeg', 'image/png', 'image/webp'];

        Array.from(files).forEach(file => {
            if (selectedFiles.length >= maxFiles) return;
            if (!allowed.includes(file.type)) return;
            if (file.size > maxSize) return;
            selectedFiles.push(file);
        });

        renderPreviews();
    }

    function renderPreviews() {
        preview.innerHTML = '';
        selectedFiles.forEach((file, i) => {
            const reader = new FileReader();
            reader.onload = (e) => {
                const div = document.createElement('div');
                div.className = 'image-preview-item';
                div.innerHTML = `
                    <img src="${e.target.result}" alt="">
                    <button type="button" data-index="${i}">×</button>
                `;
                div.querySelector('button').addEventListener('click', () => {
                    selectedFiles.splice(i, 1);
                    renderPreviews();
                });
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }

    // Form submit
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const alertBox = document.getElementById('formAlert');
        const btn = this.querySelector('button[type="submit"]');
        const text = document.getElementById('submitText');
        const loader = document.getElementById('submitLoader');
        
        text.style.display = 'none';
        loader.style.display = 'inline-block';
        btn.disabled = true;

        const formData = new FormData(this);
        formData.append('action', 'mc_submit_vehicle');
        
        // Append files
        selectedFiles.forEach((file, i) => {
            formData.append('sub_images[]', file);
        });

        fetch(mcData.ajaxUrl, {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                alertBox.innerHTML = `<div class="alert alert-success">✓ ${data.data.message}</div>`;
                form.reset();
                preview.innerHTML = '';
                selectedFiles = [];
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                let msg = data.data.message || mcData.strings.error;
                if (data.data.errors) {
                    msg = Object.values(data.data.errors).join('<br>');
                }
                alertBox.innerHTML = `<div class="alert alert-error">✕ ${msg}</div>`;
            }
        })
        .catch(() => {
            alertBox.innerHTML = `<div class="alert alert-error">✕ ${mcData.strings.error}</div>`;
        })
        .finally(() => {
            text.style.display = 'inline';
            loader.style.display = 'none';
            btn.disabled = false;
        });
    });

})(jQuery);