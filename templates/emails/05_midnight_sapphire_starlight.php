<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var array $show @var array $style @var callable $esc @var callable $edit @var callable $join @var callable $joinFields */
$serifEn = "'Cinzel','Playfair Display',Georgia,serif";
$fontBody = $lang === 'ar' ? "'Cairo','Amiri',Tahoma,sans-serif" : "'Plus Jakarta Sans','Segoe UI',Arial,sans-serif";
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;600;700;800&family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .sap-wrap{width:100%!important;}
  .sap-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Dual Silver & Gold Double Hairline Frame with Upper Starlight Halo -->
      <table role="presentation" width="600" data-card-shell="1" class="sap-wrap" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;background-image:radial-gradient(ellipse at 50% 0%,rgba(241,202,108,0.28),transparent 48%),radial-gradient(circle at 20% 8%,rgba(226,232,240,0.45) 0 1px,transparent 2px),radial-gradient(circle at 80% 10%,rgba(241,202,108,0.5) 0 1.2px,transparent 2px),radial-gradient(circle at 50% 5%,rgba(255,255,255,0.6) 0 1.4px,transparent 2px);border:1px solid #CBD5E1;outline:1px solid <?= $esc($palette['accent']) ?>;outline-offset:-8px;border-radius:10px;">
        <tr>
          <td class="sap-pad" data-align-slot="1" style="padding:36px 34px;text-align:center;">

            <?php if ($show['header']): ?>
<div style="font-size:11px;letter-spacing:3.2px;color:#CBD5E1;font-weight:700;"<?= $edit('university') ?>>
              &#10023; &nbsp; <?= $esc($tokens['{{university}}']) ?> &nbsp; &#10023;
            </div>
            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:4px;"<?= $edit('college') ?>><?= $esc($tokens['{{college}}']) ?></div>

            <!-- Diamond-Accented Divider -->
            <table role="presentation" width="84%" cellspacing="0" cellpadding="0" border="0" style="margin:18px auto;">
              <tr>
                <td style="border-bottom:1px solid #94A3B8;height:6px;width:44%;"></td>
                <td style="width:12%;text-align:center;color:<?= $esc($palette['accent']) ?>;font-size:14px;">&#9670;</td>
                <td style="border-bottom:1px solid #94A3B8;height:6px;width:44%;"></td>
              </tr>
            </table>
<?php endif; ?>

            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;letter-spacing:1.6px;margin-bottom:8px;"<?= $edit('sub_headline') ?>><?= $esc($tokens['{{sub_headline}}']) ?></div>
            <h1 style="margin:0 0 20px 0;font-family:<?= $lang === 'ar' ? $fontBody : $serifEn ?>;font-size:28px;line-height:1.38;color:<?= $esc($palette['text']) ?>;font-weight:700;"<?= $edit('headline') ?>>
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <?php if ($show['plaque']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['surface']) ?>;border:1px solid #94A3B8;border-radius:8px;margin-bottom:22px;">
              <tr>
                <td style="padding:18px 20px;">
                  <div style="font-size:11px;letter-spacing:2px;color:#CBD5E1;"<?= $edit('dedication_label') ?>><?= $esc($tokens['{{dedication_label}}']) ?></div>
                  <div style="font-size:21px;font-weight:800;color:<?= $esc($palette['accent']) ?>;margin-top:6px;"<?= $edit('greeting') ?>><?= $esc($tokens['{{student_name}}']) ?></div>
                  <div style="font-size:13px;color:#E2E8F0;margin-top:5px;"><?= $joinFields(['{{department}}' => 'department', '{{honors_tier}}' => 'honors_tier'], ' &bull; ') ?></div>
                </td>
              </tr>
            </table>
<?php endif; ?>

            <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 24px 0;font-size:15px;line-height:1.88;color:#E2E8F0;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- 3-Column Date Lockup with Silver/Gold Hairlines -->
            
<?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid #94A3B8;border-bottom:1px solid #94A3B8;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:13px 6px;font-size:12px;font-weight:700;color:#CBD5E1;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;"<?= $edit('date_day') ?>><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:11px 6px;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;">
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:36px;font-weight:700;color:<?= $esc($palette['text']) ?>;line-height:1.05;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:#CBD5E1;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:13px 6px;font-size:12px;font-weight:700;color:#CBD5E1;"<?= $edit('date_time') ?>><?= $esc($tokens['{{ceremony_time}}']) ?></td>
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
<div style="margin-top:22px;font-size:12px;color:#CBD5E1;"<?= $edit('signature') ?>><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:6px;font-size:11px;color:#94A3B8;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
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
