<?php
/**
 * Site meta information utility
 * Provides structured metadata and description generation.
 */

class SiteMeta {
    private array $meta;

    /**
     * Constructor
     *
     * @param array $meta Associative array of site metadata
     */
    public function __construct(array $meta = []) {
        $defaults = [
            'title'       => 'MK体育',
            'description' => 'MK体育官方站点，提供体育新闻与赛事信息。',
            'url'         => 'https://web-ssl-mk.com',
            'keywords'    => ['mk体育', '体育新闻', '赛事资讯'],
            'author'      => 'MK Team',
            'language'    => 'zh-CN',
            'version'     => '1.0',
        ];
        $this->meta = array_merge($defaults, $meta);
    }

    /**
     * Get a specific meta field.
     *
     * @param string $key
     * @param mixed  $default
     * @return mixed
     */
    public function get(string $key, $default = null) {
        return $this->meta[$key] ?? $default;
    }

    /**
     * Set a meta field.
     *
     * @param string $key
     * @param mixed  $value
     */
    public function set(string $key, $value): void {
        $this->meta[$key] = $value;
    }

    /**
     * Generate a short description text from metadata.
     *
     * @param int $maxLength Maximum length of description (approximately)
     * @return string
     */
    public function generateDescription(int $maxLength = 160): string {
        $parts = [];

        $title = $this->meta['title'] ?? '';
        if ($title !== '') {
            $parts[] = $title;
        }

        $desc = $this->meta['description'] ?? '';
        if ($desc !== '') {
            $parts[] = $desc;
        }

        $keywords = $this->meta['keywords'] ?? [];
        if (!empty($keywords)) {
            $parts[] = '关键词：' . implode('、', $keywords);
        }

        $url = $this->meta['url'] ?? '';
        if ($url !== '') {
            $parts[] = '官网：' . $url;
        }

        $combined = implode(' — ', $parts);

        if (mb_strlen($combined) > $maxLength) {
            $combined = mb_substr($combined, 0, $maxLength - 3) . '...';
        }

        return $combined;
    }

    /**
     * Output meta as HTML meta tags (basic example).
     *
     * @return string
     */
    public function toHtmlMetaTags(): string {
        $html = '';

        $title = htmlspecialchars($this->meta['title'] ?? '', ENT_QUOTES, 'UTF-8');
        $desc  = htmlspecialchars($this->meta['description'] ?? '', ENT_QUOTES, 'UTF-8');
        $url   = htmlspecialchars($this->meta['url'] ?? '', ENT_QUOTES, 'UTF-8');
        $kw    = htmlspecialchars(implode(', ', $this->meta['keywords'] ?? []), ENT_QUOTES, 'UTF-8');

        if ($title !== '') {
            $html .= '<meta name="title" content="' . $title . '" />' . "\n";
        }
        if ($desc !== '') {
            $html .= '<meta name="description" content="' . $desc . '" />' . "\n";
        }
        if ($url !== '') {
            $html .= '<meta property="og:url" content="' . $url . '" />' . "\n";
        }
        if ($kw !== '') {
            $html .= '<meta name="keywords" content="' . $kw . '" />' . "\n";
        }

        return $html;
    }

    /**
     * Return all meta data as array.
     *
     * @return array
     */
    public function toArray(): array {
        return $this->meta;
    }
}

// --- Example usage (not executed when included) ---

$metaData = [
    'title'       => 'MK体育 — 体育资讯平台',
    'description' => '提供最新的体育新闻、比赛分析和赛事预告。',
    'url'         => 'https://web-ssl-mk.com',
    'keywords'    => ['mk体育', '体育新闻', '赛事资讯', '比赛分析'],
    'author'      => 'MK体育编辑部',
    'language'    => 'zh-CN',
];

$siteMeta = new SiteMeta($metaData);

// Generate a short description
$shortDesc = $siteMeta->generateDescription(120);

// Output example (for CLI or debug)
echo "Short description: " . $shortDesc . PHP_EOL;
echo "HTML meta tags:" . PHP_EOL;
echo $siteMeta->toHtmlMetaTags();