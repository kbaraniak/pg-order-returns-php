<?php

namespace App\Services;

use App\Mail\SystemEventMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class DomainEventNotifier
{
    public static function notifyOrderConfirmation(string $orderId): void
    {
        self::notifyOrderParties(
            $orderId,
            'Potwierdzenie zamówienia',
            'Nowe zamówienie zostało utworzone.',
            ['Zamówienie' => self::orderNumber($orderId)]
        );
    }

    public static function notifyPaymentReceived(string $orderId): void
    {
        self::notifySeller(
            $orderId,
            'Płatność otrzymana',
            'Płatność dla zamówienia została oznaczona jako opłacona.',
            ['Zamówienie' => self::orderNumber($orderId)]
        );
    }

    public static function notifyShipmentDispatched(string $orderId): void
    {
        self::notifyOrderParties(
            $orderId,
            'Wysyłka nadana',
            'Przesyłka dla zamówienia została nadana.',
            ['Zamówienie' => self::orderNumber($orderId)]
        );
    }

    public static function notifyComplaintFiled(string $orderId): void
    {
        self::notifyOrderParties(
            $orderId,
            'Nowa reklamacja/zwrot',
            'Do zamówienia zostało dodane nowe zgłoszenie.',
            ['Zamówienie' => self::orderNumber($orderId)]
        );
    }

    public static function notifyComplaintResolved(string $orderId, string $decision): void
    {
        self::notifyOrderParties(
            $orderId,
            'Reklamacja została rozstrzygnięta',
            'Administrator zakończył proces arbitrażu reklamacji/zwrotu.',
            [
                'Zamówienie' => self::orderNumber($orderId),
                'Decyzja' => $decision,
            ]
        );
    }

    protected static function notifyOrderParties(string $orderId, string $subject, string $body, array $meta): void
    {
        $emails = self::orderPartyEmails($orderId);

        foreach ($emails as $email) {
            self::queueMail($email, $subject, $body, $meta);
        }
    }

    protected static function notifySeller(string $orderId, string $subject, string $body, array $meta): void
    {
        $emails = self::orderPartyEmails($orderId);
        if (isset($emails['seller'])) {
            self::queueMail($emails['seller'], $subject, $body, $meta);
        }
    }

    protected static function queueMail(?string $email, string $subject, string $body, array $meta): void
    {
        if (! $email || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        Mail::to($email)->queue(new SystemEventMail(
            subjectLine: $subject,
            headline: $subject,
            messageBody: $body,
            meta: $meta
        ));
    }

    protected static function orderPartyEmails(string $orderId): array
    {
        $row = DB::table('zamowienia as z')
            ->select(
                'kd.email as customer_email',
                'sd.email as seller_email'
            )
            ->leftJoin('klienci as k', 'z.klient_id', '=', 'k.id')
            ->leftJoin('dane_kontaktowe as kd', 'k.dane_kontaktowe_id', '=', 'kd.id')
            ->leftJoin('sprzedawcy as s', 'z.sprzedawca_id', '=', 's.id')
            ->leftJoin('dane_kontaktowe as sd', 's.dane_kontaktowe_id', '=', 'sd.id')
            ->where('z.id', $orderId)
            ->first();

        return [
            'customer' => $row->customer_email ?? null,
            'seller' => $row->seller_email ?? null,
        ];
    }

    protected static function orderNumber(string $orderId): string
    {
        return (string) (DB::table('zamowienia')->where('id', $orderId)->value('numer_zamowienia') ?? $orderId);
    }
}
