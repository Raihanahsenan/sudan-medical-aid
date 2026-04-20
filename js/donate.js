document.addEventListener('DOMContentLoaded', () => {
    // State
    const state = {
        amount: 100,
        frequency: 'one-time',
        type: 'general',
        targetId: null, // case_id or camp_id
        targetName: 'General Fund'
    };

    // Elements
    const amountBtns = document.querySelectorAll('.amount-btn');
    const customAmountInput = document.getElementById('custom-amount');
    const freqBtns = document.querySelectorAll('.freq-btn');
    const monthlyNote = document.getElementById('monthly-note');
    const donationTypeInputs = document.getElementsByName('donationType');
    const submitBtn = document.getElementById('submit-btn');
    const submitAmountSpan = document.getElementById('submit-amount');
    const summaryAmount = document.getElementById('summary-amount');
    const summaryTarget = document.getElementById('summary-target');
    const form = document.getElementById('donate-form');
    const mainContent = document.getElementById('main-content');
    const successScreen = document.getElementById('success-screen');

    // Parse URL Params for Pre-selection
    const urlParams = new URLSearchParams(window.location.search);
    const caseId = urlParams.get('case');
    const campaignId = urlParams.get('campaign');

    if (caseId) {
        state.type = 'case';
        state.targetId = caseId;
        state.targetName = 'Specific Case'; // Could fetch title via API if needed
        preselectType(state.targetName);
    } else if (campaignId) {
        state.type = 'campaign';
        state.targetId = campaignId;
        state.targetName = 'Campaign';
        preselectType(state.targetName);
    }

    function preselectType(name) {
        summaryTarget.textContent = name;
        // Inject a radio option for this specific target
        const container = document.getElementById('donation-type-group');
        container.innerHTML = `
            <label class="flex items-center space-x-3 p-4 rounded-xl border-2 cursor-pointer transition-all border-primary bg-primary/5">
                <input type="radio" name="donationType" value="${state.type}" class="accent-primary w-4 h-4" checked>
                <div class="flex-1">
                    <span class="font-medium">Supporting: ${name}</span>
                    <p class="text-sm text-muted-foreground">Direct contribution</p>
                </div>
            </label>
            <label class="flex items-center space-x-3 p-4 rounded-xl border-2 cursor-pointer transition-all border-border hover:border-primary/50 bg-card">
                <input type="radio" name="donationType" value="general" class="accent-primary w-4 h-4">
                <div class="flex-1">
                    <span class="font-medium">General Fund</span>
                </div>
            </label>
        `;

        // Re-attach listeners for new inputs
        document.getElementsByName('donationType').forEach(input => {
            input.addEventListener('change', (e) => {
                if (e.target.value === 'general') {
                    state.type = 'general';
                    state.targetId = null;
                    state.targetName = 'General Fund';
                } else {
                    state.type = caseId ? 'case' : 'campaign';
                    state.targetId = caseId || campaignId;
                    state.targetName = name;
                }
                updateSummary();
            });
        });
    }

    // Amount Logic
    amountBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            state.amount = parseInt(btn.dataset.amount);
            customAmountInput.value = '';
            updateAmountUI();
        });
    });

    customAmountInput.addEventListener('input', (e) => {
        const val = parseInt(e.target.value);
        if (val > 0) {
            state.amount = val;
            updateAmountUI(true);
        }
    });

    function updateAmountUI(isCustom = false) {
        // Reset btns
        amountBtns.forEach(btn => {
            if (!isCustom && parseInt(btn.dataset.amount) === state.amount) {
                btn.classList.add('border-primary', 'bg-primary', 'text-primary-foreground', 'shadow-glow', 'active');
                btn.classList.remove('border-border', 'hover:border-primary/50', 'bg-card');
            } else {
                btn.classList.remove('border-primary', 'bg-primary', 'text-primary-foreground', 'shadow-glow', 'active');
                btn.classList.add('border-border', 'hover:border-primary/50', 'bg-card');
            }
        });
        updateSummary();
    }

    // Frequency Logic
    freqBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            state.frequency = btn.dataset.value;
            freqBtns.forEach(b => {
                if (b.dataset.value === state.frequency) {
                    b.classList.add('border-primary', 'bg-primary', 'text-primary-foreground');
                    b.classList.remove('border-border', 'bg-card');
                } else {
                    b.classList.remove('border-primary', 'bg-primary', 'text-primary-foreground');
                    b.classList.add('border-border', 'bg-card');
                }
            });

            if (state.frequency === 'monthly') {
                monthlyNote.classList.remove('hidden');
            } else {
                monthlyNote.classList.add('hidden');
            }
        });
    });

    // Summary Update
    function updateSummary() {
        submitAmountSpan.textContent = state.amount;
        summaryAmount.textContent = `$${state.amount}`;
        summaryTarget.textContent = state.targetName;
    }

    // Form Submission
    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Validation
        const requiredIds = ['firstName', 'lastName', 'email', 'cardNumber', 'expiryDate', 'cvv', 'country'];
        let isValid = true;
        requiredIds.forEach(id => {
            const el = document.getElementById(id);
            if (!el.value.trim()) isValid = false;
        });

        if (!isValid) {
            alert('Please fill in all required fields.');
            return;
        }

        const originalBtnText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="animate-spin mr-2">⏳</span> Processing...';

        try {
            const formData = new FormData();
            formData.append('amount', state.amount);
            if (state.targetId) {
                if (state.type === 'case') formData.append('case_id', state.targetId);
                if (state.type === 'campaign') formData.append('camp_id', state.targetId);
            }

            const response = await fetch('../api/process_donation.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (response.ok) {
                const name = document.getElementById('firstName').value;
                document.getElementById('success-name').textContent = `, ${name}`;
                document.getElementById('success-amount').textContent = `$${state.amount}`;

                mainContent.classList.add('hidden');
                document.querySelector('.bg-gradient-hero').classList.add('hidden'); // Hide hero
                successScreen.classList.remove('hidden');
                window.scrollTo(0, 0);
            } else {
                if (response.status === 401) {
                    alert('Please log in to donate.');
                    window.location.href = 'auth.html';
                } else {
                    alert(data.error || 'Donation failed');
                }
            }

        } catch (error) {
            console.error(error);
            alert('An error occurred.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;
        }
    });

    // Payment Method UI (Mock)
    const methodBtns = document.querySelectorAll('.payment-method-btn');
    methodBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            methodBtns.forEach(b => {
                b.classList.remove('border-primary', 'bg-primary/5', 'active');
                b.classList.add('border-border');
                b.querySelector('.method-icon').classList.remove('text-primary');
                b.querySelector('.method-icon').classList.add('text-muted-foreground');
            });
            btn.classList.add('border-primary', 'bg-primary/5', 'active');
            btn.classList.remove('border-border');
            btn.querySelector('.method-icon').classList.add('text-primary');
            btn.querySelector('.method-icon').classList.remove('text-muted-foreground');
        });
    });
});
