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
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;700&family=Cinzel:wght@600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .arch-card{width:100%!important;}
  .arch-inner{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:#150620;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#150620;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Deep Royal Amethyst Outer Frame with Soft Golden Glitter Mist Crown -->
      <table role="presentation" width="600" class="arch-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;background-image:radial-gradient(ellipse at 50% 6%,rgba(232,197,108,0.34),transparent 42%),radial-gradient(circle at 30% 10%,rgba(247,226,164,0.5) 0 1px,transparent 2px),radial-gradient(circle at 70% 12%,rgba(232,197,108,0.55) 0 1.2px,transparent 2px);border:1.5px solid <?= $esc($palette['accent']) ?>;padding:20px;">
        <tr>
          <td>
            <!-- Metallic Gold Architectural Arch Border -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['surface']) ?>;border:2px solid <?= $esc($palette['accent']) ?>;border-top-left-radius:260px;border-top-right-radius:260px;border-bottom-left-radius:10px;border-bottom-right-radius:10px;overflow:hidden;">
              <tr>
                <td class="arch-inner" style="padding:52px 34px 34px 34px;text-align:center;">
                  <div style="font-family:<?= $serifEn ?>;font-size:14px;font-weight:700;letter-spacing:3.5px;color:<?= $esc($palette['accent']) ?>;">
                    &#10022; <span dir="ltr"><?= $esc($tokens['{{brand_mark}}']) ?></span> &#10022;
                  </div>
                  <div style="font-size:11px;letter-spacing:2px;color:#E9D5FF;margin-top:8px;"><?= $esc($tokens['{{university}}']) ?></div>
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;margin-top:3px;margin-bottom:20px;"><?= $esc($tokens['{{college}}']) ?></div>

                  <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-bottom:6px;"><?= $esc($tokens['{{sub_headline}}']) ?></div>
                  <h1 style="margin:0 0 18px 0;font-size:27px;line-height:1.38;color:#FFFFFF;font-weight:800;">
                    <?= $esc($tokens['{{headline}}']) ?>
                  </h1>

                  <div style="padding:16px 18px;background-color:rgba(21,6,32,0.62);border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:20px;">
                    <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;"><?= $lang === 'ar' ? 'تحت قوس التتويج لـ' : 'ROYAL ARCH INVITATION FOR' ?></div>
                    <div style="font-size:22px;font-weight:800;color:#FFFFFF;margin-top:5px;"><?= $esc($tokens['{{student_name}}']) ?></div>
                    <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:5px;"><?= $esc($tokens['{{department}}']) ?> &bull; <?= $esc($tokens['{{honors_tier}}']) ?></div>
                  </div>

                  <p style="margin:0 0 24px 0;font-size:15px;line-height:1.9;color:#F3E8FF;">
                    <?= $esc($tokens['{{custom_note}}']) ?>
                  </p>

                  <!-- 3-Column Arch Gold Date Lockup -->
                  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:22px;">
                    <tr>
                      <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid rgba(232,197,108,0.45);"><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                      <td width="36%" style="padding:10px 6px;border-<?= $esc($align_end) ?>:1px solid rgba(232,197,108,0.45);">
                        <div style="font-size:10px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                        <div style="font-family:<?= $serifEn ?>;font-size:35px;font-weight:800;color:#FFFFFF;line-height:1.05;"><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                        <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                      </td>
                      <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_time}}']) ?></td>
                    </tr>
                  </table>

                  <div style="font-size:14px;font-weight:700;color:#FFFFFF;"><?= $esc($tokens['{{venue}}']) ?></div>
                  <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:4px;margin-bottom:22px;"><?= $esc($tokens['{{doors_open}}']) ?> &bull; <?= $esc($tokens['{{seat_label}}']) ?></div>

                  <a href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 30px;background-color:<?= $esc($palette['accent']) ?>;color:#260C36;font-size:13px;font-weight:800;text-decoration:none;border-radius:999px;">
                    <?= $esc($tokens['{{cta_label}}']) ?>
                  </a>

                  <div style="margin-top:22px;font-size:12px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{signature}}']) ?></div>
                  <div style="margin-top:5px;font-size:11px;color:#E9D5FF;"><?= $esc($tokens['{{footer_note}}']) ?></div>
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
