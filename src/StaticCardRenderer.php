<?php
declare(strict_types=1);

namespace App;

/**
 * Fully Customizable Luxury Card Renderer (25 Designs).
 * Renders one identical invitation (Pre-Ceremony or Post-Ceremony)
 * where EVERY visible element, label, badge, color, font, size, and
 * section visibility inside all 25 cards is 100% editable from the UI
 * and applied identically to live preview, PNG export, and sent emails.
 */
final class StaticCardRenderer
{
    private array $config;
    private string $templatesDir;
    private array $registry;

    /**
     * Per-template defaults for elements that were previously hardcoded inside
     * individual templates (outer canvas bg, CTA button text color, edition tag,
     * plaque dedication intro label, and secondary box label).
     */
    private const TEMPLATE_DEFAULTS = [
        '01_royal_plum_gold_glitter' => [
            'outer_bg'      => '#130215',
            'cta_text'      => '#210524',
            'edition_tag'   => '',
            'dedication_ar' => 'بكل الفخر والاعتزاز نُرحب بـ',
            'dedication_en' => 'IN CORDIAL HONOUR OF',
        ],
        '02_velvet_burgundy_laurel_ribbon' => [
            'outer_bg'      => '#230306',
            'cta_text'      => '#3D080D',
            'edition_tag'   => '',
            'dedication_ar' => 'مع أسمى آيات التقدير لخريجينا',
            'dedication_en' => 'PRESENTED IN HONOUR OF',
        ],
        '03_obsidian_champagne_monolith' => [
            'outer_bg'      => '#060608',
            'cta_text'      => '#E5C67E',
            'edition_tag'   => '',
            'dedication_ar' => 'دعوة تكريم إلى',
            'dedication_en' => 'CORDIALLY INVITING',
        ],
        '04_emerald_palace_gold_dust' => [
            'outer_bg'      => '#041E17',
            'cta_text'      => '#062C22',
            'edition_tag'   => '',
            'dedication_ar' => 'دعوة تكريم خاصة لـ',
            'dedication_en' => 'WITH ACADEMIC DISTINCTION TO',
        ],
        '05_midnight_sapphire_starlight' => [
            'outer_bg'      => '#040B1A',
            'cta_text'      => '#08142B',
            'edition_tag'   => '',
            'dedication_ar' => 'نجم هذا المساء السماوي',
            'dedication_en' => 'STAR OF THE EVENING',
        ],
        '06_ivory_pearl_embossed_gold' => [
            'outer_bg'      => '#EFE9DC',
            'cta_text'      => '#FFFFFF',
            'edition_tag'   => '',
            'dedication_ar' => 'دعوة تكريم خاصة إلى',
            'dedication_en' => 'PROUDLY HONOURING',
        ],
        '07_crimson_satin_gala_ribbon' => [
            'outer_bg'      => '#2A060C',
            'cta_text'      => '#4A0E17',
            'edition_tag'   => '',
            'dedication_ar' => 'وشاح الشرف والتهنئة لخريجينا',
            'dedication_en' => 'CELEBRATORY RIBBON BANNER',
        ],
        '08_arabesque_obsidian_filigree' => [
            'outer_bg'      => '#09090B',
            'cta_text'      => '#121216',
            'edition_tag'   => '',
            'dedication_ar' => 'تُشرف الدعوة بحضور',
            'dedication_en' => 'CEREMONIAL HONOUR FOR',
        ],
        '09_mis_navy_gold_blueprint' => [
            'outer_bg'      => '#061121',
            'cta_text'      => '#0A192F',
            'edition_tag'   => 'IS-GALA',
            'dedication_ar' => 'الدعوة الرسمية المعتمدة',
            'dedication_en' => 'OFFICIAL GALA INVITATION',
        ],
        '10_champagne_diploma_parchment' => [
            'outer_bg'      => '#E7DCC6',
            'cta_text'      => '#FFFDF7',
            'edition_tag'   => 'CHARTER',
            'dedication_ar' => 'يُشهد بأن دعوة تكريم إلى',
            'dedication_en' => 'THIS CHARTER CORDIALLY INVITES',
        ],
        '11_black_marble_gold_vein' => [
            'outer_bg'      => '#090A0C',
            'cta_text'      => '#111315',
            'edition_tag'   => 'MARBLE EDITION',
            'dedication_ar' => 'لوحة الشرف الذهبية',
            'dedication_en' => 'METALLIC HONOUR PLAQUE',
        ],
        '12_rose_gold_velvet_noir' => [
            'outer_bg'      => '#110C0F',
            'cta_text'      => '#181216',
            'edition_tag'   => '',
            'dedication_ar' => 'إلى خريجنا العزيز',
            'dedication_en' => 'GRACEFULLY HONOURING',
        ],
        '13_teal_peacock_art_deco' => [
            'outer_bg'      => '#041C20',
            'cta_text'      => '#062B31',
            'edition_tag'   => 'GATSBY EDITION',
            'dedication_ar' => 'دعوة الشرف إلى',
            'dedication_en' => 'HONOURED GRADUATES',
        ],
        '14_alabaster_botanical_minimal' => [
            'outer_bg'      => '#F2EFE8',
            'cta_text'      => '#FFFFFF',
            'edition_tag'   => '',
            'dedication_ar' => 'دعوة خاصة إلى',
            'dedication_en' => 'AN INVITATION FOR',
        ],
        '15_vintage_wax_seal_missive' => [
            'outer_bg'      => '#EFE6D4',
            'cta_text'      => '#FFFDF9',
            'edition_tag'   => '',
            'dedication_ar' => 'إلى خريجينا الأعزاء:',
            'dedication_en' => 'Dear Distinguished Graduates,',
        ],
        '16_golden_gala_vip_pass' => [
            'outer_bg'      => '#050507',
            'cta_text'      => '#0D0D10',
            'edition_tag'   => 'VIP KEEPSAKE',
            'dedication_ar' => 'ضيوف الحفل',
            'dedication_en' => 'GALA HONOREES',
            'hall_box_ar'   => 'القاعة والدفعة',
            'hall_box_en'   => 'HALL & CLASS',
        ],
        '17_amethyst_velvet_royal_arch' => [
            'outer_bg'      => '#150620',
            'cta_text'      => '#260C36',
            'edition_tag'   => '',
            'dedication_ar' => 'تحت قوس التتويج لـ',
            'dedication_en' => 'ROYAL ARCH INVITATION FOR',
        ],
        '18_espresso_bronze_executive' => [
            'outer_bg'      => '#130D09',
            'cta_text'      => '#1E1510',
            'edition_tag'   => 'EXECUTIVE',
            'dedication_ar' => 'دعوة تنفيذية موجهة إلى',
            'dedication_en' => 'EXECUTIVE INVITATION TO',
        ],
        '19_royal_blue_silver_honors' => [
            'outer_bg'      => '#061636',
            'cta_text'      => '#0B2351',
            'edition_tag'   => 'PLATINUM HONOURS',
            'dedication_ar' => 'شرف التفوق والامتياز لخريجينا',
            'dedication_en' => 'SILVER HONOURS INVITATION',
        ],
        '20_obsidian_gold_confetti_cascade' => [
            'outer_bg'      => '#050507',
            'cta_text'      => '#09090B',
            'edition_tag'   => 'CELEBRATION',
            'dedication_ar' => 'نبارك لخريجينا المتألقين',
            'dedication_en' => 'CELEBRATING OUR GRADUATES',
        ],
        '21_sage_ivory_botanical_matte' => [
            'outer_bg'      => '#13211B',
            'cta_text'      => '#FAF8F3',
            'edition_tag'   => '',
            'dedication_ar' => 'مع أصدق التهاني لخريجينا',
            'dedication_en' => 'IN HONOUR OF OUR GRADUATES',
        ],
        '22_burgundy_cream_framed_insert' => [
            'outer_bg'      => '#2C060B',
            'cta_text'      => '#FFFDF8',
            'edition_tag'   => '',
            'dedication_ar' => 'بطاقة دعوة رسمية إلى',
            'dedication_en' => 'FORMAL INSERT INVITING',
        ],
        '23_monochrome_haute_editorial' => [
            'outer_bg'      => '#000000',
            'cta_text'      => '#0A0A0A',
            'edition_tag'   => '',
            'dedication_ar' => 'دعوة تكريم إلى',
            'dedication_en' => 'CLASS HONOREES',
        ],
        '24_champagne_memories_tribute' => [
            'outer_bg'      => '#070604',
            'cta_text'      => '#0D0C0A',
            'edition_tag'   => 'POST-GALA TRIBUTE',
            'dedication_ar' => '',
            'dedication_en' => '',
        ],
        '25_celestial_gold_farewell_keepsake' => [
            'outer_bg'      => '#050918',
            'cta_text'      => '#0B1228',
            'edition_tag'   => '',
            'dedication_ar' => 'إلى خريجنا الغالي — فخر الدفعة',
            'dedication_en' => 'MILESTONE GRATITUDE FOR',
        ],
    ];

