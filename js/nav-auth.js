document.addEventListener('DOMContentLoaded', async () => {
    // Determine context (Root vs Pages)
    const isInPages = window.location.pathname.includes('/pages/');
    const apiPath = isInPages ? '../api/' : './api/';
    const pagesPath = isInPages ? './' : './pages/';
    const rootPath = isInPages ? '../' : './';

    try {
        const response = await fetch(apiPath + 'check_auth.php');
        const data = await response.json();

        // Desktop Nav Actions Container
        const allDesktopContainers = document.querySelectorAll('.hidden.lg\\:flex');
        let desktopActions = null;

        allDesktopContainers.forEach(container => {
            if (container.querySelector('a[href*="dashboard"]') || container.querySelector('a[href*="submit-case"]')) {
                desktopActions = container;
            }
        });

        // Mobile Menu
        const mobileMenu = document.getElementById('mobile-menu');

        if (data.authenticated) {
            const user = data.user;

            // Desktop Nav
            if (desktopActions) {
                // Admin Dropdown Button
                if (user.role === 'admin') {
                    const adminContainer = document.createElement('div');
                    adminContainer.className = 'relative';
                    adminContainer.innerHTML = `
                        <button id="admin-dropdown-btn" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-sm font-semibold h-9 px-4 bg-purple-600 text-white hover:bg-purple-700">
                            <i data-lucide="shield" class="w-4 h-4"></i> Admin
                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                        </button>
                        <div id="admin-dropdown" class="hidden absolute top-full mt-2 right-0 bg-card border border-border rounded-lg shadow-lg min-w-[200px] z-50">
                            <a href="${pagesPath}admin_cases.html" class="flex items-center gap-2 px-4 py-3 hover:bg-muted transition-colors">
                                <i data-lucide="clipboard-list" class="w-4 h-4"></i> Manage Cases
                            </a>
                            <a href="${pagesPath}admin_campaigns.html" class="flex items-center gap-2 px-4 py-3 hover:bg-muted transition-colors">
                                <i data-lucide="megaphone" class="w-4 h-4"></i> Manage Campaigns
                            </a>
                            <a href="${pagesPath}admin_providers.html" class="flex items-center gap-2 px-4 py-3 hover:bg-muted rounded-b-lg transition-colors">
                                <i data-lucide="user-check" class="w-4 h-4"></i> Manage Providers
                            </a>
                        </div>
                    `;
                    desktopActions.insertBefore(adminContainer, desktopActions.firstChild);
                    
                    // Toggle dropdown
                    const dropdownBtn = adminContainer.querySelector('#admin-dropdown-btn');
                    const dropdown = adminContainer.querySelector('#admin-dropdown');
                    dropdownBtn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        dropdown.classList.toggle('hidden');
                    });
                    document.addEventListener('click', () => {
                        dropdown.classList.add('hidden');
                    });
                }

                // Logout Button
                const logoutBtn = document.createElement('a');
                logoutBtn.href = apiPath + 'logout.php';
                logoutBtn.className = 'inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-sm font-semibold h-9 px-4 hover:bg-muted';
                logoutBtn.innerHTML = '<i data-lucide="log-out" class="w-4 h-4"></i> Logout';
                logoutBtn.style.color = '#ef4444';
                desktopActions.appendChild(logoutBtn);

                if (typeof lucide !== 'undefined') lucide.createIcons();
            }

            // Mobile menu update
            if (mobileMenu) {
                const container = mobileMenu.querySelector('.flex.flex-col.gap-2');
                if (container) {
                    if (user.role === 'admin') {
                        const adminHeader = document.createElement('div');
                        adminHeader.className = 'px-4 py-2 text-xs font-semibold text-muted-foreground uppercase';
                        adminHeader.textContent = 'Admin';
                        container.appendChild(adminHeader);
                        
                        const mobileAdminCases = document.createElement('a');
                        mobileAdminCases.href = pagesPath + 'admin_cases.html';
                        mobileAdminCases.className = 'flex items-center gap-2 px-4 py-3 rounded-lg text-sm font-medium transition-colors hover:bg-muted';
                        mobileAdminCases.innerHTML = '<i data-lucide="clipboard-list" class="w-4 h-4"></i> Manage Cases';
                        container.appendChild(mobileAdminCases);
                        
                        const mobileAdminProviders = document.createElement('a');
                        mobileAdminProviders.href = pagesPath + 'admin_providers.html';
                        mobileAdminProviders.className = 'flex items-center gap-2 px-4 py-3 rounded-lg text-sm font-medium transition-colors hover:bg-muted';
                        mobileAdminProviders.innerHTML = '<i data-lucide="user-check" class="w-4 h-4"></i> Manage Providers';
                        container.appendChild(mobileAdminProviders);
                    }

                    const mobileLogout = document.createElement('a');
                    mobileLogout.href = apiPath + 'logout.php';
                    mobileLogout.className = 'flex items-center gap-2 px-4 py-3 rounded-lg text-sm font-medium transition-colors hover:bg-muted';
                    mobileLogout.innerHTML = '<i data-lucide="log-out" class="w-4 h-4"></i> Logout';
                    mobileLogout.style.color = '#ef4444';
                    container.appendChild(mobileLogout);

                    if (typeof lucide !== 'undefined') lucide.createIcons();
                }
            }

        } else {
            // Not logged in - Update Dashboard links to Login
            const dashboardBtns = document.querySelectorAll('a[href*="dashboard"]');
            dashboardBtns.forEach(btn => {
                if (!window.location.href.includes('dashboard')) {
                    btn.href = pagesPath + 'auth.html';
                    if (btn.textContent.trim().includes('Dashboard')) {
                        btn.innerHTML = '<i data-lucide="log-in" class="w-4 h-4"></i> Login';
                    }
                }
            });

            if (typeof lucide !== 'undefined') lucide.createIcons();
        }

    } catch (error) {
        console.error('Auth check failed:', error);
    }
});
