// Home page featured campaign loader
async function loadFeaturedCampaign() {
    try {
        const response = await fetch('./api/get_featured_campaign.php');
        const data = await response.json();
        
        if (data.success && data.campaign) {
            renderFeaturedCampaign(data.campaign);
        } else {
            console.error('Failed to load featured campaign:', data.message);
        }
    } catch (error) {
        console.error('Error loading featured campaign:', error);
    }
}

function renderFeaturedCampaign(campaign) {
    const container = document.getElementById('featured-campaign-container');
    if (!container) return;
    
    const percentage = parseFloat(campaign.percentage || 0);
    const imagePath = campaign.COVER_IMAGE ? `./api/${campaign.COVER_IMAGE}` : './assets/campaign-cholera.jpg';
    const endDate = new Date(campaign.END_DATE).toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric' 
    });
    
    container.innerHTML = `
        <div class="rounded-xl border bg-card text-card-foreground shadow-sm overflow-hidden border-none shadow-none hover:shadow-[0_0_30px_rgba(239,68,68,0.4)] transition-shadow duration-300">
            <div class="grid lg:grid-cols-2 gap-0">
                <div class="relative aspect-video lg:aspect-auto overflow-hidden">
                    <img src="${imagePath}" alt="${campaign.CAMP_TITLE}"
                        class="w-full h-full object-cover">
                </div>

                <div class="p-6 lg:p-8 flex flex-col justify-center bg-card">
                    <div class="flex items-center gap-2 mb-3">
                        <i data-lucide="building" class="w-4 h-4 text-primary"></i>
                        <span class="text-sm font-medium text-primary">
                            ${campaign.ORG_NAME}
                        </span>
                    </div>
                    <h3 class="font-serif font-bold text-2xl lg:text-3xl mb-3">
                        ${campaign.CAMP_TITLE}
                    </h3>
                    <p class="text-muted-foreground mb-6 line-clamp-3">
                        ${campaign.CAMP_DESC}
                    </p>

                    <div class="flex items-center gap-6 mb-4 text-sm">
                        <div class="flex items-center gap-1">
                            <i data-lucide="calendar" class="w-4 h-4 text-muted-foreground"></i>
                            <span class="text-muted-foreground">Ends ${endDate}</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <i data-lucide="users" class="w-4 h-4 text-muted-foreground"></i>
                            <span class="text-muted-foreground">${campaign.TARGET_PEOPLE || 263} people</span>
                        </div>
                    </div>

                    <div class="mb-6">
                        <div class="flex justify-between items-baseline mb-2">
                            <span class="font-bold text-2xl text-primary">
                                $${parseFloat(campaign.RAISED_AMOUNT).toLocaleString()}
                            </span>
                            <span class="text-sm text-muted-foreground">
                                ${Math.min(percentage, 100)}%
                            </span>
                        </div>
                        <div class="w-full bg-secondary rounded-full h-2 mb-1">
                            <div class="bg-primary h-2 rounded-full" style="width: ${Math.min(percentage, 100)}%"></div>
                        </div>
                        <span class="text-xs text-muted-foreground">
                            of $${parseFloat(campaign.TARGET_AMOUNT).toLocaleString()} goal
                        </span>
                    </div>

                    <div class="flex gap-3">
                        <a href="./pages/campaign-detail.html?id=${campaign.CAMP_ID}" class="flex-1">
                            <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-sm font-semibold ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 h-11 px-6 w-full border-2 border-primary text-primary bg-transparent hover:bg-primary hover:text-primary-foreground">
                                View Details
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                        </a>
                        <a href="./pages/donate.html?campaign=${campaign.CAMP_ID}" class="flex-1">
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
    
    // Re-initialize Lucide icons for the new content
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

// Load featured campaign on page load
document.addEventListener('DOMContentLoaded', () => {
    loadFeaturedCampaign();
    loadFeaturedCases();
});

// Featured Cases Loader
async function loadFeaturedCases() {
    try {
        const response = await fetch('./api/get_featured_cases.php');
        const data = await response.json();
        
        if (data.success && data.cases && data.cases.length > 0) {
            renderFeaturedCases(data.cases);
        } else {
            console.error('Failed to load featured cases:', data.message);
        }
    } catch (error) {
        console.error('Error loading featured cases:', error);
    }
}

function renderFeaturedCases(cases) {
    const container = document.getElementById('featured-cases-grid');
    if (!container) return;
    
    container.innerHTML = cases.map((caseData, index) => {
        const percentage = parseFloat(caseData.percentage || 0);
        const daysLeft = parseInt(caseData.days_left || 0);
        const isUrgent = caseData.CASE_URGENCY === 'urgent' || caseData.CASE_URGENCY === 'critical' || caseData.CASE_URGENCY === 'high';
        
        // Use actual case type from database
        const caseTypeLabel = caseData.CASE_TYPE ? caseData.CASE_TYPE.charAt(0).toUpperCase() + caseData.CASE_TYPE.slice(1) : 'Treatment';
        
        // Image paths - map by case title
        let imagePath = './assets/case-1.jpg';
        if (caseData.CASE_TITLE.toLowerCase().includes('ahmed')) {
            imagePath = './assets/case-1.jpg'; // Child image for Baby Ahmed
        } else if (caseData.CASE_TITLE.toLowerCase().includes('fatima')) {
            imagePath = './assets/case-2.jpg'; // Elderly woman image for Fatima
        } else if (caseData.CASE_TITLE.toLowerCase().includes('youssef')) {
            imagePath = './assets/case-3.jpg';
        }
        
        return `
            <div class="rounded-xl border bg-card text-card-foreground shadow-card bg-card overflow-hidden group hover:shadow-[0_0_30px_rgba(239,68,68,0.4)] transition-all duration-300">
                <div class="relative aspect-[4/3] overflow-hidden">
                    <img src="${imagePath}" alt="${caseData.CASE_TITLE}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    ${isUrgent ? `
                    <div class="absolute top-3 left-3 bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded-full animate-pulse">
                        Urgent
                    </div>
                    ` : ''}
                    <div class="absolute top-3 right-3 bg-card/90 backdrop-blur-sm text-xs font-medium px-3 py-1 rounded-full">
                        ${caseTypeLabel}
                    </div>
                </div>

                <div class="p-5">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-serif font-semibold text-lg line-clamp-1 group-hover:text-primary transition-colors flex-1">
                            ${caseData.CASE_TITLE}
                        </h3>
                        <span class="text-xs font-mono bg-muted px-2 py-1 rounded ml-2 shrink-0">
                            #${caseData.CASE_ID}
                        </span>
                    </div>
                    <p class="text-sm text-muted-foreground line-clamp-2 mb-4">
                        ${caseData.CASE_DESCRIPTION}
                    </p>

                    <div class="flex items-center gap-4 text-xs text-muted-foreground mb-4 flex-wrap">
                        <span class="flex items-center gap-1">
                            <i data-lucide="map-pin" class="w-3 h-3"></i>
                            ${caseData.CITY || 'Sudan'}
                        </span>
                        <span class="flex items-center gap-1">
                            <i data-lucide="clock" class="w-3 h-3"></i>
                            ${Math.max(daysLeft, 0)} days left
                        </span>
                    </div>

                    <div class="space-y-2">
                        <!-- Progress -->
                        <div class="w-full bg-secondary rounded-full h-2">
                            <div class="bg-primary h-2 rounded-full" style="width: ${Math.min(percentage, 100)}%"></div>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="font-semibold text-primary">
                                $${parseFloat(caseData.CASE_COLL_AMOUNT || 0).toLocaleString()} raised
                            </span>
                            <span class="text-muted-foreground">
                                of $${parseFloat(caseData.CASE_REQ_AMOUNT).toLocaleString()}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center p-5 pt-0 gap-2">
                    <a href="./pages/case-details.html?id=${caseData.CASE_ID}" class="flex-1">
                        <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-sm font-semibold ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 h-10 px-5 py-2 w-full border-2 border-primary text-primary bg-transparent hover:bg-primary hover:text-primary-foreground">
                            View Case
                        </button>
                    </a>
                    <a href="./pages/donate.html?case=${caseData.CASE_ID}">
                        <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-sm font-semibold ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 h-10 w-10 bg-gradient-hero text-primary-foreground shadow-glow hover:shadow-elevated hover:scale-[1.02] active:scale-[0.98] shrink-0">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                        </button>
                    </a>
                </div>
            </div>
        `;
    }).join('');
    
    // Re-initialize Lucide icons for the new content
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

// Initialize on page load
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        loadFeaturedCampaign();
        loadFeaturedCases();
    });
} else {
    loadFeaturedCampaign();
    loadFeaturedCases();
}
