<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var array $show @var array $style @var callable $esc @var callable $edit @var callable $join @var callable $joinFields */
$sansEn = "'Plus Jakarta Sans','Helvetica Neue',Arial,sans-serif";
$fontBody = $lang === 'ar' ? "'Cairo','Tajawal',Tahoma,sans-serif" : $sansEn;
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .haute-card{width:100%!important;}
  .haute-pad{padding:24px 16px!important;}
  .haute-big{font-size:44px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- High-Fashion Black & Bone-White Editorial Typography Poster -->
      <table role="presentation" width="600" data-card-shell="1" class="haute-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;border:1px solid <?= $esc($palette['accent']) ?>;">
        
<?php if ($show['header']): ?>
<tr>
          <td style="padding:14px 28px;border-bottom:1px solid <?= $esc($palette['accent']) ?>;font-size:10px;letter-spacing:3px;text-transform:uppercase;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td style="text-align:<?= $esc($align_start) ?>;"<?= $edit('college') ?>><?= $esc($tokens['{{college}}']) ?></td>
                <td style="text-align:<?= $esc($align_end) ?>;"<?= $edit('class_year') ?>><?= $esc($tokens['{{class_year}}']) ?></td>
              </tr>
            </table>
          </td>
        </tr>

        <!-- Monumental 12/DEC Typographic Lockup -->
        <tr>
          <td style="padding:26px 28px;border-bottom:1px solid <?= $esc($palette['accent']) ?>;text-align:center;">
            <div class="haute-big" style="font-family:'Playfair Display',Georgia,serif;font-size:58px;font-weight:800;letter-spacing:6px;line-height:1;color:<?= $esc($palette['accent']) ?>;">
              <span dir="ltr"<?= $edit('brand_mark') ?>><?= $esc($tokens['{{brand_mark}}']) ?></span>
            </div>
            <div style="font-size:10px;letter-spacing:4px;margin-top:10px;opacity:0.78;text-transform:uppercase;"<?= $edit('university') ?>>
              <?= $esc($tokens['{{university}}']) ?>
            </div>
          </td>
        </tr>
<?php endif; ?>

        <tr>
          <td class="haute-pad" data-align-slot="1" style="padding:32px 32px;text-align:<?= $esc($align_start) ?>;">
            <div style="font-size:11px;letter-spacing:2.4px;text-transform:uppercase;opacity:0.75;margin-bottom:8px;"<?= $edit('sub_headline') ?>>
              <?= $esc($tokens['{{sub_headline}}']) ?>
            </div>
            <h1 style="margin:0 0 22px 0;font-size:29px;line-height:1.25;color:<?= $esc($palette['text']) ?>;font-weight:900;"<?= $edit('headline') ?>>
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <?php if ($show['plaque']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;background-color:<?= $esc($palette['surface']) ?>;margin-bottom:22px;">
              <tr>
                <td style="padding:18px 16px;">
                  <div style="font-size:10px;letter-spacing:2.4px;opacity:0.7;"<?= $edit('dedication_label') ?>><?= $esc($tokens['{{dedication_label}}']) ?></div>
                  <div style="font-size:23px;font-weight:800;color:<?= $esc($palette['text']) ?>;margin-top:4px;"<?= $edit('greeting') ?>><?= $esc($tokens['{{student_name}}']) ?></div>
                  <div style="font-size:12px;opacity:0.85;margin-top:4px;"><?= $joinFields(['{{department}}' => 'department', '{{honors_tier}}' => 'honors_tier'], ' &bull; ') ?></div>
                </td>
              </tr>
            </table>
<?php endif; ?>

            <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 24px 0;font-size:15px;line-height:1.88;color:<?= $esc($palette['text']) ?>;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- Razor-Sharp 1px 3-Column Date Grid -->
            <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:13px 6px;text-align:center;font-size:11px;letter-spacing:2px;font-weight:800;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;"<?= $edit('date_day') ?>><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:11px 6px;text-align:center;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;">
                  <div style="font-size:10px;letter-spacing:2px;opacity:0.78;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:'Playfair Display',Georgia,serif;font-size:34px;font-weight:800;color:<?= $esc($palette['text']) ?>;line-height:1.05;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;letter-spacing:2px;opacity:0.78;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:13px 6px;text-align:center;font-size:11px;letter-spacing:2px;font-weight:800;"<?= $edit('date_time') ?>><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>
<?php endif; ?>

            <?php if ($show['venue']): ?>
<div style="font-size:13px;font-weight:700;margin-bottom:4px;"<?= $edit('venue') ?>><?= $esc($tokens['{{venue}}']) ?></div>
            <div style="font-size:12px;opacity:0.78;margin-bottom:24px;"><?= $joinFields(['{{batch_label}}' => 'batch_label', '{{seat_label}}' => 'seat_label'], ' &bull; ') ?></div>
<?php endif; ?>

            <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:14px 32px;background-color:<?= $esc($palette['accent']) ?>;color:<?= $esc($palette['cta_text']) ?>;font-size:12px;font-weight:900;letter-spacing:1.5px;text-decoration:none;text-transform:uppercase;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a><?php endif; ?>
          </td>
        </tr>

        <tr>
          <td style="padding:14px 28px;border-top:1px solid <?= $esc($palette['accent']) ?>;font-size:11px;opacity:0.78;">
            <?php if ($show['footer']): ?>
<div<?= $edit('signature') ?>><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:4px;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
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
