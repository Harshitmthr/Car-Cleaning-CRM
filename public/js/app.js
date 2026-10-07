document.addEventListener('DOMContentLoaded', () => {
    // Mobile Sidebar Toggle
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebarMenu');

    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('show');
        });
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 768 && sidebar && sidebar.classList.contains('show')) {
            if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        }
    });


    // Subscribe to push notifications if service worker is active
    if ('serviceWorker' in navigator && 'PushManager' in window) {
        navigator.serviceWorker.ready.then(async (registration) => {
            try {
                const subscription = await registration.pushManager.getSubscription();
                if (!subscription) {
                    // Ask for notification permissions gracefully
                    if (Notification.permission !== 'denied') {
                         // VAPID keys usually passed via meta tag or global JS var. Hardcoding skipped for now.
                         console.log("Push not subscribed. Wait for user action to subscribe.");
                    }
                }
            } catch (err) {
                console.error("Push check failed", err);
            }
        });
    }

    // Setup fetch interceptor or wrapper for AJAX calls
    window.apiCall = async (url, method = 'GET', data = null) => {
        const options = {
            method,
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        };

        if (data && (method === 'POST' || method === 'PUT')) {
            options.body = JSON.stringify(data);
        }

        try {
            const response = await fetch(url, options);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return await response.json();
        } catch (error) {
            console.error('API Call Failed:', error);
            throw error;
        }
    };
});
