document.addEventListener('DOMContentLoaded', () => {
    const activeLink = document.querySelector('.submenu a.bg-gray-800.text-white');
    const activeMenu = activeLink ? activeLink.closest('.submenu') : null;
    const activeIcon = activeMenu ? document.getElementById(activeMenu.id + '-icon') : null;

    if (activeMenu && activeIcon) {
        activeMenu.classList.add('open');
        activeIcon.classList.add('rotate-180');
    }

    initGlobalToast();
    initNotificationBell();
    initLogoutHandler();
    initTableSearchAndFilters();
    initStaticButtonFeedback();
});

function toggleMenu(menuId) {
    const menu = document.getElementById(menuId);
    const icon = document.getElementById(menuId + '-icon');

    if (!menu || !icon) {
        console.error('Menu or icon not found for ID:', menuId);
        return;
    }

    if (menu.classList.contains('open')) {
        menu.classList.remove('open');
        icon.classList.remove('rotate-180');
    } else {
        menu.classList.add('open');
        icon.classList.add('rotate-180');
    }
}

// User Profile Dropdown Toggle
const userMenuButton = document.getElementById('user-menu-button');
const userDropdown = document.getElementById('user-dropdown');

if (userMenuButton && userDropdown) {
    userMenuButton.addEventListener('click', () => {
        userDropdown.classList.toggle('hidden');
        const notifDrop = document.getElementById('notif-dropdown');
        if (notifDrop) notifDrop.classList.add('hidden');
    });

    window.addEventListener('click', (e) => {
        if (!userMenuButton.contains(e.target) && !userDropdown.contains(e.target)) {
            userDropdown.classList.add('hidden');
        }
    });
}

// Dark Mode Toggle
const themeToggleBtn = document.getElementById('theme-toggle');
const themeIcon = document.getElementById('theme-icon');

if (themeToggleBtn && themeIcon) {
    if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
        themeIcon.classList.replace('fa-moon', 'fa-sun');
    } else {
        document.documentElement.classList.remove('dark');
        themeIcon.classList.replace('fa-sun', 'fa-moon');
    }

    themeToggleBtn.addEventListener('click', function () {
        document.documentElement.classList.toggle('dark');

        if (document.documentElement.classList.contains('dark')) {
            localStorage.setItem('color-theme', 'dark');
            themeIcon.classList.replace('fa-moon', 'fa-sun');
        } else {
            localStorage.setItem('color-theme', 'light');
            themeIcon.classList.replace('fa-sun', 'fa-moon');
        }
    });
}

// Sidebar Toggle for Mobile
const sidebar = document.getElementById('sidebar');
const sidebarToggleBtn = document.getElementById('sidebar-toggle');
const sidebarOverlay = document.getElementById('sidebar-overlay');

if (sidebarToggleBtn && sidebar && sidebarOverlay) {
    sidebarToggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
        sidebarOverlay.classList.toggle('hidden');
    });

    sidebarOverlay.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        sidebarOverlay.classList.add('hidden');
    });
}

// Global Toast Notification Helper (reuses existing #toast if present)
function initGlobalToast() {
    if (typeof window.showToast === 'function') return;

    window.showToast = function (msg) {
        let toast = document.getElementById('toast');
        let text = document.getElementById('toast-msg');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'toast';
            toast.className = 'hidden fixed top-20 right-6 z-50 flex items-center gap-2.5 bg-gray-900 dark:bg-gray-700 text-white px-4 py-3 rounded-lg shadow-lg border border-gray-700 dark:border-gray-600 text-sm transition-opacity';
            toast.innerHTML = '<i class="fa-solid fa-circle-check text-green-400"></i><span id="toast-msg"></span>';
            document.body.appendChild(toast);
            text = toast.querySelector('#toast-msg');
        }
        if (text) text.textContent = msg || 'Action completed successfully.';
        toast.classList.remove('hidden');
        clearTimeout(window.__toastTimer);
        window.__toastTimer = setTimeout(() => {
            toast.classList.add('hidden');
        }, 2600);
    };
}

