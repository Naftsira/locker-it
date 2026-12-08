import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

let instance: InstanceType<typeof Echo> | null = null;

// Token CSRF dibaca saat tiap permintaan otorisasi, supaya tetap benar setelah login atau logout.
const xsrf = () =>
    decodeURIComponent(
        document.cookie
            .split('; ')
            .find((c) => c.startsWith('XSRF-TOKEN='))
            ?.split('=')[1] ?? '',
    );

export function echo() {
    if (typeof window === 'undefined') {
        throw new Error('echo() hanya boleh dipanggil di browser');
    }

    if (!instance) {
        (window as any).Pusher = Pusher;

        const port = Number(import.meta.env.VITE_REVERB_PORT ?? 8080);

        instance = new Echo({
            broadcaster: 'reverb',
            key: import.meta.env.VITE_REVERB_APP_KEY,
            wsHost: import.meta.env.VITE_REVERB_HOST,
            wsPort: port,
            wssPort: port,
            forceTLS:
                (import.meta.env.VITE_REVERB_SCHEME ?? 'http') === 'https',
            enabledTransports: ['ws', 'wss'],
            channelAuthorization: {
                endpoint: '/broadcasting/auth',
                transport: 'ajax',
                headersProvider: () => ({ 'X-XSRF-TOKEN': xsrf() }),
            },
        } as any);
    }

    return instance;
}
