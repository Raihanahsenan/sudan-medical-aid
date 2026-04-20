// DOM Elements - initialized after DOM loads
let providersList;
let providerForm;
let applicationSection;
let successScreen;
let submitBtn;

document.addEventListener('DOMContentLoaded', () => {
    // Initialize DOM elements
    providersList = document.getElementById('providers-list');
    providerForm = document.getElementById('provider-form');
    applicationSection = document.getElementById('application-section');
    successScreen = document.getElementById('success-screen');
    submitBtn = document.getElementById('submit-btn');
    
    console.log('Providers page loaded, providersList:', providersList);
    
    fetchProviders();
    fetchProviderStats();
    setupForm();
    
    // Load all cases initially so users can select
    loadCases();
});

async function fetchProviders() {
    console.log('Fetching providers...');
    try {
        const response = await fetch('../api/get_providers.php');
        console.log('Response status:', response.status);
        const data = await response.json();
        console.log('Providers data:', data);

        if (data.providers && data.providers.length > 0) {
            renderProviders(data.providers);
        } else {
            if (providersList) {
                providersList.innerHTML = '<p class="text-center text-muted-foreground p-8">No approved providers listed yet.</p>';
            }
        }
    } catch (error) {
        console.error('Error fetching providers:', error);
        if (providersList) {
            providersList.innerHTML = '<p class="text-center text-muted-foreground p-8">Unable to load providers.</p>';
        }
    }
}

async function fetchProviderStats() {
    try {
        const response = await fetch('../api/get_provider_stats.php');
        const data = await response.json();

        if (data.success && data.stats) {
            const totalValue = data.stats.total_value;
            const displayValue = totalValue >= 1000 
                ? `$${(totalValue / 1000).toFixed(0)}K+` 
                : `$${totalValue.toLocaleString()}`;
            
            const statsElement = document.getElementById('total-services-value');
            if (statsElement) {
                statsElement.textContent = displayValue;
            }
        }
    } catch (error) {
        console.error('Error fetching provider stats:', error);
        // Keep default $0 value on error
    }
}

function renderProviders(providers) {
    console.log('Rendering providers:', providers.length);
    if (!providersList) {
        console.error('providersList element not found!');
        return;
    }
    providersList.innerHTML = providers.map(provider => `
        <div class="bg-card border border-border rounded-2xl p-6 flex flex-col md:flex-row gap-6 items-start hover:border-primary/30 transition-colors group">
            <div class="w-16 h-16 rounded-2xl bg-gradient-hero flex items-center justify-center text-primary-foreground shrink-0 group-hover:scale-105 transition-transform">
                <i data-lucide="${provider.TYPE === 'hospital' ? 'building' : 'package'}" class="w-8 h-8"></i>
            </div>
            
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-1">
                    <h3 class="font-serif text-xl font-semibold">
                        ${provider.NAME}
                    </h3>
                    <div class="flex items-center gap-1 bg-yellow-500/10 text-yellow-600 px-2 py-0.5 rounded-full">
                        <i data-lucide="award" class="w-3 h-3"></i>
                        <span class="text-xs font-medium">Verified</span>
                    </div>
                </div>
                <p class="text-sm text-muted-foreground capitalize mb-3">
                    ${provider.TYPE} ${provider.city ? '• ' + provider.city : ''}
                </p>
                
                <div class="flex flex-wrap gap-2 mb-4">
                    ${(provider.services || []).map(service => `
                        <span class="inline-flex items-center gap-1 text-xs bg-primary/10 text-primary px-3 py-1 rounded-full">
                            <i data-lucide="heart" class="w-3 h-3"></i>
                            ${service}
                        </span>
                    `).join('')}
                </div>
            </div>
            
            <div class="flex gap-6 items-center">
                <div class="text-center">
                    <p class="font-serif text-2xl font-bold text-primary">${provider.cases}</p>
                    <p class="text-xs text-muted-foreground">Cases Supported</p>
                </div>
                <div class="text-center">
                    <p class="font-serif text-2xl font-bold text-primary">$${parseInt(provider.value).toLocaleString()}</p>
                    <p class="text-xs text-muted-foreground">Total Value</p>
                </div>
            </div>
        </div>
    `).join('');

    lucide.createIcons();
}