// Global Header Notification Bell Dropdown
function initNotificationBell() {
    const header = document.querySelector('main > header');
    if (!header) return;

    // If Laravel Blade already rendered #notif-dropdown with live MySQL alerts, just wire toggle + mark read
    const existingDrop = document.getElementById('notif-dropdown');
    const existingBtn = document.getElementById('notif-bell-btn');
    if (existingDrop && existingBtn) {
        const dot = document.getElementById('notif-dot');
        existingBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            existingDrop.classList.toggle('hidden');
            if (userDropdown) userDropdown.classList.add('hidden');
        });
        const markReadBtn = existingDrop.querySelector('#notif-mark-read');
        if (markReadBtn) {
            markReadBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (dot) dot.classList.add('hidden');
                if (window.showToast) window.showToast('All notifications marked as read.');
            });
        }
        window.addEventListener('click', (e) => {
            if (!existingBtn.contains(e.target) && !existingDrop.contains(e.target)) {
                existingDrop.classList.add('hidden');
            }
        });
        return;
    }

    const bellIcon = header.querySelector('.fa-bell');
    const bellBtn = bellIcon ? bellIcon.closest('button') : null;
    if (!bellBtn) return;

    bellBtn.setAttribute('type', 'button');
    bellBtn.setAttribute('aria-label', 'Notifications');
    const wrapper = document.createElement('div');
    wrapper.className = 'relative';
    bellBtn.parentNode.insertBefore(wrapper, bellBtn);
    wrapper.appendChild(bellBtn);
    bellBtn.classList.add('relative');

    const dot = document.createElement('span');
    dot.id = 'notif-dot';
    dot.className = 'absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-red-500';
    bellBtn.appendChild(dot);

    const dropdown = document.createElement('div');
    dropdown.id = 'notif-dropdown';
    dropdown.className = 'hidden absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 z-50 overflow-hidden';
    dropdown.innerHTML = `
        <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <span class="text-sm font-semibold text-gray-800 dark:text-white font-heading">Notifications</span>
            <button type="button" id="notif-mark-read" class="text-xs text-blue-600 dark:text-blue-400 hover:underline">Mark all read</button>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-700 max-h-72 overflow-y-auto text-sm">
            <a href="orders.html" class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                <p class="font-medium text-gray-800 dark:text-gray-100">New order #ORD-9482</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">2 minutes ago • $148.00</p>
            </a>
            <a href="stock-alerts.html" class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                <p class="font-medium text-gray-800 dark:text-gray-100">Low stock alert: Wireless Mouse</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">18 minutes ago • 4 left in stock</p>
            </a>
            <a href="vendor-requests.html" class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                <p class="font-medium text-gray-800 dark:text-gray-100">New vendor application pending</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">1 hour ago • Gadget Hub BD</p>
            </a>
        </div>
        <a href="activity-logs.html" class="block px-4 py-2.5 text-center text-xs font-medium text-blue-600 dark:text-blue-400 bg-gray-50 dark:bg-gray-700/40 hover:underline">View activity logs</a>
    `;
    wrapper.appendChild(dropdown);

    bellBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdown.classList.toggle('hidden');
        if (userDropdown) userDropdown.classList.add('hidden');
    });

    const markReadBtn = dropdown.querySelector('#notif-mark-read');
    if (markReadBtn) {
        markReadBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            dot.classList.add('hidden');
            if (window.showToast) window.showToast('All notifications marked as read.');
        });
    }

    window.addEventListener('click', (e) => {
        if (!wrapper.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });
}

// Global Logout Handler (avoids jumping to #)
function initLogoutHandler() {
    const logoutLinks = document.querySelectorAll('#user-dropdown a[href="#"]');
    logoutLinks.forEach((lnk) => {
        if (/logout/i.test(lnk.textContent)) {
            lnk.addEventListener('click', (e) => {
                e.preventDefault();
                if (userDropdown) userDropdown.classList.add('hidden');
                if (window.showToast) window.showToast('Signed out (demo mode).');
            });
        }
    });
}

