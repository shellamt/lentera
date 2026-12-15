<?php

namespace App\Support;

class PrintLogo
{
    private static ?string $cachedDataUri = null;
    private static bool $resolvedDataUri = false;

    /**
     * Resolve absolute path ke file Logo Kota Cirebon untuk lokal maupun DirectAdmin hosting.
     */
    public static function path(): ?string
    {
        $candidates = [
            public_path('images/Logo Kota Cirebon.png'),
            base_path('../public_html/images/Logo Kota Cirebon.png'),
            base_path('../domains/lenteracirebonkota.my.id/public_html/images/Logo Kota Cirebon.png'),
            resource_path('assets/Logo Kota Cirebon.png'),
        ];

        foreach ($candidates as $candidate) {
            if ($candidate && is_file($candidate) && is_readable($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Kembalikan Data URI base64 PNG agar selalu tampil di DomPDF, preview HTML, dan window.print().
     */
    public static function dataUri(): ?string
    {
        if (self::$resolvedDataUri) {
            return self::$cachedDataUri;
        }

        self::$resolvedDataUri = true;
        $path = self::path();

        if ($path === null) {
            return null;
        }

        $content = @file_get_contents($path);
        if ($content === false) {
            return null;
        }

        self::$cachedDataUri = 'data:image/png;base64,' . base64_encode($content);

        return self::$cachedDataUri;
    }
}
