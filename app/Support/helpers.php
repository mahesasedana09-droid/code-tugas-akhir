<?php

if (! function_exists('rupiah')) {
    /** Format angka menjadi Rupiah, contoh 150000 menjadi "Rp150.000". */
    function rupiah(float|int|string|null $value): string
    {
        $value = (float) $value;
        $decimals = floor($value) == $value ? 0 : 2;

        return 'Rp'.number_format($value, $decimals, ',', '.');
    }
}

if (! function_exists('angka')) {
    /** Format angka gaya Indonesia tanpa nol desimal berlebih, contoh 1.5 menjadi "1,5". */
    function angka(float|int|string|null $value, int $maxDecimals = 2): string
    {
        $formatted = number_format((float) $value, $maxDecimals, ',', '.');

        return str_contains($formatted, ',') ? rtrim(rtrim($formatted, '0'), ',') : $formatted;
    }
}

if (! function_exists('wa_admin')) {
    /**
     * Nomor WhatsApp umum untuk tombol "Chat Admin" / "Tanya Admin",
     * yaitu nomor cabang pertama (Central sebagai kantor pusat).
     */
    function wa_admin(): string
    {
        return \App\Models\Outlet::query()->orderBy('id')->value('whatsapp') ?? '6281234567890';
    }
}

if (! function_exists('wa_link')) {
    function wa_link(?string $text = null, ?string $number = null): string
    {
        return 'https://wa.me/'.($number ?? wa_admin()).($text ? '?text='.rawurlencode($text) : '');
    }
}
