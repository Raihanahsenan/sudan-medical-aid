// Campaign Detail Page JavaScript

let currentCampaign = null;

// Get campaign ID from URL
function getCampaignId() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('id');
}

// Load campaign details
async function loadCampaignDetails() {
    const campaignId = getCampaignId();
    
    if (!campaignId) {
        showError('Campaign ID not found');
        return;
    }
    
    try {
        const response = await fetch(`../api/get_campaign_detail.php?id=${campaignId}`);
        const data = await response.json();
        
        if (data.success) {
            currentCampaign = data.campaign;
            renderCampaignDetails(data.campaign, data.donations || []);
        } else {
            showError(data.message || 'Campaign not found');
        }
    } catch (error) {
        console.error('Error loading campaign:', error);
        showError('Failed to load campaign details');
    }
}

function renderCampaignDetails(campaign, donations) {
    // Render hero section
    renderHeroSection(campaign);
    
    // Render progress card
    renderProgressCard(campaign);
    
    // Render tabs content
    renderAboutTab(campaign);
    renderOrganizationTab(campaign);
    renderDonorsTab(donations, campaign);
    
    // Update donate button
    updateDonateButton(campaign.CAMP_ID);
    
    // Render impact stats
    renderImpactStats(campaign);
    
    // Re-initialize icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

function renderHeroSection(campaign) {
    const heroContainer = document.getElementById('campaign-hero');
    const imagePath = campaign.COVER_IMAGE ? `../${campaign.COVER_IMAGE}` : '../assets/campaign-cholera.jpg';
    const endDate = new Date(campaign.END_DATE).toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
    const orgType = campaign.ORG_TYPE ? campaign.ORG_TYPE.replace('_', ' ') : '';
    
    heroContainer.innerHTML = `
        <div class="aspect-[21/9] lg:aspect-[3/1] relative overflow-hidden">
            <img src="${imagePath}" alt="${campaign.CAMP_TITLE}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
            
            <!-- Organization Badge -->
            <div class="absolute top-4 left-4">
                <span class="inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold bg-white/90 text-foreground backdrop-blur-sm">
                    <i data-lucide="building-2" class="w-4 h-4 mr-2"></i>
                    ${campaign.ORG_NAME}
                </span>
            </div>

            <!-- Campaign Title Overlay -->
            <div class="absolute bottom-0 left-0 right-0 p-6 lg:p-12">
                <div class="container mx-auto">
                    <h1 class="font-serif text-3xl lg:text-5xl font-bold text-white mb-4 max-w-3xl">
                        ${campaign.CAMP_TITLE}
                    </h1>
                    <div class="flex flex-wrap items-center gap-4 text-white/80">
                        <span class="flex items-center gap-1">
                            <i data-lucide="calendar" class="w-4 h-4"></i>
                            Ends ${endDate}
                        </span>
                        <span class="flex items-center gap-1">
                            <i data-lucide="users" class="w-4 h-4"></i>
                            ${campaign.donor_count || 0} donors
                        </span>
                        ${orgType ? `
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold bg-white/20 text-white backdrop-blur-sm capitalize">
                            ${orgType}
                        </span>
                        ` : ''}
                    </div>
                </div>
            </div>
        </div>
    `;
}

function renderProgressCard(campaign) {
    const progressContainer = document.getElementById('progress-card');
    const percentage = parseFloat(campaign.percentage || 0);
    
    progressContainer.innerHTML = `
        <div class="grid sm:grid-cols-3 gap-6">
            <div>
                <p class="text-sm text-muted-foreground mb-1">Raised</p>
                <p class="font-serif text-3xl font-bold text-primary">
                    $${parseFloat(campaign.RAISED_AMOUNT).toLocaleString()}
                </p>
            </div>
            <div>
                <p class="text-sm text-muted-foreground mb-1">Goal</p>
                <p class="font-serif text-3xl font-bold">
                    $${parseFloat(campaign.TARGET_AMOUNT).toLocaleString()}
                </p>
            </div>
            <div>
                <p class="text-sm text-muted-foreground mb-1">Progress</p>
                <p class="font-serif text-3xl font-bold text-success">
                    ${Math.round(percentage)}%
                </p>
            </div>
        </div>
        <div class="w-full bg-secondary rounded-full h-3 mt-6">
            <div class="bg-gradient-gold h-3 rounded-full transition-all duration-500" style="width: ${Math.min(percentage, 100)}%"></div>
        </div>
    `;
}

function renderAboutTab(campaign) {
    const descriptionEl = document.getElementById('campaign-description');
    const metaEl = document.getElementById('campaign-meta');
    
    descriptionEl.textContent = campaign.CAMP_DESC || 'No description available';
    
    const startDate = new Date(campaign.START_DATE).toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric' 
    });
    const endDate = new Date(campaign.END_DATE).toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric' 
    });
    
    metaEl.innerHTML = `
        <div>
            <p class="text-sm text-muted-foreground">Campaign Duration</p>
            <p class="font-medium">${startDate} - ${endDate}</p>
        </div>
        <div>
            <p class="text-sm text-muted-foreground">Status</p>
            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold mt-1 capitalize ${
                campaign.STATUS === 'active' ? 'bg-success/10 text-success' : 'bg-muted text-muted-foreground'
            }">
                ${campaign.STATUS}
            </span>
        </div>
        ${campaign.TARGET_PEOPLE ? `
        <div>
            <p class="text-sm text-muted-foreground">Target Beneficiaries</p>
            <p class="font-medium">${parseInt(campaign.TARGET_PEOPLE).toLocaleString()} people</p>
        </div>
        ` : ''}
    `;
}

