/**
 * SAMS - Core JavaScript
 */

// Sidebar Toggle
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    sidebar.classList.toggle('open');
    overlay.classList.toggle('active');
}

// Close sidebar on overlay click
document.addEventListener('DOMContentLoaded', function() {
    const overlay = document.querySelector('.sidebar-overlay');
    if (overlay) {
        overlay.addEventListener('click', toggleSidebar);
    }

    // Theme toggling
    const themeToggleBtn = document.getElementById('themeToggle');
    if (themeToggleBtn) {
        const themeIcon = themeToggleBtn.querySelector('i');
        const updateIcon = (theme) => {
            if (theme === 'light') {
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
            } else {
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            }
        };
        
        // init icon
        const currentTheme = document.documentElement.getAttribute('data-theme') || 'dark';
        updateIcon(currentTheme);

        themeToggleBtn.addEventListener('click', () => {
            const isLight = document.documentElement.getAttribute('data-theme') === 'light';
            const newTheme = isLight ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateIcon(newTheme);
        });
    }

    // Flash message auto-dismiss
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(flash => {
        setTimeout(() => {
            flash.style.opacity = '0';
            flash.style.transform = 'translateY(-20px)';
            setTimeout(() => flash.remove(), 300);
        }, 5000);
    });

    // Close flash manually
    document.querySelectorAll('.close-flash').forEach(btn => {
        btn.addEventListener('click', function() {
            const flash = this.closest('.flash-message');
            flash.style.opacity = '0';
            flash.style.transform = 'translateY(-20px)';
            setTimeout(() => flash.remove(), 300);
        });
    });

    // Active nav link
    setActiveNav();

    // Tab functionality
    initTabs();
});

// Set active nav link based on current URL
function setActiveNav() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href && currentPath.includes(href.replace(/^\.\.\//, '').replace(/^\.\//, ''))) {
            link.classList.add('active');
        }
    });
}

// Tab switching
function initTabs() {
    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const tabGroup = this.closest('.tabs');
            const contentParent = tabGroup.parentElement;
            
            // Remove active from all tabs
            tabGroup.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            // Show corresponding content
            const target = this.dataset.tab;
            contentParent.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            const targetEl = document.getElementById(target);
            if (targetEl) targetEl.classList.add('active');
        });
    });
}

// Confirm delete
function confirmDelete(message, url) {
    if (confirm(message || 'Apakah Anda yakin ingin menghapus data ini?')) {
        window.location.href = url;
    }
}

// Dynamic row add/remove
function addDynamicRow(containerId, template) {
    const container = document.getElementById(containerId);
    const row = document.createElement('div');
    row.className = 'dynamic-row';
    row.innerHTML = template;
    container.appendChild(row);
}

function removeDynamicRow(btn) {
    btn.closest('.dynamic-row').remove();
}

// File upload label update
function updateFileLabel(input) {
    const label = input.closest('.file-upload');
    const nameEl = label.querySelector('.file-name');
    if (input.files.length > 0) {
        nameEl.textContent = input.files[0].name;
        label.style.borderColor = 'var(--green)';
        label.style.background = 'var(--green-light)';
    }
}

// Format number with locale
function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}
