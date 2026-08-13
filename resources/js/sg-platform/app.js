/**
 * SG Platform — Main JavaScript Entry Point
 * Alpine.js initialization + theme + locale management
 */

import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import collapse from '@alpinejs/collapse';

// Register plugins
Alpine.plugin(focus);
Alpine.plugin(collapse);

// ============================================
// THEME MANAGER
// ============================================
Alpine.store('theme', {
    value: localStorage.getItem('sg-theme') || 'system',

    init() {
        this.apply();
    },

    apply() {
        const html = document.documentElement;
        if (this.value === 'dark') {
            html.classList.add('dark');
        } else if (this.value === 'light') {
            html.classList.remove('dark');
        } else {
            // system
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            prefersDark ? html.classList.add('dark') : html.classList.remove('dark');
        }
        localStorage.setItem('sg-theme', this.value);
    },

    set(theme) {
        this.value = theme;
        this.apply();
    },

    toggle() {
        this.set(this.value === 'dark' ? 'light' : 'dark');
    },

    isDark() {
        return document.documentElement.classList.contains('dark');
    }
});

// Listen for system theme changes
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
    if (Alpine.store('theme').value === 'system') {
        Alpine.store('theme').apply();
    }
});

// ============================================
// SIDEBAR MANAGER
// ============================================
Alpine.store('sidebar', {
    collapsed: localStorage.getItem('sg-sidebar-collapsed') === 'true',
    mobileOpen: false,

    toggle() {
        this.collapsed = !this.collapsed;
        localStorage.setItem('sg-sidebar-collapsed', this.collapsed);
    },

    openMobile() {
        this.mobileOpen = true;
        document.body.style.overflow = 'hidden';
    },

    closeMobile() {
        this.mobileOpen = false;
        document.body.style.overflow = '';
    },

    toggleMobile() {
        this.mobileOpen ? this.closeMobile() : this.openMobile();
    }
});

// Close mobile sidebar on escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && Alpine.store('sidebar').mobileOpen) {
        Alpine.store('sidebar').closeMobile();
    }
});

// Close mobile sidebar on resize to desktop
window.addEventListener('resize', () => {
    if (window.innerWidth >= 768 && Alpine.store('sidebar').mobileOpen) {
        Alpine.store('sidebar').closeMobile();
    }
});

// ============================================
// COMMAND PALETTE
// ============================================
Alpine.store('commandPalette', {
    open: false,
    query: '',

    toggle() { this.open = !this.open; },
    show()   { this.open = true; this.query = ''; },
    hide()   { this.open = false; },
});

// Cmd/Ctrl + K → open command palette
document.addEventListener('keydown', (e) => {
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
        e.preventDefault();
        Alpine.store('commandPalette').toggle();
    }
});

// ============================================
// NOTIFICATIONS
// ============================================
Alpine.store('notifications', {
    open: false,
    unreadCount: 3,
    items: [
        { id: 1, title: 'New purchase order approved', message: 'PO-2024-0234 has been approved by Sara Mohammed', time: '2 min ago', read: false, module: 'Purchasing' },
        { id: 2, title: 'Invoice overdue', message: 'INV-2024-0089 is 5 days overdue', time: '1 hr ago', read: false, module: 'Accounting' },
        { id: 3, title: 'New user registered', message: 'Ahmed Al-Rashid joined the platform', time: '2 hr ago', read: false, module: 'Users' },
        { id: 4, title: 'Report generated', message: 'Q3 financial report is ready for review', time: '1 day ago', read: true, module: 'Reports' },
    ],

    toggle() { this.open = !this.open; },
    close()  { this.open = false; },

    markRead(id) {
        const item = this.items.find(n => n.id === id);
        if (item && !item.read) {
            item.read = true;
            this.unreadCount = Math.max(0, this.unreadCount - 1);
        }
    },

    markAllRead() {
        this.items.forEach(n => { n.read = true; });
        this.unreadCount = 0;
    }
});

// ============================================
// COMPANY SWITCHER
// ============================================
Alpine.store('companySwitcher', {
    open: false,
    current: {
        id: 1,
        name: 'SG Group',
        shortName: 'SGG',
        description: 'Holding Company',
        accentColor: '#2563EB'
    },
    companies: [
        { id: 1, name: 'SG Group',    shortName: 'SGG',  description: 'Holding Company',    accentColor: '#2563EB' },
        { id: 2, name: 'Corbits',     shortName: 'COR',  description: 'Technology Division', accentColor: '#7C3AED' },
        { id: 3, name: 'Glu Family',  shortName: 'GLU',  description: 'Consumer Products',   accentColor: '#059669' },
        { id: 4, name: 'M&A',         shortName: 'M&A',  description: 'Mergers & Acquisitions', accentColor: '#EA580C' },
        { id: 5, name: 'Glus Family', shortName: 'GLUS', description: 'Regional Operations', accentColor: '#DC2626' },
    ],

    toggle() { this.open = !this.open; },
    close()  { this.open = false; },

    select(company) {
        this.current = company;
        this.close();
    }
});

// ============================================
// INIT THEME ON PAGE LOAD
// ============================================
document.addEventListener('DOMContentLoaded', () => {
    // Apply stored theme immediately (before Alpine starts to prevent flash)
    const storedTheme = localStorage.getItem('sg-theme') || 'system';
    if (storedTheme === 'dark') {
        document.documentElement.classList.add('dark');
    } else if (storedTheme === 'system') {
        if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.documentElement.classList.add('dark');
        }
    }
});

// ============================================
// START ALPINE
// ============================================
window.Alpine = Alpine;
Alpine.start();

// Import charts module
import './charts.js';
