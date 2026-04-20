// DOM Elements
const campaignsGrid = document.getElementById('other-campaigns-grid');
const featuredCampaignContainer = document.getElementById('featured-campaign-card');
const searchInput = document.getElementById('search-input');
const sortBtn = document.getElementById('sort-btn');
const sortLabel = document.getElementById('sort-label');
const clearFiltersBtn = document.getElementById('clear-filters');

// State
let campaignsData = [];
let currentSort = 'new';
let searchQuery = '';
let currentPage = 1;
const itemsPerPage = 6;

document.addEventListener('DOMContentLoaded', () => {
    fetchCampaigns();
    setupEventListeners();
});

async function fetchCampaigns() {
    try {
        const response = await fetch('../api/get_campaigns.php');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();

        if (data.error) {
            console.error('API Error:', data.error);
            if (campaignsGrid) {
                campaignsGrid.innerHTML = '<p class="text-center col-span-full text-red-500">Error: ' + data.error + '</p>';
            }
            return;
        }

        if (data.campaigns && data.campaigns.length > 0) {
            campaignsData = data.campaigns;
            renderCampaigns();
            updateStats();
        } else {
            if (campaignsGrid) {
                campaignsGrid.innerHTML = '<p class="text-center col-span-full">No campaigns found. <a href="../api/add_sample_campaigns.php" class="text-primary underline">Add sample campaigns</a></p>';
            }
            if (featuredCampaignContainer) {
                featuredCampaignContainer.innerHTML = '<p class="text-center p-8">No featured campaign available.</p>';
            }
        }
    } catch (error) {
        console.error('Error fetching campaigns:', error);
        if (campaignsGrid) {
            campaignsGrid.innerHTML = '<p class="text-center col-span-full text-red-500">Failed to load campaigns: ' + error.message + '</p>';
        }
    }
}

function updateStats() {
    // Total campaigns
    const totalCampaignsStat = document.getElementById('total-campaigns-stat');
    if (totalCampaignsStat) {
        totalCampaignsStat.textContent = campaignsData.length;
    }
    
    // Total raised
    const totalRaised = campaignsData.reduce((sum, c) => sum + parseFloat(c.RAISED_AMOUNT || 0), 0);
    const totalRaisedStat = document.getElementById('total-raised-stat');
    if (totalRaisedStat) {
        totalRaisedStat.textContent = '$' + (totalRaised / 1000).toFixed(0) + 'K';
    }
    
    // Total donors (sum of TARGET_PEOPLE or use a placeholder calculation)
    const totalDonors = campaignsData.reduce((sum, c) => sum + parseInt(c.TARGET_PEOPLE || 0), 0);
    const totalDonorsStat = document.getElementById('total-donors-stat');
    if (totalDonorsStat) {
        totalDonorsStat.textContent = totalDonors.toLocaleString();
    }
    
    // Average progress
    let avgProgress = 0;
    if (campaignsData.length > 0) {
        const totalProgress = campaignsData.reduce((sum, c) => {
            const progress = (parseFloat(c.RAISED_AMOUNT || 0) / parseFloat(c.TARGET_AMOUNT || 1)) * 100;
            return sum + progress;
        }, 0);
        avgProgress = Math.round(totalProgress / campaignsData.length);
    }
    const avgProgressStat = document.getElementById('avg-progress-stat');
    if (avgProgressStat) {
        avgProgressStat.textContent = avgProgress + '%';
    }
}

function setupEventListeners() {
    // Search
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            searchQuery = e.target.value.toLowerCase();
            currentPage = 1; // Reset to first page on search
            renderCampaigns();
            updateClearButton();
        });
    }

    // Sort button
    if (sortBtn) {
        sortBtn.addEventListener('click', () => {
            currentSort = currentSort === 'new' ? 'old' : 'new';
            sortLabel.textContent = currentSort === 'new' ? 'Newest First' : 'Oldest First';
            currentPage = 1; // Reset to first page on sort
            renderCampaigns();
        });
    }

    // Clear filters
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', () => {
            searchQuery = '';
            searchInput.value = '';
            currentSort = 'new';
            sortLabel.textContent = 'Newest First';
            currentPage = 1; // Reset to first page
            renderCampaigns();
            updateClearButton();
        });
    }
}

function updateClearButton() {
    const hasFilters = searchQuery || currentSort !== 'new';
    if (clearFiltersBtn) {
        if (hasFilters) {
            clearFiltersBtn.classList.remove('hidden');
        } else {
            clearFiltersBtn.classList.add('hidden');
        }
    }
}

function getFilteredAndSortedCampaigns() {
    let filtered = [...campaignsData];

    // Search filter
    if (searchQuery) {
        filtered = filtered.filter(c => 
            c.CAMP_TITLE.toLowerCase().includes(searchQuery) ||
            c.CAMP_DESC.toLowerCase().includes(searchQuery) ||
            (c.ORG_NAME && c.ORG_NAME.toLowerCase().includes(searchQuery))
        );
    }

    // Sort
    filtered.sort((a, b) => {
        if (currentSort === 'new') {
            return new Date(b.START_DATE) - new Date(a.START_DATE);
        } else {
            return new Date(a.START_DATE) - new Date(b.START_DATE);
        }
    });

    return filtered;
}

