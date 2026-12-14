<?php

namespace App\Support;

/**
 * Helper statis (read-only) untuk membaca data terpusat dari config/site.php.
 * Tidak menggunakan database maupun Eloquent model.
 */
class Site
{
    public static function all(): array
    {
        return config('site', []);
    }

    public static function company(?string $key = null, mixed $default = null): mixed
    {
        return $key ? config("site.company.{$key}", $default) : config('site.company', []);
    }

    public static function contact(?string $key = null, mixed $default = null): mixed
    {
        return $key ? config("site.contact.{$key}", $default) : config('site.contact', []);
    }

    /**
     * Hitung otomatis jumlah tahun pengalaman sejak 1971.
     */
    public static function experienceYears(): int
    {
        $founded = (int) config('site.company.founded_year', 1971);
        $current = (int) date('Y');

        return max(1, $current - $founded);
    }

    /**
     * Cek apakah suatu nilai masih berupa placeholder [ISI].
     */
    public static function isPlaceholder(?string $value): bool
    {
        if ($value === null || trim($value) === '') {
            return true;
        }

        return str_contains($value, '[ISI]');
    }

    /**
     * Bangun tautan WhatsApp (wa.me) dengan teks pesan otomatis.
     */
    public static function whatsappUrl(?string $message = null): string
    {
        $rawNumber = (string) config('site.contact.whatsapp_number', '[ISI]');
        $text = $message ?? (string) config('site.contact.whatsapp_default_message', '');

        $target = self::isPlaceholder($rawNumber)
            ? '[NOMOR_WA]'
            : preg_replace('/[^0-9]/', '', $rawNumber);

        return 'https://wa.me/' . $target . '?text=' . rawurlencode($text);
    }

    /**
     * Bangun tautan WhatsApp khusus pertanyaan produk.
     */
    public static function productWhatsappUrl(string $productName): string
    {
        $companyName = (string) config('site.company.name', 'PT SEMARANG MAKMUR');
        $message = "Halo {$companyName}, saya tertarik dengan produk *{$productName}*. Mohon informasi spesifikasi, ketersediaan stok, dan penawaran harganya. Terima kasih.";

        return self::whatsappUrl($message);
    }

    public static function phoneHref(): string
    {
        return 'tel:' . config('site.contact.phone_href', '+62247604285');
    }

    public static function mailtoUrl(?string $subject = null, ?string $body = null): string
    {
        $email = (string) config('site.contact.email', '[ISI]');
        $recipient = self::isPlaceholder($email) ? '' : trim($email);
        $params = [];

        if ($subject) {
            $params[] = 'subject=' . rawurlencode($subject);
        }
        if ($body) {
            $params[] = 'body=' . rawurlencode($body);
        }

        return 'mailto:' . $recipient . (count($params) ? '?' . implode('&', $params) : '');
    }

    public static function products(): array
    {
        return config('site.products', []);
    }

    public static function featuredProducts(): array
    {
        return array_values(array_filter(
            self::products(),
            fn (array $item) => ! empty($item['featured'])
        ));
    }

    public static function findProductBySlug(string $slug): ?array
    {
        foreach (self::products() as $product) {
            if (($product['slug'] ?? null) === $slug) {
                return $product;
            }
        }

        return null;
    }

    public static function relatedProducts(string $currentSlug, int $limit = 3): array
    {
        $others = array_values(array_filter(
            self::products(),
            fn (array $item) => ($item['slug'] ?? null) !== $currentSlug
        ));

        return array_slice($others, 0, $limit);
    }

    public static function articles(): array
    {
        return config('site.articles', []);
    }

    public static function findArticleBySlug(string $slug): ?array
    {
        foreach (self::articles() as $article) {
            if (($article['slug'] ?? null) === $slug) {
                return $article;
            }
        }

        return null;
    }

    public static function otherArticles(string $currentSlug): array
    {
        return array_values(array_filter(
            self::articles(),
            fn (array $item) => ($item['slug'] ?? null) !== $currentSlug
        ));
    }
}
