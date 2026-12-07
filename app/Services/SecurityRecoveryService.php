<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Restores defaced site settings to known-good Airlangga Travel defaults
 * and clears stale database sessions during post-incident recovery.
 */
class SecurityRecoveryService
{
    /**
     * Known-good default values for site settings restored if defacement is detected.
     *
     * @return array<string, string>
     */
    public static function cleanDefaults(): array
    {
        return [
            'site_name' => 'Airlangga Travel',
            'site_tagline' => 'Solusi Perjalanan Wisata, Umrah & Tiket Terpercaya #1',
            'whatsapp_number' => '6281233020117',
            'footer_whatsapp_display' => '+62 895-8053-15185',
            'whatsapp_message' => 'Halo Airlangga Travel, saya ingin konsultasi paket wisata',
            'phone' => '(031) 8945-1234',
            'email' => 'tourmice@airlanggatravel.com',
            'address' => 'Plaza Unair Kampus C, Mulyorejo, Kec. Mulyorejo, Surabaya, Jawa Timur 60115',
            'google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=Plaza+Unair+Kampus+C+Mulyorejo+Surabaya',
            'footer_company_name' => 'PT. Airlangga Global Traveling',
            'footer_parent_company' => 'PT Dharma Putra Airlangga',
            'footer_parent_url' => 'https://dpacorp.id',
            'footer_description' => 'Solusi perjalanan tour domestik, internasional, penyelenggara resmi Umrah & Hajj Plus, tiket & sewa armada terpercaya di Indonesia.',
            'instagram_username' => '@airlanggatravel_',
            'instagram_url' => 'https://www.instagram.com/airlanggatravel_/',
            'footer_legality_1' => '✓ Izin PPIU Kemenag No. 420/2021',
            'footer_legality_2' => '✓ Anggota Resmi ASITA',
            'about_company' => 'Airlangga Travel berdiri sejak tahun 2011 sebagai penyedia layanan tour & travel terkemuka di Indonesia. Kami melayani ribuan wisatawan domestik, mancanegara, serta jamaah ibadah Umrah & Hajj Plus dengan standar pelayanan profesional bintang lima.',
            'vision' => 'Menjadi perusahaan tour, travel, tiket, dan penyelenggara Umrah terpercaya yang memberikan kemudahan, keamanan, dan kebahagiaan bagi setiap pelanggan.',
            'mission' => 'Memberikan layanan perjalanan berkualitas tinggi, jaringan kemitraan maskapai & hotel terbaik, transaksi cepat via WhatsApp, serta pendampingan 24 jam.',
        ];
    }

    /**
     * Restore only settings that match defacement markers or corrupted values.
     *
     * @return int Number of settings restored.
     */
    public function recoverDefacedSettings(): int
    {
        if (! Schema::hasTable('site_settings')) {
            return 0;
        }

        $defaults = self::cleanDefaults();
        $restored = 0;

        foreach (SiteSetting::all() as $setting) {
            $value = (string) $setting->value;

            if ($this->isDefacedValue($setting->key, $value)) {
                $replacement = $defaults[$setting->key] ?? '';
                $setting->update(['value' => $replacement]);
                $restored++;
            }
        }

        return $restored;
    }

    /**
     * Invalidate all stored database sessions so unauthorized sessions are terminated.
     */
    public function invalidateAllDatabaseSessions(): void
    {
        if (config('session.driver') === 'database' && Schema::hasTable('sessions')) {
            DB::table('sessions')->delete();
        }
    }

    private function isDefacedValue(string $key, string $value): bool
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            return false;
        }

        if (preg_match('/hacked\s*by|dar_xploit/i', $trimmed) === 1) {
            return true;
        }

        return match ($key) {
            'whatsapp_number', 'footer_whatsapp_display' => strlen(preg_replace('/\D/', '', $trimmed) ?? '') < 8,
            'phone' => strlen(preg_replace('/\D/', '', $trimmed) ?? '') < 6,
            'google_maps_url', 'footer_parent_url', 'instagram_url' => preg_match('#^https?://#i', $trimmed) !== 1,
            default => false,
        };
    }
}
