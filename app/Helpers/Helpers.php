<?php

use App\Models\Log;
use Illuminate\Support\Facades\Auth;

if (!function_exists('log_new')) {
    function log_new($log_msg)
    {
        Log::create([
            'log' => $log_msg,
            'user_id' => Auth::check() ? Auth::user()->id : null,
        ]);
    }
}

if (!function_exists('format_gbp')) {
    function format_gbp($pence, bool $includeDecimals = true): string
    {
        $pounds = ((int) $pence) / 100;
        return '£' . number_format($pounds, $includeDecimals ? 2 : 0);
    }
}

if (!function_exists('normalize_uk_phone')) {
    function normalize_uk_phone(?string $phone): string
    {
        if (!$phone) {
            return '';
        }
        $digits = preg_replace('/[^\d]/', '', $phone);
        if (str_starts_with($digits, '44') && strlen($digits) >= 12) {
            return '+' . $digits;
        }
        if (str_starts_with($digits, '0') && strlen($digits) === 11) {
            return '+44' . substr($digits, 1);
        }
        return '+' . $digits;
    }
}

if (!function_exists('whatsapp_url')) {
    function whatsapp_url(?string $phone, string $message = ''): string
    {
        $normalized = preg_replace('/[^\d]/', '', normalize_uk_phone($phone ?: '+447450031259'));
        $query = $message ? '?text=' . urlencode($message) : '';
        return "https://wa.me/{$normalized}{$query}";
    }
}
