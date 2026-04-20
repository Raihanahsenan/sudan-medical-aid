document.addEventListener('DOMContentLoaded', () => {
    // Check Authentication
    // fetch('../api/.php') // User might access creating campaign page directly.
    // Ideally, the backend `create_campaign.php` will reject 401, but UX wise check here is good.
    // For now, let's proceed and handle submit error.

    const form = document.getElementById('create-campaign-form');
    const mediaUpload = document.getElementById('mediaUpload');
    const browseBtn = document.getElementById('browse-btn');
    const filePreview = document.getElementById('file-preview');
    const fileName = document.getElementById('file-name');
    const removeFileBtn = document.getElementById('remove-file-btn');
    const uploadPrompt = document.getElementById('upload-prompt');
    const dropZone = document.getElementById('drop-zone');

    const formSection = document.getElementById('form-section');
    const successScreen = document.getElementById('success-screen');
    const successTitle = document.getElementById('success-title');

    // File Upload Handler
    browseBtn.addEventListener('click', () => mediaUpload.click());

    mediaUpload.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleFileSelect(e.target.files[0]);
        }
    });

    removeFileBtn.addEventListener('click', () => {
        mediaUpload.value = '';
        filePreview.classList.add('hidden');
        uploadPrompt.classList.remove('hidden');
        dropZone.classList.remove('border-primary', 'bg-primary/5');
    });

    function handleFileSelect(file) {
        fileName.textContent = file.name;
        filePreview.classList.remove('hidden');
        uploadPrompt.classList.add('hidden');
        dropZone.classList.add('border-primary', 'bg-primary/5');
    }

    // Drag and Drop
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-primary', 'bg-primary/5');
    });

    dropZone.addEventListener('dragleave', (e) => {
        e.preventDefault();
        if (!mediaUpload.value) {
            dropZone.classList.remove('border-primary', 'bg-primary/5');
        }
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        if (e.dataTransfer.files.length > 0) {
            mediaUpload.files = e.dataTransfer.files;
            handleFileSelect(e.dataTransfer.files[0]);
        }
    });

    // Form Submission
    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const submitBtn = document.getElementById('submit-btn');
        const originalBtnContent = submitBtn.innerHTML;

        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <i class="w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin"></i>
            Submitting...
        `;

        try {
            const formData = new FormData();
            formData.append('orgName', document.getElementById('orgName').value);
            formData.append('orgType', document.getElementById('orgType').value);
            formData.append('orgNum', document.getElementById('orgNum').value);
            formData.append('title', document.getElementById('title').value);
            formData.append('description', document.getElementById('description').value);
            formData.append('targetAmount', document.getElementById('targetAmount').value);
            formData.append('targetPeople', document.getElementById('targetPeople').value);
            formData.append('startDate', document.getElementById('startDate').value);
            formData.append('endDate', document.getElementById('endDate').value);

            if (mediaUpload.files.length > 0) {
                formData.append('media', mediaUpload.files[0]);
            }

            const response = await fetch('../api/create_campaign.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (response.ok) {
                // Success UI
                successTitle.textContent = document.getElementById('title').value;
                formSection.classList.add('hidden');
                successScreen.classList.remove('hidden');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                if (response.status === 401) {
                    alert('You must be logged in to create a campaign.');
                    window.location.href = 'auth.html';
                } else {
                    alert(data.error || 'Failed to create campaign');
                }
            }

        } catch (error) {
            console.error('Error:', error);
            alert('An unexpected error occurred.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnContent;
        }
    });
});
