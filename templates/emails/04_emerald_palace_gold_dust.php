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
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .em-card{width:100%!important;}
  .em-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:#041E17;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#041E17;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <table role="presentation" width="600" class="em-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;border:3px ridge <?= $esc($palette['accent']) ?>;outline:1px solid rgba(216,179,92,0.5);outline-offset:-9px;">
        <!-- Top Cascading Gold Shimmer Stipple Edge -->
        <tr>
          <td style="height:28px;background-color:<?= $esc($palette['primary']) ?>;background-image:radial-gradient(circle,rgba(216,179,92,0.72) 1px,transparent 1.5px),radial-gradient(circle,rgba(247,226,164,0.5) 1.5px,transparent 2px);background-size:16px 16px,26px 22px;background-position:0 0,8px 9px;border-bottom:1px solid rgba(216,179,92,0.45);">&nbsp;</td>
        </tr>

        <tr>
          <td class="em-pad" style="padding:32px 36px;text-align:center;">
            <!-- Pure Vector Botanical Crown Rule (Zero logo/photo) -->
            <div style="font-size:11px;letter-spacing:3px;color:<?= $esc($palette['accent']) ?>;font-weight:700;">
              &#10022; &nbsp; <span dir="ltr"><?= $esc($tokens['{{brand_mark}}']) ?></span> &bull; <?= $esc($tokens['{{class_year}}']) ?> &nbsp; &#10022;
            </div>
            <div style="font-size:13px;color:#D6EAE2;margin-top:6px;"><?= $esc($tokens['{{university}}']) ?></div>
            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:2px;margin-bottom:20px;"><?= $esc($tokens['{{college}}']) ?></div>

            <div style="font-size:12px;letter-spacing:1.8px;color:<?= $esc($palette['accent']) ?>;margin-bottom:8px;"><?= $esc($tokens['{{sub_headline}}']) ?></div>
            <h1 style="margin:0 0 20px 0;font-size:29px;line-height:1.38;color:#FFFFFF;font-weight:800;">
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['surface']) ?>;border:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:22px;">
              <tr>
                <td style="padding:18px 20px;">
                  <div style="font-size:11px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;"><?= $lang === 'ar' ? 'دعوة تكريم خاصة لـ' : 'WITH ACADEMIC DISTINCTION TO' ?></div>
                  <div style="font-size:22px;font-weight:800;color:#FFFFFF;margin-top:6px;"><?= $esc($tokens['{{student_name}}']) ?></div>
                  <div style="font-size:13px;color:<?= $esc($palette['accent']) ?>;margin-top:5px;"><?= $esc($tokens['{{department}}']) ?> &bull; <?= $esc($tokens['{{honors_tier}}']) ?></div>
                </td>
              </tr>
            </table>

            <p style="margin:0 0 24px 0;font-size:15px;line-height:1.9;color:<?= $esc($palette['text']) ?>;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- 3-Column Brass Date Lockup -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:13px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:11px 6px;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;">
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:36px;font-weight:800;color:#FFFFFF;line-height:1.05;"><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:13px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>

            <div style="font-size:14px;font-weight:700;color:#FFFFFF;margin-bottom:4px;"><?= $esc($tokens['{{venue}}']) ?></div>
            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-bottom:22px;"><?= $esc($tokens['{{dress_code}}']) ?> &bull; <?= $esc($tokens['{{seat_label}}']) ?></div>

            <a href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:13px 30px;background-color:<?= $esc($palette['accent']) ?>;color:#062C22;font-size:13px;font-weight:800;text-decoration:none;border-radius:4px;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a>

            <div style="margin-top:22px;font-size:12px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:6px;font-size:11px;opacity:0.78;"><?= $esc($tokens['{{footer_note}}']) ?></div>
          </td>
        </tr>

        <!-- Bottom Cascading Gold Shimmer Edge -->
        <tr>
          <td style="height:26px;background-color:<?= $esc($palette['primary']) ?>;background-image:radial-gradient(circle,rgba(216,179,92,0.7) 1px,transparent 1.5px),radial-gradient(circle,rgba(247,226,164,0.45) 1.5px,transparent 2px);background-size:16px 16px,24px 20px;background-position:4px 4px,12px 10px;border-top:1px solid rgba(216,179,92,0.45);">
            <?= $tracking_pixel ?>&nbsp;
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
