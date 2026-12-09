/* 
 * API utility for the Sales Management System frontend
 * Provides functions and classes to handle API requests, errors, and resource management.
 * Usage:
 *   import api from './api';
 *   const data = await api.customers.list();
 *   console.log(data);
 *   // Handle errors
 *   try {
 *     const data = await api.customers.list();
 *     console.log(data);
 *   } catch (error) {
 *     console.error(error);
 *   }
 */
const API_BASE_URL = window.APP_CONFIG?.apiBaseUrl ?? '/api';

export class ApiError extends Error {
	constructor(message, status, details) {
		super(message);
		this.name = 'ApiError';
		this.status = status;
		this.details = details;
	}
}

async function request(path, { method = 'GET', params, body, signal, headers = {} } = {}) {
	const url = new URL(`${API_BASE_URL.replace(/\/$/, '')}/${path.replace(/^\//, '')}`, window.location.origin);
	for (const [key, value] of Object.entries(params ?? {})) {
		if (value !== undefined && value !== null && value !== '') url.searchParams.set(key, value);
	}

	const token = localStorage.getItem('accessToken');
	const response = await fetch(url, {
		method,
		signal,
		headers: {
			Accept: 'application/json',
			...(body === undefined ? {} : { 'Content-Type': 'application/json' }),
			...(token ? { Authorization: `Bearer ${token}` } : {}),
			...headers,
		},
		...(body === undefined ? {} : { body: JSON.stringify(body) }),
	});

	if (response.status === 204) return null;
	const isJson = response.headers.get('content-type')?.includes('application/json');
	const data = isJson ? await response.json() : await response.text();
	if (!response.ok) {
		throw new ApiError(data?.message || response.statusText || 'Request failed', response.status, data);
	}
	return data;
}

const resource = (name) => ({
	list: (params, options) => request(name, { ...options, params }),
	get: (id, options) => request(`${name}/${encodeURIComponent(id)}`, options),
	create: (data, options) => request(name, { ...options, method: 'POST', body: data }),
	update: (id, data, options) => request(`${name}/${encodeURIComponent(id)}`, { ...options, method: 'PUT', body: data }),
	remove: (id, options) => request(`${name}/${encodeURIComponent(id)}`, { ...options, method: 'DELETE' }),
});

export const api = {
	request,
	auth: {
		login: (credentials) => request('auth/login', { method: 'POST', body: credentials }),
		logout: () => request('auth/logout', { method: 'POST' }),
		me: () => request('auth/me'),
	},
	dashboard: { summary: (params) => request('dashboard/summary', { params }) },
	customers: resource('customers'),
	products: resource('products'),
	categories: resource('categories'),
	suppliers: resource('suppliers'),
	sales: resource('sales'),
	invoices: resource('invoices'),
	payments: resource('payments'),
	purchases: resource('purchases'),
	inventory: resource('inventory'),
	employees: resource('employees'),
	reports: { get: (type, params) => request(`reports/${encodeURIComponent(type)}`, { params }) },
};

export default api;