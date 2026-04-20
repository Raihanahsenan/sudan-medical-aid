// DOM Elements
const casesGrid = document.getElementById('cases-grid');
const searchInput = document.getElementById('search-input');
const filterUrgent = document.getElementById('filter-urgent');
const filterUnder50 = document.getElementById('filter-under50');
const sortBtn = document.getElementById('sort-btn');
const sortLabel = document.getElementById('sort-label');
const clearFiltersBtn = document.getElementById('clear-filters');
const typeFilterBtns = document.querySelectorAll('.type-filter-btn');

let casesData = [];
let currentTypeFilter = 'all';
let currentSort = 'new';
let isUrgentOnly = false;
let isUnder50 = false;
let searchQuery = '';
let currentPage = 1;
const itemsPerPage = 6;

document.addEventListener('DOMContentLoaded', () => {
    fetchCases();

    // Search
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            searchQuery = e.target.value.toLowerCase();
            currentPage = 1;
            renderCases();
            updateClearButton();
        });
    }

    // Urgent filter
    if (filterUrgent) {
        filterUrgent.addEventListener('click', () => {
            isUrgentOnly = !isUrgentOnly;
            filterUrgent.classList.toggle('bg-red-600');
            filterUrgent.classList.toggle('text-white');
            currentPage = 1;
            renderCases();
            updateClearButton();
        });
    }

    // Under 50% filter
    if (filterUnder50) {
        filterUnder50.addEventListener('click', () => {
            isUnder50 = !isUnder50;
            filterUnder50.classList.toggle('bg-red-600');
            filterUnder50.classList.toggle('text-white');
            currentPage = 1;
            renderCases();
            updateClearButton();
        });
    }

    // Sort button
    if (sortBtn) {
        sortBtn.addEventListener('click', () => {
            currentSort = currentSort === 'new' ? 'old' : 'new';
            sortLabel.textContent = currentSort === 'new' ? 'Newest First' : 'Oldest First';
            renderCases();
        });
    }

    // Clear filters
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', () => {
            searchQuery = '';
            searchInput.value = '';
            isUrgentOnly = false;
            isUnder50 = false;
            currentTypeFilter = 'all';
            
            filterUrgent.classList.remove('bg-red-600', 'text-white');
            filterUnder50.classList.remove('bg-red-600', 'text-white');
            
            typeFilterBtns.forEach(btn => {
                btn.classList.remove('bg-red-600', 'text-white', 'shadow-soft');
                if (btn.dataset.type === 'all') {
                    btn.classList.add('bg-red-600', 'text-white', 'shadow-soft');
                }
            });
            
            renderCases();
            updateClearButton();
        });
    }

    // Type filters
    typeFilterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            currentTypeFilter = btn.dataset.type;
            
            typeFilterBtns.forEach(b => {
                b.classList.remove('bg-red-600', 'text-white', 'shadow-soft');
            });
            btn.classList.add('bg-red-600', 'text-white', 'shadow-soft');
            
            renderCases();
            updateClearButton();
        });
    });
});

function updateClearButton() {
    const hasFilters = searchQuery || isUrgentOnly || isUnder50 || currentTypeFilter !== 'all';
    if (clearFiltersBtn) {
        if (hasFilters) {
            clearFiltersBtn.classList.remove('hidden');
        } else {
            clearFiltersBtn.classList.add('hidden');
        }
    }
}

async function fetchCases() {
    try {
        const response = await fetch('../api/get_cases.php');
        const data = await response.json();

        if (data.cases) {
            casesData = data.cases;
            renderCases();
            updateStats();
        } else {
            casesGrid.innerHTML = '<p class="text-center col-span-full">No cases found.</p>';
        }

    } catch (error) {
        console.error('Error fetching cases:', error);
        casesGrid.innerHTML = '<p class="text-center col-span-full">Failed to load cases.</p>';
    }
}

function updateStats() {
    // Total cases
    const totalCasesStat = document.getElementById('total-cases-stat');
    if (totalCasesStat) {
        totalCasesStat.textContent = casesData.length;
    }
    
    // Urgent cases
    const urgentCount = casesData.filter(c => c.CASE_URGENCY === 'high' || c.CASE_URGENCY === 'critical').length;
    const urgentCasesStat = document.getElementById('urgent-cases-stat');
    if (urgentCasesStat) {
        urgentCasesStat.textContent = urgentCount;
    }
    
    // Total raised
    const totalRaised = casesData.reduce((sum, c) => sum + parseFloat(c.CASE_COLL_AMOUNT || 0), 0);
    const totalRaisedStat = document.getElementById('total-raised-stat');
    if (totalRaisedStat) {
        totalRaisedStat.textContent = '$' + (totalRaised / 1000).toFixed(0) + 'K';
    }
    
    // Treatment cases count
    const treatmentCount = casesData.filter(c => c.CASE_TYPE === 'treatment').length;
    const treatmentCountStat = document.getElementById('treatment-count-stat');
    if (treatmentCountStat) {
        treatmentCountStat.textContent = treatmentCount;
    }
    
    // Medication cases count
    const medicationCount = casesData.filter(c => c.CASE_TYPE === 'medication').length;
    const medicationCountStat = document.getElementById('medication-count-stat');
    if (medicationCountStat) {
        medicationCountStat.textContent = medicationCount;
    }
    
    // Update progress bars
    const total = casesData.length;
    const treatmentPercent = total > 0 ? (treatmentCount / total * 100).toFixed(0) : 0;
    const medicationPercent = total > 0 ? (medicationCount / total * 100).toFixed(0) : 0;
    
    const treatmentBar = document.querySelector('#treatment-count-stat').closest('div').querySelector('.bg-primary-foreground.h-full');
    const medicationBar = document.querySelector('#medication-count-stat').closest('div').querySelector('.bg-primary-foreground.h-full');
    
    if (treatmentBar) treatmentBar.style.width = treatmentPercent + '%';
    if (medicationBar) medicationBar.style.width = medicationPercent + '%';
}

