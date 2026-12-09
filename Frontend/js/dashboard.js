/** 
 * Dashboard data access using the Fetch API.
 **/
(() => {
	'use strict';

	const API_BASE_URL = window.API_BASE_URL || '/api';

	async function fetchJSON(path, options = {}) {
		const response = await fetch(`${API_BASE_URL}${path}`, {
			...options,
			credentials: 'include',
			headers: {
				Accept: 'application/json',
				...(options.body ? { 'Content-Type': 'application/json' } : {}),
				...options.headers,
			},
		});

		if (!response.ok) {
			let message = `Request failed (${response.status})`;
			try {
				const error = await response.json();
				message = error.message || message;
			} catch (_) {
				// Use the HTTP status when the server does not return JSON.
			}
			throw new Error(message);
		}

		return response.status === 204 ? null : response.json();
	}

	const dashboardAPI = {
		getOverview({ from, to } = {}) {
			const params = new URLSearchParams();
			if (from) params.set('from', from);
			if (to) params.set('to', to);
			const query = params.toString();
			return fetchJSON(`/dashboard${query ? `?${query}` : ''}`);
		},

		getSalesSummary(period = 'month') {
			return fetchJSON(`/dashboard/sales?period=${encodeURIComponent(period)}`);
		},

		getRecentSales(limit = 10) {
			return fetchJSON(`/dashboard/recent-sales?limit=${encodeURIComponent(limit)}`);
		},

		getLowStockProducts() {
			return fetchJSON('/dashboard/low-stock');
		},

		async load({ from, to, period = 'month', limit = 10 } = {}) {
			const [overview, sales, recentSales, lowStockProducts] = await Promise.all([
				this.getOverview({ from, to }),
				this.getSalesSummary(period),
				this.getRecentSales(limit),
				this.getLowStockProducts(),
			]);
			return { overview, sales, recentSales, lowStockProducts };
		},
	};

	window.dashboardAPI = dashboardAPI;
})();