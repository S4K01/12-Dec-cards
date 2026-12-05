<?php
declare(strict_types=1);

namespace App;

/**
 * Pure Static Luxury Card Renderer (25 Designs).
 * Renders one identical static invitation (Pre-Ceremony or Post-Ceremony)
 * with ZERO individual student names, ZERO logos/photos, and ZERO QR codes.
 */
final class StaticCardRenderer
{
    private array $config;
    private string $templatesDir;
    private array $registry;

    public function __construct(array $config, string $templatesDir)
    {
        $this->config = $config;
        $this->templatesDir = rtrim($templatesDir, '/\\');
        $this->registry = require $this->templatesDir . '/registry.php';
    }

    public function allDesigns(): array
    {
        return $this->registry;
    }

    public function findDesign(string $slug): ?array
    {
        foreach ($this->registry as $item) {
            if (($item['slug'] ?? '') === $slug) {
                return $item;
            }
        }
        return null;
    }

    public function render(string $slug, string $phase, string $lang, array $custom = []): array
    {
        $phase = in_array($phase, ['pre_ceremony', 'post_ceremony'], true) ? $phase : 'pre_ceremony';
        $lang  = in_array($lang, ['ar', 'en'], true) ? $lang : 'ar';

        $meta = $this->findDesign($slug) ?? $this->registry[0];
        $slug = (string) $meta['slug'];

        $ev = $this->config['event'][$lang] ?? $this->config['event']['ar'];
        $brandMark = (string) ($this->config['event']['brand_mark'] ?? '12/DEC');
        $classYear = (string) ($this->config['event']['class_year'] ?? '2026');

        $presetCopy = $meta['copy'][$phase][$lang] ?? [];
        $basePalette = $meta['palette'] ?? [
            'primary' => '#210524',
            'accent'  => '#D4AF37',
            'surface' => '#2E0933',
            'text'    => '#FAF4E8',
        ];

        $palette = [
            'primary' => $this->hexOr($custom['primary_color'] ?? '', (string) $basePalette['primary']),
            'accent'  => $this->hexOr($custom['accent_color'] ?? '', (string) $basePalette['accent']),
            'surface' => $this->hexOr($custom['surface_color'] ?? '', (string) $basePalette['surface']),
            'text'    => $this->hexOr($custom['text_color'] ?? '', (string) $basePalette['text']),
        ];

        $greeting    = $this->strOr($custom['greeting'] ?? '', (string) $ev['greeting']);
        $headline    = $this->strOr($custom['headline'] ?? '', (string) ($presetCopy['headline'] ?? ''));
        $subHeadline = $this->strOr($custom['sub_headline'] ?? '', (string) ($presetCopy['subheadline'] ?? ''));
        $message     = $this->strOr($custom['message'] ?? '', (string) ($presetCopy['body'] ?? ''));
        $day         = $this->strOr($custom['date_day'] ?? '', (string) $ev['day']);
        $month       = $this->strOr($custom['date_month'] ?? '', (string) $ev['month']);
        $dayNum      = $this->strOr($custom['date_day_num'] ?? '', (string) $ev['day_num']);
        $year        = $this->strOr($custom['date_year'] ?? '', (string) $ev['year']);
        $time        = $this->strOr($custom['date_time'] ?? '', (string) $ev['time']);
        $venue       = $this->strOr($custom['venue'] ?? '', (string) $ev['venue']);
        $doorsOpen   = $this->strOr($custom['doors_open'] ?? '', (string) $ev['doors_open']);
        $signature   = $this->strOr($custom['signature'] ?? '', (string) $ev['signature']);
        $memoriesUrl = $this->strOr($custom['memories_link'] ?? '', (string) $ev['memories_link']);
        $ctaLabel    = $this->strOr($custom['cta_label'] ?? '', (string) ($presetCopy['cta'] ?? ($lang === 'ar' ? 'تفاصيل الحفل' : 'Event Details')));
        $footerNote  = $this->strOr($custom['footer_note'] ?? '', (string) ($presetCopy['footer'] ?? ''));

        $tokens = [
            '{{brand_mark}}'        => $brandMark,
            '{{class_year}}'        => $classYear,
            '{{batch_label}}'       => (string) $ev['batch_label'],
            '{{university}}'        => (string) $ev['university'],
            '{{college}}'           => (string) $ev['college'],
            '{{committee}}'         => (string) $ev['committee'],
            '{{student_name}}'      => $greeting,
            '{{student_code}}'      => $brandMark . ' • ' . $classYear,
            '{{department}}'        => (string) $ev['college'],
            '{{honors_tier}}'       => (string) $ev['subtitle'],
            '{{seat_label}}'        => (string) $ev['hall_note'],
            '{{ceremony_date}}'     => trim($day . ' ' . $dayNum . ' ' . $month . ' ' . $year),
            '{{ceremony_day}}'      => $day,
            '{{ceremony_month}}'    => $month,
            '{{ceremony_day_num}}'  => $dayNum,
            '{{ceremony_year}}'     => $year,
            '{{ceremony_time}}'     => $time,
            '{{ceremony_time_full}}'=> $time,
            '{{doors_open}}'        => $doorsOpen,
            '{{venue}}'             => $venue,
            '{{dress_code}}'        => (string) $ev['dress_code'],
            '{{custom_note}}'       => $message,
            '{{signature}}'         => $signature,
            '{{memories_link}}'     => $memoriesUrl,
            '{{headline}}'          => $headline,
            '{{sub_headline}}'      => $subHeadline,
            '{{subheadline}}'       => $subHeadline,
            '{{cta_label}}'         => $ctaLabel,
            '{{footer_note}}'       => $footerNote,
        ];

        $file = $this->templatesDir . '/' . $slug . '.php';
        $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $ctx = [
            'lang'           => $lang,
            'dir'            => $lang === 'ar' ? 'rtl' : 'ltr',
            'align_start'    => $lang === 'ar' ? 'right' : 'left',
            'align_end'      => $lang === 'ar' ? 'left' : 'right',
            'phase'          => $phase,
            'palette'        => $palette,
            'tokens'         => $tokens,
            'meta'           => $meta,
            'tracking_pixel' => '',
            'esc'            => $esc,
        ];

        $html = $this->evaluate($file, $ctx);
        $html = strtr($html, array_map($esc, $tokens));

        $defaultSubject = (string) ($presetCopy['subject'] ?? ($lang === 'ar' ? 'دعوة رسمية لحفل تخرج دفعة 12/DEC' : 'Official Invitation — 12/DEC Graduation Gala'));
        $subject = trim(strtr($this->strOr($custom['subject'] ?? '', $defaultSubject), $tokens));

        $plainText = $this->buildPlainText($lang, $phase, $tokens);

        return [
            'slug'          => $slug,
            'phase'         => $phase,
            'lang'          => $lang,
            'subject'       => $subject,
            'html'          => $html,
            'text'          => $plainText,
            'whatsapp_text' => $plainText,
            'defaults'      => [
                'subject'       => $subject,
                'headline'      => strtr($headline, $tokens),
                'sub_headline'  => strtr($subHeadline, $tokens),
                'greeting'      => $greeting,
                'message'       => strtr($message, $tokens),
                'date_day'      => $day,
                'date_month'    => $month,
                'date_day_num'  => $dayNum,
                'date_year'     => $year,
                'date_time'     => $time,
                'venue'         => $venue,
                'doors_open'    => $doorsOpen,
                'memories_link' => $memoriesUrl,
                'signature'     => $signature,
                'palette'       => $palette,
            ],
        ];
    }

