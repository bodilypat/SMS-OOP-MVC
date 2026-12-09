const API_BASE_URL = "/api/customers";

async function request(path = "", options = {}) {
	const response = await fetch(`${API_BASE_URL}${path}`, {
		...options,
		headers: {
			Accept: "application/json",
			...(options.body ? { "Content-Type": "application/json" } : {}),
			...options.headers,
		},
	});

	if (!response.ok) {
		const message = await response.text();
		throw new Error(message || `Request failed (${response.status})`);
	}

	if (response.status === 204) return null;
	return response.json();
}

export const customersApi = {
	list: (filters = {}) => {
		const query = new URLSearchParams(filters).toString();
		return request(query ? `?${query}` : "");
	},
	get: (customerId) => request(`/${encodeURIComponent(customerId)}`),
	create: (customer) =>
		request("", { method: "POST", body: JSON.stringify(customer) }),
	update: (customerId, customer) =>
		request(`/${encodeURIComponent(customerId)}`, {
			method: "PUT",
			body: JSON.stringify(customer),
		}),
	remove: (customerId) =>
		request(`/${encodeURIComponent(customerId)}`, { method: "DELETE" }),
	purchaseHistory: (customerId) =>
		request(`/${encodeURIComponent(customerId)}/purchases`),
	accountBalance: (customerId) =>
		request(`/${encodeURIComponent(customerId)}/balance`),
	sendCommunication: (customerId, communication) =>
		request(`/${encodeURIComponent(customerId)}/communications`, {
			method: "POST",
			body: JSON.stringify(communication),
		}),
};