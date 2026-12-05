<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var array $show @var array $style @var callable $esc @var callable $edit @var callable $join @var callable $joinFields */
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
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;">
  
<tr>
    <td align="center" style="padding:36px 14px;">
      <table role="presentation" width="600" data-card-shell="1" class="esp-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;border:1px solid <?= $esc($palette['accent']) ?>;outline:1px solid rgba(200,138,85,0.4);outline-offset:-10px;">
        <?php if ($show['header']): ?>
<tr>
          <td style="padding:22px 34px;background-color:<?= $esc($palette['surface']) ?>;border-bottom:2px solid <?= $esc($palette['accent']) ?>;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td style="text-align:<?= $esc($align_start) ?>;font-family:<?= $serifEn ?>;font-size:16px;font-weight:700;letter-spacing:3px;color:<?= $esc($palette['accent']) ?>;">
                  <?= $joinFields(['{{brand_mark}}' => 'brand_mark', '{{edition_tag}}' => 'edition_tag'], ' ') ?>
                </td>
                <td style="text-align:<?= $esc($align_end) ?>;font-size:11px;color:#DECBB8;"<?= $edit('college') ?>><?= $esc($tokens['{{college}}']) ?></td>
              </tr>
            </table>
          </td>
        </tr>
<?php endif; ?>

        <tr>
          <td class="esp-pad" data-align-slot="1" style="padding:34px 36px;text-align:<?= $esc($align_start) ?>;">
            <div style="font-size:11px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;text-transform:uppercase;margin-bottom:8px;"<?= $edit('sub_headline') ?>>
              <?= $esc($tokens['{{sub_headline}}']) ?>
            </div>
            <h1 style="margin:0 0 20px 0;font-size:28px;line-height:1.36;color:<?= $esc($palette['text']) ?>;font-weight:800;"<?= $edit('headline') ?>>
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <?php if ($show['plaque']): ?>
<div style="padding:18px 20px;border-<?= $esc($align_start) ?>:4px solid <?= $esc($palette['accent']) ?>;background-color:<?= $esc($palette['surface']) ?>;margin-bottom:22px;">
              <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('dedication_label') ?>><?= $esc($tokens['{{dedication_label}}']) ?></div>
              <div style="font-size:21px;font-weight:800;color:<?= $esc($palette['text']) ?>;margin-top:5px;"<?= $edit('greeting') ?>><?= $esc($tokens['{{student_name}}']) ?></div>
              <div style="font-size:12px;color:#DECBB8;margin-top:5px;"><?= $joinFields(['{{department}}' => 'department', '{{honors_tier}}' => 'honors_tier'], ' &bull; ') ?></div>
            </div>
<?php endif; ?>

            <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 24px 0;font-size:15px;line-height:1.88;color:<?= $esc($palette['text']) ?>;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- Clean Boxed 3-Column Copper-Bronze Date Band -->
            <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid <?= $esc($palette['accent']) ?>;background-color:<?= $esc($palette['surface']) ?>;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:13px 6px;text-align:center;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid rgba(200,138,85,0.45);"<?= $edit('date_day') ?>><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:11px 6px;text-align:center;border-<?= $esc($align_end) ?>:1px solid rgba(200,138,85,0.45);">
                  <div style="font-size:10px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:34px;font-weight:700;color:<?= $esc($palette['text']) ?>;line-height:1.05;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:13px 6px;text-align:center;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_time') ?>><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>
<?php endif; ?>

            <?php if ($show['venue']): ?>
<div style="font-size:14px;font-weight:700;color:<?= $esc($palette['text']) ?>;margin-bottom:4px;"<?= $edit('venue') ?>><?= $esc($tokens['{{venue}}']) ?></div>
            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-bottom:24px;"><?= $joinFields(['{{seat_label}}' => 'seat_label', '{{doors_open}}' => 'doors_open'], ' &bull; ') ?></div>
<?php endif; ?>

            <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 28px;background-color:<?= $esc($palette['accent']) ?>;color:<?= $esc($palette['cta_text']) ?>;font-size:13px;font-weight:800;text-decoration:none;border-radius:4px;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a><?php endif; ?>
          </td>
        </tr>

        <tr>
          <td style="padding:16px 34px;background-color:<?= $esc($palette['surface']) ?>;border-top:1px solid rgba(200,138,85,0.35);font-size:11px;color:#DECBB8;">
            <?php if ($show['footer']): ?>
<div<?= $edit('signature') ?>><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:4px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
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
