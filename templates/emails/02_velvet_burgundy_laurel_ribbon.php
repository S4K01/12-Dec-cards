<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var array $show @var array $style @var callable $esc @var callable $edit @var callable $join @var callable $joinFields */
$serifEn = "'Playfair Display','Cinzel',Georgia,serif";
$scriptEn = "'Great Vibes','Playfair Display',Georgia,cursive";
$fontBody = $lang === 'ar' ? "'Amiri','Cairo',Tahoma,sans-serif" : $serifEn;
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;600;700;800&family=Great+Vibes&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .burg-wrap{width:100%!important;}
  .burg-pad{padding:24px 16px!important;}
  .burg-script{font-size:26px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;background-image:radial-gradient(rgba(229,191,103,0.22) 1px,transparent 1px);background-size:26px 26px;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <table role="presentation" width="610" data-card-shell="1" class="burg-wrap" cellspacing="0" cellpadding="0" border="0" style="max-width:610px;width:100%;background-color:<?= $esc($palette['primary']) ?>;background-image:radial-gradient(circle at 50% 0%,rgba(229,191,103,0.18),transparent 45%),radial-gradient(circle at 50% 100%,rgba(229,191,103,0.16),transparent 45%);border:2px solid <?= $esc($palette['accent']) ?>;border-radius:12px;overflow:hidden;">
        <!-- Top Opposite Corners: Pure Botanical Laurel Branch (Start) + Satin Wave Ribbon (End) -->
        <tr>
          <td style="padding:0;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td width="50%" align="<?= $esc($align_start) ?>" style="padding:12px 14px 0 14px;">
                  <svg width="96" height="44" viewBox="0 0 96 44" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M6 38 C28 32, 48 18, 84 8" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.4" fill="none"/>
                    <path d="M18 33 C14 23, 22 18, 28 24 C23 28, 19 30, 18 33Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.78"/>
                    <path d="M36 25 C34 15, 43 11, 48 18 C43 21, 39 23, 36 25Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.85"/>
                    <path d="M56 16 C56 7, 66 5, 70 12 C65 14, 60 15, 56 16Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.9"/>
                  </svg>
                </td>
                <td width="50%" align="<?= $esc($align_end) ?>" style="padding:12px 14px 0 14px;">
                  <svg width="96" height="44" viewBox="0 0 96 44" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M6 10 C32 2, 64 26, 92 14" stroke="<?= $esc($palette['accent']) ?>" stroke-width="2.2" opacity="0.72" fill="none"/>
                    <path d="M14 22 C40 12, 68 34, 92 24" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1" opacity="0.5" fill="none"/>
                  </svg>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <tr>
          <td class="burg-pad" data-align-slot="1" style="padding:10px 38px 28px 38px;text-align:center;">

            <?php if ($show['header']): ?>
<!-- Pure Typographic Circular Gold-Rimmed 12/DEC Medallion (ZERO images/caps) -->
            <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:0 auto 16px auto;">
              <tr>
                <td align="center" valign="middle" style="width:88px;height:88px;border-radius:50%;border:2px solid <?= $esc($palette['accent']) ?>;outline:1px solid rgba(229,191,103,0.45);outline-offset:4px;background-color:<?= $esc($palette['surface']) ?>;">
                  <div style="font-family:<?= $serifEn ?>;font-size:15px;font-weight:800;letter-spacing:1.5px;color:<?= $esc($palette['accent']) ?>;"><span dir="ltr"<?= $edit('brand_mark') ?>><?= $esc($tokens['{{brand_mark}}']) ?></span></div>
                  <div style="font-size:9px;letter-spacing:2px;color:<?= $esc($palette['text']) ?>;margin-top:2px;"<?= $edit('class_year') ?>><?= $esc($tokens['{{class_year}}']) ?></div>
                </td>
              </tr>
            </table>

            <div style="font-size:11px;letter-spacing:2.4px;color:<?= $esc($palette['accent']) ?>;font-weight:700;text-transform:uppercase;"<?= $edit('university') ?>>
              <?= $esc($tokens['{{university}}']) ?>
            </div>
            <div style="font-size:12px;opacity:0.84;margin-top:4px;margin-bottom:16px;"<?= $edit('college') ?>><?= $esc($tokens['{{college}}']) ?></div>
<?php endif; ?>

            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;font-weight:700;margin-bottom:6px;"<?= $edit('sub_headline') ?>><?= $esc($tokens['{{sub_headline}}']) ?></div>
            <h1 style="margin:0 0 18px 0;font-size:28px;line-height:1.38;color:<?= $esc($palette['text']) ?>;font-weight:800;"<?= $edit('headline') ?>>
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <!-- Calligraphic Student Tribute -->
            <?php if ($show['plaque']): ?>
            <div style="padding:18px 16px;background-color:<?= $esc($palette['surface']) ?>;border:1px solid rgba(229,191,103,0.55);border-radius:10px;margin-bottom:22px;">
              <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('dedication_label') ?>><?= $esc($tokens['{{dedication_label}}']) ?></div>
              <div class="burg-script" style="font-family:<?= $lang === 'ar' ? $fontBody : $scriptEn ?>;font-size:<?= $lang === 'ar' ? '26px' : '38px' ?>;line-height:1.25;color:<?= $esc($palette['text']) ?>;margin-top:6px;"<?= $edit('greeting') ?>>
                <?= $esc($tokens['{{student_name}}']) ?>
              </div>
              <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:6px;">
                <?= $joinFields(['{{department}}' => 'department', '{{honors_tier}}' => 'honors_tier'], ' &bull; ') ?>
              </div>
            </div>
            <?php endif; ?>

            <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 24px 0;font-size:15px;line-height:1.9;text-align:center;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- Ornamental 3-Column Date Divider -->
            <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:2px double <?= $esc($palette['accent']) ?>;border-bottom:2px double <?= $esc($palette['accent']) ?>;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:12px 6px;text-align:center;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid rgba(229,191,103,0.4);"<?= $edit('date_day') ?>>
                  <?= $esc($tokens['{{ceremony_day}}']) ?>
                </td>
                <td width="36%" style="padding:10px 6px;text-align:center;border-<?= $esc($align_end) ?>:1px solid rgba(229,191,103,0.4);">
                  <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:36px;font-weight:800;line-height:1.05;color:<?= $esc($palette['text']) ?>;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:12px 6px;text-align:center;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_time') ?>>
                  <?= $esc($tokens['{{ceremony_time}}']) ?>
                </td>
              </tr>
            </table>
<?php endif; ?>

            <?php if ($show['venue']): ?>
<div style="font-size:14px;font-weight:700;color:<?= $esc($palette['text']) ?>;"<?= $edit('venue') ?>><?= $esc($tokens['{{venue}}']) ?></div>
            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:4px;margin-bottom:22px;"><?= $joinFields(['{{batch_label}}' => 'batch_label', '{{seat_label}}' => 'seat_label'], ' &bull; ') ?></div>
<?php endif; ?>

            <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:13px 30px;background-color:<?= $esc($palette['accent']) ?>;color:<?= $esc($palette['cta_text']) ?>;font-size:13px;font-weight:800;text-decoration:none;border-radius:999px;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a><?php endif; ?>

            <?php if ($show['footer']): ?>
<div style="margin-top:22px;font-size:12px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('signature') ?>><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:5px;font-size:11px;opacity:0.75;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
<?php endif; ?>
          </td>
        </tr>

        <!-- Bottom Opposite Corners: Ribbon (Start) + Laurel (End) -->
        <tr>
          <td style="padding:0 14px 12px 14px;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td width="50%" align="<?= $esc($align_start) ?>">
                  <svg width="96" height="36" viewBox="0 0 96 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M4 22 C30 32, 62 10, 90 18" stroke="<?= $esc($palette['accent']) ?>" stroke-width="2" opacity="0.7"/>
                  </svg>
                </td>
                <td width="50%" align="<?= $esc($align_end) ?>">
                  <svg width="96" height="36" viewBox="0 0 96 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M90 6 C68 12, 48 24, 12 32" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.4"/>
                    <path d="M72 12 C75 21, 67 25, 62 19 C67 15, 70 13, 72 12Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.82"/>
                    <path d="M52 20 C54 29, 45 32, 40 26 C45 23, 49 21, 52 20Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.88"/>
                  </svg>
                </td>
              </tr>
            </table>
            <?= $tracking_pixel ?>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
