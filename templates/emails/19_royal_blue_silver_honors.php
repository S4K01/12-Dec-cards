<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var callable $esc */
$serifEn = "'Playfair Display','Cinzel',Georgia,serif";
$fontBody = $lang === 'ar' ? "'Amiri','Cairo',Tahoma,sans-serif" : $serifEn;
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;700&family=Cinzel:wght@600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .rb-wrap{width:100%!important;}
  .rb-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:#061636;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#061636;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Majestic Royal Blue & Brushed Platinum-Silver Double Frame -->
      <table role="presentation" width="600" class="rb-wrap" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;border:2px solid <?= $esc($palette['accent']) ?>;outline:1px solid #E2E8F0;outline-offset:-8px;">
        <tr>
          <td class="rb-pad" style="padding:36px 36px;text-align:center;">
            <!-- Silver Botanical Branch Divider (Zero images/logos) -->
            <svg width="140" height="28" viewBox="0 0 140 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="margin:0 auto 10px auto;display:block;">
              <path d="M10 18 C35 10, 52 14, 65 20" stroke="#CBD5E1" stroke-width="1.3"/>
              <path d="M130 18 C105 10, 88 14, 75 20" stroke="#CBD5E1" stroke-width="1.3"/>
              <path d="M26 14 C25 7, 33 6, 35 11Z" fill="#E2E8F0" opacity="0.85"/>
              <path d="M44 13 C44 6, 52 6, 53 12Z" fill="#CBD5E1" opacity="0.85"/>
              <path d="M114 14 C115 7, 107 6, 105 11Z" fill="#E2E8F0" opacity="0.85"/>
              <path d="M96 13 C96 6, 88 6, 87 12Z" fill="#CBD5E1" opacity="0.85"/>
              <circle cx="70" cy="20" r="3" fill="#FFFFFF"/>
            </svg>

            <div style="font-family:<?= $serifEn ?>;font-size:13px;letter-spacing:3.5px;font-weight:700;color:#E2E8F0;">
              <span dir="ltr"><?= $esc($tokens['{{brand_mark}}']) ?></span> &bull; PLATINUM HONOURS
            </div>
            <div style="font-size:12px;color:#CBD5E1;margin-top:6px;"><?= $esc($tokens['{{university}}']) ?></div>
            <div style="font-size:11px;color:#93C5FD;margin-top:3px;margin-bottom:20px;"><?= $esc($tokens['{{college}}']) ?></div>

            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;letter-spacing:1.4px;margin-bottom:8px;"><?= $esc($tokens['{{sub_headline}}']) ?></div>
            <h1 style="margin:0 0 18px 0;font-size:28px;line-height:1.38;color:#FFFFFF;font-weight:800;">
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <div style="padding:18px 20px;background-color:<?= $esc($palette['surface']) ?>;border:1px solid #CBD5E1;margin-bottom:22px;">
              <div style="font-size:10px;letter-spacing:2.2px;color:#CBD5E1;"><?= $lang === 'ar' ? 'شرف التفوق والامتياز لخريجينا' : 'SILVER HONOURS INVITATION' ?></div>
              <div style="font-size:22px;font-weight:800;color:#FFFFFF;margin-top:6px;"><?= $esc($tokens['{{student_name}}']) ?></div>
              <div style="font-size:12px;color:#E2E8F0;margin-top:5px;"><?= $esc($tokens['{{department}}']) ?> &bull; <?= $esc($tokens['{{honors_tier}}']) ?></div>
            </div>

            <p style="margin:0 0 24px 0;font-size:15px;line-height:1.9;color:#F1F5F9;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- 3-Column Silver Honors Date Lockup -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:2px solid #CBD5E1;border-bottom:2px solid #CBD5E1;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:#CBD5E1;border-<?= $esc($align_end) ?>:1px solid #94A3B8;"><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:10px 6px;border-<?= $esc($align_end) ?>:1px solid #94A3B8;">
                  <div style="font-size:10px;color:#CBD5E1;"><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:35px;font-weight:800;color:#FFFFFF;line-height:1.05;"><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:#CBD5E1;"><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:#CBD5E1;"><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>

            <div style="font-size:14px;font-weight:700;color:#FFFFFF;"><?= $esc($tokens['{{venue}}']) ?></div>
            <div style="font-size:12px;color:#CBD5E1;margin-top:4px;margin-bottom:22px;"><?= $esc($tokens['{{doors_open}}']) ?> &bull; <?= $esc($tokens['{{seat_label}}']) ?></div>

            <a href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 30px;background-color:#E2E8F0;color:#0B2351;font-size:13px;font-weight:800;text-decoration:none;border-radius:6px;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a>

            <div style="margin-top:22px;font-size:12px;color:#CBD5E1;"><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:5px;font-size:11px;color:#93C5FD;"><?= $esc($tokens['{{footer_note}}']) ?></div>
            <?= $tracking_pixel ?>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