function renderCampaigns() {
    const relevantCampaigns = getFilteredAndSortedCampaigns(); // Filtered list

    // Featured Campaign (First one in the list for now)
    const featured = relevantCampaigns[0];
    if (featured) {
        renderFeaturedCampaign(featured);

        // Render Grid (Rest of them) with pagination
        const gridCampaigns = relevantCampaigns.slice(1);
        
        // Calculate pagination
        const totalPages = Math.ceil(gridCampaigns.length / itemsPerPage);
        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        const paginatedCampaigns = gridCampaigns.slice(startIndex, endIndex);
        
        renderGrid(paginatedCampaigns);
        renderPagination(totalPages, gridCampaigns.length);
    } else {
        featuredCampaignContainer.innerHTML = '';
        campaignsGrid.innerHTML = '<p class="text-center col-span-full py-12 text-muted-foreground">No campaigns found matching your criteria.</p>';
        document.getElementById('pagination-container').innerHTML = '';
    }

    lucide.createIcons();
}

function renderFeaturedCampaign(camp) {
    const percentage = camp.percentage || 0;
    const endDate = new Date(camp.END_DATE).toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric' 
    });

    featuredCampaignContainer.innerHTML = `
        <div class="rounded-xl border bg-card text-card-foreground shadow-sm overflow-hidden">
            <div class="grid lg:grid-cols-2 gap-0">
                <div class="relative aspect-video lg:aspect-auto overflow-hidden">
                    <img src="${camp.COVER_IMAGE ? '../' + camp.COVER_IMAGE : 'https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&q=80'}" 
                         alt="${camp.CAMP_TITLE}" 
                         class="w-full h-full object-cover"
                         onerror="this.src='https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&q=80'">
                </div>

                <div class="p-6 lg:p-8 flex flex-col justify-center bg-card">
                    <div class="flex items-center gap-2 mb-3">
                        <i data-lucide="building" class="w-4 h-4 text-primary"></i>
                        <span class="text-sm font-medium text-primary">
                            ${camp.ORG_NAME}
                        </span>
                    </div>
                    <h3 class="font-serif font-bold text-2xl lg:text-3xl mb-3">
                        ${camp.CAMP_TITLE}
                    </h3>
                    <p class="text-muted-foreground mb-6 line-clamp-3">
                        ${camp.CAMP_DESC}
                    </p>

                    <div class="flex items-center gap-6 mb-4 text-sm">
                        <div class="flex items-center gap-1">
                            <i data-lucide="calendar" class="w-4 h-4 text-muted-foreground"></i>
                            <span class="text-muted-foreground">Ends ${endDate}</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <i data-lucide="users" class="w-4 h-4 text-muted-foreground"></i>
                            <span class="text-muted-foreground">${camp.TARGET_PEOPLE || 263} people</span>
                        </div>
                    </div>

                    <div class="mb-6">
                        <div class="flex justify-between items-baseline mb-2">
                            <span class="font-bold text-2xl text-primary">
                                $${parseFloat(camp.RAISED_AMOUNT || 0).toLocaleString()}
                            </span>
                            <span class="text-sm text-muted-foreground">
                                ${Math.min(percentage, 100)}%
                            </span>
                        </div>
                        <div class="w-full bg-secondary rounded-full h-2 mb-1">
                            <div class="bg-primary h-2 rounded-full" style="width: ${Math.min(percentage, 100)}%"></div>
                        </div>
                        <span class="text-xs text-muted-foreground">
                            of $${parseFloat(camp.TARGET_AMOUNT).toLocaleString()} goal
                        </span>
                    </div>

                    <div class="flex gap-3">
                        <a href="campaign-detail.html?id=${camp.CAMP_ID}" class="flex-1">
                            <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-sm font-semibold ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 h-11 px-6 w-full border-2 border-primary text-primary bg-transparent hover:bg-primary hover:text-primary-foreground">
                                View Details
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                        </a>
                        <a href="donate.html?campaign=${camp.CAMP_ID}" class="flex-1">
                            <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-sm font-semibold ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 h-11 px-6 w-full bg-primary text-primary-foreground shadow-sm hover:bg-primary/90">
                                <i data-lucide="heart" class="w-4 h-4"></i>
                                Donate Now
                            </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    `;
}

