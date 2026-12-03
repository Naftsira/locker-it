<script lang="ts">
    import { onMount } from 'svelte';
    import { router } from '@inertiajs/svelte';
    import { listen } from '@/realtime';

    type Booking = {
        id: number;
        locker_id: number;
        locker: string;
        location: string;
        door: 'OPEN' | 'CLOSED';
    };
    type Sim = { setDoor(open: boolean, instant?: boolean): void; dispose(): void };

    let {
        booking,
        userId,
        errors = {},
    }: { booking: Booking | null; userId: number; errors?: Record<string, string> } = $props();

    let canvas = $state<HTMLCanvasElement>();
    let door = $state<'OPEN' | 'CLOSED'>('CLOSED');
    let sim: Sim | null = null;

    // Sinkron dari database hanya saat props berubah. Jangan membaca `door` di sini,
    // supaya event real-time tidak ditimpa oleh effect ini.
    $effect(() => {
        const fromDb = booking?.door ?? 'CLOSED';
        door = fromDb;
        sim?.setDoor(fromDb === 'OPEN');
    });

    onMount(() => {
        if (!booking || !canvas) return;

        let cancelled = false;

        import('@/simul/scene').then(({ createLockerScene }) => {
            if (cancelled || !canvas) return;
            sim = createLockerScene(canvas);
            sim.setDoor(door === 'OPEN', true);
        });

        // Perintah yang sudah divalidasi database: gerakkan pintu seketika.
        const offCommand = listen(
            `locker.${booking.locker_id}`,
            ['.locker.command'],
            (data) => {
                door = data.door;
                sim?.setDoor(door === 'OPEN');
            },
            0,
        );

        // Sewa selesai: kembali ke dashboard.
        const offDone = listen(`user.${userId}`, ['.booking.completed'], () => router.visit('/dashboard'));

        return () => {
            cancelled = true;
            offCommand();
            offDone();
            sim?.dispose();
            sim = null;
        };
    });

    function send(command: 'OPEN' | 'CLOSE') {
        if (!booking) return;
        router.post(`/bookings/${booking.id}/command`, { command }, { preserveScroll: true });
    }
</script>

<div class="mx-auto max-w-4xl space-y-4 p-8">
    <a href="/dashboard" class="text-sm underline">← Dashboard</a>
    <h1 class="text-2xl font-bold">Simulasi loker</h1>

    {#if booking}
        <p class="text-sm">
            {booking.location}, loker <span class="font-mono">{booking.locker}</span>. Pintu:
            <span class="font-mono font-semibold">{door}</span>
        </p>

        <div class="h-[60vh] overflow-hidden rounded border">
            <canvas bind:this={canvas} class="h-full w-full"></canvas>
        </div>

        {#each Object.values(errors) as msg}<p class="text-sm text-red-500">{msg}</p>{/each}

        <div class="flex gap-3">
            <button
                onclick={() => send('OPEN')}
                disabled={door === 'OPEN'}
                class="h-12 rounded bg-[#FFE500] px-8 font-bold text-black disabled:opacity-40"
            >
                OPEN
            </button>
            <button
                onclick={() => send('CLOSE')}
                disabled={door === 'CLOSED'}
                class="h-12 rounded bg-white px-8 font-bold text-black disabled:opacity-40"
            >
                CLOSE
            </button>
        </div>
        <p class="text-xs opacity-70">Seret untuk memutar, gulir untuk zoom.</p>
    {:else}
        <p class="text-sm">Simulasi hanya tersedia saat kamu punya sewa aktif.</p>
        <a href="/lokasi" class="underline">Cari loker</a>
    {/if}
</div>
