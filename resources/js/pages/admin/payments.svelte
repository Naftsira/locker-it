<script lang="ts">
    import { router } from '@inertiajs/svelte';
    import { onMount } from 'svelte';
    import {
        ErrorBanner,
        LockerButton,
        LockerCard,
        LockerInput,
        LockerTable,
        PageHeader,
        StatusBadge,
    } from '@/components/lockerit';
    import { formatRp } from '@/lib/lockerit';
    import { listen } from '@/realtime';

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
    onMount(() =>
        listen('admin', ['.payment.submitted', '.payment.verified', '.payment.rejected'], () =>
            router.reload({ only: ['payments'] }),
        ),
    );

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

<div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 lg:p-8">
    <PageHeader
        title="Verifikasi Pembayaran"
        subtitle="Tinjau bukti transfer pelanggan dan setujui atau tolak pembayaran."
        backHref="/admin"
        backLabel="Admin Dashboard"
    >
        {#snippet actions()}
            <StatusBadge
                variant={payments.length > 0 ? 'warning' : 'neutral'}
                label={`${payments.length} menunggu`}
            />
        {/snippet}
    </PageHeader>

    <ErrorBanner errors={errors} />

    {#if payments.length === 0}
        <LockerCard>
            <p class="text-sm text-[#545454]">Tidak ada pembayaran yang menunggu verifikasi.</p>
        </LockerCard>
    {:else}
        <LockerTable>
            <thead>
                <tr>
                    <th>Booking</th>
                    <th>Pelanggan</th>
                    <th>Loker</th>
                    <th>Durasi</th>
                    <th>Nominal</th>
                    <th>Referensi</th>
                    <th>Dikirim</th>
                    <th>Bukti</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {#each payments as p (p.id)}
                    <tr>
                        <td class="font-mono text-[13px] font-semibold text-black">#{p.booking_id}</td>
                        <td>
                            <div class="font-medium text-black">{p.customer}</div>
                            <div class="text-xs text-[#545454]">{p.email}</div>
                        </td>
                        <td>
                            <div class="text-black">{p.location}</div>
                            <div class="font-mono text-xs text-[#545454]">{p.locker}</div>
                        </td>
                        <td class="font-mono text-[13px]">{p.duration_hours} jam</td>
                        <td class="font-mono text-[13px] font-semibold text-black">{formatRp(p.amount)}</td>
                        <td class="font-mono text-[13px]">{p.reference ?? '-'}</td>
                        <td class="font-mono text-xs text-[#545454]">{fmt(p.submitted_at)}</td>
                        <td>
                            <a
                                href={`/admin/payments/${p.id}/proof`}
                                target="_blank"
                                rel="noopener noreferrer"
                                class="text-sm font-medium text-black underline underline-offset-4 hover:text-[#545454]"
                            >
                                Lihat bukti
                            </a>
                        </td>
                        <td class="text-right">
                            <div class="inline-flex items-center gap-2">
                                <LockerButton variant="accent" size="compact" onclick={() => approve(p)}>
                                    Setujui
                                </LockerButton>
                                <LockerButton
                                    variant="destructive"
                                    size="compact"
                                    onclick={() => (rejectingId = p.id)}
                                >
                                    Tolak
                                </LockerButton>
                            </div>
                        </td>
                    </tr>
                    {#if rejectingId === p.id}
                        <tr class="bg-[#F6F6F6] hover:bg-[#F6F6F6]">
                            <td colspan="9">
                                <div class="flex flex-col gap-3 py-1 sm:flex-row sm:items-center">
                                    <LockerInput
                                        bind:value={reason}
                                        placeholder="Alasan penolakan (wajib)"
                                        class="max-w-lg"
                                    />
                                    <div class="flex items-center gap-2">
                                        <LockerButton
                                            variant="destructive"
                                            size="compact"
                                            onclick={() => reject(p)}
                                        >
                                            Kirim penolakan
                                        </LockerButton>
                                        <LockerButton
                                            variant="secondary"
                                            size="compact"
                                            onclick={() => (rejectingId = null)}
                                        >
                                            Batal
                                        </LockerButton>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    {/if}
                {/each}
            </tbody>
        </LockerTable>
    {/if}
</div>
