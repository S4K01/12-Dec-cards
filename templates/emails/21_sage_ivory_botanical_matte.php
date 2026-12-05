<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var callable $esc */
$serifEn = "'Playfair Display',Georgia,serif";
$fontBody = $lang === 'ar' ? "'Amiri','Cairo',Tahoma,serif" : $serifEn;
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .sage-matte{width:100%!important;padding:12px!important;}
  .sage-insert{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:#13211B;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#13211B;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Outer Layer: Deep Forest Sage Matte with Gold Speckles -->
      <table role="presentation" width="620" class="sage-matte" cellspacing="0" cellpadding="0" border="0" style="max-width:620px;width:100%;background-color:<?= $esc($palette['primary']) ?>;background-image:radial-gradient(rgba(184,144,61,0.34) 1px,transparent 1.5px),radial-gradient(rgba(247,226,164,0.22) 1.2px,transparent 1.8px);background-size:24px 24px,38px 34px;border:1.5px solid <?= $esc($palette['accent']) ?>;padding:22px;border-radius:10px;">
        <tr>
          <td>
            <!-- Inner Layer: Crisp Warm Ivory Invitation Card -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['surface']) ?>;border:1px solid <?= $esc($palette['accent']) ?>;box-shadow:0 16px 32px rgba(0,0,0,0.32);">
              <tr>
                <td class="sage-insert" style="padding:34px 34px;text-align:center;">
                  <!-- Top Botanical Gold Branch Flourish SVG -->
                  <svg width="150" height="32" viewBox="0 0 150 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="margin:0 auto 10px auto;display:block;">
                    <path d="M12 22 C40 12, 58 18, 70 24" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.3"/>
                    <path d="M138 22 C110 12, 92 18, 80 24" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.3"/>
                    <path d="M32 16 C31 9, 40 8, 42 14Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.78"/>
                    <path d="M52 16 C52 9, 60 9, 61 15Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.86"/>
                    <path d="M118 16 C119 9, 110 8, 108 14Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.78"/>
                    <path d="M98 16 C98 9, 90 9, 89 15Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.86"/>
                    <circle cx="75" cy="24" r="2.8" fill="<?= $esc($palette['accent']) ?>"/>
                  </svg>

                  <div style="font-size:11px;letter-spacing:2.6px;color:<?= $esc($palette['accent']) ?>;font-weight:700;">
                    <span dir="ltr"><?= $esc($tokens['{{brand_mark}}']) ?></span> &bull; <?= $esc($tokens['{{university}}']) ?>
                  </div>
                  <div style="font-size:12px;color:#475B51;margin-top:3px;margin-bottom:18px;"><?= $esc($tokens['{{college}}']) ?></div>

                  <div style="font-size:12px;font-style:italic;color:<?= $esc($palette['accent']) ?>;margin-bottom:6px;"><?= $esc($tokens['{{sub_headline}}']) ?></div>
                  <h1 style="margin:0 0 18px 0;font-size:27px;line-height:1.38;color:<?= $esc($palette['text']) ?>;font-weight:800;">
                    <?= $esc($tokens['{{headline}}']) ?>
                  </h1>

                  <div style="padding:15px 18px;background-color:#F2EFE6;border:1px solid rgba(184,144,61,0.45);margin-bottom:20px;">
                    <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"><?= $lang === 'ar' ? 'مع أصدق التهاني لخريجينا' : 'IN HONOUR OF OUR GRADUATES' ?></div>
                    <div style="font-size:21px;font-weight:800;color:<?= $esc($palette['text']) ?>;margin-top:5px;"><?= $esc($tokens['{{student_name}}']) ?></div>
                    <div style="font-size:12px;color:#475B51;margin-top:4px;"><?= $esc($tokens['{{department}}']) ?> &bull; <?= $esc($tokens['{{honors_tier}}']) ?></div>
                  </div>

                  <p style="margin:0 0 22px 0;font-size:15px;line-height:1.92;color:#2E3F36;">
                    <?= $esc($tokens['{{custom_note}}']) ?>
                  </p>

                  <!-- 3-Column Botanical Matte Date Lockup -->
                  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:20px;">
                    <tr>
                      <td width="32%" style="padding:11px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid rgba(184,144,61,0.45);"><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                      <td width="36%" style="padding:9px 6px;border-<?= $esc($align_end) ?>:1px solid rgba(184,144,61,0.45);">
                        <div style="font-size:10px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                        <div style="font-family:<?= $serifEn ?>;font-size:34px;font-weight:800;color:<?= $esc($palette['text']) ?>;line-height:1.05;"><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                        <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                      </td>
                      <td width="32%" style="padding:11px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_time}}']) ?></td>
                    </tr>
                  </table>

                  <div style="font-size:14px;font-weight:700;color:<?= $esc($palette['text']) ?>;"><?= $esc($tokens['{{venue}}']) ?></div>
                  <div style="font-size:12px;color:#475B51;margin-top:4px;margin-bottom:20px;"><?= $esc($tokens['{{doors_open}}']) ?> &bull; <?= $esc($tokens['{{seat_label}}']) ?></div>

                  <a href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 28px;background-color:<?= $esc($palette['primary']) ?>;color:#FAF8F3;font-size:13px;font-weight:700;text-decoration:none;border-radius:4px;">
                    <?= $esc($tokens['{{cta_label}}']) ?>
                  </a>

                  <div style="margin-top:20px;font-size:12px;color:#475B51;font-weight:700;"><?= $esc($tokens['{{signature}}']) ?></div>
                  <div style="margin-top:4px;font-size:11px;color:#73847B;"><?= $esc($tokens['{{footer_note}}']) ?></div>
                  <?= $tracking_pixel ?>
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
