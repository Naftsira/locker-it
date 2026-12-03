<script lang="ts">
    import { onMount } from 'svelte';
    import { Link, router } from '@inertiajs/svelte';
    import {
        ErrorBanner,
        LockerButton,
        LockerCard,
        LockerTable,
        PageHeader,
        StatusBadge,
    } from '@/components/lockerit';
    import { bookingStatusMeta, doorStatusMeta, formatRp } from '@/lib/lockerit';
    import { listen } from '@/realtime';

    type Current = {
        id: number;
        status: string;
        duration_hours: number;
        total_price: number;
        start_at: string | null;
        end_at: string | null;
        seconds_remaining: number | null;
        locker: string;
        size: string;
        door: 'OPEN' | 'CLOSED';
        location: string;
    };
    type Row = {
        id: number;
        status: string;
        duration_hours: number;
        total_price: number;
        location: string;
        locker: string;
    };

    let {
        current,
        history,
        userId,
        errors = {},
    }: {
        current: Current | null;
        history: Row[];
        userId: number;
        errors?: Record<string, string>;
    } = $props();

    let left = $state<number | null>(null);

    const hms = $derived.by(() => {
        if (left === null) return '';
        const h = Math.floor(left / 3600);
        const m = Math.floor((left % 3600) / 60);
        const s = left % 60;
        return `${h}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
    });

    const statusText: Record<string, string> = {
        AWAITING_PAYMENT: 'Menunggu pembayaran',
        AWAITING_VERIFICATION: 'Menunggu verifikasi admin',
        ACTIVE: 'Sewa aktif',
        COMPLETED: 'Selesai',
        CANCELLED: 'Dibatalkan',
        REJECTED: 'Ditolak',
    };

    const fmt = (iso: string | null) =>
        iso
            ? new Date(iso).toLocaleString('id-ID', {
            timeZone: 'Asia/Jakarta',
            dateStyle: 'medium',
            timeStyle: 'short',
        }) + ' WIB'
            : '';

    // Hitung mundur dimulai ulang tiap data sewa berganti (termasuk lewat event).
    $effect(() => {
        const start = current?.seconds_remaining ?? null;
        left = start;
        if (start === null) return;

        const t = setInterval(() => {
            if (left !== null && left > 0) left -= 1;
            if (left === 0) {
                clearInterval(t);
                router.reload({ headers: { 'X-Sweep': 'force' } });
            }
        }, 1000);

        return () => clearInterval(t);
    });

    onMount(() =>
        listen(
            `user.${userId}`,
            [
                '.payment.submitted',
                '.payment.verified',
                '.payment.rejected',
                '.booking.expired',
                '.booking.completed',
                '.locker.command',
            ],
            () => router.reload({ only: ['current', 'history'] }),
        ),
    );

    function send(command: 'OPEN' | 'CLOSE') {
        if (!current) return;
        router.post(`/bookings/${current.id}/command`, { command }, { preserveScroll: true });
    }
</script>

<div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 lg:p-8">
    <PageHeader title="Dashboard" subtitle="Pantau sewa aktif, kontrol pintu loker, dan riwayat transaksi.">
        {#snippet actions()}
            <LockerButton variant="secondary" size="compact" href="/bookings">
                Semua booking
            </LockerButton>
            <LockerButton variant="accent" size="compact" href="/lokasi">
                Cari loker
            </LockerButton>
        {/snippet}
    </PageHeader>

    {#if current}
        <LockerCard
            accent
            title={`${current.location}, Loker ${current.locker}`}
            subtitle={`Ukuran ${current.size} • Durasi ${current.duration_hours} jam • Total ${formatRp(current.total_price)}`}
        >
            {#snippet headerRight()}
                <StatusBadge
                    variant={bookingStatusMeta[current.status]?.variant ?? 'neutral'}
                    label={statusText[current.status] ?? current.status}
                />
            {/snippet}

            {#if current.status === 'ACTIVE'}
                <div class="grid gap-6 md:grid-cols-2 md:items-center">
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">
                                Sisa Waktu Sewa
                            </p>
                            <p class="mt-1 inline-block rounded border border-black bg-[#FFE500] px-3 py-1 font-mono text-3xl font-bold tracking-tight text-black lg:text-4xl">
                                {hms}
                            </p>
                        </div>
                        <div class="space-y-1 text-sm text-[#545454]">
                            <p>Mulai: <span class="font-mono text-[#1F1F1F]">{fmt(current.start_at)}</span></p>
                            <p>Berakhir: <span class="font-mono text-[#1F1F1F]">{fmt(current.end_at)}</span></p>
                        </div>
                    </div>

                    <div class="space-y-4 rounded border border-[#E2E2E2] bg-[#F6F6F6] p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">
                                    Status Pintu
                                </p>
                                <div class="mt-1">
                                    <StatusBadge
                                        variant={doorStatusMeta[current.door]?.variant ?? 'neutral'}
                                        label={current.door}
                                    />
                                </div>
                            </div>
                            <Link
                                href="/simul"
                                class="text-sm font-medium text-black underline underline-offset-4 hover:text-[#545454]"
                            >
                                Buka simulasi 3D
                            </Link>
                        </div>

                        <ErrorBanner errors={errors} />

                        <div class="flex flex-col gap-3 sm:flex-row">
                            <LockerButton
                                variant="accent"
                                onclick={() => send('OPEN')}
                                disabled={current.door === 'OPEN'}
                                class="flex-1"
                            >
                                OPEN
                            </LockerButton>
                            <LockerButton
                                variant="secondary"
                                onclick={() => send('CLOSE')}
                                disabled={current.door === 'CLOSED'}
                                class="flex-1 bg-white"
                            >
                                CLOSE
                            </LockerButton>
                        </div>
                    </div>
                </div>
            {:else}
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                    <p class="text-sm text-[#545454]">
                        Booking Anda sedang menunggu penyelesaian pembayaran atau verifikasi admin.
                    </p>
                    <LockerButton variant="accent" size="compact" href={`/bookings/${current.id}`}>
                        Lanjutkan pembayaran / lihat status
                    </LockerButton>
                </div>
            {/if}
        </LockerCard>
    {:else}
        <LockerCard>
            <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                <p class="text-sm text-[#545454]">Tidak ada sewa yang sedang berjalan.</p>
                <LockerButton variant="primary" size="compact" href="/lokasi">
                    Cari loker
                </LockerButton>
            </div>
        </LockerCard>
    {/if}

    <section class="space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-black">Riwayat Terakhir</h2>
            <Link href="/bookings" class="text-sm font-medium text-black underline underline-offset-4 hover:text-[#545454]">
                Semua booking
            </Link>
        </div>

        {#if history.length === 0}
            <LockerCard>
                <p class="text-sm text-[#545454]">Belum ada riwayat.</p>
            </LockerCard>
        {:else}
            <LockerTable>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Lokasi</th>
                        <th>Loker</th>
                        <th>Durasi</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    {#each history as b (b.id)}
                        {@const meta = bookingStatusMeta[b.status]}
                        <tr>
                            <td class="font-mono text-[13px] font-medium">
                                <Link href={`/bookings/${b.id}`} class="underline hover:text-black">
                                    #{b.id}
                                </Link>
                            </td>
                            <td class="font-medium text-black">{b.location}</td>
                            <td class="font-mono text-[13px]">{b.locker}</td>
                            <td class="font-mono text-[13px]">{b.duration_hours} jam</td>
                            <td class="font-mono text-[13px] font-medium text-black">{formatRp(b.total_price)}</td>
                            <td>
                                <StatusBadge
                                    variant={meta?.variant ?? 'neutral'}
                                    label={statusText[b.status] ?? b.status}
                                />
                            </td>
                        </tr>
                    {/each}
                </tbody>
            </LockerTable>
        {/if}
    </section>
</div>