function setupForm() {
    const providerTypeSelect = document.getElementById('providerType');
    const caseSelect = document.getElementById('caseSelect');
    const serviceTypeSelect = document.getElementById('serviceType');
    const caseNote = document.getElementById('caseNote');

    // Load cases when provider type changes
    if (providerTypeSelect) {
        providerTypeSelect.addEventListener('change', async (e) => {
            const providerType = e.target.value;
            
            // Update service type options
            if (serviceTypeSelect) {
                serviceTypeSelect.innerHTML = '';
                if (providerType === 'hospital') {
                    serviceTypeSelect.innerHTML += '<option value="treatment">Treatment</option>';
                    serviceTypeSelect.innerHTML += '<option value="medication" selected>Medication</option>';
                    if (caseNote) {
                        caseNote.textContent = 'As a hospital, you can support treatment and medication cases';
                    }
                } else if (providerType === 'pharmacy') {
                    serviceTypeSelect.innerHTML += '<option value="medication" selected>Medication</option>';
                    if (caseNote) {
                        caseNote.textContent = 'As a pharmacy, you can support medication cases';
                    }
                }
            }
            
            // Reload and filter cases
            await loadCases(providerType);
        });
    }

    if (providerForm) {
        providerForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(providerForm);

            if (!submitBtn) return;
            
            const originalText = submitBtn.innerText;
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <i data-lucide="loader-2" class="w-4 h-4 mr-2 animate-spin"></i>
                Submitting...
            `;
            lucide.createIcons();

            try {
                const response = await fetch('../api/register_provider.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (response.ok) {
                    // Success
                    if (applicationSection && successScreen) {
                        applicationSection.classList.add('hidden');
                        successScreen.classList.remove('hidden');
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                } else {
                    throw new Error(data.error || 'Submission failed');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error: ' + error.message);
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerText = originalText;
            }
        });
    }
}

async function loadCases(providerType = null) {
    const caseSelect = document.getElementById('caseSelect');
    
    if (!caseSelect) {
        console.error('Case select element not found');
        return;
    }
    
    console.log('Loading cases, providerType:', providerType);
    
    try {
        const response = await fetch('../api/get_cases.php');
        const data = await response.json();
        
        console.log('Cases API response:', data);
        
        if (data.cases && data.cases.length > 0) {
            // Log the first case to see the structure
            console.log('Sample case:', data.cases[0]);
            console.log('Case types found:', data.cases.map(c => c.CASE_TYPE));
            
            let filteredCases = data.cases;
            
            // Filter cases based on provider type if specified
            if (providerType === 'pharmacy') {
                // Check for both 'Medication' and 'medication' (case-insensitive)
                filteredCases = data.cases.filter(c => 
                    c.CASE_TYPE && c.CASE_TYPE.toLowerCase() === 'medication'
                );
                console.log('Filtered for pharmacy (Medication only):', filteredCases.length);
            } else if (providerType === 'hospital') {
                // Hospitals can support both types
                filteredCases = data.cases;
                console.log('Hospital - showing all cases:', filteredCases.length);
            } else {
                // No provider type selected yet - show all cases
                console.log('No provider type - showing all cases:', filteredCases.length);
            }
            
            // Store the current selected value before updating
            const currentValue = caseSelect.value;
            console.log('Current selected value:', currentValue);
            
            caseSelect.innerHTML = '<option value="">Select a case to support</option>';
            filteredCases.forEach(caseItem => {
                const option = document.createElement('option');
                option.value = caseItem.CASE_ID;
                option.textContent = `${caseItem.CASE_TITLE} - $${parseFloat(caseItem.CASE_REQ_AMOUNT).toLocaleString()}`;
                caseSelect.appendChild(option);
            });
            
            console.log('Added', filteredCases.length, 'cases to dropdown');
            
            // Restore the selected value if it still exists in the filtered list
            if (currentValue && filteredCases.some(c => c.CASE_ID == currentValue)) {
                caseSelect.value = currentValue;
                console.log('Restored selected case:', currentValue);
            }
        } else {
            console.log('No cases available from API');
            caseSelect.innerHTML = '<option value="">No cases available</option>';
        }
    } catch (error) {
        console.error('Error loading cases:', error);
        caseSelect.innerHTML = '<option value="">Error loading cases</option>';
    }
}
