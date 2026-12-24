<?php

namespace App\Support;

/**
 * Minimal user agent parser, used to label browser sessions.
 */
final readonly class UserAgent
{
    /** Order matters: most browsers also include the names of others. */
    private const array BROWSERS = [
        'Edge' => '/Edg(e|A|iOS)?\//i',
        'Opera' => '/OPR\/|Opera/i',
        'Samsung Internet' => '/SamsungBrowser/i',
        'Firefox' => '/Firefox|FxiOS/i',
        'Chrome' => '/Chrome|CriOS/i',
        'Safari' => '/Safari/i',
    ];

    /** Order matters: iOS devices report "like Mac OS X", Android reports "Linux". */
    private const array PLATFORMS = [
        'iPadOS' => '/iPad/i',
        'iOS' => '/iPhone|iPod/i',
        'Android' => '/Android/i',
        'Windows' => '/Windows/i',
        'macOS' => '/Macintosh|Mac OS X/i',
        'ChromeOS' => '/CrOS/i',
        'Linux' => '/Linux/i',
    ];

    public function __construct(private string $value) {}

    public function browser(): string
    {
        return $this->firstMatch(self::BROWSERS);
    }

    public function platform(): string
    {
        return $this->firstMatch(self::PLATFORMS);
    }

    /**
     * @return 'desktop'|'mobile'|'tablet'
     */
    public function deviceType(): string
    {
        $platform = $this->platform();
        $isMobile = (bool) preg_match('/Mobile/i', $this->value);

        return match (true) {
            $platform === 'iPadOS',
            $platform === 'Android' && ! $isMobile,
            (bool) preg_match('/Tablet/i', $this->value) => 'tablet',
            $platform === 'iOS', $isMobile => 'mobile',
            default => 'desktop',
        };
    }

    /**
     * @return array{browser: string, platform: string, type: string}
     */
    public function toArray(): array
    {
        return [
            'browser' => $this->browser(),
            'platform' => $this->platform(),
            'type' => $this->deviceType(),
        ];
    }

    /**
     * @param  array<string, string>  $patterns
     */
    private function firstMatch(array $patterns): string
    {
        foreach ($patterns as $name => $pattern) {
            if (preg_match($pattern, $this->value)) {
                return $name;
            }
        }

        return 'Unknown';
    }
}
