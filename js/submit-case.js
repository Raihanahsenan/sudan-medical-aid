document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('submit-case-form');
    // Check if form exists to avoid errors on other pages
    if (!form) return;

    const caseTypeInputs = document.getElementsByName('caseType');
    const dynamicDetails = document.getElementById('dynamic-details');
    const dynamicIcon = document.getElementById('dynamic-icon');
    const dynamicTitle = document.getElementById('dynamic-title');
    const dynamicContent = document.getElementById('dynamic-content');

    // File Upload handling
    let fileInput = document.getElementById('case-documents');
    if (!fileInput) {
        // Create hidden input if not exists
        fileInput = document.createElement('input');
        fileInput.type = 'file';
        fileInput.id = 'case-documents';
        fileInput.name = 'documents';
        fileInput.className = 'hidden';
        form.appendChild(fileInput);

        // Bind the existing button to this input
        const fileBtn = document.querySelector('button.mt-3.inline-flex.items-center');
        if (fileBtn) {
            fileBtn.addEventListener('click', () => fileInput.click());

            const fileMsg = document.createElement('p');
            fileMsg.className = 'text-xs text-primary mt-2';
            fileBtn.parentNode.appendChild(fileMsg);

            fileInput.addEventListener('change', (e) => {
                if (fileInput.files.length > 0) {
                    fileMsg.textContent = `Selected: ${fileInput.files[0].name}`;
                    fileBtn.classList.add('border-primary', 'text-primary');
                }
            });
        }
    }

    // Dynamic Fields Logic
    // We re-implement logic to inject fields and setup listeners
    Array.from(caseTypeInputs).forEach(input => {
        input.addEventListener('change', (e) => {
            const type = e.target.value;
            dynamicDetails.classList.remove('hidden');

            if (type === 'treatment') {
                dynamicIcon.setAttribute('data-lucide', 'stethoscope');
                dynamicTitle.textContent = 'Treatment Details';
                renderTreatmentFields();
            } else {
                dynamicIcon.setAttribute('data-lucide', 'pill');
                dynamicTitle.textContent = 'Medication Details';
                renderMedicationFields();
            }
            lucide.createIcons();
        });
    });

    const successScreen = document.getElementById('success-screen');
    const formSection = document.getElementById('form-section');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const submitBtn = document.getElementById('submit-btn');
        const originalBtnText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="animate-spin mr-2">⏳</span> Submitting...';

        try {
            const formData = new FormData(form);

            // Append file if selected
            if (fileInput.files.length > 0) {
                formData.set('documents', fileInput.files[0]);
            }

            const response = await fetch('../api/submit_case.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (response.ok) {
                formSection.classList.add('hidden');
                successScreen.classList.remove('hidden');
                window.scrollTo(0, 0);
            } else {
                if (response.status === 401) {
                    alert('Please log in to submit a case.');
                    window.location.href = 'auth.html';
                } else {
                    alert(data.error || 'Submission failed');
                }
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;
        }
    });

    // Success Screen Actions
    const submitAnotherBtn = document.getElementById('submit-another-btn');
    if (submitAnotherBtn) {
        submitAnotherBtn.addEventListener('click', () => {
            window.location.reload();
        });
    }

    // Wire up standard buttons in success screen if they exist
    const deleteBtn = document.getElementById('delete-btn');
    if (deleteBtn) {
        deleteBtn.addEventListener('click', () => {
            if (confirm('Delete this submission?')) window.location.reload();
        });
    }
});

function renderTreatmentFields() {
    const container = document.getElementById('dynamic-content');
    container.innerHTML = `
        <div class="grid md:grid-cols-2 gap-4 animate-fade-in">
            <div class="space-y-2">
                <label class="text-sm font-medium">Treatment Type</label>
                <select name="treatmentType" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" required>
                    <option value="" disabled selected>Select type</option>
                    <option value="surgery">Surgery</option>
                    <option value="therapy">Therapy</option>
                    <option value="dialysis">Dialysis</option>
                    <option value="consultation">Specialist Consultation</option>
                </select>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Specialty</label>
                <input type="text" name="specialty" placeholder="e.g. Cardiology" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" required>
            </div>
        </div>
        <div class="space-y-2 animate-fade-in">
             <label class="text-sm font-medium">Estimated Duration</label>
             <input type="text" name="duration" placeholder="e.g. 2 weeks" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
        </div>
        <div class="flex items-center space-x-2 animate-fade-in">
            <input type="checkbox" id="hospitalization" name="hospitalization" class="accent-primary w-4 h-4 rounded border-gray-300">
            <label for="hospitalization" class="text-sm font-medium leading-none">Requires Hospitalization</label>
        </div>
    `;
}

function renderMedicationFields() {
    const container = document.getElementById('dynamic-content');
    container.innerHTML = `
        <div class="grid md:grid-cols-2 gap-4 animate-fade-in">
            <div class="space-y-2">
                <label class="text-sm font-medium">Medication Name</label>
                <input type="text" name="medicationName" placeholder="Generic or Brand name" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" required>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Dosage</label>
                <input type="text" name="dosage" placeholder="e.g. 50mg twice daily" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" required>
            </div>
        </div>
        <div class="grid md:grid-cols-2 gap-4 animate-fade-in">
             <div class="space-y-2">
                <label class="text-sm font-medium">Duration</label>
                <input type="text" name="medDuration" placeholder="e.g. 3 months" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Hospital/Pharmacy</label>
                <input type="text" name="hospital" placeholder="Where is it available?" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
        </div>
        <div class="flex items-center space-x-2 animate-fade-in">
            <input type="checkbox" id="prescription" name="prescription" class="accent-primary w-4 h-4 rounded border-gray-300">
            <label for="prescription" class="text-sm font-medium leading-none">Has Valid Prescription</label>
        </div>
    `;
}
