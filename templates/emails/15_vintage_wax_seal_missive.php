<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var array $show @var array $style @var callable $esc @var callable $edit @var callable $join @var callable $joinFields */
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
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Formal Warm Ivory Letter Framed by Fine Burgundy & Antique Gold Double Rules -->
      <table role="presentation" width="600" data-card-shell="1" class="misv-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['surface']) ?>;border:2px solid <?= $esc($palette['accent']) ?>;outline:1px solid #C59B43;outline-offset:-8px;">
        
<?php if ($show['header']): ?>
<tr>
          <td style="padding:20px 36px 14px 36px;border-bottom:1px solid rgba(197,155,67,0.45);text-align:center;">
            <!-- Ornamental Calligraphic Emblem (Zero Img / Zero Logo) -->
            <div style="display:inline-block;padding:6px 20px;border:1px solid <?= $esc($palette['accent']) ?>;background-color:<?= $esc($palette['accent']) ?>;color:#FFF8EC;font-family:<?= $serifEn ?>;font-size:14px;font-weight:700;letter-spacing:3px;border-radius:999px;">
              <span dir="ltr"<?= $edit('brand_mark') ?>><?= $esc($tokens['{{brand_mark}}']) ?></span>
            </div>
            <div style="font-size:11px;letter-spacing:2.2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;margin-top:10px;text-transform:uppercase;"<?= $edit('university') ?>>
              <?= $esc($tokens['{{university}}']) ?>
            </div>
            <div style="font-size:12px;color:#5D4A3A;margin-top:3px;"<?= $edit('college') ?>><?= $esc($tokens['{{college}}']) ?></div>
          </td>
        </tr>
<?php endif; ?>

        <tr>
          <td class="misv-pad" data-align-slot="1" style="padding:30px 38px;text-align:<?= $esc($align_start) ?>;">
            <div style="font-size:12px;font-style:italic;color:<?= $esc($palette['accent']) ?>;margin-bottom:6px;"<?= $edit('sub_headline') ?>><?= $esc($tokens['{{sub_headline}}']) ?></div>
            <h1 style="margin:0 0 18px 0;font-size:27px;line-height:1.4;color:<?= $esc($palette['text']) ?>;font-weight:700;"<?= $edit('headline') ?>>
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            
<?php if ($show['plaque']): ?>
<p style="margin:0 0 12px 0;font-size:16px;font-weight:700;color:<?= $esc($palette['accent']) ?>;">
              <span<?= $edit('dedication_label') ?>><?= $esc($tokens['{{dedication_label}}']) ?></span> <span<?= $edit('greeting') ?>><?= $esc($tokens['{{student_name}}']) ?></span>
            </p>
            <div style="font-size:12px;color:#5D4A3A;margin-bottom:18px;">
              <?= $joinFields(['{{department}}' => 'department', '{{honors_tier}}' => 'honors_tier'], ' &bull; ') ?>
            </div>
<?php endif; ?>

            <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 24px 0;font-size:15px;line-height:1.95;color:<?= $esc($palette['text']) ?>;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- Formal Stationery 3-Column Date Lockup -->
            <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:2px double <?= $esc($palette['accent']) ?>;border-bottom:2px double <?= $esc($palette['accent']) ?>;background-color:#F2E9D7;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:12px 6px;text-align:center;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid #C59B43;"<?= $edit('date_day') ?>><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:10px 6px;text-align:center;border-<?= $esc($align_end) ?>:1px solid #C59B43;">
                  <div style="font-size:10px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:34px;font-weight:700;color:<?= $esc($palette['text']) ?>;line-height:1.05;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:12px 6px;text-align:center;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_time') ?>><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>
<?php endif; ?>

            <?php if ($show['venue']): ?>
<div style="font-size:13px;line-height:1.8;margin-bottom:22px;">
              <strong<?= $edit('venue') ?>><?= $esc($tokens['{{venue}}']) ?></strong><br>
              <span style="color:#5D4A3A;"><?= $joinFields(['{{doors_open}}' => 'doors_open', '{{seat_label}}' => 'seat_label'], ' &bull; ') ?></span>
            </div>
<?php endif; ?>

            <div style="text-align:center;">
              <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 28px;background-color:<?= $esc($palette['accent']) ?>;color:<?= $esc($palette['cta_text']) ?>;font-size:13px;font-weight:700;text-decoration:none;border-radius:4px;">
                <?= $esc($tokens['{{cta_label}}']) ?>
              </a><?php endif; ?>
            </div>

            <?php if ($show['footer']): ?>
<div style="margin-top:22px;padding-top:14px;border-top:1px solid rgba(142,30,36,0.25);font-size:12px;color:#5D4A3A;font-weight:700;text-align:center;"<?= $edit('signature') ?>>
              <?= $esc($tokens['{{signature}}']) ?>
            </div>
            <div style="margin-top:5px;font-size:11px;color:#7C6B57;text-align:center;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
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
