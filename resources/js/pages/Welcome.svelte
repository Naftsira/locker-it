<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import AppLogoIcon from '@/components/AppLogoIcon.svelte';
    import { LockerButton, LockerCard, StatusBadge } from '@/components/lockerit';
    import { toUrl } from '@/lib/utils';
    import { dashboard, login, register } from '@/routes';

    const auth = $derived(page.props.auth);
    const isAdmin = $derived(auth.user?.role === 'admin');
    const homeHref = $derived(isAdmin ? '/admin' : toUrl(dashboard()));
</script>

<AppHead title="LockerIt - Smart Locker Rental" />

<div class="min-h-screen bg-[#F6F6F6] text-[#1F1F1F]">
    <header class="border-b border-[#E2E2E2] bg-white">
        <div class="mx-auto flex h-16 max-w-[1440px] items-center justify-between px-4 lg:px-8">
            <Link href="/" class="flex items-center gap-2.5">
                <span class="flex size-8 items-center justify-center rounded bg-black text-[#FFE500]">
                    <AppLogoIcon class="size-5" />
                </span>
                <span class="text-base font-bold tracking-tight text-black">LockerIt</span>
            </Link>

            <nav class="flex items-center gap-3">
                {#if auth.user}
                    <LockerButton variant="accent" size="compact" href={homeHref}>
                        {isAdmin ? 'Admin Dashboard' : 'Dashboard'}
                    </LockerButton>
                {:else}
                    <LockerButton variant="ghost" size="compact" href={toUrl(login())}>
                        Log in
                    </LockerButton>
                    <LockerButton variant="primary" size="compact" href={toUrl(register())}>
                        Register
                    </LockerButton>
                {/if}
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-[1440px] px-4 py-12 lg:px-8 lg:py-20">
        <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
            <div class="space-y-6 lg:col-span-7">
                <StatusBadge variant="active" label="REAL-TIME SMART LOCKER" />
                <h1 class="text-4xl font-bold tracking-[-0.02em] text-black lg:text-[56px] lg:leading-[64px]">
                    Penyewaan loker pintar dengan kontrol pintu langsung.
                </h1>
                <p class="max-w-xl text-base leading-relaxed text-[#545454] lg:text-lg">
                    Temukan lokasi loker terdekat di peta, pesan unit secara instan, bayar dengan QRIS, dan kendalikan kunci pintu langsung dari dashboard atau simulasi 3D.
                </p>
                <div class="flex flex-col gap-3 sm:flex-row">
                    {#if auth.user}
                        <LockerButton variant="accent" href={homeHref}>
                            {isAdmin ? 'Buka Admin Dashboard' : 'Buka Dashboard'}
                        </LockerButton>
                        {#if !isAdmin}
                            <LockerButton variant="secondary" href="/lokasi">
                                Cari Lokasi Loker
                            </LockerButton>
                        {/if}
                    {:else}
                        <LockerButton variant="accent" href={toUrl(register())}>
                            Mulai Sewa Sekarang
                        </LockerButton>
                        <LockerButton variant="secondary" href={toUrl(login())}>
                            Masuk ke Akun
                        </LockerButton>
                    {/if}
                </div>
            </div>

            <div class="lg:col-span-5">
                <LockerCard title="Alur Operasional">
                    <ol class="space-y-4 text-sm">
                        <li class="flex items-start gap-3 border-b border-[#E2E2E2] pb-3">
                            <span class="font-mono text-xs font-bold text-black">01</span>
                            <div>
                                <p class="font-semibold text-black">Pilih Lokasi & Unit</p>
                                <p class="text-[#545454]">Pantau ketersediaan loker real-time di peta interaktif.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3 border-b border-[#E2E2E2] pb-3">
                            <span class="font-mono text-xs font-bold text-black">02</span>
                            <div>
                                <p class="font-semibold text-black">Bayar & Verifikasi</p>
                                <p class="text-[#545454]">Unggah bukti pembayaran QRIS dengan hitung mundur otomatis.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="font-mono text-xs font-bold text-black">03</span>
                            <div>
                                <p class="font-semibold text-black">Kontrol Pintu 3D</p>
                                <p class="text-[#545454]">Kirim perintah OPEN/CLOSE langsung ke unit loker Anda.</p>
                            </div>
                        </li>
                    </ol>
                </LockerCard>
            </div>
        </div>
    </main>
</div>
