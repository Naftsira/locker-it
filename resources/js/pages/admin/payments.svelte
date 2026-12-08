<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import { router } from '@inertiajs/svelte';
    import { onMount } from 'svelte';
    import {
        ErrorBanner,
        LockerButton,
        LockerCard,
        LockerInput,
        LockerTable,
        PageHeader,
        ProofModalButton,
        StatusBadge,
    } from '@/components/lockerit';
    import { formatRp, formatWib } from '@/lib/lockerit';
    import { listen } from '@/realtime';

    import { index as paymentsIndex } from '@/routes/admin/payments';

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

    let { payments, page, hasMore, errors = {} }: { payments: P[]; page: number; hasMore: boolean; errors?: Record<string, string> } = $props();

    let rejectingId = $state<number | null>(null);
    let reason = $state('');
    onMount(() =>
        listen('admin', ['.payment.submitted', '.payment.verified', '.payment.rejected'], () =>
            router.reload({ only: ['payments', 'hasMore'] }),
        ),
    );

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

<AppHead title="Verifikasi Pembayaran" />

<div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 lg:p-8">
    <PageHeader
        title="Verifikasi Pembayaran"
        subtitle="Tinjau bukti transfer pelanggan dan setujui atau tolak pembayaran."
        backHref="/admin"
        backLabel="Admin Dashboard"
    >
        {#snippet actions()}
            <StatusBadge
                variant={payments.length > 0 ? 'active' : 'neutral'}
                label={`${payments.length} di halaman ini`}
            />
        {/snippet}
    </PageHeader>

    <ErrorBanner errors={errors} />

    {#if payments.length === 0}
        <LockerCard>
            <p class="text-sm text-[#545454]">Tidak ada pembayaran yang menunggu verifikasi di halaman ini.</p>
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
                        <td class="font-mono text-xs text-[#545454]">{formatWib(p.submitted_at)}</td>
                        <td>
                            <ProofModalButton
                                href={`/admin/payments/${p.id}/proof`}
                                title={`Bukti Pembayaran #${p.booking_id}`}
                            />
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
    {#if page > 1 || hasMore}
        <nav aria-label="Halaman pembayaran">
            {#if page > 1}
                <LockerButton variant="secondary" size="compact" href={paymentsIndex.url({ query: { page: page - 1 } })}>Sebelumnya</LockerButton>
            {/if}
            {#if hasMore}
                <LockerButton variant="secondary" size="compact" href={paymentsIndex.url({ query: { page: page + 1 } })}>Berikutnya</LockerButton>
            {/if}
        </nav>
    {/if}
</div>
