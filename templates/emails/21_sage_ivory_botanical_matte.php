<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var array $show @var array $style @var callable $esc @var callable $edit @var callable $join @var callable $joinFields */
$serifEn = "'Playfair Display',Georgia,serif";
$fontBody = $lang === 'ar' ? "'Amiri','Cairo',Tahoma,serif" : $serifEn;
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .sage-matte{width:100%!important;padding:12px!important;}
  .sage-insert{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Outer Layer: Deep Forest Sage Matte with Gold Speckles -->
      <table role="presentation" width="620" data-card-shell="1" class="sage-matte" cellspacing="0" cellpadding="0" border="0" style="max-width:620px;width:100%;background-color:<?= $esc($palette['primary']) ?>;background-image:radial-gradient(rgba(184,144,61,0.34) 1px,transparent 1.5px),radial-gradient(rgba(247,226,164,0.22) 1.2px,transparent 1.8px);background-size:24px 24px,38px 34px;border:1.5px solid <?= $esc($palette['accent']) ?>;padding:22px;border-radius:10px;">
        <tr>
          <td>
            <!-- Inner Layer: Crisp Warm Ivory Invitation Card -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['surface']) ?>;border:1px solid <?= $esc($palette['accent']) ?>;box-shadow:0 16px 32px rgba(0,0,0,0.32);">
              <tr>
                <td class="sage-insert" data-align-slot="1" style="padding:34px 34px;text-align:center;">

                  <?php if ($show['header']): ?>
<!-- Top Botanical Gold Branch Flourish SVG -->
                  <svg width="150" height="32" viewBox="0 0 150 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="margin:0 auto 10px auto;display:block;">
                    <path d="M12 22 C40 12, 58 18, 70 24" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.3"/>
                    <path d="M138 22 C110 12, 92 18, 80 24" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.3"/>
                    <path d="M32 16 C31 9, 40 8, 42 14Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.78"/>
                    <path d="M52 16 C52 9, 60 9, 61 15Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.86"/>
                    <path d="M118 16 C119 9, 110 8, 108 14Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.78"/>
                    <path d="M98 16 C98 9, 90 9, 89 15Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.86"/>
                    <circle cx="75" cy="24" r="2.8" fill="<?= $esc($palette['accent']) ?>"/>
                  </svg>

                  <div style="font-size:11px;letter-spacing:2.6px;color:<?= $esc($palette['accent']) ?>;font-weight:700;">
                    <?= $joinFields(['{{brand_mark}}' => 'brand_mark', '{{university}}' => 'university'], ' &bull; ') ?>
                  </div>
                  <div style="font-size:12px;color:#475B51;margin-top:3px;margin-bottom:18px;"<?= $edit('college') ?>><?= $esc($tokens['{{college}}']) ?></div>
<?php endif; ?>

                  <div style="font-size:12px;font-style:italic;color:<?= $esc($palette['accent']) ?>;margin-bottom:6px;"<?= $edit('sub_headline') ?>><?= $esc($tokens['{{sub_headline}}']) ?></div>
                  <h1 style="margin:0 0 18px 0;font-size:27px;line-height:1.38;color:<?= $esc($palette['text']) ?>;font-weight:800;"<?= $edit('headline') ?>>
                    <?= $esc($tokens['{{headline}}']) ?>
                  </h1>

                  <?php if ($show['plaque']): ?>
<div style="padding:15px 18px;background-color:#F2EFE6;border:1px solid rgba(184,144,61,0.45);margin-bottom:20px;">
                    <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('dedication_label') ?>><?= $esc($tokens['{{dedication_label}}']) ?></div>
                    <div style="font-size:21px;font-weight:800;color:<?= $esc($palette['text']) ?>;margin-top:5px;"<?= $edit('greeting') ?>><?= $esc($tokens['{{student_name}}']) ?></div>
                    <div style="font-size:12px;color:#475B51;margin-top:4px;"><?= $joinFields(['{{department}}' => 'department', '{{honors_tier}}' => 'honors_tier'], ' &bull; ') ?></div>
                  </div>
<?php endif; ?>

                  <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 22px 0;font-size:15px;line-height:1.92;color:<?= $esc($palette['text']) ?>;">
                    <?= $esc($tokens['{{custom_note}}']) ?>
                  </p>

                  <!-- 3-Column Botanical Matte Date Lockup -->
                  <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:20px;">
                    <tr>
                      <td width="32%" style="padding:11px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid rgba(184,144,61,0.45);"<?= $edit('date_day') ?>><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                      <td width="36%" style="padding:9px 6px;border-<?= $esc($align_end) ?>:1px solid rgba(184,144,61,0.45);">
                        <div style="font-size:10px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                        <div style="font-family:<?= $serifEn ?>;font-size:34px;font-weight:800;color:<?= $esc($palette['text']) ?>;line-height:1.05;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                        <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                      </td>
                      <td width="32%" style="padding:11px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_time') ?>><?= $esc($tokens['{{ceremony_time}}']) ?></td>
                    </tr>
                  </table>
<?php endif; ?>

                  <?php if ($show['venue']): ?>
<div style="font-size:14px;font-weight:700;color:<?= $esc($palette['text']) ?>;"<?= $edit('venue') ?>><?= $esc($tokens['{{venue}}']) ?></div>
                  <div style="font-size:12px;color:#475B51;margin-top:4px;margin-bottom:20px;"><?= $joinFields(['{{doors_open}}' => 'doors_open', '{{seat_label}}' => 'seat_label'], ' &bull; ') ?></div>
<?php endif; ?>

                  <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 28px;background-color:<?= $esc($palette['primary']) ?>;color:<?= $esc($palette['cta_text']) ?>;font-size:13px;font-weight:700;text-decoration:none;border-radius:4px;">
                    <?= $esc($tokens['{{cta_label}}']) ?>
                  </a><?php endif; ?>

                  <?php if ($show['footer']): ?>
<div style="margin-top:20px;font-size:12px;color:#475B51;font-weight:700;"<?= $edit('signature') ?>><?= $esc($tokens['{{signature}}']) ?></div>
                  <div style="margin-top:4px;font-size:11px;color:#73847B;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
<?php endif; ?>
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
