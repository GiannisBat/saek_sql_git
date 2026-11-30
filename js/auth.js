(async function() {
    try {
        const data = await ApiClient.get('/auth/me');
        if (!data || !data.user) {
            window.location.href = 'login.html';
        } else {
            window.user = data.user;
            // Dispatch event so pages know user is ready
            window.dispatchEvent(new CustomEvent('user-ready', { detail: data.user }));
        }
    } catch (e) {
        console.error('Auth check failed:', e);
        if (!window.location.pathname.includes('login.html') && 
            !window.location.pathname.includes('register.html') &&
            !window.location.pathname.includes('forgot-password.html')) {
            window.location.href = 'login.html';
        }
    }
})();

function logout() {
    ApiClient.post('/auth/logout', {})
        .then(() => window.location.href = 'login.html')
        .catch(() => window.location.href = 'login.html');
}
