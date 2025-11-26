import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * Echo setup and listeners.
 */
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: "pusher",
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    wsHost: import.meta.env.VITE_PUSHER_HOST ?? `ws-${import.meta.env.VITE_PUSHER_APP_CLUSTER}.pusher.com`,
    wsPort: import.meta.env.VITE_PUSHER_PORT ?? 80,
    wssPort: import.meta.env.VITE_PUSHER_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_PUSHER_SCHEME ?? "https") === "https",
    enabledTransports: ["ws", "wss"],
    disableStats: import.meta.env.PROD,  // Reduces console noise
});

// Attach listeners immediately after Echo init (global for all pages)
if (window.Echo) {
    // Private channel for admin notifications
    const channel = window.Echo.private('admin.notifications');

    channel.listen('.post.created', (e) => {
        toastr.success(
            `${e.author.name} created: "${e.post.title}"`,
            'New Post Created'
        );
    });

    channel.listen('.comment.created', (e) => {
        toastr.info(
            `${e.user.name} commented on Post ID: ${e.comment.post_id}`,
            'New Comment Added'
        );
    });

    // Debug: Log connection
    channel.subscribed(() => {
        console.log('Subscribed to admin.notifications channel');
    }).error((error) => {
        console.error('Channel subscription error:', error);
    });
} else {
    console.warn('Echo failed to initialize—check .env and NPM packages.');
}

// Optional: Toastr config (if not already in layout)
console.log('Echo listeners attached');  // Confirm in console