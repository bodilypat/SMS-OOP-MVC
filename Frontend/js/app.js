/** 
* API communication and Sales Management Application
* File: Frontend/js/app. 
**/

import { API_CONFIG } from './config.js';
import { ApiClient } from './api.js';
import { AuthService } from './auth.js';

class SalesManagementApp {
    constructor() {
        this.api = new ApiClient(API_CONFIG);
        this.auth = new AuthService(this.api);
        this.currentModule = null;
        this.modules = new Map();
        this.routes = new Map();
        this.isInitialized = false;
    }

    async init() {
        if (this.isInitialized) return;

        this.bindGlobalEvents();
        this.registerRoutes();
        await this.auth.restoreSession();
        this.renderShell();
        this.handleRoute();
        this.isInitialized = true;
    }

    bindGlobalEvents() {
        window.addEventListener('popstate', () => this.handleRoute());
        document.addEventListener('click', (event) => {
            const link = event.target.closest('[data-route]');
            if (!link) return;

            event.preventEvent?.();
            event.preventDefault();
            this.navigate(link.dataset.route);
        });

        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (form.dataset.loading === 'true') event.preventDefault();
        });

        window.addEventListener('offline', () => this.showMessage('You are offline.', 'warning'));
        window.addEventListener('online', () => this.showMessage('Connection restored.', 'success'));

        document.addEventListener('salesapp:notify', (event) => {
            const { message, type } = event.detail || {};
            if (message) this.showMessage(message, type);
        });
    }

    registerRoutes() {
        this.routes.set('dashboard', { module: 'dashboard', view: 'dashboard' });
        this.routes.set('customers', { module: 'customers', view: 'customers' });
        this.routes.set('products', { module: 'products', view: 'products' });
        this.routes.set('categories', { module: 'categories', view: 'categories' });
        this.routes.set('suppliers', { module: 'suppliers', view: 'suppliers' });
        this.routes.set('sales', { module: 'sales', view: 'sales' });
        this.routes.set('invoices', { module: 'invoices', view: 'invoices' });
        this.routes.set('payments', { module: 'payments', view: 'payments' });
        this.routes.set('purchases', { module: 'purchases', view: 'purchases' });
        this.routes.set('inventory', { module: 'inventory', view: 'inventory' });
        this.routes.set('employees', { module: 'employees', view: 'employees' });
        this.routes.set('reports', { module: 'reports', view: 'reports' });
        this.routes.set('login', { module: null, view: 'login', public: true });
    }

    renderShell() {
        const app = document.getElementById('app');
        if (!app) return;

        app.innerHTML = `
            <header class="app-header">
                <button class="sidebar-toggle" type="button" aria-label="Toggle navigation">☰</button>
                <strong>Sales Management</strong>
                <div class="header-actions">
                    <span id="current-user"></span>
                    <button id="logout-button" type="button">Logout</button>
                </div>
            </header>
            <aside class="app-sidebar">
                <nav aria-label="Main navigation">
                    ${this.navigationItem('dashboard', 'Dashboard')}
                    ${this.navigationItem('customers', 'Customers')}
                    ${this.navigationItem('products', 'Products')}
                    ${this.navigationItem('categories', 'Categories')}
                    ${this.navigationItem('suppliers', 'Suppliers')}
                    ${this.navigationItem('sales', 'Sales')}
                    ${this.navigationItem('invoices', 'Invoices')}
                    ${this.navigationItem('payments', 'Payments')}
                    ${this.navigationItem('purchases', 'Purchases')}
                    ${this.navigationItem('inventory', 'Inventory')}
                    ${this.navigationItem('employees', 'Employees')}
                    ${this.navigationItem('reports', 'Reports')}
                </nav>
            </aside>
            <main id="main-content" class="app-content" role="main"></main>
            <div id="toast-container" class="toast-container" aria-live="polite"></div>
        `;

        document.querySelector('.sidebar-toggle')?.addEventListener('click', () => {
            document.querySelector('.app-sidebar')?.classList.toggle('open');
        });
        document.getElementById('logout-button')?.addEventListener('click', () => this.logout());
        this.updateUser();
    }

    navigationItem(route, label) {
        return `<a href="#/${route}" data-route="${route}">${label}</a>`;
    }

    navigate(route) {
        if (location.hash !== `#/${route}`) {
            history.pushState({ route }, '', `#/${route}`);
        }
        this.handleRoute(route);
    }

    async handleRoute(requestedRoute) {
        const routeName = requestedRoute || location.hash.replace(/^#\/|\/?$/g, '') || 'dashboard';
        const route = this.routes.get(routeName) || this.routes.get('dashboard');

        if (!route.public && !this.auth.isAuthenticated()) {
            this.navigate('login');
            return;
        }

        if (route.view === 'login') {
            document.getElementById('app')?.classList.add('auth-page');
            await this.loadModule('auth', 'login');
            return;
        }

        document.getElementById('app')?.classList.remove('auth-page');
        await this.loadModule(route.module, route.view);
        this.setActiveNavigation(routeName);
        this.updateUser();
    }

    async loadModule(moduleName, viewName) {
        const main = document.getElementById('main-content');
        if (!main) return;

        main.innerHTML = '<div class="loading">Loading…</div>';
        try {
            if (moduleName && !this.modules.has(moduleName)) {
                const module = await import(`./${moduleName}.js`);
                const ModuleClass = module.default || Object.values(module)[0];
                if (typeof ModuleClass === 'function') {
                    this.modules.set(moduleName, new ModuleClass(this.api, this.auth));
                } else {
                    this.modules.set(moduleName, module);
                }
            }

            const moduleInstance = this.modules.get(moduleName);
            if (this.currentModule?.destroy) this.currentModule.destroy();

            if (moduleInstance && typeof moduleInstance.init === 'function') {
                await moduleInstance.init(main);
                this.currentModule = moduleInstance;
            } else if (moduleInstance && typeof moduleInstance[viewName] === 'function') {
                await moduleInstance[viewName](main);
                this.currentModule = moduleInstance;
            } else if (moduleName === 'auth') {
                const authModule = await import('./auth.js');
                const login = authModule.default || authModule.renderLogin;
                await login(main, this.auth);
            } else {
                main.innerHTML = `<section><h1>Module unavailable</h1><p>${moduleName} is not available.</p></section>`;
            }
        } catch (error) {
            console.error(`Unable to load ${moduleName}:`, error);
            main.innerHTML = `<section class="error-state"><h1>Unable to load page</h1><p>${this.escapeHtml(error.message || 'An unexpected error occurred.')}</p></section>`;
        }
    }

    setActiveNavigation(routeName) {
        document.querySelectorAll('[data-route]').forEach((link) => {
            link.classList.toggle('active', link.dataset.route === routeName);
        });
    }

    updateUser() {
        const user = this.auth.getUser();
        const element = document.getElementById('current-user');
        const logout = document.getElementById('logout-button');
        if (element) element.textContent = user?.name || user?.email || '';
        if (logout) logout.hidden = !this.auth.isAuthenticated();
    }

    async logout() {
        try {
            await this.auth.logout();
        } finally {
            this.updateUser();
            this.navigate('login');
            this.showMessage('Logged out successfully.', 'success');
        }
    }

    showMessage(message, type = 'info') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.textContent = message;
        container.appendChild(toast);
        window.setTimeout(() => toast.remove(), 4000);
    }

    escapeHtml(value) {
        const element = document.createElement('div');
        element.textContent = String(value);
        return element.innerHTML;
    }
}

const app = new SalesManagementApp();

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => app.init(), { once: true });
} else {
    app.init();
}

window.SalesApp = app;
export default app;