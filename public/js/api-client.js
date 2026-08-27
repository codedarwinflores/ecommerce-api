/**
 * Cliente de la API de la Tienda.
 * Envuelve fetch() para todos los endpoints y maneja el token JWT en localStorage.
 */
const ApiClient = (() => {
    const BASE_URL = '/api';
    const TOKEN_KEY = 'tienda_access_token';
    const USER_KEY = 'tienda_user';

    function getToken() {
        return localStorage.getItem(TOKEN_KEY);
    }

    function setSession(token, user) {
        localStorage.setItem(TOKEN_KEY, token);
        if (user) {
            localStorage.setItem(USER_KEY, JSON.stringify(user));
        }
    }

    function clearSession() {
        localStorage.removeItem(TOKEN_KEY);
        localStorage.removeItem(USER_KEY);
    }

    function getUser() {
        const raw = localStorage.getItem(USER_KEY);
        return raw ? JSON.parse(raw) : null;
    }

    function isAuthenticated() {
        return !!getToken();
    }

    async function request(path, { method = 'GET', body = null, auth = false } = {}) {
        const headers = { 'Accept': 'application/json' };
        if (body !== null) headers['Content-Type'] = 'application/json';
        if (auth) {
            const token = getToken();
            if (token) headers['Authorization'] = `Bearer ${token}`;
        }

        let response;
        try {
            response = await fetch(`${BASE_URL}${path}`, {
                method,
                headers,
                body: body !== null ? JSON.stringify(body) : null,
            });
        } catch (networkError) {
            throw { success: false, message: 'No se pudo conectar con el servidor. Verifique su conexión.', status: 0 };
        }

        let data = null;
        try {
            data = await response.json();
        } catch (_) {
            data = null;
        }

        if (!response.ok) {
            if (response.status === 401) clearSession();
            throw { ...(data || {}), status: response.status };
        }

        return data;
    }

    return {
        // ---- Autenticación ----
        register: (payload) => request('/auth/register', { method: 'POST', body: payload }),
        login: (payload) => request('/auth/login', { method: 'POST', body: payload }),
        me: () => request('/auth/me', { auth: true }),
        logout: () => request('/auth/logout', { method: 'POST', auth: true }),

        // ---- Productos ----
        listProducts: (params = {}) => {
            const query = new URLSearchParams(params).toString();
            return request(`/products${query ? `?${query}` : ''}`);
        },
        getProduct: (id) => request(`/products/${id}`),
        createProduct: (payload) => request('/products', { method: 'POST', body: payload, auth: true }),
        updateProduct: (id, payload) => request(`/products/${id}`, { method: 'PUT', body: payload, auth: true }),
        deleteProduct: (id) => request(`/products/${id}`, { method: 'DELETE', auth: true }),

        // ---- Órdenes ----
        listOrders: () => request('/orders', { auth: true }),
        getOrder: (id) => request(`/orders/${id}`, { auth: true }),
        createOrder: (items) => request('/orders', { method: 'POST', body: { items }, auth: true }),

        // ---- Pagos ----
        createPaymentIntent: (orderId) => request(`/orders/${orderId}/pay/intent`, { method: 'POST', auth: true }),
        confirmPayment: (orderId, paymentMethod) => request(`/orders/${orderId}/pay/confirm`, {
            method: 'POST',
            body: { payment_method: paymentMethod },
            auth: true,
        }),

        // ---- Sesión local ----
        getToken,
        setSession,
        clearSession,
        getUser,
        isAuthenticated,
    };
})();