// Automatic Live Search & "All ..." Select Filter for Tables inside <main>
function initTableSearchAndFilters() {
    const main = document.querySelector('main > div');
    if (!main) return;
    // Skip vendor-details.html which has its own dynamic table & search logic
    if (document.getElementById('vendor-products-search') || window.location.pathname.endsWith('vendor-details.html')) {
        return;
    }

    const tables = Array.from(main.querySelectorAll('table'));
    if (tables.length === 0) return;

    const searchInputs = Array.from(main.querySelectorAll('input[type="text"], input[type="search"]')).filter((inp) => {
        return /search/i.test(inp.placeholder || '') && !inp.hasAttribute('oninput') && !inp.hasAttribute('onkeyup');
    });

    const filterSelects = Array.from(main.querySelectorAll('select')).filter((sel) => {
        if (sel.hasAttribute('onchange') || sel.closest('form')) return false;
        const firstOpt = sel.options && sel.options[0] ? sel.options[0].text.trim() : '';
        return /^all\b/i.test(firstOpt);
    });

    if (searchInputs.length === 0 && filterSelects.length === 0) return;

    function applyFilters() {
        const query = searchInputs.length > 0 ? searchInputs[0].value.trim().toLowerCase() : '';
        const activeFilterTerms = filterSelects.map((sel) => {
            const idx = sel.selectedIndex;
            const txt = idx > 0 ? sel.options[idx].text.trim().toLowerCase() : '';
            return txt.replace(/\bonly\b/g, '').trim();
        }).filter(Boolean);

        tables.forEach((tbl) => {
            const rows = tbl.querySelectorAll('tbody tr');
            rows.forEach((row) => {
                const rowText = (row.textContent || '').toLowerCase();
                const matchesQuery = !query || rowText.includes(query);
                const matchesSelects = activeFilterTerms.every((term) => rowText.includes(term));
                row.style.display = (matchesQuery && matchesSelects) ? '' : 'none';
            });
        });
    }

    searchInputs.forEach((inp) => inp.addEventListener('input', applyFilters));
    filterSelects.forEach((sel) => sel.addEventListener('change', applyFilters));
}

// Gentle Toast Feedback for Unwired Demo Buttons & Unhandled Forms
function initStaticButtonFeedback() {
    const main = document.querySelector('main > div');
    if (!main) return;

    const forms = main.querySelectorAll('form');
    forms.forEach((form) => {
        // Never intercept real Laravel backend forms (CSRF _token, non-hash action, POST/PUT/PATCH/DELETE, or data-ajax)
        const actionAttr = (form.getAttribute('action') || '').trim();
        const methodAttr = (form.getAttribute('method') || 'get').toLowerCase();
        const isRealBackendForm =
            form.hasAttribute('data-ajax') ||
            form.querySelector('input[name="_token"]') !== null ||
            (methodAttr !== 'get') ||
            (actionAttr !== '' && actionAttr !== '#');

        if (!isRealBackendForm && !form.hasAttribute('onsubmit')) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                if (window.showToast) window.showToast('Changes saved successfully.');
            });
        }
    });

    const buttons = main.querySelectorAll('button');
    buttons.forEach((btn) => {
        if (btn.hasAttribute('onclick') || btn.id || btn.type === 'submit' || btn.closest('form')) return;
        btn.setAttribute('type', 'button');
        btn.addEventListener('click', () => {
            const label = (btn.textContent || '').replace(/\s+/g, ' ').trim();
            if (label) {
                if (/delete|remove|trash|revoke/i.test(label)) {
                    window.showToast('Delete action simulated: ' + label);
                } else if (/export|download/i.test(label)) {
                    window.showToast('Preparing export file (demo)...');
                } else if (/add|new|create|generate|upload/i.test(label)) {
                    window.showToast('Opened: ' + label + ' (demo mode)');
                } else {
                    window.showToast('Action: ' + label);
                }
            } else {
                const icon = btn.querySelector('i');
                if (!icon) return;
                if (icon.className.includes('trash')) window.showToast('Item removed (demo mode).');
                else if (icon.className.includes('pen') || icon.className.includes('edit')) window.showToast('Edit panel opened (demo mode).');
                else if (icon.className.includes('eye')) window.showToast('Quick preview opened (demo mode).');
                else if (icon.className.includes('download') || icon.className.includes('print')) window.showToast('Download/print started (demo mode).');
                else if (icon.className.includes('copy')) window.showToast('Copied to clipboard.');
                else window.showToast('Action completed (demo mode).');
            }
        });
    });
}
