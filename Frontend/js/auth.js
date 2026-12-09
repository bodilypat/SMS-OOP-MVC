/* 
 * Authentication utility for the Sales Management System frontend
 * Provides functions to handle login, logout, and fetching the current user.
 * Usage:
 *   import { auth } from './auth';
 *   const user = await auth.currentUser();
 *   console.log(user);
 *   // Handle errors
 *   try {
 *     const user = await auth.currentUser();
 *     console.log(user);
 *   } catch (error) {
 *     console.error(error);
 *   }
 */

const AUTH_API_URL = '/api/auth';

async function authRequest(path, options = {}) {
	const response = await fetch(`${AUTH_API_URL}${path}`, {
		...options,
		credentials: 'include',
		headers: {
			'Content-Type': 'application/json',
			...options.headers,
		},
	});

	const data = await response.json().catch(() => ({}));
	if (!response.ok) {
		throw new Error(data.message || `Authentication request failed (${response.status})`);
	}
	return data;
}

export const auth = {
	login(email, password) {
		return authRequest('/login', {
			method: 'POST',
			body: JSON.stringify({ email, password }),
		});
	},

	logout() {
		return authRequest('/logout', { method: 'POST' });
	},

	currentUser() {
		return authRequest('/me');
	},
};