function getFilteredAndSortedCases() {
    let filtered = [...casesData];

    // Search filter
    if (searchQuery) {
        filtered = filtered.filter(c => 
            c.CASE_TITLE.toLowerCase().includes(searchQuery) ||
            c.CASE_DESCRIPTION.toLowerCase().includes(searchQuery) ||
            c.CITY.toLowerCase().includes(searchQuery)
        );
    }

    // Type filter
    if (currentTypeFilter !== 'all') {
        filtered = filtered.filter(c => c.CASE_TYPE.toLowerCase() === currentTypeFilter.toLowerCase());
    }
    
    // Urgent filter
    if (isUrgentOnly) {
        filtered = filtered.filter(c => c.CASE_URGENCY === 'high' || c.CASE_URGENCY === 'critical');
    }
    
    // Under 50% filter
    if (isUnder50) {
        filtered = filtered.filter(c => {
            const progress = (parseFloat(c.CASE_COLL_AMOUNT || 0) / parseFloat(c.CASE_REQ_AMOUNT || 1)) * 100;
            return progress < 50;
        });
    }

    // Sort
    filtered.sort((a, b) => {
        if (currentSort === 'new') {
            return new Date(b.CASE_CREATED_AT) - new Date(a.CASE_CREATED_AT);
        } else {
            return new Date(a.CASE_CREATED_AT) - new Date(b.CASE_CREATED_AT);
        }
    });

    return filtered;
}

function renderCases() {
    const allCases = getFilteredAndSortedCases();
    const totalPages = Math.ceil(allCases.length / itemsPerPage);
    
    // Adjust current page if it exceeds total pages
    if (currentPage > totalPages && totalPages > 0) {
        currentPage = totalPages;
    }
    if (currentPage < 1) currentPage = 1;
    
    // Get cases for current page
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    const cases = allCases.slice(startIndex, endIndex);

    if (allCases.length === 0) {
        casesGrid.innerHTML = `
            <div class="col-span-full text-center py-12">
                <div class="w-16 h-16 bg-muted rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="inbox" class="w-8 h-8 text-muted-foreground"></i>
                </div>
                <h3 class="font-serif text-xl font-bold mb-2">No Cases Found</h3>
                <p class="text-muted-foreground">There are currently no cases matching these filters.</p>
            </div>
        `;
        lucide.createIcons();
        return;
    }

    casesGrid.innerHTML = cases.map((c, index) => {
        const progress = (c.CASE_COLL_AMOUNT / c.CASE_REQ_AMOUNT) * 100;

        const isUrgent = c.CASE_URGENCY === 'critical' || c.CASE_URGENCY === 'high';

        // Map case images based on case ID or title
        let caseImage = '../assets/case-1.jpg';
        if (c.CASE_TITLE && c.CASE_TITLE.toLowerCase().includes('ahmed')) {
            caseImage = '../assets/case-1.jpg';
        } else if (c.CASE_TITLE && c.CASE_TITLE.toLowerCase().includes('fatima')) {
            caseImage = '../assets/case-2.jpg';
        } else if (c.CASE_TITLE && c.CASE_TITLE.toLowerCase().includes('youssef')) {
            caseImage = '../assets/case-3.jpg';
        } else if (c.COVER_IMAGE) {
            caseImage = '../api/' + c.COVER_IMAGE;
        }

        return `
        <div class="group rounded-xl border bg-card text-card-foreground shadow-sm hover:shadow-elevated transition-all duration-300 overflow-hidden flex flex-col h-full animate-slide-up" style="animation-delay: ${index * 100}ms">
            <div class="relative h-48 overflow-hidden">
                <img src="${caseImage}" 
                     alt="${c.CASE_TITLE}" 
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                ${isUrgent ? `
                <div class="absolute top-4 right-4 flex gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase tracking-wide shadow-sm bg-red-600 text-white animate-pulse">
                        Urgent
                    </span>
                </div>
                ` : ''}
                <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/80 to-transparent">
                    <div class="flex items-center gap-2 text-white">
                        <i data-lucide="map-pin" class="w-4 h-4"></i>
                        <span class="text-sm font-medium">${c.CITY}</span>
                    </div>
                </div>
            </div>
            
            <div class="p-5 flex flex-col flex-grow">
                <div class="flex items-center gap-2 mb-3">
                    <span class="inline-flex items-center gap-1 text-xs font-medium px-2.5 py-0.5 rounded-full bg-secondary text-secondary-foreground capitalize">
                        <i data-lucide="${c.CASE_TYPE === 'treatment' ? 'stethoscope' : 'pill'}" class="w-3 h-3"></i>
                        ${c.CASE_TYPE}
                    </span>
                    <span class="text-xs text-muted-foreground ml-auto">
                        ${new Date(c.CASE_CREATED_AT).toLocaleDateString()}
                    </span>
                </div>
                
                <h3 class="font-serif text-xl font-bold mb-2 group-hover:text-primary transition-colors line-clamp-1">
                    ${c.CASE_TITLE}
                </h3>
                
                <p class="text-muted-foreground text-sm line-clamp-2 mb-6 flex-grow">
                    ${c.CASE_DESCRIPTION}
                </p>
                
                <div class="space-y-4 mt-auto">
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="font-semibold text-foreground">$${parseFloat(c.CASE_COLL_AMOUNT).toLocaleString()}</span>
                            <span class="text-muted-foreground">of $${parseFloat(c.CASE_REQ_AMOUNT).toLocaleString()}</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-secondary">
                            <div class="h-full bg-primary transition-all duration-500" style="width: ${progress}%"></div>
                        </div>
                    </div>
                    
                    <div class="flex gap-2">
                         <a href="./case-details.html?id=${c.CASE_ID}" class="flex-1">
                            <button class="w-full py-2.5 rounded-lg border border-input text-foreground font-semibold hover:bg-accent hover:text-accent-foreground transition-all duration-300">
                                Details
                            </button>
                        </a>
                        <a href="./donate.html?case=${c.CASE_ID}" class="flex-1">
                            <button class="w-full py-2.5 rounded-lg bg-primary text-primary-foreground font-semibold hover:bg-primary/90 transition-all duration-300 shadow-sm">
                                Donate
                            </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        `;
    }).join('');

    lucide.createIcons();
    renderPagination(allCases.length, totalPages);
}

