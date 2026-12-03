<script lang="ts">
    import { onMount } from 'svelte';
    import { router } from '@inertiajs/svelte';
    import { listen } from '@/realtime';

    type B = {
        id: number;
        status: string;
        payment_status: string | null;
        duration_hours: number;
        total_price: number;
        start_at: string | null;
        end_at: string | null;
        customer: string;
        email: string;
        location: string;
        locker: string;
    };

    let {
        bookings,
        status,
        page,
        hasMore,
    }: { bookings: B[]; status: string | null; page: number; hasMore: boolean } = $props();

    const filters = [
        'AWAITING_PAYMENT',
        'AWAITING_VERIFICATION',
        'ACTIVE',
        'COMPLETED',
        'CANCELLED',
        'REJECTED',
    ];

    const url = (p: number, s: string | null) =>
        `/admin/bookings?${new URLSearchParams({ ...(s ? { status: s } : {}), page: String(p) })}`;

    const fmt = (iso: string | null) =>
        iso
            ? new Date(iso).toLocaleString('id-ID', {
                timeZone: 'Asia/Jakarta',
                dateStyle: 'short',
                timeStyle: 'short',
            })
            : '-';

    onMount(() =>
        listen(
            'admin',
            [
                '.payment.submitted',
                '.payment.verified',
                '.payment.rejected',
                '.booking.expired',
                '.booking.completed',
                '.locker.status',
            ],
            () => router.reload({ only: ['bookings', 'hasMore'] }),
        ),
    );
</script>

<div class="space-y-4 p-8">
    <a href="/admin" class="text-sm underline">← Admin</a>
    <h1 class="text-2xl font-bold">Booking</h1>

    <div class="flex flex-wrap gap-4 text-sm">
        <a href="/admin/bookings" class={status === null ? 'font-bold underline' : 'underline'}>Semua</a>
        {#each filters as f (f)}
            <a href={url(1, f)} class={status === f ? 'font-bold underline' : 'underline'}>{f}</a>
        {/each}
    </div>

    <table class="w-full text-left text-sm">
        <thead>
        <tr class="border-b">
            <th class="py-2">#</th><th>Pelanggan</th><th>Lokasi</th><th>Loker</th><th>Durasi</th>
            <th>Total</th><th>Booking</th><th>Bayar</th><th>Mulai</th><th>Berakhir</th>
        </tr>
        </thead>
        <tbody>
        {#each bookings as b (b.id)}
            <tr class="border-b align-top">
                <td class="py-2 font-mono">{b.id}</td>
                <td>{b.customer}<br /><span class="text-xs opacity-70">{b.email}</span></td>
                <td>{b.location}</td>
                <td class="font-mono">{b.locker}</td>
                <td>{b.duration_hours} jam</td>
                <td class="font-mono">Rp{b.total_price.toLocaleString('id-ID')}</td>
                <td class="font-mono">{b.status}</td>
                <td class="font-mono">{b.payment_status ?? '-'}</td>
                <td>{fmt(b.start_at)}</td>
                <td>{fmt(b.end_at)}</td>
            </tr>
        {/each}
        </tbody>
    </table>

    {#if bookings.length === 0}<p class="text-sm opacity-70">Tidak ada booking.</p>{/if}

    <div class="flex gap-6 text-sm">
        {#if page > 1}<a href={url(page - 1, status)} class="underline">← Sebelumnya</a>{/if}
        <span>Halaman {page}</span>
        {#if hasMore}<a href={url(page + 1, status)} class="underline">Berikutnya →</a>{/if}
    </div>
</div>
