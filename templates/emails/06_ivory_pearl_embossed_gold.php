<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var callable $esc */
$serifEn = "'Playfair Display','Cinzel',Georgia,serif";
$fontBody = $lang === 'ar' ? "'Amiri','Cairo',Tahoma,serif" : $serifEn;
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;600;700;800&family=Cinzel:wght@600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .pearl-shell{width:100%!important;padding:10px!important;}
  .pearl-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:#EFE9DC;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#EFE9DC;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Warm Pearl Ivory Notched Royal Embossed Double Frame -->
      <table role="presentation" width="600" class="pearl-shell" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;border:2px solid <?= $esc($palette['accent']) ?>;padding:12px;">
        <tr>
          <td style="background-color:<?= $esc($palette['surface']) ?>;border:1px solid <?= $esc($palette['accent']) ?>;box-shadow:inset 0 0 0 4px #FAF6EE,inset 0 0 0 5px rgba(158,120,46,0.45);">
            <!-- Opposite Delicate Botanical Corner Sprigs -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td width="50%" align="<?= $esc($align_start) ?>" style="padding:12px 14px 0 14px;">
                  <svg width="78" height="32" viewBox="0 0 78 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M4 28 C22 24, 42 12, 70 6" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.3"/>
                    <path d="M18 22 C16 14, 24 12, 27 18Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.72"/>
                    <path d="M38 15 C38 7, 46 6, 48 12Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.82"/>
                  </svg>
                </td>
                <td width="50%" align="<?= $esc($align_end) ?>" style="padding:12px 14px 0 14px;">
                  <div style="display:inline-block;padding:2px 10px;border:1px solid <?= $esc($palette['accent']) ?>;font-family:<?= $serifEn ?>;font-size:11px;font-weight:700;color:<?= $esc($palette['accent']) ?>;letter-spacing:2px;">
                    <span dir="ltr"><?= $esc($tokens['{{brand_mark}}']) ?></span>
                  </div>
                </td>
              </tr>
            </table>

            <div class="pearl-pad" style="padding:14px 36px 28px 36px;text-align:center;">
              <div style="font-size:11px;letter-spacing:2.4px;color:<?= $esc($palette['accent']) ?>;font-weight:700;text-transform:uppercase;">
                <?= $esc($tokens['{{university}}']) ?>
              </div>
              <div style="font-size:12px;color:#5A4E3B;margin-top:4px;margin-bottom:18px;"><?= $esc($tokens['{{college}}']) ?></div>

              <div style="font-size:12px;font-style:italic;color:<?= $esc($palette['accent']) ?>;margin-bottom:8px;"><?= $esc($tokens['{{sub_headline}}']) ?></div>
              <h1 style="margin:0 0 18px 0;font-size:28px;line-height:1.38;color:<?= $esc($palette['text']) ?>;font-weight:800;">
                <?= $esc($tokens['{{headline}}']) ?>
              </h1>

              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['primary']) ?>;border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:22px;">
                <tr>
                  <td style="padding:16px 18px;">
                    <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"><?= $lang === 'ar' ? 'دعوة تكريم خاصة إلى' : 'PROUDLY HONOURING' ?></div>
                    <div style="font-size:22px;font-weight:800;color:<?= $esc($palette['text']) ?>;margin-top:5px;"><?= $esc($tokens['{{student_name}}']) ?></div>
                    <div style="font-size:12px;color:#5A4E3B;margin-top:5px;"><?= $esc($tokens['{{department}}']) ?> &bull; <?= $esc($tokens['{{honors_tier}}']) ?></div>
                  </td>
                </tr>
              </table>

              <p style="margin:0 0 24px 0;font-size:15px;line-height:1.95;color:#2E281F;">
                <?= $esc($tokens['{{custom_note}}']) ?>
              </p>

              <!-- Burnished Gold 3-Column Date Lockup -->
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:2px solid <?= $esc($palette['accent']) ?>;border-bottom:2px solid <?= $esc($palette['accent']) ?>;margin-bottom:22px;">
                <tr>
                  <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                  <td width="36%" style="padding:10px 6px;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;">
                    <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                    <div style="font-family:<?= $serifEn ?>;font-size:36px;font-weight:800;color:<?= $esc($palette['text']) ?>;line-height:1.05;"><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                    <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                  </td>
                  <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_time}}']) ?></td>
                </tr>
              </table>

              <div style="font-size:14px;font-weight:700;color:<?= $esc($palette['text']) ?>;"><?= $esc($tokens['{{venue}}']) ?></div>
              <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:4px;margin-bottom:22px;"><?= $esc($tokens['{{doors_open}}']) ?> &bull; <?= $esc($tokens['{{seat_label}}']) ?></div>

              <a href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 30px;background-color:<?= $esc($palette['accent']) ?>;color:#FFFFFF;font-size:13px;font-weight:800;text-decoration:none;border-radius:4px;">
                <?= $esc($tokens['{{cta_label}}']) ?>
              </a>

              <div style="margin-top:22px;font-size:12px;color:#5A4E3B;font-weight:700;"><?= $esc($tokens['{{signature}}']) ?></div>
              <div style="margin-top:5px;font-size:11px;color:#7D6E57;"><?= $esc($tokens['{{footer_note}}']) ?></div>
            </div>

            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td width="50%" style="padding:0 14px 12px 14px;">&nbsp;</td>
                <td width="50%" align="<?= $esc($align_end) ?>" style="padding:0 14px 12px 14px;">
                  <svg width="78" height="28" viewBox="0 0 78 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M74 4 C56 8, 36 20, 8 24" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.3"/>
                    <path d="M58 10 C60 18, 52 20, 49 14Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.72"/>
                  </svg>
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
