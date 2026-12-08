/**
 * Berlangganan channel privat dan panggil onEvent dengan data event
 * (digabung dalam `delay` ms; delay 0 = langsung).
 * Aman untuk SSR: Echo baru dimuat di browser.
 * Mengembalikan fungsi pembersih untuk onMount.
 */
export function listen(
    channel: string,
    events: string[],
    onEvent: (data: any) => void,
    delay = 300,
): () => void {
    let cancelled = false;
    let stop = () => {};
    let timer: ReturnType<typeof setTimeout> | undefined;

    const fire = (data: any) => {
        if (delay === 0) {
            onEvent(data);
            return;
        }
        clearTimeout(timer);
        timer = setTimeout(() => onEvent(data), delay);
    };

    void import('@/echo').then(({ echo }) => {
        if (cancelled) return;

        const ch = echo().private(channel);
        events.forEach((e) => ch.listen(e, fire));
        stop = () => echo().leave(channel);
    });

    return () => {
        cancelled = true;
        clearTimeout(timer);
        stop();
    };
}