    private function evaluate(string $file, array $ctx): string
    {
        extract($ctx, EXTR_SKIP);
        ob_start();
        try {
            include $file;
            return (string) ob_get_clean();
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
    }

    private function buildPlainText(string $lang, string $phase, array $t): string
    {
        $head = strtr($t['{{headline}}'], $t);
        $body = strtr($t['{{custom_note}}'], $t);

        if ($lang === 'ar') {
            $lines = [
                '✨ ' . $head . ' ✨',
                $t['{{university}}'] . ' — ' . $t['{{college}}'],
                '',
                $t['{{student_name}}'] . '،',
                $body,
                '',
                '📅 التاريخ: ' . $t['{{ceremony_date}}'],
                '⏰ الوقت: ' . $t['{{ceremony_time}}'] . ' (' . $t['{{doors_open}}'] . ')',
                '📍 المكان: ' . $t['{{venue}}'],
            ];
            if ($phase === 'post_ceremony' && $t['{{memories_link}}'] !== '') {
                $lines[] = '📸 ألبوم الذكريات: ' . $t['{{memories_link}}'];
            }
            $lines[] = '';
            $lines[] = $t['{{signature}}'];
            return implode("\n", $lines);
        }

        $lines = [
            '✨ ' . $head . ' ✨',
            $t['{{university}}'] . ' — ' . $t['{{college}}'],
            '',
            $t['{{student_name}}'] . ',',
            $body,
            '',
            '📅 Date: ' . $t['{{ceremony_date}}'],
            '⏰ Time: ' . $t['{{ceremony_time}}'] . ' (' . $t['{{doors_open}}'] . ')',
            '📍 Venue: ' . $t['{{venue}}'],
        ];
        if ($phase === 'post_ceremony' && $t['{{memories_link}}'] !== '') {
            $lines[] = '📸 Memories Gallery: ' . $t['{{memories_link}}'];
        }
        $lines[] = '';
        $lines[] = $t['{{signature}}'];
        return implode("\n", $lines);
    }

    private function strOr(mixed $val, string $fallback): string
    {
        $s = is_string($val) ? trim($val) : '';
        return $s !== '' ? $s : $fallback;
    }

    private function hexOr(mixed $val, string $fallback): string
    {
        $s = is_string($val) ? trim($val) : '';
        return preg_match('/^#[0-9A-Fa-f]{6}$/', $s) === 1 ? $s : $fallback;
    }
}