    private const FONT_PRESETS = [
        'cairo'    => [
            'css'  => "'Cairo','Tajawal',Tahoma,Arial,sans-serif",
            'link' => 'https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap',
        ],
        'amiri'    => [
            'css'  => "'Amiri','Cairo',Georgia,serif",
            'link' => 'https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap',
        ],
        'tajawal'  => [
            'css'  => "'Tajawal','Cairo',Tahoma,Arial,sans-serif",
            'link' => 'https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap',
        ],
        'playfair' => [
            'css'  => "'Playfair Display','Amiri',Georgia,serif",
            'link' => 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Amiri:wght@400;700&display=swap',
        ],
        'cinzel'   => [
            'css'  => "'Cinzel','Amiri',Georgia,serif",
            'link' => 'https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Amiri:wght@400;700&display=swap',
        ],
        'jakarta'  => [
            'css'  => "'Plus Jakarta Sans','Cairo','Segoe UI',Arial,sans-serif",
            'link' => 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Cairo:wght@400;600;700&display=swap',
        ],
    ];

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

    public function render(string $slug, string $phase, string $lang, array $custom = [], bool $forPreview = false): array
    {
        $phase = in_array($phase, ['pre_ceremony', 'post_ceremony'], true) ? $phase : 'pre_ceremony';
        $lang  = in_array($lang, ['ar', 'en'], true) ? $lang : 'ar';

        $meta = $this->findDesign($slug) ?? $this->registry[0];
        $slug = (string) $meta['slug'];

        $ev = $this->config['event'][$lang] ?? $this->config['event']['ar'];
        $tplDef = self::TEMPLATE_DEFAULTS[$slug] ?? [
            'outer_bg'      => '#0B0B0D',
            'cta_text'      => '#111111',
            'edition_tag'   => '',
            'dedication_ar' => 'بكل الفخر والاعتزاز نُرحب بـ',
            'dedication_en' => 'IN CORDIAL HONOUR OF',
        ];

        $presetCopy = $meta['copy'][$phase][$lang] ?? [];
        $basePalette = $meta['palette'] ?? [
            'primary' => '#210524',
            'accent'  => '#D4AF37',
            'surface' => '#2E0933',
            'text'    => '#FAF4E8',
        ];

        $palette = [
            'outer_bg' => $this->hexOr($custom['outer_bg_color'] ?? '', (string) ($tplDef['outer_bg'] ?? $basePalette['primary'])),
            'primary'  => $this->hexOr($custom['primary_color'] ?? '', (string) $basePalette['primary']),
            'accent'   => $this->hexOr($custom['accent_color'] ?? '', (string) $basePalette['accent']),
            'surface'  => $this->hexOr($custom['surface_color'] ?? '', (string) $basePalette['surface']),
            'text'     => $this->hexOr($custom['text_color'] ?? '', (string) $basePalette['text']),
            'cta_text' => $this->hexOr($custom['cta_text_color'] ?? '', (string) ($tplDef['cta_text'] ?? '#111111')),
        ];

        // Core identity & header fields (all now editable and clearable!)
        $brandMark   = $this->fieldVal($custom, 'brand_mark', (string) ($this->config['event']['brand_mark'] ?? '12/DEC'));
        $classYear   = $this->fieldVal($custom, 'class_year', (string) ($this->config['event']['class_year'] ?? '2026'));
        $editionTag  = $this->fieldVal($custom, 'edition_tag', (string) ($tplDef['edition_tag'] ?? ''));
        $university  = $this->fieldVal($custom, 'university', (string) ($ev['university'] ?? ''));
        $college     = $this->fieldVal($custom, 'college', (string) ($ev['college'] ?? ''));
        $department  = $this->fieldVal($custom, 'department', $college);
        $committee   = $this->fieldVal($custom, 'committee', (string) ($ev['committee'] ?? ''));
        $batchLabel  = $this->fieldVal($custom, 'batch_label', (string) ($ev['batch_label'] ?? ''));
        $defaultCode = trim($brandMark . ($brandMark !== '' && $classYear !== '' ? ' • ' : '') . $classYear);
        $studentCode = $this->fieldVal($custom, 'student_code', $defaultCode);

        // Dedication & content fields
        $defaultDedication = (string) ($tplDef[$lang === 'ar' ? 'dedication_ar' : 'dedication_en'] ?? '');
        $dedicationLabel   = $this->fieldVal($custom, 'dedication_label', $defaultDedication);
        $defaultHallBox    = (string) ($tplDef[$lang === 'ar' ? 'hall_box_ar' : 'hall_box_en'] ?? ($lang === 'ar' ? 'القاعة والدفعة' : 'HALL & CLASS'));
        $hallBoxLabel      = $this->fieldVal($custom, 'hall_box_label', $defaultHallBox);

        $greeting    = $this->fieldVal($custom, 'greeting', (string) ($ev['greeting'] ?? ''));
        $honorsTier  = $this->fieldVal($custom, 'honors_tier', (string) ($ev['subtitle'] ?? ''));
        $headline    = $this->fieldVal($custom, 'headline', (string) ($presetCopy['headline'] ?? ''));
        $subHeadline = $this->fieldVal($custom, 'sub_headline', (string) ($presetCopy['subheadline'] ?? ''));
        $message     = $this->fieldVal($custom, 'message', (string) ($presetCopy['body'] ?? ''));

        // Date, time & venue fields
        $day         = $this->fieldVal($custom, 'date_day', (string) ($ev['day'] ?? ''));
        $month       = $this->fieldVal($custom, 'date_month', (string) ($ev['month'] ?? ''));
        $dayNum      = $this->fieldVal($custom, 'date_day_num', (string) ($ev['day_num'] ?? ''));
        $year        = $this->fieldVal($custom, 'date_year', (string) ($ev['year'] ?? ''));
        $time        = $this->fieldVal($custom, 'date_time', (string) ($ev['time'] ?? ''));
        $venue       = $this->fieldVal($custom, 'venue', (string) ($ev['venue'] ?? ''));
        $doorsOpen   = $this->fieldVal($custom, 'doors_open', (string) ($ev['doors_open'] ?? ''));
        $seatLabel   = $this->fieldVal($custom, 'seat_label', (string) ($ev['hall_note'] ?? ''));
        $dressCode   = $this->fieldVal($custom, 'dress_code', (string) ($ev['dress_code'] ?? ''));

        // CTA & footer fields
        $memoriesUrl = $this->fieldVal($custom, 'memories_link', (string) ($ev['memories_link'] ?? ''));
        $ctaLabel    = $this->fieldVal($custom, 'cta_label', (string) ($presetCopy['cta'] ?? ($lang === 'ar' ? 'تفاصيل الحفل' : 'Event Details')));
        $signature   = $this->fieldVal($custom, 'signature', (string) ($ev['signature'] ?? ''));
        $footerNote  = $this->fieldVal($custom, 'footer_note', (string) ($presetCopy['footer'] ?? ''));

        // Visibility toggles (default all visible)
        $show = [
            'header' => $this->boolVal($custom, 'show_header', true),
            'plaque' => $this->boolVal($custom, 'show_plaque', true),
            'date'   => $this->boolVal($custom, 'show_date', true),
            'venue'  => $this->boolVal($custom, 'show_venue', true),
            'cta'    => $this->boolVal($custom, 'show_cta', true),
            'footer' => $this->boolVal($custom, 'show_footer', true),
        ];

        // Typography & layout overrides
        $fontKey   = is_string($custom['font_family'] ?? null) ? strtolower(trim($custom['font_family'])) : 'default';
        $fontPreset = self::FONT_PRESETS[$fontKey] ?? null;
        if ($fontPreset === null) {
            $fontKey = 'default';
        }
        $titleSize = $this->intRange($custom['title_size'] ?? 0, 18, 44, 0);
        $bodySize  = $this->intRange($custom['body_size'] ?? 0, 11, 24, 0);
        $alignRaw  = is_string($custom['card_align'] ?? null) ? strtolower(trim($custom['card_align'])) : 'default';
        $cardAlign = in_array($alignRaw, ['default', 'center', 'start'], true) ? $alignRaw : 'default';
        $radiusRaw = is_string($custom['card_radius'] ?? null) ? trim($custom['card_radius']) : 'default';
        $cardRadius = in_array($radiusRaw, ['default', '0', '8', '18'], true) ? $radiusRaw : 'default';

        $style = [
            'font_family' => $fontKey,
            'font_css'    => $fontPreset ? $fontPreset['css'] : '',
            'font_link'   => $fontPreset ? $fontPreset['link'] : '',
            'title_size'  => $titleSize,
            'body_size'   => $bodySize,
            'card_align'  => $cardAlign,
            'card_radius' => $cardRadius,
        ];

        // Resolve nested token references like {{class_year}} inside headline/body/subject
        $baseTokens = [
            '{{brand_mark}}'        => $brandMark,
            '{{class_year}}'        => $classYear,
            '{{edition_tag}}'       => $editionTag,
            '{{batch_label}}'       => $batchLabel,
            '{{university}}'        => $university,
            '{{college}}'           => $college,
            '{{committee}}'         => $committee,
            '{{dedication_label}}'  => $dedicationLabel,
            '{{hall_box_label}}'    => $hallBoxLabel,
            '{{student_name}}'      => $greeting,
            '{{student_code}}'      => $studentCode,
            '{{department}}'        => $department,
            '{{honors_tier}}'       => $honorsTier,
            '{{seat_label}}'        => $seatLabel,
            '{{ceremony_date}}'     => trim(implode(' ', array_filter([$day, $dayNum, $month, $year], static fn(string $v): bool => $v !== ''))),
            '{{ceremony_day}}'      => $day,
            '{{ceremony_month}}'    => $month,
            '{{ceremony_day_num}}'  => $dayNum,
            '{{ceremony_year}}'     => $year,
            '{{ceremony_time}}'     => $time,
            '{{ceremony_time_full}}'=> $time,
            '{{doors_open}}'        => $doorsOpen,
            '{{venue}}'             => $venue,
            '{{dress_code}}'        => $dressCode,
            '{{signature}}'         => $signature,
            '{{memories_link}}'     => $memoriesUrl,
        ];

        $resolvedHeadline    = strtr($headline, $baseTokens);
        $resolvedSubHeadline = strtr($subHeadline, $baseTokens);
        $resolvedMessage     = strtr($message, $baseTokens);
        $resolvedCtaLabel    = strtr($ctaLabel, $baseTokens);
        $resolvedFooterNote  = strtr($footerNote, $baseTokens);

        $tokens = $baseTokens + [
            '{{custom_note}}'  => $resolvedMessage,
            '{{headline}}'     => $resolvedHeadline,
            '{{sub_headline}}' => $resolvedSubHeadline,
            '{{subheadline}}'  => $resolvedSubHeadline,
            '{{cta_label}}'    => $resolvedCtaLabel,
            '{{footer_note}}'  => $resolvedFooterNote,
        ];

        $file = $this->templatesDir . '/' . $slug . '.php';
        $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        // Preview-only clickable field attribute helper (completely empty in real sent emails!)
        $edit = static function (string $field) use ($forPreview, $esc): string {
            return $forPreview ? ' data-edit-field="' . $esc($field) . '"' : '';
        };

        // Join non-empty escaped parts with clean separator (prevents dangling bullets)
        $join = static function (array $parts, string $sep = ' &bull; ') use ($esc): string {
            $out = [];
            foreach ($parts as $item) {
                $val = trim((string) $item);
                if ($val !== '') {
                    $out[] = $esc($val);
                }
            }
            return implode($sep, $out);
        };

        // Join interactive field pairs with clickable preview spans & zero dangling separators
        $joinFields = static function (array $fieldPairs, string $sep = ' &bull; ') use ($tokens, $esc, $edit): string {
            $out = [];
            foreach ($fieldPairs as $tokenKey => $fieldId) {
                $val = trim((string) ($tokens[$tokenKey] ?? ''));
                if ($val !== '') {
                    $attr = $edit($fieldId);
                    $dirAttr = ($tokenKey === '{{brand_mark}}') ? ' dir="ltr"' : '';
                    $out[] = ($attr !== '' || $dirAttr !== '')
                        ? '<span' . $dirAttr . $attr . '>' . $esc($val) . '</span>'
                        : $esc($val);
                }
            }
            return implode($sep, $out);
        };

        $ctx = [
            'lang'           => $lang,
            'dir'            => $lang === 'ar' ? 'rtl' : 'ltr',
            'align_start'    => $lang === 'ar' ? 'right' : 'left',
            'align_end'      => $lang === 'ar' ? 'left' : 'right',
            'phase'          => $phase,
            'palette'        => $palette,
            'tokens'         => $tokens,
            'meta'           => $meta,
            'show'           => $show,
            'style'          => $style,
            'for_preview'    => $forPreview,
            'tracking_pixel' => '',
            'esc'            => $esc,
            'edit'           => $edit,
            'join'           => $join,
            'joinFields'     => $joinFields,
        ];

        $html = $this->evaluate($file, $ctx);
        $html = strtr($html, array_map($esc, $tokens));
        $html = $this->applyTypographyAndLayoutOverrides($html, $style, $ctx['align_start']);

        $defaultSubject = (string) ($presetCopy['subject'] ?? ($lang === 'ar' ? 'دعوة رسمية لحفل تخرج دفعة 12/DEC' : 'Official Invitation — 12/DEC Graduation Gala'));
        $subject = trim(strtr($this->fieldVal($custom, 'subject', $defaultSubject), $tokens));

        $plainText = $this->buildPlainText($lang, $phase, $tokens, $show);

        return [
            'slug'          => $slug,
            'phase'         => $phase,
            'lang'          => $lang,
            'subject'       => $subject,
            'html'          => $html,
            'text'          => $plainText,
            'whatsapp_text' => $plainText,
            'defaults'      => [
                'subject'          => $subject,
                'brand_mark'       => $brandMark,
                'edition_tag'      => $editionTag,
                'class_year'       => $classYear,
                'university'       => $university,
                'college'          => $college,
                'department'       => $department,
                'committee'        => $committee,
                'batch_label'      => $batchLabel,
                'student_code'     => $studentCode,
                'dedication_label' => $dedicationLabel,
                'hall_box_label'   => $hallBoxLabel,
                'headline'         => $resolvedHeadline,
                'sub_headline'     => $resolvedSubHeadline,
                'greeting'         => $greeting,
                'honors_tier'      => $honorsTier,
                'message'          => $resolvedMessage,
                'date_day'         => $day,
                'date_month'       => $month,
                'date_day_num'     => $dayNum,
                'date_year'        => $year,
                'date_time'        => $time,
                'venue'            => $venue,
                'doors_open'       => $doorsOpen,
                'seat_label'       => $seatLabel,
                'dress_code'       => $dressCode,
                'cta_label'        => $resolvedCtaLabel,
                'memories_link'    => $memoriesUrl,
                'signature'        => $signature,
                'footer_note'      => $resolvedFooterNote,
                'palette'          => $palette,
                'show'             => $show,
                'style'            => [
                    'font_family' => $fontKey,
                    'title_size'  => $titleSize,
                    'body_size'   => $bodySize,
                    'card_align'  => $cardAlign,
                    'card_radius' => $cardRadius,
                ],
            ],
        ];
    }

