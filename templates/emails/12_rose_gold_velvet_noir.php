<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var callable $esc */
$serifEn = "'Playfair Display',Georgia,serif";
$scriptEn = "'Great Vibes','Playfair Display',Georgia,cursive";
$fontBody = $lang === 'ar' ? "'Amiri','Cairo',Tahoma,sans-serif" : $serifEn;
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;600;700&family=Great+Vibes&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .rg-wrap{width:100%!important;}
  .rg-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:#110C0F;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#110C0F;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <table role="presentation" width="600" class="rg-wrap" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;border:1.5px solid <?= $esc($palette['accent']) ?>;border-radius:16px;overflow:hidden;">
        <!-- Rose-Gold Foliage & Curved Ribbon Top -->
        <tr>
          <td style="padding:12px 16px 0 16px;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td width="50%" align="<?= $esc($align_start) ?>">
                  <svg width="86" height="36" viewBox="0 0 86 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M4 32 C24 26, 46 14, 78 6" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.3"/>
                    <path d="M22 25 C19 16, 28 13, 31 19Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.8"/>
                    <path d="M44 16 C43 7, 52 5, 55 12Z" fill="#E5A9A9" opacity="0.82"/>
                  </svg>
                </td>
                <td width="50%" align="<?= $esc($align_end) ?>">
                  <svg width="86" height="36" viewBox="0 0 86 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M6 12 C28 2, 58 28, 84 16" stroke="#E5A9A9" stroke-width="2" opacity="0.72"/>
                  </svg>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <tr>
          <td class="rg-pad" style="padding:10px 36px 32px 36px;text-align:center;">
            <!-- Oval Typographic 12/DEC Crest (Zero photos) -->
            <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:0 auto 14px auto;">
              <tr>
                <td align="center" style="padding:10px 26px;border-radius:999px;border:1.5px solid <?= $esc($palette['accent']) ?>;background-color:<?= $esc($palette['surface']) ?>;">
                  <span style="font-family:<?= $serifEn ?>;font-size:15px;font-weight:700;letter-spacing:3px;color:#E5A9A9;" dir="ltr"><?= $esc($tokens['{{brand_mark}}']) ?></span>
                </td>
              </tr>
            </table>

            <div style="font-size:11px;letter-spacing:2.4px;color:<?= $esc($palette['accent']) ?>;font-weight:700;">
              <?= $esc($tokens['{{university}}']) ?>
            </div>
            <div style="font-size:12px;color:#E8D3D3;margin-top:4px;margin-bottom:18px;"><?= $esc($tokens['{{college}}']) ?></div>

            <div style="font-size:12px;font-style:italic;color:#E5A9A9;margin-bottom:8px;"><?= $esc($tokens['{{sub_headline}}']) ?></div>
            <h1 style="margin:0 0 18px 0;font-size:28px;line-height:1.38;color:#FFFFFF;font-weight:700;">
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <div style="padding:18px 20px;background-color:<?= $esc($palette['surface']) ?>;border:1px solid rgba(212,149,138,0.55);border-radius:14px;margin-bottom:22px;">
              <div style="font-size:10px;letter-spacing:2px;color:#E5A9A9;"><?= $lang === 'ar' ? 'إلى خريجنا العزيز' : 'GRACEFULLY HONOURING' ?></div>
              <div style="font-family:<?= $lang === 'ar' ? $fontBody : $scriptEn ?>;font-size:<?= $lang === 'ar' ? '24px' : '34px' ?>;color:#FFFFFF;margin-top:4px;">
                <?= $esc($tokens['{{student_name}}']) ?>
              </div>
              <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:5px;">
                <?= $esc($tokens['{{department}}']) ?> &bull; <?= $esc($tokens['{{honors_tier}}']) ?>
              </div>
            </div>

            <p style="margin:0 0 24px 0;font-size:15px;line-height:1.9;color:#F8E9E7;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- 3-Column Rose-Gold Hairline Date Lockup -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:#E5A9A9;border-<?= $esc($align_end) ?>:1px solid rgba(212,149,138,0.45);"><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:10px 6px;border-<?= $esc($align_end) ?>:1px solid rgba(212,149,138,0.45);">
                  <div style="font-size:10px;color:#E5A9A9;"><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:35px;font-weight:700;color:#FFFFFF;line-height:1.05;"><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:#E5A9A9;"><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:#E5A9A9;"><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>

            <div style="font-size:14px;font-weight:700;color:#FFFFFF;"><?= $esc($tokens['{{venue}}']) ?></div>
            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:4px;margin-bottom:22px;"><?= $esc($tokens['{{doors_open}}']) ?> &bull; <?= $esc($tokens['{{seat_label}}']) ?></div>

            <a href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 30px;background-color:#E5A9A9;color:#181216;font-size:13px;font-weight:800;text-decoration:none;border-radius:999px;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a>

            <div style="margin-top:22px;font-size:12px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:5px;font-size:11px;opacity:0.75;"><?= $esc($tokens['{{footer_note}}']) ?></div>
            <?= $tracking_pixel ?>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
