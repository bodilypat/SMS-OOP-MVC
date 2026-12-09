/* 
 * Inventory data access using the Fetch API.
 * File: frontend/js/inventory.js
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

export const inventoryAPI = {
	list() {
		return fetchJSON('/inventory');
	},

	get(id) {
		return fetchJSON(`/inventory/${encodeURIComponent(id)}`);
	},

	create(data) {
		return fetchJSON('/inventory', {
			method: 'POST',
			body: JSON.stringify(data),
		});
	},

	update(id, data) {
		return fetchJSON(`/inventory/${encodeURIComponent(id)}`, {
			method: 'PUT',
			body: JSON.stringify(data),
		});
	},

	delete(id) {
		return fetchJSON(`/inventory/${encodeURIComponent(id)}`, {
			method: 'DELETE',
		});
	},
};

