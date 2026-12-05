<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var array $show @var array $style @var callable $esc @var callable $edit @var callable $join @var callable $joinFields */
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
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Ornate Double-Rule Parchment Charter Frame with Corner Scroll Flourishes -->
      <table role="presentation" width="620" data-card-shell="1" class="dip-card" cellspacing="0" cellpadding="0" border="0" style="max-width:620px;width:100%;background-color:<?= $esc($palette['primary']) ?>;border:4px double <?= $esc($palette['accent']) ?>;padding:12px;">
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
                  <?= $joinFields(['{{brand_mark}}' => 'brand_mark', '{{edition_tag}}' => 'edition_tag'], ' ') ?>
                </td>
                <td width="25%" align="<?= $esc($align_end) ?>" style="padding:10px 12px;">
                  <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="20" cy="8" r="5" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.2"/>
                    <path d="M2 8 H15 M20 13 V26" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.2"/>
                  </svg>
                </td>
              </tr>
            </table>

            <div class="dip-pad" data-align-slot="1" style="padding:12px 38px 30px 38px;text-align:center;">

              
<?php if ($show['header']): ?>
<div style="font-size:12px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('university') ?>>
                <?= $esc($tokens['{{university}}']) ?>
              </div>
              <div style="font-size:12px;color:#5B4A30;margin-top:3px;margin-bottom:16px;"<?= $edit('college') ?>><?= $esc($tokens['{{college}}']) ?></div>

              <div style="width:90px;height:1px;background-color:<?= $esc($palette['accent']) ?>;margin:0 auto 16px auto;"></div>
<?php endif; ?>

              <div style="font-size:12px;font-style:italic;color:<?= $esc($palette['accent']) ?>;margin-bottom:8px;"<?= $edit('sub_headline') ?>><?= $esc($tokens['{{sub_headline}}']) ?></div>
              <h1 style="margin:0 0 20px 0;font-size:27px;line-height:1.4;color:<?= $esc($palette['text']) ?>;font-weight:800;"<?= $edit('headline') ?>>
                <?= $esc($tokens['{{headline}}']) ?>
              </h1>

              <?php if ($show['plaque']): ?>
<div style="font-size:11px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('dedication_label') ?>><?= $esc($tokens['{{dedication_label}}']) ?></div>
              <div style="font-size:24px;font-weight:800;color:<?= $esc($palette['text']) ?>;margin:8px 0 4px 0;"<?= $edit('greeting') ?>>
                <?= $esc($tokens['{{student_name}}']) ?>
              </div>
              <div style="font-size:13px;color:<?= $esc($palette['accent']) ?>;margin-bottom:20px;">
                <?= $joinFields(['{{department}}' => 'department', '{{honors_tier}}' => 'honors_tier'], ' &bull; ') ?>
              </div>
<?php endif; ?>

              <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 24px 0;font-size:15px;line-height:1.95;color:<?= $esc($palette['text']) ?>;">
                <?= $esc($tokens['{{custom_note}}']) ?>
              </p>

              <!-- Classical Diploma 3-Column Date Lockup -->
              <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:2px double <?= $esc($palette['accent']) ?>;border-bottom:2px double <?= $esc($palette['accent']) ?>;background-color:<?= $esc($palette['primary']) ?>;margin-bottom:22px;">
                <tr>
                  <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;"<?= $edit('date_day') ?>><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                  <td width="36%" style="padding:10px 6px;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;">
                    <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                    <div style="font-family:<?= $serifEn ?>;font-size:35px;font-weight:800;color:<?= $esc($palette['text']) ?>;line-height:1.05;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                    <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                  </td>
                  <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_time') ?>><?= $esc($tokens['{{ceremony_time}}']) ?></td>
                </tr>
              </table>
<?php endif; ?>

              <?php if ($show['venue']): ?>
<div style="font-size:14px;font-weight:700;color:<?= $esc($palette['text']) ?>;"<?= $edit('venue') ?>><?= $esc($tokens['{{venue}}']) ?></div>
              <div style="font-size:12px;color:#5B4A30;margin-top:4px;margin-bottom:22px;"><?= $joinFields(['{{doors_open}}' => 'doors_open', '{{seat_label}}' => 'seat_label'], ' &bull; ') ?></div>
<?php endif; ?>

              <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 28px;border:2px solid <?= $esc($palette['accent']) ?>;background-color:<?= $esc($palette['accent']) ?>;color:<?= $esc($palette['cta_text']) ?>;font-size:13px;font-weight:700;text-decoration:none;">
                <?= $esc($tokens['{{cta_label}}']) ?>
              </a><?php endif; ?>

              <?php if ($show['footer']): ?>
<div style="margin-top:22px;padding-top:14px;border-top:1px solid rgba(139,105,38,0.3);font-size:12px;color:#5B4A30;font-weight:700;"<?= $edit('signature') ?>><?= $esc($tokens['{{signature}}']) ?></div>
              <div style="margin-top:5px;font-size:11px;color:#7A684C;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
<?php endif; ?>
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
