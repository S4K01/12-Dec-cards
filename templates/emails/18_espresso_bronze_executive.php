<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var callable $esc */
$serifEn = "'Cinzel',Georgia,serif";
$fontBody = $lang === 'ar' ? "'Cairo','Tajawal',Tahoma,sans-serif" : "'Plus Jakarta Sans','Segoe UI',Arial,sans-serif";
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .esp-card{width:100%!important;}
  .esp-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:#130D09;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#130D09;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <table role="presentation" width="600" class="esp-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;border:1px solid <?= $esc($palette['accent']) ?>;outline:1px solid rgba(200,138,85,0.4);outline-offset:-10px;">
        <tr>
          <td style="padding:22px 34px;background-color:<?= $esc($palette['surface']) ?>;border-bottom:2px solid <?= $esc($palette['accent']) ?>;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td style="text-align:<?= $esc($align_start) ?>;font-family:<?= $serifEn ?>;font-size:16px;font-weight:700;letter-spacing:3px;color:<?= $esc($palette['accent']) ?>;">
                  <span dir="ltr"><?= $esc($tokens['{{brand_mark}}']) ?></span> EXECUTIVE
                </td>
                <td style="text-align:<?= $esc($align_end) ?>;font-size:11px;color:#DECBB8;"><?= $esc($tokens['{{college}}']) ?></td>
              </tr>
            </table>
          </td>
        </tr>

        <tr>
          <td class="esp-pad" style="padding:34px 36px;text-align:<?= $esc($align_start) ?>;">
            <div style="font-size:11px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;text-transform:uppercase;margin-bottom:8px;">
              <?= $esc($tokens['{{sub_headline}}']) ?>
            </div>
            <h1 style="margin:0 0 20px 0;font-size:28px;line-height:1.36;color:#FFFFFF;font-weight:800;">
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <div style="padding:18px 20px;border-<?= $esc($align_start) ?>:4px solid <?= $esc($palette['accent']) ?>;background-color:<?= $esc($palette['surface']) ?>;margin-bottom:22px;">
              <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;"><?= $lang === 'ar' ? 'دعوة تنفيذية موجهة إلى' : 'EXECUTIVE INVITATION TO' ?></div>
              <div style="font-size:21px;font-weight:800;color:#FFFFFF;margin-top:5px;"><?= $esc($tokens['{{student_name}}']) ?></div>
              <div style="font-size:12px;color:#DECBB8;margin-top:5px;"><?= $esc($tokens['{{department}}']) ?> &bull; <?= $esc($tokens['{{honors_tier}}']) ?></div>
            </div>

            <p style="margin:0 0 24px 0;font-size:15px;line-height:1.88;color:#EFE4D8;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- Clean Boxed 3-Column Copper-Bronze Date Band -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid <?= $esc($palette['accent']) ?>;background-color:<?= $esc($palette['surface']) ?>;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:13px 6px;text-align:center;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid rgba(200,138,85,0.45);"><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:11px 6px;text-align:center;border-<?= $esc($align_end) ?>:1px solid rgba(200,138,85,0.45);">
                  <div style="font-size:10px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:34px;font-weight:700;color:#FFFFFF;line-height:1.05;"><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:13px 6px;text-align:center;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>

            <div style="font-size:14px;font-weight:700;color:#FFFFFF;margin-bottom:4px;"><?= $esc($tokens['{{venue}}']) ?></div>
            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-bottom:24px;"><?= $esc($tokens['{{seat_label}}']) ?> &bull; <?= $esc($tokens['{{doors_open}}']) ?></div>

            <a href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 28px;background-color:<?= $esc($palette['accent']) ?>;color:#1E1510;font-size:13px;font-weight:800;text-decoration:none;border-radius:4px;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a>
          </td>
        </tr>

        <tr>
          <td style="padding:16px 34px;background-color:<?= $esc($palette['surface']) ?>;border-top:1px solid rgba(200,138,85,0.35);font-size:11px;color:#DECBB8;">
            <div><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:4px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{footer_note}}']) ?></div>
            <?= $tracking_pixel ?>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