function renderOrganizationTab(campaign) {
    const orgHeader = document.getElementById('org-header');
    const orgDetails = document.getElementById('org-details');
    
    const orgType = campaign.ORG_TYPE ? campaign.ORG_TYPE.replace('_', ' ') : '';
    
    orgHeader.innerHTML = `
        <div class="w-16 h-16 rounded-xl bg-primary/10 flex items-center justify-center">
            <i data-lucide="building-2" class="w-8 h-8 text-primary"></i>
        </div>
        <div>
            <h2 class="font-serif text-xl font-semibold">${campaign.ORG_NAME}</h2>
            ${orgType ? `
            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold mt-1 bg-muted text-muted-foreground capitalize">
                ${orgType}
            </span>
            ` : ''}
        </div>
    `;
    
    orgDetails.innerHTML = `
        ${campaign.ORG_REG_NUM ? `
        <div class="flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-success"></i>
            <span>Verified Organization (Reg: ${campaign.ORG_REG_NUM})</span>
        </div>
        ` : ''}
        <div class="flex items-center gap-3">
            <i data-lucide="globe" class="w-5 h-5 text-primary"></i>
            <span>Operating in Sudan</span>
        </div>
        <div class="flex items-center gap-3">
            <i data-lucide="heart" class="w-5 h-5 text-primary"></i>
            <span>${campaign.donor_count || 0} supporters for this campaign</span>
        </div>
    `;
}

function renderDonorsTab(donations, campaign) {
    const donorsListEl = document.getElementById('donors-list');
    
    if (!donations || donations.length === 0) {
        donorsListEl.innerHTML = `
            <div class="text-center py-8 text-muted-foreground">
                <i data-lucide="users" class="w-12 h-12 mx-auto mb-3 opacity-50"></i>
                <p>Be the first to support this campaign!</p>
            </div>
        `;
        return;
    }
    
    donorsListEl.innerHTML = donations.map(donation => `
        <div class="flex items-center justify-between p-4 border border-border rounded-lg hover:bg-muted/50 transition-colors">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center">
                    <i data-lucide="user" class="w-5 h-5 text-primary"></i>
                </div>
                <div>
                    <p class="font-medium">${donation.donor_name || 'Anonymous'}</p>
                    <p class="text-xs text-muted-foreground">${donation.time_ago || 'Recently'}</p>
                </div>
            </div>
            <span class="font-semibold text-primary text-lg">$${parseFloat(donation.DONATION_AMOUNT).toLocaleString()}</span>
        </div>
    `).join('');
    
    // Add summary at bottom
    donorsListEl.innerHTML += `
        <div class="mt-6 pt-6 border-t border-border text-center">
            <p class="text-sm text-muted-foreground">
                Join ${campaign.donor_count || 0} donors supporting this cause
            </p>
        </div>
    `;
}

