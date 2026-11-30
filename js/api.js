const API_BASE = 'api/index.php';

class ApiClient {
    static async request(endpoint, options = {}) {
        const url = `${API_BASE}${endpoint}`;

        // Ensure credentials (cookies) are sent
        options.credentials = 'include';
        options.headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            ...options.headers
        };

        try {
            const response = await fetch(url, options);

            // Handle 401 Unauthorized (unrecognized token / expired session)
            if (response.status === 401 && !endpoint.includes('/auth/refresh') && !endpoint.includes('/auth/login')) {
                const refreshed = await this.refreshToken();
                if (refreshed) {
                    return this.request(endpoint, options);
                } else {
                    if (!window.location.pathname.includes('login.html') &&
                        !window.location.pathname.includes('register.html')) {
                        window.location.href = 'login.html';
                    }
                    return;
                }
            }

            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.error || data.message || 'Something went wrong');
            }
            return data;
        } catch (error) {
            console.error(`API Error [${endpoint}]:`, error);
            throw error;
        }
    }

    static async refreshToken() {
        try {
            const response = await fetch(`${API_BASE}/auth/refresh`, {
                method: 'POST',
                credentials: 'include'
            });
            return response.ok;
        } catch {
            return false;
        }
    }

    static get(endpoint) {
        return this.request(endpoint, { method: 'GET' });
    }

    static post(endpoint, data) {
        return this.request(endpoint, {
            method: 'POST',
            body: JSON.stringify(data)
        });
    }

    static patch(endpoint, data) {
        return this.request(endpoint, {
            method: 'PATCH',
            body: JSON.stringify(data)
        });
    }

    static delete(endpoint) {
        return this.request(endpoint, { method: 'DELETE' });
    }
}

window.ApiClient = ApiClient;

// SAEK Educational Mode: keep only login/logout active; disable all other features in the UI
document.addEventListener('DOMContentLoaded', () => {
    const path = window.location.pathname.toLowerCase();
    const isLoginPage = path.endsWith('/login.html') || path.endsWith('login.html') || path.endsWith('/saek/') || path.endsWith('/saek');
    if (isLoginPage) {
        return;
    }

    const mainContent = document.querySelector('main.main-content');
    if (mainContent) {
        disableContainerControls(mainContent);
    }

    const authCard = document.querySelector('.auth-card');
    if (authCard) {
        disableContainerControls(authCard);
    }
});

function disableContainerControls(container) {
    container.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            e.stopImmediatePropagation();
        }, true);
    });

    container.querySelectorAll('button, input, select, textarea').forEach((el) => {
        if (el.id === 'themeToggle') return;
        el.disabled = true;
        el.style.opacity = '0.55';
        el.style.cursor = 'not-allowed';
        el.title = 'Απενεργοποιημένο στην εκπαιδευτική έκδοση';
    });
}
