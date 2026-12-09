/** 
* Configuration and API request utilities for the Sales Management System frontend
* Provides functions and classes to handle API requests, errors, and configuration settings.
* Usage:
*   import { apiRequest, apiGet, apiPost, apiPut, apiPatch, apiDelete } from './config';
*   const data = await apiGet('/some-endpoint');
*   console.log(data);
*   // Handle errors
*   try {
*     const data = await apiGet('/some-endpoint');
*     console.log(data);
*   } catch (error) {
*     console.error(error);
*   }
 */

export const API_CONFIG = {
	baseUrl: window.SMS_CONFIG?.API_BASE_URL ?? '/api',
	timeoutMs: 15000,
	tokenStorageKey: 'sms_access_token',
};

export class ApiError extends Error {
	constructor(message, status, details = null) {
		super(message);
		this.name = 'ApiError';
		this.status = status;
		this.details = details;
	}
}

/** Send a request to the Sales Management System API. */
export async function apiRequest(path, options = {}) {
	const {
		body,
		headers = {},
		timeoutMs = API_CONFIG.timeoutMs,
		...requestOptions
	} = options;
	const token = localStorage.getItem(API_CONFIG.tokenStorageKey);
	const controller = new AbortController();
	const timeoutId = setTimeout(() => controller.abort(), timeoutMs);

	try {
		const response = await fetch(`${API_CONFIG.baseUrl}${path}`, {
			...requestOptions,
			method: requestOptions.method ?? (body === undefined ? 'GET' : 'POST'),
			headers: {
				Accept: 'application/json',
				...(body === undefined ? {} : { 'Content-Type': 'application/json' }),
				...(token ? { Authorization: `Bearer ${token}` } : {}),
				...headers,
			},
			...(body === undefined ? {} : { body: JSON.stringify(body) }),
			signal: controller.signal,
		});

		const contentType = response.headers.get('content-type') ?? '';
		const data = response.status === 204
			? null
			: contentType.includes('application/json')
				? await response.json()
				: await response.text();

		if (!response.ok) {
			throw new ApiError(
				data?.message ?? `API request failed (${response.status})`,
				response.status,
				data,
			);
		}

		return data;
	} catch (error) {
		if (error.name === 'AbortError') {
			throw new ApiError('API request timed out', 0);
		}
		throw error;
	} finally {
		clearTimeout(timeoutId);
	}
}

export const apiGet = (path, options) => apiRequest(path, options);
export const apiPost = (path, body, options = {}) =>
	apiRequest(path, { ...options, method: 'POST', body });
export const apiPut = (path, body, options = {}) =>
	apiRequest(path, { ...options, method: 'PUT', body });
export const apiPatch = (path, body, options = {}) =>
	apiRequest(path, { ...options, method: 'PATCH', body });
export const apiDelete = (path, options) =>
	apiRequest(path, { ...options, method: 'DELETE' });
