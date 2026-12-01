<script lang="ts">
    import { router } from '@inertiajs/svelte';
    import { onMount } from 'svelte';

    type P = {
        id: number;
        booking_id: number;
        amount: number;
        reference: string | null;
        submitted_at: string;
        customer: string;
        email: string;
        location: string;
        locker: string;
        duration_hours: number;
    };

    let { payments, errors = {} }: { payments: P[]; errors?: Record<string, string> } = $props();

    let rejectingId = $state<number | null>(null);
    let reason = $state('');
    onMount(() => {
        let leave = () => {};

        import('@/echo').then(({ echo }) => {
            echo()
                .private('admin')
                .listen('.payment.submitted', () => router.reload({ only: ['payments'] }));
            leave = () => echo().leave('admin');
        });

        return () => leave();
    });

    const fmt = (iso: string) =>
        new Date(iso).toLocaleString('id-ID', {
            timeZone: 'Asia/Jakarta',
            dateStyle: 'medium',
            timeStyle: 'short',
        }) + ' WIB';

    function approve(p: P) {
        router.post(`/admin/payments/${p.id}/review`, { approve: true }, { preserveScroll: true });
    }

    function reject(p: P) {
        router.post(
            `/admin/payments/${p.id}/review`,
            { approve: false, reason },
            {
                preserveScroll: true,
                onSuccess: () => {
                    rejectingId = null;
                    reason = '';
                },
            },
        );
    }
</script>

<div class="space-y-4 p-8">
    <a href="/admin" class="text-sm underline">← Admin</a>
    <h1 class="text-2xl font-bold">Verifikasi pembayaran</h1>

    {#each Object.values(errors) as msg}<p class="text-sm text-red-500">{msg}</p>{/each}

    {#if payments.length === 0}
        <p class="text-sm opacity-70">Tidak ada pembayaran yang menunggu verifikasi.</p>
    {:else}
        <table class="w-full text-left text-sm">
            <thead>
            <tr class="border-b">
                <th class="py-2">Booking</th><th>Pelanggan</th><th>Loker</th><th>Durasi</th>
                <th>Nominal</th><th>Referensi</th><th>Dikirim</th><th>Bukti</th><th></th>
            </tr>
            </thead>
            <tbody>
            {#each payments as p (p.id)}
                <tr class="border-b align-top">
                    <td class="py-2 font-mono">#{p.booking_id}</td>
                    <td>{p.customer}<br /><span class="text-xs opacity-70">{p.email}</span></td>
                    <td>{p.location}<br /><span class="font-mono">{p.locker}</span></td>
                    <td>{p.duration_hours} jam</td>
                    <td class="font-mono">Rp{p.amount.toLocaleString('id-ID')}</td>
                    <td class="font-mono">{p.reference ?? '-'}</td>
                    <td>{fmt(p.submitted_at)}</td>
                    <td><a href={`/admin/payments/${p.id}/proof`} target="_blank" class="underline">Lihat bukti</a></td>
                    <td class="space-x-4">
                        <button class="underline" onclick={() => approve(p)}>Setujui</button>
                        <button class="underline" onclick={() => (rejectingId = p.id)}>Tolak</button>
                    </td>
                </tr>
                {#if rejectingId === p.id}
                    <tr class="border-b">
                        <td colspan="9" class="space-y-2 py-3">
                            <input
                                bind:value={reason}
                                placeholder="Alasan penolakan (wajib)"
                                class="h-12 w-full max-w-lg rounded border px-3"
                            />
                            <div class="space-x-4">
                                <button class="underline" onclick={() => reject(p)}>Kirim penolakan</button>
                                <button class="underline" onclick={() => (rejectingId = null)}>Batal</button>
                            </div>
                        </td>
                    </tr>
                {/if}
            {/each}
            </tbody>
        </table>
    {/if}
</div>