    /**
     * Applies optional user typography/layout overrides (font family, headline size,
     * body message size, text alignment, and outer card corner radius) via email-safe
     * inline styles & head font links so they render identically in Gmail, Outlook,
     * Apple Mail, preview iframe, and PNG export.
     */
    private function applyTypographyAndLayoutOverrides(string $html, array $style, string $alignStart): string
    {
        if ($style['font_link'] !== '') {
            $linkTag = '<link href="' . htmlspecialchars($style['font_link'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '" rel="stylesheet">';
            $html = str_replace('</head>', $linkTag . "\n</head>", $html);
        }

        if ($style['font_css'] !== '') {
            $fontCss = $style['font_css'];
            $html = preg_replace('/font-family:[^;"]+;?/i', 'font-family:' . $fontCss . ';', $html) ?? $html;
        }

        if ($style['title_size'] > 0) {
            $ts = $style['title_size'] . 'px';
            $html = preg_replace_callback('/<h1\b[^>]*>/i', static function (array $m) use ($ts): string {
                if (preg_match('/font-size:[^;"]+/i', $m[0])) {
                    return preg_replace('/font-size:[^;"]+/i', 'font-size:' . $ts, $m[0]) ?? $m[0];
                }
                return str_replace('style="', 'style="font-size:' . $ts . ';', $m[0]);
            }, $html) ?? $html;
        }

        if ($style['body_size'] > 0) {
            $bs = $style['body_size'] . 'px';
            $html = preg_replace_callback('/<p\b[^>]*data-card-body="1"[^>]*>/i', static function (array $m) use ($bs): string {
                if (preg_match('/font-size:[^;"]+/i', $m[0])) {
                    return preg_replace('/font-size:[^;"]+/i', 'font-size:' . $bs, $m[0]) ?? $m[0];
                }
                return str_replace('style="', 'style="font-size:' . $bs . ';', $m[0]);
            }, $html) ?? $html;
        }

        if ($style['card_align'] === 'center' || $style['card_align'] === 'start') {
            $targetAlign = $style['card_align'] === 'center' ? 'center' : $alignStart;
            $html = preg_replace_callback('/<(td|p|div)\b[^>]*data-align-slot="1"[^>]*>/i', static function (array $m) use ($targetAlign): string {
                if (preg_match('/text-align:[^;"]+/i', $m[0])) {
                    return preg_replace('/text-align:[^;"]+/i', 'text-align:' . $targetAlign, $m[0]) ?? $m[0];
                }
                return str_replace('style="', 'style="text-align:' . $targetAlign . ';', $m[0]);
            }, $html) ?? $html;
        }

        if ($style['card_radius'] !== 'default') {
            $rad = $style['card_radius'] . 'px';
            $html = preg_replace_callback('/<table\b[^>]*data-card-shell="1"[^>]*>/i', static function (array $m) use ($rad): string {
                if (preg_match('/border-radius:[^;"]+/i', $m[0])) {
                    return preg_replace('/border-radius:[^;"]+/i', 'border-radius:' . $rad, $m[0]) ?? $m[0];
                }
                return str_replace('style="', 'style="border-radius:' . $rad . ';', $m[0]);
            }, $html) ?? $html;
        }

        // Remove internal helper markers from final HTML so sent emails stay spotless
        $html = str_replace([' data-card-body="1"', ' data-align-slot="1"', ' data-card-shell="1"'], '', $html);

        return $html;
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

    private function buildPlainText(string $lang, string $phase, array $t, array $show): string
    {
        $head = trim($t['{{headline}}']);
        $body = trim($t['{{custom_note}}']);
        $orgLine = implode(' — ', array_filter([$t['{{university}}'], $t['{{college}}']], static fn(string $v): bool => trim($v) !== ''));

        $lines = [];
        if ($head !== '') {
            $lines[] = '✨ ' . $head . ' ✨';
        }
        if ($show['header'] && $orgLine !== '') {
            $lines[] = $orgLine;
        }

        if ($show['plaque'] && trim($t['{{student_name}}']) !== '') {
            $lines[] = '';
            $lines[] = $t['{{student_name}}'] . ($lang === 'ar' ? '،' : ',');
        } elseif ($body !== '') {
            $lines[] = '';
        }

        if ($body !== '') {
            $lines[] = $body;
        }

        $metaLines = [];
        if ($show['date']) {
            if (trim($t['{{ceremony_date}}']) !== '') {
                $metaLines[] = ($lang === 'ar' ? '📅 التاريخ: ' : '📅 Date: ') . $t['{{ceremony_date}}'];
            }
            if (trim($t['{{ceremony_time}}']) !== '') {
                $doors = trim($t['{{doors_open}}']) !== '' ? ' (' . $t['{{doors_open}}'] . ')' : '';
                $metaLines[] = ($lang === 'ar' ? '⏰ الوقت: ' : '⏰ Time: ') . $t['{{ceremony_time}}'] . $doors;
            }
        }
        if ($show['venue']) {
            if (trim($t['{{venue}}']) !== '') {
                $metaLines[] = ($lang === 'ar' ? '📍 المكان: ' : '📍 Venue: ') . $t['{{venue}}'];
            }
            if (trim($t['{{dress_code}}']) !== '') {
                $metaLines[] = ($lang === 'ar' ? '👔 الزي: ' : '👔 Dress Code: ') . $t['{{dress_code}}'];
            }
        }
        if ($show['cta'] && trim($t['{{memories_link}}']) !== '' && trim($t['{{cta_label}}']) !== '') {
            $linkLabel = $phase === 'post_ceremony'
                ? ($lang === 'ar' ? '📸 ألبوم الذكريات: ' : '📸 Memories Gallery: ')
                : ($lang === 'ar' ? '🔗 ' . $t['{{cta_label}}'] . ': ' : '🔗 ' . $t['{{cta_label}}'] . ': ');
            $metaLines[] = $linkLabel . $t['{{memories_link}}'];
        }

        if ($metaLines !== []) {
            $lines[] = '';
            foreach ($metaLines as $ml) {
                $lines[] = $ml;
            }
        }

        if ($show['footer'] && (trim($t['{{signature}}']) !== '' || trim($t['{{footer_note}}']) !== '')) {
            $lines[] = '';
            if (trim($t['{{signature}}']) !== '') {
                $lines[] = $t['{{signature}}'];
            }
            if (trim($t['{{footer_note}}']) !== '') {
                $lines[] = $t['{{footer_note}}'];
            }
        }

        return implode("\n", $lines);
    }

    private function fieldVal(array $custom, string $key, string $fallback): string
    {
        if (array_key_exists($key, $custom) && is_string($custom[$key])) {
            return trim($custom[$key]);
        }
        return $fallback;
    }

    private function boolVal(array $custom, string $key, bool $fallback): bool
    {
        if (!array_key_exists($key, $custom)) {
            return $fallback;
        }
        $v = $custom[$key];
        if (is_bool($v)) {
            return $v;
        }
        if (is_int($v) || is_string($v)) {
            return !in_array(strtolower((string) $v), ['0', 'false', 'off', 'no', ''], true);
        }
        return $fallback;
    }

    private function intRange(mixed $val, int $min, int $max, int $default): int
    {
        if (!is_numeric($val)) {
            return $default;
        }
        $n = (int) $val;
        if ($n === 0) {
            return 0;
        }
        return max($min, min($max, $n));
    }

    private function hexOr(mixed $val, string $fallback): string
    {
        $s = is_string($val) ? trim($val) : '';
        return preg_match('/^#[0-9A-Fa-f]{6}$/', $s) === 1 ? $s : $fallback;
    }
}
