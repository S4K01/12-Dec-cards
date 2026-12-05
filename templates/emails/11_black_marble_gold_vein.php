<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var callable $esc */
$serifEn = "'Cinzel','Playfair Display',Georgia,serif";
$fontBody = $lang === 'ar' ? "'Cairo','Amiri',Tahoma,sans-serif" : "'Plus Jakarta Sans','Segoe UI',Arial,sans-serif";
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;700;800&family=Cinzel:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .marb-card{width:100%!important;}
  .marb-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:#090A0C;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#090A0C;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Dark Obsidian Slate with Diagonal Gold Marble Vein SVGs -->
      <table role="presentation" width="600" class="marb-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;background-image:linear-gradient(128deg,transparent 0%,rgba(223,186,91,0.14) 24%,transparent 25.5%,transparent 62%,rgba(223,186,91,0.12) 63%,transparent 64.5%);border:2px solid <?= $esc($palette['accent']) ?>;overflow:hidden;">
        <tr>
          <td style="padding:0;">
            <svg width="100%" height="26" viewBox="0 0 600 26" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="display:block;">
              <path d="M0,22 Q160,2 340,18 T600,6" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.2" fill="none" opacity="0.72"/>
              <path d="M40,26 Q240,8 460,22 T600,14" stroke="#FFF2C6" stroke-width="0.7" fill="none" opacity="0.45"/>
            </svg>
          </td>
        </tr>

        <tr>
          <td class="marb-pad" style="padding:18px 34px 32px 34px;text-align:center;">
            <div style="font-family:<?= $serifEn ?>;font-size:13px;letter-spacing:5px;font-weight:700;color:<?= $esc($palette['accent']) ?>;">
              <span dir="ltr"><?= $esc($tokens['{{brand_mark}}']) ?></span> &bull; MARBLE EDITION
            </div>
            <div style="font-size:11px;letter-spacing:2px;color:#CBD5E1;margin-top:6px;margin-bottom:20px;"><?= $esc($tokens['{{university}}']) ?> &mdash; <?= $esc($tokens['{{college}}']) ?></div>

            <div style="font-size:11px;letter-spacing:2.4px;color:<?= $esc($palette['accent']) ?>;font-weight:700;margin-bottom:8px;"><?= $esc($tokens['{{sub_headline}}']) ?></div>
            <h1 style="margin:0 0 22px 0;font-family:<?= $lang === 'ar' ? $fontBody : $serifEn ?>;font-size:28px;line-height:1.35;color:#FFFFFF;font-weight:700;">
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <!-- Inner Metallic Gold Plaque -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['surface']) ?>;border:1px solid <?= $esc($palette['accent']) ?>;outline:1px solid rgba(223,186,91,0.3);outline-offset:-5px;margin-bottom:22px;">
              <tr>
                <td style="padding:20px 18px;">
                  <div style="font-size:10px;letter-spacing:2.6px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"><?= $lang === 'ar' ? 'لوحة الشرف الذهبية' : 'METALLIC HONOUR PLAQUE' ?></div>
                  <div style="font-size:22px;font-weight:800;color:#FFFFFF;margin-top:6px;"><?= $esc($tokens['{{student_name}}']) ?></div>
                  <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:5px;"><?= $esc($tokens['{{department}}']) ?> &bull; <?= $esc($tokens['{{honors_tier}}']) ?></div>
                </td>
              </tr>
            </table>

            <p style="margin:0 0 24px 0;font-size:15px;line-height:1.9;color:#E5E2DC;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- Sharp 3-Column Date Strip -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid <?= $esc($palette['accent']) ?>;background-color:#0B0C0E;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:13px 6px;font-size:11px;letter-spacing:2px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:11px 6px;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;">
                  <div style="font-size:10px;letter-spacing:2.4px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:36px;font-weight:800;color:#FFFFFF;line-height:1.05;"><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;letter-spacing:2.4px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:13px 6px;font-size:11px;letter-spacing:2px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>

            <div style="font-size:14px;font-weight:700;color:#FFFFFF;"><?= $esc($tokens['{{venue}}']) ?></div>
            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:4px;margin-bottom:22px;"><?= $esc($tokens['{{batch_label}}']) ?> &bull; <?= $esc($tokens['{{seat_label}}']) ?></div>

            <a href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:13px 30px;background-color:<?= $esc($palette['accent']) ?>;color:#111315;font-size:13px;font-weight:800;text-decoration:none;letter-spacing:1.2px;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a>

            <div style="margin-top:22px;font-size:12px;color:#B8B4AA;"><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:5px;font-size:11px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{footer_note}}']) ?></div>
            <?= $tracking_pixel ?>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