function renderImpactStats(campaign) {
    const statsContainer = document.getElementById('impact-stats');
    const percentage = parseFloat(campaign.percentage || 0);
    const daysLeft = parseInt(campaign.days_left || 0);
    
    statsContainer.innerHTML = `
        <div class="flex items-center justify-between p-3 bg-muted/50 rounded-lg">
            <div class="flex items-center gap-2">
                <i data-lucide="trending-up" class="w-5 h-5 text-primary"></i>
                <span class="text-sm">Progress</span>
            </div>
            <span class="font-semibold">${Math.round(percentage)}%</span>
        </div>
        <div class="flex items-center justify-between p-3 bg-muted/50 rounded-lg">
            <div class="flex items-center gap-2">
                <i data-lucide="calendar" class="w-5 h-5 text-primary"></i>
                <span class="text-sm">Days Left</span>
            </div>
            <span class="font-semibold">${Math.max(daysLeft, 0)}</span>
        </div>
        <div class="flex items-center justify-between p-3 bg-muted/50 rounded-lg">
            <div class="flex items-center gap-2">
                <i data-lucide="users" class="w-5 h-5 text-primary"></i>
                <span class="text-sm">Donors</span>
            </div>
            <span class="font-semibold">${campaign.donor_count || 0}</span>
        </div>
        ${campaign.TARGET_PEOPLE ? `
        <div class="flex items-center justify-between p-3 bg-muted/50 rounded-lg">
            <div class="flex items-center gap-2">
                <i data-lucide="heart" class="w-5 h-5 text-primary"></i>
                <span class="text-sm">Target Help</span>
            </div>
            <span class="font-semibold">${parseInt(campaign.TARGET_PEOPLE).toLocaleString()}</span>
        </div>
        ` : ''}
    `;
}

function updateDonateButton(campaignId) {
    const donateBtn = document.getElementById('donate-btn');
    if (donateBtn) {
        donateBtn.href = `donate.html?campaign=${campaignId}`;
    }
}

function showError(message) {
    const heroContainer = document.getElementById('campaign-hero');
    heroContainer.innerHTML = `
        <div class="container mx-auto px-4 py-20 text-center">
            <i data-lucide="alert-circle" class="w-16 h-16 mx-auto mb-4 text-destructive"></i>
            <h2 class="font-serif text-2xl font-bold mb-2">Campaign Not Found</h2>
            <p class="text-muted-foreground mb-6">${message}</p>
            <a href="campaigns.html" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-sm font-semibold ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 h-10 px-5 py-2 bg-primary text-primary-foreground hover:bg-primary/90">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Back to Campaigns
            </a>
        </div>
    `;
    
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

// Tab switching functionality
function setupTabs() {
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const tabName = button.dataset.tab;
            
            // Remove active class from all buttons and contents
            tabButtons.forEach(btn => {
                btn.classList.remove('active', 'border-primary', 'text-foreground');
                btn.classList.add('border-transparent', 'text-muted-foreground');
            });
            tabContents.forEach(content => {
                content.classList.remove('active');
                content.classList.add('hidden');
            });
            
            // Add active class to clicked button and corresponding content
            button.classList.add('active', 'border-primary', 'text-foreground');
            button.classList.remove('border-transparent', 'text-muted-foreground');
            
            const targetContent = document.getElementById(`${tabName}-tab`);
            if (targetContent) {
                targetContent.classList.remove('hidden');
                targetContent.classList.add('active');
            }
            
            // Re-initialize icons for new content
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    });
}

// Share button functionality
function setupShareButton() {
    const shareBtn = document.getElementById('share-btn');
    if (shareBtn) {
        shareBtn.addEventListener('click', () => {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(window.location.href)
                    .then(() => {
                        // Show success message
                        const originalText = shareBtn.innerHTML;
                        shareBtn.innerHTML = '<i data-lucide="check" class="w-4 h-4"></i> Link Copied!';
                        lucide.createIcons();
                        
                        setTimeout(() => {
                            shareBtn.innerHTML = originalText;
                            lucide.createIcons();
                        }, 2000);
                    })
                    .catch(err => console.error('Failed to copy:', err));
            }
        });
    }
}

// Initialize page
document.addEventListener('DOMContentLoaded', () => {
    loadCampaignDetails();
    setupTabs();
    setupShareButton();
});
