<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Build wa.me link (no server-side API key required).
 */
function mideye_whatsapp_link(string $e164WithoutPlus, string $message): string
{
    $digits = preg_replace('/\D/', '', $e164WithoutPlus);
    return 'https://wa.me/' . $digits . '?text=' . rawurlencode($message);
}

function mideye_whatsapp_business_link(string $message): string
{
    return mideye_whatsapp_link(MIDYEYE_WHATSAPP_BUSINESS, $message);
}

function mideye_whatsapp_booking_message(array $b): string
{
    return sprintf(
        "MidEye Travel — NEW BOOKING\nRef: %s\n%s → %s\nDate: %s | Seat: %s | %s\nAmount: %s %s | Payment: %s (%s)\nCustomer phone: %s",
        $b['booking_ref'] ?? '',
        $b['from_city'] ?? '',
        $b['to_city'] ?? '',
        $b['travel_date'] ?? '',
        $b['seat_no'] ?? '',
        $b['transport_type'] ?? '',
        $b['price'] ?? '',
        $b['currency'] ?? 'USD',
        $b['payment_method'] ?? '',
        $b['payment_status'] ?? '',
        $b['phone'] ?? ''
    );
}

function mideye_whatsapp_cargo_message(array $c): string
{
    return sprintf(
        "MidEye Cargo — %s\nTracking: %s\n%s → %s\nWeight: %s kg | Price: %s %s\nSender: %s | Receiver: %s (%s)\nStatus: %s | Location: %s\nPayment: %s (%s)",
        $c['event'] ?? 'Update',
        $c['tracking_no'] ?? '',
        $c['from_city'] ?? '',
        $c['to_city'] ?? '',
        $c['weight'] ?? '',
        $c['price'] ?? '',
        $c['currency'] ?? 'USD',
        $c['sender_name'] ?? '',
        $c['receiver_name'] ?? '',
        $c['receiver_phone'] ?? '',
        $c['status'] ?? '',
        $c['current_location'] ?? '',
        $c['payment_method'] ?? '',
        $c['payment_status'] ?? ''
    );
}
