<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var array $show @var array $style @var callable $esc @var callable $edit @var callable $join @var callable $joinFields */
$serifEn = "'Playfair Display','Cinzel',Georgia,serif";
$fontBody = $lang === 'ar' ? "'Amiri','Cairo',Tahoma,sans-serif" : $serifEn;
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
  .fare-card{width:100%!important;}
  .fare-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Post-Ceremony Farewell & Reflection: Midnight Indigo with Gold Stardust Halo -->
      <table role="presentation" width="600" data-card-shell="1" class="fare-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;background-image:radial-gradient(ellipse at 50% 0%,rgba(243,204,104,0.28),transparent 48%),radial-gradient(circle at 18% 12%,rgba(243,204,104,0.5) 0 1.2px,transparent 2px),radial-gradient(circle at 82% 14%,rgba(255,244,200,0.48) 0 1px,transparent 2px);border:1.5px solid <?= $esc($palette['accent']) ?>;border-radius:14px;overflow:hidden;">
        <tr>
          <td class="fare-pad" data-align-slot="1" style="padding:34px 36px;text-align:center;">

            <?php if ($show['header']): ?>
<!-- Crowned Ornamental Botanical Wreath Divider (Zero images/logos) -->
            <svg width="140" height="30" viewBox="0 0 140 30" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="margin:0 auto 10px auto;display:block;">
              <path d="M16 20 C42 10, 56 16, 66 22" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.3"/>
              <path d="M124 20 C98 10, 84 16, 74 22" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.3"/>
              <path d="M36 14 C35 7, 44 7, 45 13Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.88"/>
              <path d="M104 14 C105 7, 96 7, 95 13Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.88"/>
              <polygon points="70,6 73,12 79,15 73,18 70,24 67,18 61,15 67,12" fill="<?= $esc($palette['accent']) ?>"/>
            </svg>

            <div style="font-size:11px;letter-spacing:3px;color:<?= $esc($palette['accent']) ?>;font-weight:700;">
              <?= $joinFields(['{{brand_mark}}' => 'brand_mark', '{{university}}' => 'university'], ' &bull; ') ?>
            </div>
            <div style="font-size:11px;color:#C7D2FE;margin-top:4px;margin-bottom:18px;"<?= $edit('college') ?>><?= $esc($tokens['{{college}}']) ?></div>

            <!-- Ribbon Title Banner -->
<?php endif; ?>
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['surface']) ?>;border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:20px;">
              <tr>
                <td style="padding:18px 16px;">
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;margin-bottom:6px;"<?= $edit('sub_headline') ?>><?= $esc($tokens['{{sub_headline}}']) ?></div>
                  <h1 style="margin:0;font-size:27px;line-height:1.36;color:<?= $esc($palette['text']) ?>;font-weight:800;"<?= $edit('headline') ?>>
                    <?= $esc($tokens['{{headline}}']) ?>
                  </h1>
                </td>
              </tr>
            </table>

            <!-- Structured Milestone Gratitude Section -->
            <?php if ($show['plaque']): ?>
<div style="padding:16px 20px;border:1px solid rgba(243,204,104,0.4);border-radius:10px;background-color:rgba(6,9,24,0.52);margin-bottom:20px;">
              <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('dedication_label') ?>><?= $esc($tokens['{{dedication_label}}']) ?></div>
              <div style="font-size:21px;font-weight:800;color:<?= $esc($palette['text']) ?>;margin-top:5px;"<?= $edit('greeting') ?>><?= $esc($tokens['{{student_name}}']) ?></div>
              <div style="font-size:12px;color:#C7D2FE;margin-top:5px;"><?= $joinFields(['{{department}}' => 'department', '{{honors_tier}}' => 'honors_tier'], ' &bull; ') ?></div>
            </div>
<?php endif; ?>

            <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 24px 0;font-size:15px;line-height:1.9;color:<?= $esc($palette['text']) ?>;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- 3-Column Commemorative Date Lockup -->
            <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:11px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid rgba(243,204,104,0.4);"<?= $edit('date_day') ?>><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:9px 6px;border-<?= $esc($align_end) ?>:1px solid rgba(243,204,104,0.4);">
                  <div style="font-size:10px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:34px;font-weight:800;color:<?= $esc($palette['text']) ?>;line-height:1.05;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:11px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_time') ?>><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>
<?php endif; ?>

            <?php if ($show['venue']): ?>
<div style="font-size:13px;color:#C7D2FE;margin-bottom:22px;"><?= $joinFields(['{{venue}}' => 'venue', '{{batch_label}}' => 'batch_label'], ' &bull; ') ?></div>
<?php endif; ?>

            <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:14px 32px;background-color:<?= $esc($palette['accent']) ?>;color:<?= $esc($palette['cta_text']) ?>;font-size:14px;font-weight:800;text-decoration:none;border-radius:999px;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a><?php endif; ?>

            <?php if ($show['footer']): ?>
<div style="margin-top:24px;padding-top:14px;border-top:1px solid rgba(243,204,104,0.3);font-size:12px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('signature') ?>>
              <?= $esc($tokens['{{signature}}']) ?>
            </div>
            <div style="margin-top:5px;font-size:11px;color:#A5B4FC;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
<?php endif; ?>
            <?= $tracking_pixel ?>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
