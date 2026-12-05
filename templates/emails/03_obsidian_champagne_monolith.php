<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var array $show @var array $style @var callable $esc @var callable $edit @var callable $join @var callable $joinFields */
$sansEn = "'Cinzel','Plus Jakarta Sans','Segoe UI',Arial,sans-serif";
$fontBody = $lang === 'ar' ? "'Cairo','Tajawal',Tahoma,sans-serif" : "'Plus Jakarta Sans','Segoe UI',Arial,sans-serif";
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .mono-wrap{width:100%!important;}
  .mono-pad{padding:24px 18px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;">
  
<tr>
    <td align="center" style="padding:36px 14px;">
      <table role="presentation" width="600" data-card-shell="1" class="mono-wrap" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;border:1px solid <?= $esc($palette['accent']) ?>;">
        <!-- Asymmetrical Swiss-Luxury Architectural Header -->
        <?php if ($show['header']): ?>
<tr>
          <td style="padding:22px 32px;border-bottom:1px solid <?= $esc($palette['accent']) ?>;background-color:<?= $esc($palette['surface']) ?>;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td width="45%" style="text-align:<?= $esc($align_start) ?>;vertical-align:top;">
                  <div style="font-family:<?= $sansEn ?>;font-size:22px;font-weight:700;letter-spacing:4px;color:<?= $esc($palette['accent']) ?>;">
                    <span dir="ltr"<?= $edit('brand_mark') ?>><?= $esc($tokens['{{brand_mark}}']) ?></span>
                  </div>
                  <div style="font-size:10px;letter-spacing:2px;opacity:0.7;margin-top:4px;"<?= $edit('batch_label') ?>><?= $esc($tokens['{{batch_label}}']) ?></div>
                </td>
                <td width="55%" style="text-align:<?= $esc($align_end) ?>;vertical-align:top;border-<?= $esc($align_start) ?>:1px solid rgba(229,198,126,0.35);padding-<?= $esc($align_start) ?>:16px;">
                  <div style="font-size:12px;font-weight:700;color:<?= $esc($palette['text']) ?>;"<?= $edit('university') ?>><?= $esc($tokens['{{university}}']) ?></div>
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;margin-top:4px;"<?= $edit('college') ?>><?= $esc($tokens['{{college}}']) ?></div>
                </td>
              </tr>
            </table>
          </td>
        </tr>
<?php endif; ?>

        <tr>
          <td class="mono-pad" data-align-slot="1" style="padding:34px 32px;text-align:<?= $esc($align_start) ?>;border:1px solid rgba(229,198,126,0.22);margin:10px;">
            <div style="font-size:11px;letter-spacing:2.8px;color:<?= $esc($palette['accent']) ?>;font-weight:700;margin-bottom:10px;"<?= $edit('sub_headline') ?>>
              <?= $esc($tokens['{{sub_headline}}']) ?>
            </div>
            <h1 style="margin:0 0 24px 0;font-size:28px;line-height:1.32;color:<?= $esc($palette['text']) ?>;font-weight:800;"<?= $edit('headline') ?>>
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <?php if ($show['plaque']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid rgba(229,198,126,0.35);margin-bottom:22px;">
              <tr>
                <td style="padding:16px 0;">
                  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                    <tr>
                      <td width="65%" style="vertical-align:top;">
                        <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('dedication_label') ?>><?= $esc($tokens['{{dedication_label}}']) ?></div>
                        <div style="font-size:21px;font-weight:800;color:<?= $esc($palette['text']) ?>;margin-top:4px;"<?= $edit('greeting') ?>><?= $esc($tokens['{{student_name}}']) ?></div>
                      </td>
                      <td width="35%" style="text-align:<?= $esc($align_end) ?>;vertical-align:top;">
                        <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('department') ?>><?= $esc($tokens['{{department}}']) ?></div>
                        <div style="font-size:11px;opacity:0.8;margin-top:4px;"<?= $edit('honors_tier') ?>><?= $esc($tokens['{{honors_tier}}']) ?></div>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
<?php endif; ?>

            <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 26px 0;font-size:15px;line-height:1.88;color:<?= $esc($palette['text']) ?>;opacity:0.9;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- Refined 1px Hairline 3-Column Date Grid -->
            <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid <?= $esc($palette['accent']) ?>;background-color:<?= $esc($palette['surface']) ?>;margin-bottom:22px;">
              <tr>
                <td width="33%" style="padding:14px 8px;text-align:center;font-size:11px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid rgba(229,198,126,0.4);"<?= $edit('date_day') ?>>
                  <?= $esc($tokens['{{ceremony_day}}']) ?>
                </td>
                <td width="34%" style="padding:12px 8px;text-align:center;border-<?= $esc($align_end) ?>:1px solid rgba(229,198,126,0.4);">
                  <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $sansEn ?>;font-size:32px;font-weight:700;color:<?= $esc($palette['text']) ?>;line-height:1.1;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="33%" style="padding:14px 8px;text-align:center;font-size:11px;letter-spacing:1.5px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_time') ?>>
                  <?= $esc($tokens['{{ceremony_time}}']) ?>
                </td>
              </tr>
            </table>
<?php endif; ?>

            <?php if ($show['venue']): ?>
<div style="font-size:13px;line-height:1.7;margin-bottom:24px;">
              <strong<?= $edit('venue') ?> style="color:<?= $esc($palette['text']) ?>;"><?= $esc($tokens['{{venue}}']) ?></strong><?php if ($tokens['{{venue}}'] !== '' && $tokens['{{seat_label}}'] !== ''): ?> &bull; <?php endif; ?>
              <span<?= $edit('seat_label') ?> style="color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{seat_label}}']) ?></span>
            </div>
<?php endif; ?>

            <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 26px;border:1px solid <?= $esc($palette['accent']) ?>;color:<?= $esc($palette['cta_text']) ?>;font-size:12px;font-weight:800;letter-spacing:1.5px;text-decoration:none;text-transform:uppercase;">
              <?= $esc($tokens['{{cta_label}}']) ?> &rarr;
            </a><?php endif; ?>
          </td>
        </tr>

        <tr>
          <td style="padding:16px 32px;border-top:1px solid rgba(229,198,126,0.35);background-color:<?= $esc($palette['surface']) ?>;font-size:11px;color:rgba(247,244,237,0.78);text-align:<?= $esc($align_start) ?>;">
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
