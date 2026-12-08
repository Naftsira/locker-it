<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import AppLogoIcon from '@/components/AppLogoIcon.svelte';
    import { LockerButton, LockerCard, StatusBadge } from '@/components/lockerit';
    import type { BadgeVariant } from '@/lib/lockerit';
    import { toUrl } from '@/lib/utils';
    import { dashboard, login } from '@/routes';

    let { status }: { status: number } = $props();

    type ErrorCopy = {
        badge: string;
        variant: BadgeVariant;
        title: string;
        description: string;
    };

    const meta: Record<number, ErrorCopy> = {
        403: {
            badge: 'AKSES DITOLAK',
            variant: 'critical',
            title: 'Anda tidak memiliki izin ke halaman ini.',
            description:
                'Halaman atau tindakan ini dibatasi untuk peran akun tertentu. Gunakan akun yang sesuai atau kembali ke dashboard utama.',
        },
        404: {
            badge: 'TIDAK DITEMUKAN',
            variant: 'warning',
            title: 'Halaman atau data tidak ditemukan.',
            description:
                'Alamat yang Anda tuju mungkin sudah dipindahkan, dihapus, atau salah ketik.',
        },
        419: {
            badge: 'SESI KEDALUWARSA',
            variant: 'warning',
            title: 'Sesi halaman telah habis.',
            description:
                'Demi keamanan, sesi formulir Anda sudah berakhir. Muat ulang halaman lalu coba kirim ulang permintaan Anda.',
        },
        429: {
            badge: 'TERLALU BANYAK PERMINTAAN',
            variant: 'warning',
            title: 'Permintaan Anda terlalu cepat.',
            description:
                'Sistem membatasi frekuensi permintaan untuk menjaga kestabilan layanan. Tunggu beberapa saat lalu coba lagi.',
        },
        500: {
            badge: 'GANGGUAN SERVER',
            variant: 'critical',
            title: 'Terjadi kesalahan pada server.',
            description:
                'Sistem sedang mengalami gangguan internal. Silakan coba beberapa saat lagi.',
        },
        503: {
            badge: 'PEMELIHARAAN',
            variant: 'neutral',
            title: 'Layanan sedang dalam pemeliharaan.',
            description:
                'Kami sedang melakukan pembaruan sistem. Silakan kembali beberapa saat lagi.',
        },
    };

    const info = $derived<ErrorCopy>(
        meta[status] ?? {
            badge: `HTTP ${status}`,
            variant: 'neutral',
            title: 'Terjadi kesalahan.',
            description: 'Permintaan tidak dapat diproses saat ini. Silakan kembali ke halaman utama.',
        },
    );

    const user = $derived(page.props.auth?.user);
    const homeHref = $derived(
        user ? (user.role === 'admin' ? '/admin' : toUrl(dashboard())) : '/',
    );
    const homeLabel = $derived(
        user ? (user.role === 'admin' ? 'Admin Dashboard' : 'Buka Dashboard') : 'Ke Beranda',
    );
</script>

<AppHead title={`${status} - ${info.title}`} />

<div class="flex min-h-screen flex-col bg-[#F6F6F6] text-[#1F1F1F]">
    <header class="border-b border-[#E2E2E2] bg-white">
        <div class="mx-auto flex h-16 max-w-[1440px] items-center justify-between px-4 lg:px-8">
            <Link href={homeHref} class="flex items-center gap-2.5">
                <span class="flex size-8 items-center justify-center rounded bg-black text-[#FFE500]">
                    <AppLogoIcon class="size-5" />
                </span>
                <span class="text-base font-bold tracking-tight text-black">LockerIt</span>
            </Link>

            <nav class="flex items-center gap-3">
                {#if user}
                    <LockerButton variant="accent" size="compact" href={homeHref}>
                        {homeLabel}
                    </LockerButton>
                {:else}
                    <LockerButton variant="primary" size="compact" href={toUrl(login())}>
                        Log in
                    </LockerButton>
                {/if}
            </nav>
        </div>
    </header>

    <main class="mx-auto flex w-full max-w-2xl flex-1 items-center px-4 py-12 lg:px-8">
        <LockerCard accent class="w-full">
            <div class="space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span
                        class="inline-block rounded border border-black bg-[#FFE500] px-3 py-1 font-mono text-3xl font-bold tracking-tight text-black lg:text-4xl"
                    >
                        {status}
                    </span>
                    <StatusBadge variant={info.variant} label={info.badge} />
                </div>

                <div class="space-y-2">
                    <h1 class="text-2xl font-bold tracking-[-0.015em] text-black lg:text-3xl">
                        {info.title}
                    </h1>
                    <p class="text-sm leading-relaxed text-[#545454] lg:text-base">
                        {info.description}
                    </p>
                </div>

                <div class="flex flex-col gap-3 border-t border-[#E2E2E2] pt-5 sm:flex-row">
                    {#if status === 419}
                        <LockerButton variant="accent" onclick={() => window.location.reload()}>
                            Muat Ulang Halaman
                        </LockerButton>
                    {:else}
                        <LockerButton variant="accent" href={homeHref}>
                            {homeLabel}
                        </LockerButton>
                    {/if}
                    <LockerButton variant="secondary" onclick={() => window.history.back()}>
                        Kembali
                    </LockerButton>
                </div>
            </div>
        </LockerCard>
    </main>
</div>
