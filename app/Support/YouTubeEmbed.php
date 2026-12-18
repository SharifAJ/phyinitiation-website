<?php

namespace App\Support;

class YouTubeEmbed
{
    public function url(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $parts = parse_url($url);
        $host = strtolower($parts['host'] ?? '');

        if ($host === 'youtu.be') {
            $videoId = trim($parts['path'] ?? '', '/');
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com'], true)) {
            if (str_starts_with($parts['path'] ?? '', '/embed/')) {
                $videoId = substr($parts['path'], 7);
            } else {
                parse_str($parts['query'] ?? '', $query);
                $videoId = $query['v'] ?? '';
            }
        } else {
            return null;
        }

        if (! preg_match('/\A[A-Za-z0-9_-]{11}\z/', $videoId)) {
            return null;
        }

        return 'https://www.youtube-nocookie.com/embed/'.$videoId;
    }
}
