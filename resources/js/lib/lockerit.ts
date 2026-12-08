export type BadgeVariant =
    | 'active'
    | 'secure'
    | 'warning'
    | 'critical'
    | 'neutral';

export const lockerStatusMeta: Record<
    string,
    { label: string; variant: BadgeVariant }
> = {
    AVAILABLE: { label: 'Tersedia', variant: 'secure' },
    RESERVED: { label: 'Dipesan', variant: 'active' },
    PENDING_VERIFICATION: { label: 'Menunggu verifikasi', variant: 'warning' },
    OCCUPIED: { label: 'Terpakai', variant: 'neutral' },
    MAINTENANCE: { label: 'Perawatan', variant: 'warning' },
};

export const bookingStatusMeta: Record<
    string,
    { label: string; variant: BadgeVariant }
> = {
    AWAITING_PAYMENT: { label: 'Menunggu pembayaran', variant: 'warning' },
    AWAITING_VERIFICATION: { label: 'Menunggu verifikasi', variant: 'warning' },
    ACTIVE: { label: 'Sewa aktif', variant: 'active' },
    COMPLETED: { label: 'Selesai', variant: 'neutral' },
    CANCELLED: { label: 'Dibatalkan', variant: 'critical' },
    REJECTED: { label: 'Ditolak', variant: 'critical' },
};

export const paymentStatusMeta: Record<
    string,
    { label: string; variant: BadgeVariant }
> = {
    PENDING: { label: 'Menunggu', variant: 'warning' },
    VERIFIED: { label: 'Terverifikasi', variant: 'secure' },
    REJECTED: { label: 'Ditolak', variant: 'critical' },
};

export const doorStatusMeta: Record<
    string,
    { label: string; variant: BadgeVariant }
> = {
    OPEN: { label: 'TERBUKA', variant: 'active' },
    CLOSED: { label: 'TERKUNCI', variant: 'secure' },
};

export const sizeLabelMap: Record<string, string> = {
    SMALL: 'Kecil',
    MEDIUM: 'Sedang',
    LARGE: 'Besar',
};

export function formatRp(amount: number): string {
    return `Rp${amount.toLocaleString('id-ID')}`;
}

export function formatWib(
    iso: string | null,
    options: {
        dateStyle?: 'short' | 'medium';
        withSuffix?: boolean;
        fallback?: string;
    } = {},
): string {
    if (!iso) return options.fallback ?? '';
    const formatted = new Date(iso).toLocaleString('id-ID', {
        timeZone: 'Asia/Jakarta',
        dateStyle: options.dateStyle ?? 'medium',
        timeStyle: 'short',
    });
    return (options.withSuffix ?? true) ? `${formatted} WIB` : formatted;
}
