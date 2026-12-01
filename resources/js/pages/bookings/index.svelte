<script lang="ts">
    type Row = {
        id: number;
        status: string;
        duration_hours: number;
        total_price: number;
        location: string;
        locker: string;
    };

    let { bookings }: { bookings: Row[] } = $props();
</script>

<div class="space-y-4 p-8">
    <a href="/lokasi" class="text-sm underline">← Cari loker</a>
    <h1 class="text-2xl font-bold">Booking saya</h1>

    {#if bookings.length === 0}
        <p class="text-sm opacity-70">Belum ada booking.</p>
    {:else}
        <table class="w-full text-left text-sm">
            <thead>
            <tr class="border-b"><th class="py-2">#</th><th>Lokasi</th><th>Loker</th><th>Durasi</th><th>Total</th><th>Status</th></tr>
            </thead>
            <tbody>
            {#each bookings as b (b.id)}
                <tr class="border-b">
                    <td class="py-2"><a href={`/bookings/${b.id}`} class="font-mono underline">{b.id}</a></td>
                    <td>{b.location}</td>
                    <td class="font-mono">{b.locker}</td>
                    <td>{b.duration_hours} jam</td>
                    <td class="font-mono">Rp{b.total_price.toLocaleString('id-ID')}</td>
                    <td class="font-mono">{b.status}</td>
                </tr>
            {/each}
            </tbody>
        </table>
    {/if}
</div>
