<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var callable $esc */
$serifEn = "'Cinzel','Playfair Display',Georgia,serif";
$fontBody = $lang === 'ar' ? "'Amiri','Cairo',Tahoma,serif" : $serifEn;
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;700&family=Cinzel:wght@600;700;800&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .dip-card{width:100%!important;padding:10px!important;}
  .dip-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:#E7DCC6;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#E7DCC6;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Ornate Double-Rule Parchment Charter Frame with Corner Scroll Flourishes -->
      <table role="presentation" width="620" class="dip-card" cellspacing="0" cellpadding="0" border="0" style="max-width:620px;width:100%;background-color:<?= $esc($palette['primary']) ?>;border:4px double <?= $esc($palette['accent']) ?>;padding:12px;">
        <tr>
          <td style="background-color:<?= $esc($palette['surface']) ?>;border:1px solid <?= $esc($palette['accent']) ?>;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td width="25%" align="<?= $esc($align_start) ?>" style="padding:10px 12px;">
                  <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="8" cy="8" r="5" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.2"/>
                    <path d="M13 8 H26 M8 13 V26" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.2"/>
                  </svg>
                </td>
                <td width="50%" align="center" style="font-size:11px;letter-spacing:3px;color:<?= $esc($palette['accent']) ?>;font-weight:700;">
                  <span dir="ltr"><?= $esc($tokens['{{brand_mark}}']) ?></span> CHARTER
                </td>
                <td width="25%" align="<?= $esc($align_end) ?>" style="padding:10px 12px;">
                  <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="20" cy="8" r="5" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.2"/>
                    <path d="M2 8 H15 M20 13 V26" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.2"/>
                  </svg>
                </td>
              </tr>
            </table>

            <div class="dip-pad" style="padding:12px 38px 30px 38px;text-align:center;">
              <div style="font-size:12px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;">
                <?= $esc($tokens['{{university}}']) ?>
              </div>
              <div style="font-size:12px;color:#5B4A30;margin-top:3px;margin-bottom:16px;"><?= $esc($tokens['{{college}}']) ?></div>

              <div style="width:90px;height:1px;background-color:<?= $esc($palette['accent']) ?>;margin:0 auto 16px auto;"></div>

              <div style="font-size:12px;font-style:italic;color:<?= $esc($palette['accent']) ?>;margin-bottom:8px;"><?= $esc($tokens['{{sub_headline}}']) ?></div>
              <h1 style="margin:0 0 20px 0;font-size:27px;line-height:1.4;color:<?= $esc($palette['text']) ?>;font-weight:800;">
                <?= $esc($tokens['{{headline}}']) ?>
              </h1>

              <div style="font-size:11px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;"><?= $lang === 'ar' ? 'يُشهد بأن دعوة تكريم إلى' : 'THIS CHARTER CORDIALLY INVITES' ?></div>
              <div style="font-size:24px;font-weight:800;color:<?= $esc($palette['text']) ?>;margin:8px 0 4px 0;">
                <?= $esc($tokens['{{student_name}}']) ?>
              </div>
              <div style="font-size:13px;color:<?= $esc($palette['accent']) ?>;margin-bottom:20px;">
                <?= $esc($tokens['{{department}}']) ?> &bull; <?= $esc($tokens['{{honors_tier}}']) ?>
              </div>

              <p style="margin:0 0 24px 0;font-size:15px;line-height:1.95;color:#352A1B;">
                <?= $esc($tokens['{{custom_note}}']) ?>
              </p>

              <!-- Classical Diploma 3-Column Date Lockup -->
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:2px double <?= $esc($palette['accent']) ?>;border-bottom:2px double <?= $esc($palette['accent']) ?>;background-color:<?= $esc($palette['primary']) ?>;margin-bottom:22px;">
                <tr>
                  <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                  <td width="36%" style="padding:10px 6px;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;">
                    <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                    <div style="font-family:<?= $serifEn ?>;font-size:35px;font-weight:800;color:<?= $esc($palette['text']) ?>;line-height:1.05;"><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                    <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                  </td>
                  <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_time}}']) ?></td>
                </tr>
              </table>

              <div style="font-size:14px;font-weight:700;color:<?= $esc($palette['text']) ?>;"><?= $esc($tokens['{{venue}}']) ?></div>
              <div style="font-size:12px;color:#5B4A30;margin-top:4px;margin-bottom:22px;"><?= $esc($tokens['{{doors_open}}']) ?> &bull; <?= $esc($tokens['{{seat_label}}']) ?></div>

              <a href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 28px;border:2px solid <?= $esc($palette['accent']) ?>;background-color:<?= $esc($palette['accent']) ?>;color:#FFFDF7;font-size:13px;font-weight:700;text-decoration:none;">
                <?= $esc($tokens['{{cta_label}}']) ?>
              </a>

              <div style="margin-top:22px;padding-top:14px;border-top:1px solid rgba(139,105,38,0.3);font-size:12px;color:#5B4A30;font-weight:700;"><?= $esc($tokens['{{signature}}']) ?></div>
              <div style="margin-top:5px;font-size:11px;color:#7A684C;"><?= $esc($tokens['{{footer_note}}']) ?></div>
              <?= $tracking_pixel ?>
            </div>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
