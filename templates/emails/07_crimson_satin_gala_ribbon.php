<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var callable $esc */
$serifEn = "'Playfair Display',Georgia,serif";
$fontBody = $lang === 'ar' ? "'Cairo','Amiri',Tahoma,sans-serif" : $serifEn;
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .rib-card{width:100%!important;}
  .rib-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:#2A060C;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#2A060C;background-image:radial-gradient(rgba(234,196,109,0.22) 1px,transparent 1px);background-size:24px 24px;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <table role="presentation" width="600" class="rib-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;border:2px solid <?= $esc($palette['accent']) ?>;border-radius:14px;overflow:hidden;">
        <!-- Sweeping Gold Silk Satin Ribbon Curves Top -->
        <tr>
          <td style="padding:0;background-image:radial-gradient(circle at 50% 10%,rgba(234,196,109,0.25),transparent 52%);">
            <svg width="100%" height="56" viewBox="0 0 600 56" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="display:block;">
              <path d="M0,12 C150,48 450,-8 600,28" stroke="<?= $esc($palette['accent']) ?>" stroke-width="2.6" fill="none" opacity="0.88"/>
              <path d="M0,26 C180,-4 420,54 600,18" stroke="#FFF1C2" stroke-width="1" fill="none" opacity="0.5"/>
            </svg>
          </td>
        </tr>

        <tr>
          <td class="rib-pad" style="padding:14px 36px 30px 36px;text-align:center;">
            <div style="font-size:12px;font-weight:800;letter-spacing:3px;color:<?= $esc($palette['accent']) ?>;">
              <span dir="ltr"><?= $esc($tokens['{{brand_mark}}']) ?></span> &bull; <?= $esc($tokens['{{batch_label}}']) ?>
            </div>
            <div style="font-size:12px;color:#FFE4E6;margin-top:4px;"><?= $esc($tokens['{{university}}']) ?> — <?= $esc($tokens['{{college}}']) ?></div>

            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:18px;margin-bottom:6px;"><?= $esc($tokens['{{sub_headline}}']) ?></div>
            <h1 style="margin:0 0 20px 0;font-size:28px;line-height:1.38;color:#FFFFFF;font-weight:800;">
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <!-- Centered Gold Silk Ribbon Name Banner -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom:22px;">
              <tr>
                <td style="padding:18px 20px;background-color:<?= $esc($palette['surface']) ?>;border-top:2px solid <?= $esc($palette['accent']) ?>;border-bottom:2px solid <?= $esc($palette['accent']) ?>;border-radius:6px;">
                  <div style="font-size:10px;letter-spacing:2.4px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"><?= $lang === 'ar' ? 'وشاح الشرف والتهنئة لخريجينا' : 'CELEBRATORY RIBBON BANNER' ?></div>
                  <div style="font-size:23px;font-weight:800;color:#FFFFFF;margin-top:6px;"><?= $esc($tokens['{{student_name}}']) ?></div>
                  <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:5px;"><?= $esc($tokens['{{department}}']) ?> &bull; <?= $esc($tokens['{{honors_tier}}']) ?></div>
                </td>
              </tr>
            </table>

            <p style="margin:0 0 24px 0;font-size:15px;line-height:1.88;color:#FFF5F2;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- 3-Column Gold Satin Date Divider -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid rgba(234,196,109,0.45);"><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:10px 6px;border-<?= $esc($align_end) ?>:1px solid rgba(234,196,109,0.45);">
                  <div style="font-size:10px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:36px;font-weight:800;color:#FFFFFF;line-height:1.05;"><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>

            <div style="font-size:14px;font-weight:700;color:#FFFFFF;"><?= $esc($tokens['{{venue}}']) ?></div>
            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:4px;margin-bottom:22px;"><?= $esc($tokens['{{doors_open}}']) ?> &bull; <?= $esc($tokens['{{seat_label}}']) ?></div>

            <a href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:13px 32px;background-color:<?= $esc($palette['accent']) ?>;color:#4A0E17;font-size:13px;font-weight:800;text-decoration:none;border-radius:999px;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a>

            <div style="margin-top:22px;font-size:12px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:6px;font-size:11px;opacity:0.78;"><?= $esc($tokens['{{footer_note}}']) ?></div>
          </td>
        </tr>

        <!-- Sweeping Gold Silk Ribbon Bottom -->
        <tr>
          <td style="padding:0;">
            <svg width="100%" height="44" viewBox="0 0 600 44" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="display:block;">
              <path d="M0,26 C180,-2 420,44 600,12" stroke="<?= $esc($palette['accent']) ?>" stroke-width="2.4" fill="none" opacity="0.82"/>
            </svg>
            <?= $tracking_pixel ?>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