function renderGrid(campaigns) {
    if (campaigns.length === 0) {
        campaignsGrid.innerHTML = '';
        return;
    }

    campaignsGrid.innerHTML = campaigns.map((camp, index) => `
        <div class="group rounded-xl border bg-card text-card-foreground shadow-sm hover:shadow-elevated transition-all duration-300 overflow-hidden flex flex-col h-full animate-slide-up" style="animation-delay: ${index * 100}ms">
            <div class="relative h-48 overflow-hidden">
                <img src="${camp.COVER_IMAGE ? '../' + camp.COVER_IMAGE : 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&q=80'}" 
                     alt="${camp.CAMP_TITLE}" 
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                     onerror="this.src='https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&q=80'">
                <div class="absolute top-4 right-4">
                    <span class="px-3 py-1 rounded-full bg-background/80 backdrop-blur-md text-xs font-medium border border-border shadow-sm">
                        ${(camp.ORG_TYPE || 'General').toUpperCase()}
                    </span>
                </div>
            </div>
            
            <div class="p-5 flex flex-col flex-grow">
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-xs font-medium text-primary px-2 py-0.5 rounded-full bg-primary/10">
                        ${camp.ORG_NAME}
                    </span>
                    <span class="text-xs text-muted-foreground ml-auto">
                        ${camp.days_left || 0} days left
                    </span>
                </div>
                
                <h3 class="font-serif text-xl font-bold mb-2 group-hover:text-primary transition-colors line-clamp-1">
                    ${camp.CAMP_TITLE}
                </h3>
                
                <p class="text-muted-foreground text-sm line-clamp-2 mb-6 flex-grow">
                    ${camp.CAMP_DESC}
                </p>
                
                <div class="space-y-4 mt-auto">
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="font-semibold text-foreground">$${parseFloat(camp.RAISED_AMOUNT || 0).toLocaleString()}</span>
                            <span class="text-muted-foreground">of $${parseFloat(camp.TARGET_AMOUNT).toLocaleString()}</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-secondary">
                            <div class="h-full bg-primary transition-all duration-500" style="width: ${camp.percentage}%"></div>
                        </div>
                    </div>
                    
                    <div class="flex gap-2">
                        <a href="campaign-detail.html?id=${camp.CAMP_ID}" class="flex-1">
                            <button class="w-full py-2.5 rounded-lg border border-input text-foreground font-semibold hover:bg-accent hover:text-accent-foreground transition-all duration-300">
                                Details
                            </button>
                        </a>
                        <a href="donate.html?campaign=${camp.CAMP_ID}" class="flex-1">
                            <button class="w-full py-2.5 rounded-lg bg-primary text-primary-foreground font-semibold hover:bg-primary/90 transition-all duration-300 shadow-sm">
                                Donate
                            </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

function renderPagination(totalPages, totalItems) {
    const paginationContainer = document.getElementById('pagination-container');
    
    if (totalPages <= 1) {
        paginationContainer.innerHTML = '';
        return;
    }

    let paginationHTML = '<div class="flex items-center justify-center gap-2 mt-12">';
    
    // Previous button
    paginationHTML += `
        <button onclick="changePage(${currentPage - 1})" 
                ${currentPage === 1 ? 'disabled' : ''}
                class="px-4 py-2 rounded-lg border border-border hover:bg-muted transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
            <i data-lucide="chevron-left" class="w-4 h-4"></i>
        </button>
    `;
    
    // Page numbers
    const maxVisiblePages = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
    let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
    
    if (endPage - startPage < maxVisiblePages - 1) {
        startPage = Math.max(1, endPage - maxVisiblePages + 1);
    }
    
    if (startPage > 1) {
        paginationHTML += `<button onclick="changePage(1)" class="px-4 py-2 rounded-lg border border-border hover:bg-muted transition-colors">1</button>`;
        if (startPage > 2) {
            paginationHTML += '<span class="px-2 text-muted-foreground">...</span>';
        }
    }
    
    for (let i = startPage; i <= endPage; i++) {
        paginationHTML += `
            <button onclick="changePage(${i})" 
                    class="px-4 py-2 rounded-lg border transition-colors ${
                        i === currentPage 
                            ? 'bg-primary text-primary-foreground border-primary' 
                            : 'border-border hover:bg-muted'
                    }">
                ${i}
            </button>
        `;
    }
    
    if (endPage < totalPages) {
        if (endPage < totalPages - 1) {
            paginationHTML += '<span class="px-2 text-muted-foreground">...</span>';
        }
        paginationHTML += `<button onclick="changePage(${totalPages})" class="px-4 py-2 rounded-lg border border-border hover:bg-muted transition-colors">${totalPages}</button>`;
    }
    
    // Next button
    paginationHTML += `
        <button onclick="changePage(${currentPage + 1})" 
                ${currentPage === totalPages ? 'disabled' : ''}
                class="px-4 py-2 rounded-lg border border-border hover:bg-muted transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
        </button>
    `;
    
    paginationHTML += '</div>';
    
    // Info text
    const startItem = (currentPage - 1) * itemsPerPage + 1;
    const endItem = Math.min(currentPage * itemsPerPage, totalItems);
    paginationHTML += `
        <p class="text-center text-sm text-muted-foreground mt-4">
            Showing ${startItem}-${endItem} of ${totalItems} campaigns
        </p>
    `;
    
    paginationContainer.innerHTML = paginationHTML;
    lucide.createIcons();
}

function changePage(page) {
    currentPage = page;
    renderCampaigns();
    // Scroll to campaigns section
    document.getElementById('other-campaigns-section').scrollIntoView({ behavior: 'smooth', block: 'start' });
}
