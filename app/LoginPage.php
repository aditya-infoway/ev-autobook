<?php

namespace App;

use Illuminate\Support\Facades\DB;

class LoginPage
{
    public const DEFAULTS = [
        'animation' => 'car', 'start_year' => '2026', 'end_year' => '2027',
        'heading' => 'Need Help? Contact Our Support Team',
        'call_label' => 'Call Support', 'phone' => '+12025550123',
        'email_label' => 'Email Support', 'email' => 'support@example.com',
        'chat_label' => 'WhatsApp', 'whatsapp' => '+12025550123',
        'brand' => 'AutoBook', 'credit' => 'by Aditya Infoway',
        'website' => null, 'copyright' => '© 2026 All Rights Reserved.',
        'company_title' => 'Choose your financial year',
        'company_note' => 'Check the dates beside your company name to open the right year’s accounts.',
        'otp_title' => 'Email OTP Verification',
        'otp_note' => 'Enter the 6-digit code sent to your email. It expires in 5 minutes.',
        'images' => [],
    ];

    public static function settings(): array
    {
        try {
            $json = DB::table('login_page_settings')->where('slot', 'settings')->value('payload');
            return json_decode($json ?? '{}', true) + self::DEFAULTS;
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() !== '42S02') throw $e;
            return self::DEFAULTS;
        }
    }

    public static function url(array $page, string $slot): string
    {
        if (isset($page['images'][$slot])) {
            return route('login.art', [$slot, $page['images'][$slot]['hash']]);
        }
        return asset('assets/img/'.match ($slot) {
            'logo' => 'logo-main.png', 'background' => 'autobook-login.png',
            'role_banner' => 'role-banner.png', 'role_admin' => 'admin.png',
            'role_sales' => 'sales.jpeg', 'role_service' => 'service.png',
            'role_spare' => 'spare.png', 'role_account' => 'account.png',
            'company' => 'company-year.png', 'otp' => 'otp-art.png', 'car' => 'year-car.png', default => '',
        });
    }

    public function image(string $slot, string $hash)
    {
        return DB::transaction(function () use ($slot, $hash) {
            $meta = self::settings()['images'][$slot] ?? null;
            abort_unless($meta && $meta['hash'] === $hash, 404);
            $data = DB::table('login_page_settings')->where('slot', $slot)
                ->orderBy('part')->pluck('payload')->implode('');
            return response($data, 200, [
                'Content-Type' => $meta['mime'],
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'public, max-age=86400',
            ]);
        });
    }
}
