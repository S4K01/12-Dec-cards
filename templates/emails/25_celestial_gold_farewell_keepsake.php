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
  .fare-card{width:100%!important;}
  .fare-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:#050918;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#050918;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Post-Ceremony Farewell & Reflection: Midnight Indigo with Gold Stardust Halo -->
      <table role="presentation" width="600" class="fare-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;background-image:radial-gradient(ellipse at 50% 0%,rgba(243,204,104,0.28),transparent 48%),radial-gradient(circle at 18% 12%,rgba(243,204,104,0.5) 0 1.2px,transparent 2px),radial-gradient(circle at 82% 14%,rgba(255,244,200,0.48) 0 1px,transparent 2px);border:1.5px solid <?= $esc($palette['accent']) ?>;border-radius:14px;overflow:hidden;">
        <tr>
          <td class="fare-pad" style="padding:34px 36px;text-align:center;">
            <!-- Crowned Ornamental Botanical Wreath Divider (Zero images/logos) -->
            <svg width="140" height="30" viewBox="0 0 140 30" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="margin:0 auto 10px auto;display:block;">
              <path d="M16 20 C42 10, 56 16, 66 22" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.3"/>
              <path d="M124 20 C98 10, 84 16, 74 22" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.3"/>
              <path d="M36 14 C35 7, 44 7, 45 13Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.88"/>
              <path d="M104 14 C105 7, 96 7, 95 13Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.88"/>
              <polygon points="70,6 73,12 79,15 73,18 70,24 67,18 61,15 67,12" fill="<?= $esc($palette['accent']) ?>"/>
            </svg>

            <div style="font-size:11px;letter-spacing:3px;color:<?= $esc($palette['accent']) ?>;font-weight:700;">
              <span dir="ltr"><?= $esc($tokens['{{brand_mark}}']) ?></span> &bull; <?= $esc($tokens['{{university}}']) ?>
            </div>
            <div style="font-size:11px;color:#C7D2FE;margin-top:4px;margin-bottom:18px;"><?= $esc($tokens['{{college}}']) ?></div>

            <!-- Ribbon Title Banner -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['surface']) ?>;border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:20px;">
              <tr>
                <td style="padding:18px 16px;">
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;margin-bottom:6px;"><?= $esc($tokens['{{sub_headline}}']) ?></div>
                  <h1 style="margin:0;font-size:27px;line-height:1.36;color:#FFFFFF;font-weight:800;">
                    <?= $esc($tokens['{{headline}}']) ?>
                  </h1>
                </td>
              </tr>
            </table>

            <!-- Structured Milestone Gratitude Section -->
            <div style="padding:16px 20px;border:1px solid rgba(243,204,104,0.4);border-radius:10px;background-color:rgba(6,9,24,0.52);margin-bottom:20px;">
              <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;"><?= $lang === 'ar' ? 'إلى خريجنا الغالي — فخر الدفعة' : 'MILESTONE GRATITUDE FOR' ?></div>
              <div style="font-size:21px;font-weight:800;color:#FFFFFF;margin-top:5px;"><?= $esc($tokens['{{student_name}}']) ?></div>
              <div style="font-size:12px;color:#C7D2FE;margin-top:5px;"><?= $esc($tokens['{{department}}']) ?> &bull; <?= $esc($tokens['{{honors_tier}}']) ?></div>
            </div>

            <p style="margin:0 0 24px 0;font-size:15px;line-height:1.9;color:#E0E7FF;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- 3-Column Commemorative Date Lockup -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:11px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid rgba(243,204,104,0.4);"><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:9px 6px;border-<?= $esc($align_end) ?>:1px solid rgba(243,204,104,0.4);">
                  <div style="font-size:10px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:34px;font-weight:800;color:#FFFFFF;line-height:1.05;"><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:11px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>

            <div style="font-size:13px;color:#C7D2FE;margin-bottom:22px;"><?= $esc($tokens['{{venue}}']) ?> &bull; <?= $esc($tokens['{{batch_label}}']) ?></div>

            <a href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:14px 32px;background-color:<?= $esc($palette['accent']) ?>;color:#0B1228;font-size:14px;font-weight:800;text-decoration:none;border-radius:999px;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a>

            <div style="margin-top:24px;padding-top:14px;border-top:1px solid rgba(243,204,104,0.3);font-size:12px;color:<?= $esc($palette['accent']) ?>;font-weight:700;">
              <?= $esc($tokens['{{signature}}']) ?>
            </div>
            <div style="margin-top:5px;font-size:11px;color:#A5B4FC;"><?= $esc($tokens['{{footer_note}}']) ?></div>
            <?= $tracking_pixel ?>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