function renderPagination(totalItems, totalPages) {
    const paginationContainer = document.getElementById('pagination-container');
    if (!paginationContainer || totalPages <= 1) {
        if (paginationContainer) paginationContainer.innerHTML = '';
        return;
    }

    let paginationHTML = '<div class="flex items-center justify-center gap-2 mt-8">';
    
    // Previous button
    paginationHTML += `
        <button 
            onclick="changePage(${currentPage - 1})" 
            ${currentPage === 1 ? 'disabled' : ''}
            class="px-4 py-2 rounded-lg border border-border hover:bg-muted transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
            <i data-lucide="chevron-left" class="w-4 h-4"></i>
        </button>
    `;

    // Page numbers with smart display
    const maxVisible = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisible / 2));
    let endPage = Math.min(totalPages, startPage + maxVisible - 1);
    
    if (endPage - startPage < maxVisible - 1) {
        startPage = Math.max(1, endPage - maxVisible + 1);
    }

    // First page + ellipsis
    if (startPage > 1) {
        paginationHTML += `
            <button onclick="changePage(1)" class="px-4 py-2 rounded-lg border border-border hover:bg-muted transition-colors">
                1
            </button>
        `;
        if (startPage > 2) {
            paginationHTML += '<span class="px-2">...</span>';
        }
    }

    // Page numbers
    for (let i = startPage; i <= endPage; i++) {
        paginationHTML += `
            <button 
                onclick="changePage(${i})" 
                class="px-4 py-2 rounded-lg border transition-colors ${
                    i === currentPage 
                        ? 'bg-primary text-primary-foreground border-primary' 
                        : 'border-border hover:bg-muted'
                }">
                ${i}
            </button>
        `;
    }

    // Ellipsis + last page
    if (endPage < totalPages) {
        if (endPage < totalPages - 1) {
            paginationHTML += '<span class="px-2">...</span>';
        }
        paginationHTML += `
            <button onclick="changePage(${totalPages})" class="px-4 py-2 rounded-lg border border-border hover:bg-muted transition-colors">
                ${totalPages}
            </button>
        `;
    }

    // Next button
    paginationHTML += `
        <button 
            onclick="changePage(${currentPage + 1})" 
            ${currentPage === totalPages ? 'disabled' : ''}
            class="px-4 py-2 rounded-lg border border-border hover:bg-muted transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
        </button>
    `;

    paginationHTML += '</div>';
    paginationContainer.innerHTML = paginationHTML;
    
    lucide.createIcons();
}

function changePage(page) {
    const totalPages = Math.ceil(getFilteredAndSortedCases().length / itemsPerPage);
    if (page < 1 || page > totalPages) return;
    
    currentPage = page;
    renderCases();
    
    // Scroll to top of cases section
    document.getElementById('cases-grid')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
