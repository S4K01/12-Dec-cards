<?php
declare(strict_types=1);

/**
 * 12/DEC Static Invitation Studio Configuration
 * All defaults can be edited here or directly from the web page UI.
 */
return [
    'event' => [
        'brand_mark' => '12/DEC',
        'class_year' => '2026',
        'ar' => [
            'university'   => 'جامعة القاهرة الجديدة التكنولوجية',
            'college'      => 'كلية نظم المعلومات الإدارية والحاسبات',
            'committee'    => 'لجنة العلاقات العامة — دفعة ١٢ ديسمبر',
            'batch_label'  => 'دفعة ٢٠٢٦ — ‎12/DEC‎',
            'greeting'     => 'خريجينا الأعزاء — دفعة ١٢ ديسمبر',
            'subtitle'     => 'حفل التخرج السنوي ٢٠٢٦',
            'hall_note'    => 'الدعوة عامة للخريجين والأهالي الكرام',
            'day'          => 'السبت',
            'month'        => 'ديسمبر',
            'day_num'      => '١٢',
            'year'         => '٢٠٢٦',
            'time'         => '٦:٠٠ مساءً',
            'doors_open'   => 'تفتح الأبواب ٤:٣٠ عصراً',
            'venue'        => 'القاعة الكبرى للمؤتمرات — القاهرة',
            'dress_code'   => 'الزي الرسمي ووشاح التخرج',
            'signature'    => 'مع أصدق التهاني — لجنة العلاقات العامة 12/DEC',
            'memories_link'=> 'https://example.test/12-dec-memories',
        ],
        'en' => [
            'university'   => 'New Cairo Technological University',
            'college'      => 'Information Systems & Computer Science College',
            'committee'    => 'Public Relations Committee — Class 12/DEC',
            'batch_label'  => 'Class of 2026 — 12/DEC',
            'greeting'     => 'Class of 12/DEC Graduates',
            'subtitle'     => 'Annual Commencement Gala 2026',
            'hall_note'    => 'Graduates & Families Cordially Welcome',
            'day'          => 'SATURDAY',
            'month'        => 'DECEMBER',
            'day_num'      => '12',
            'year'         => '2026',
            'time'         => '6:00 PM',
            'doors_open'   => 'Doors open at 4:30 PM',
            'venue'        => 'Grand Convention Center — Cairo',
            'dress_code'   => 'Formal Gala Attire & Academic Sash',
            'signature'    => 'Warmest Regards — 12/DEC PR Committee',
            'memories_link'=> 'https://example.test/12-dec-memories',
        ],
    ],
    'mail' => [
        'preset'       => 'mailpit',
        'driver'       => 'smtp',
        'host'         => getenv('MAIL_HOST') ?: 'mailpit',
        'port'         => (int) (getenv('MAIL_PORT') ?: 1025),
        'encryption'   => getenv('MAIL_ENCRYPTION') ?: 'none',
        'username'     => getenv('MAIL_USERNAME') ?: '',
        'password'     => getenv('MAIL_PASSWORD') ?: '',
        'from_address' => getenv('MAIL_FROM_ADDRESS') ?: 'invitations@example.test',
        'from_name_ar' => 'لجنة العلاقات العامة 12/DEC',
        'from_name_en' => '12/DEC PR Committee',
        'delay_ms'     => 600,
    ],
    'whatsapp_meta' => [
        'phone_number_id' => '',
        'access_token'    => '',
        'template_name'   => 'hello_world',
        'template_lang'   => 'en_US',
    ],
];
