/* 
 * Categories data access using the Fetch API.
 * File: frontend/js/categories.js
 */

const API_BASE_URL = window.APP_CONFIG?.apiBaseUrl ?? '/api';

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

export const categoriesAPI = {
	list() {
		return fetchJSON('/categories');
	},

	get(id) {
		return fetchJSON(`/categories/${encodeURIComponent(id)}`);
	},

	create(data) {
		return fetchJSON('/categories', {
			method: 'POST',
			body: JSON.stringify(data),
		});
	},

	update(id, data) {
		return fetchJSON(`/categories/${encodeURIComponent(id)}`, {
			method: 'PUT',
			body: JSON.stringify(data),
		});
	},

	delete(id) {
		return fetchJSON(`/categories/${encodeURIComponent(id)}`, {
			method: 'DELETE',
		});
	},
};

