<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var callable $esc */
$serifEn = "'Playfair Display',Georgia,'Times New Roman',serif";
$fontBody = $lang === 'ar' ? "'Amiri','Cairo',Tahoma,serif" : $serifEn;
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .misv-card{width:100%!important;}
  .misv-pad{padding:24px 18px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?= $esc($palette['primary']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['primary']) ?>;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Formal Warm Ivory Letter Framed by Fine Burgundy & Antique Gold Double Rules -->
      <table role="presentation" width="600" class="misv-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['surface']) ?>;border:2px solid <?= $esc($palette['accent']) ?>;outline:1px solid #C59B43;outline-offset:-8px;">
        <tr>
          <td style="padding:20px 36px 14px 36px;border-bottom:1px solid rgba(197,155,67,0.45);text-align:center;">
            <!-- Ornamental Calligraphic Emblem (Zero Img / Zero Logo) -->
            <div style="display:inline-block;padding:6px 20px;border:1px solid <?= $esc($palette['accent']) ?>;background-color:<?= $esc($palette['accent']) ?>;color:#FFF8EC;font-family:<?= $serifEn ?>;font-size:14px;font-weight:700;letter-spacing:3px;border-radius:999px;">
              <span dir="ltr"><?= $esc($tokens['{{brand_mark}}']) ?></span>
            </div>
            <div style="font-size:11px;letter-spacing:2.2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;margin-top:10px;text-transform:uppercase;">
              <?= $esc($tokens['{{university}}']) ?>
            </div>
            <div style="font-size:12px;color:#5D4A3A;margin-top:3px;"><?= $esc($tokens['{{college}}']) ?></div>
          </td>
        </tr>

        <tr>
          <td class="misv-pad" style="padding:30px 38px;text-align:<?= $esc($align_start) ?>;">
            <div style="font-size:12px;font-style:italic;color:<?= $esc($palette['accent']) ?>;margin-bottom:6px;"><?= $esc($tokens['{{sub_headline}}']) ?></div>
            <h1 style="margin:0 0 18px 0;font-size:27px;line-height:1.4;color:<?= $esc($palette['text']) ?>;font-weight:700;">
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <p style="margin:0 0 12px 0;font-size:16px;font-weight:700;color:<?= $esc($palette['accent']) ?>;">
              <?= $lang === 'ar' ? 'إلى خريجينا الأعزاء:' : 'Dear Distinguished Graduates,' ?> <?= $esc($tokens['{{student_name}}']) ?>
            </p>
            <div style="font-size:12px;color:#5D4A3A;margin-bottom:18px;">
              <?= $esc($tokens['{{department}}']) ?> &bull; <?= $esc($tokens['{{honors_tier}}']) ?>
            </div>

            <p style="margin:0 0 24px 0;font-size:15px;line-height:1.95;color:#2E221A;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- Formal Stationery 3-Column Date Lockup -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:2px double <?= $esc($palette['accent']) ?>;border-bottom:2px double <?= $esc($palette['accent']) ?>;background-color:#F2E9D7;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:12px 6px;text-align:center;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid #C59B43;"><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:10px 6px;text-align:center;border-<?= $esc($align_end) ?>:1px solid #C59B43;">
                  <div style="font-size:10px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:34px;font-weight:700;color:<?= $esc($palette['text']) ?>;line-height:1.05;"><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:12px 6px;text-align:center;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>

            <div style="font-size:13px;line-height:1.8;margin-bottom:22px;">
              <strong><?= $esc($tokens['{{venue}}']) ?></strong><br>
              <span style="color:#5D4A3A;"><?= $esc($tokens['{{doors_open}}']) ?> &bull; <?= $esc($tokens['{{seat_label}}']) ?></span>
            </div>

            <div style="text-align:center;">
              <a href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 28px;background-color:<?= $esc($palette['accent']) ?>;color:#FFFDF9;font-size:13px;font-weight:700;text-decoration:none;border-radius:4px;">
                <?= $esc($tokens['{{cta_label}}']) ?>
              </a>
            </div>

            <div style="margin-top:22px;padding-top:14px;border-top:1px solid rgba(142,30,36,0.25);font-size:12px;color:#5D4A3A;font-weight:700;text-align:center;">
              <?= $esc($tokens['{{signature}}']) ?>
            </div>
            <div style="margin-top:5px;font-size:11px;color:#7C6B57;text-align:center;"><?= $esc($tokens['{{footer_note}}']) ?></div>
            <?= $tracking_pixel ?>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
