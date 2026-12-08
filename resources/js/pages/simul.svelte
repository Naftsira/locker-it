<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import { onMount } from 'svelte';
    import { router } from '@inertiajs/svelte';
    import {
        ErrorBanner,
        LockerButton,
        LockerCard,
        PageHeader,
        StatusBadge,
    } from '@/components/lockerit';
    import { doorStatusMeta } from '@/lib/lockerit';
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

<AppHead title="Simulasi Loker" />

<div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 lg:p-8">
    <PageHeader
        title="Simulasi Loker 3D"
        subtitle={booking ? `${booking.location}, Loker ${booking.locker}` : 'Kontrol visual pintu loker secara real-time'}
        backHref="/dashboard"
        backLabel="Dashboard"
    >
        {#snippet actions()}
            {#if booking}
                <StatusBadge
                    variant={doorStatusMeta[door]?.variant ?? 'neutral'}
                    label={`Pintu: ${door}`}
                />
            {/if}
        {/snippet}
    </PageHeader>

    {#if booking}
        <LockerCard noPadding>
            <div class="h-[60vh] w-full overflow-hidden rounded-t bg-white">
                <canvas bind:this={canvas} class="h-full w-full"></canvas>
            </div>
            <div class="flex flex-col gap-4 border-t border-[#E2E2E2] p-4 sm:flex-row sm:items-center sm:justify-between lg:px-6">
                <p class="text-xs text-[#545454]">
                    Seret untuk memutar, gulir untuk zoom. Pintu bergerak sesuai status server.
                </p>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <LockerButton
                        variant="accent"
                        onclick={() => send('OPEN')}
                        disabled={door === 'OPEN'}
                    >
                        OPEN
                    </LockerButton>
                    <LockerButton
                        variant="secondary"
                        onclick={() => send('CLOSE')}
                        disabled={door === 'CLOSED'}
                    >
                        CLOSE
                    </LockerButton>
                </div>
            </div>
        </LockerCard>

        <ErrorBanner errors={errors} />
    {:else}
        <LockerCard>
            <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                <p class="text-sm text-[#545454]">
                    Simulasi hanya tersedia saat kamu punya sewa aktif.
                </p>
                <LockerButton variant="primary" size="compact" href="/lokasi">
                    Cari loker
                </LockerButton>
            </div>
        </LockerCard>
    {/if}
</div>
