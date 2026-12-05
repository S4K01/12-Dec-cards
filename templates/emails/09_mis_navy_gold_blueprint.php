<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var array $show @var array $style @var callable $esc @var callable $edit @var callable $join @var callable $joinFields */
$serifEn = "'Playfair Display',Georgia,serif";
$monoEn = "'JetBrains Mono','Consolas',monospace";
$fontBody = $lang === 'ar' ? "'Cairo','Tajawal',Tahoma,sans-serif" : "'Plus Jakarta Sans','Segoe UI',Arial,sans-serif";
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=JetBrains+Mono:wght@500;700&family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .mis-card{width:100%!important;}
  .mis-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;background-image:linear-gradient(rgba(229,190,97,0.06) 1px,transparent 1px),linear-gradient(90deg,rgba(229,190,97,0.06) 1px,transparent 1px);background-size:28px 28px;">
  
<tr>
    <td align="center" style="padding:36px 14px;">
      <table role="presentation" width="600" data-card-shell="1" class="mis-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;background-image:linear-gradient(rgba(229,190,97,0.05) 1px,transparent 1px),linear-gradient(90deg,rgba(229,190,97,0.05) 1px,transparent 1px);background-size:22px 22px;border:1.5px solid <?= $esc($palette['accent']) ?>;border-radius:10px;overflow:hidden;">
        <!-- Subtle Circuit Corner Nodes Header -->
        <?php if ($show['header']): ?>
<tr>
          <td style="padding:16px 26px;background-color:#071326;border-bottom:1px solid <?= $esc($palette['accent']) ?>;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td style="text-align:<?= $esc($align_start) ?>;font-family:<?= $monoEn ?>;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;">
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" style="vertical-align:middle;margin-inline-end:6px;" aria-hidden="true">
                    <circle cx="4" cy="4" r="2" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.4"/>
                    <path d="M6 4 H12 V10" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.2"/>
                    <circle cx="12" cy="12" r="2" fill="<?= $esc($palette['accent']) ?>"/>
                  </svg>
                  <?= $joinFields(['{{brand_mark}}' => 'brand_mark', '{{edition_tag}}' => 'edition_tag'], ' // ') ?>
                </td>
                <td style="text-align:<?= $esc($align_end) ?>;font-size:11px;color:#93C5FD;"<?= $edit('college') ?>>
                  <?= $esc($tokens['{{college}}']) ?>
                </td>
              </tr>
            </table>
          </td>
        </tr>
<?php endif; ?>

        <tr>
          <td class="mis-pad" data-align-slot="1" style="padding:32px 34px;text-align:center;">
            <div style="font-family:<?= $monoEn ?>;font-size:11px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;margin-bottom:8px;"<?= $edit('sub_headline') ?>>
              <?= $esc($tokens['{{sub_headline}}']) ?>
            </div>
            <h1 style="margin:0 0 20px 0;font-family:<?= $lang === 'ar' ? $fontBody : $serifEn ?>;font-size:28px;line-height:1.38;color:<?= $esc($palette['text']) ?>;font-weight:700;"<?= $edit('headline') ?>>
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <?php if ($show['plaque']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['surface']) ?>;border:1px solid rgba(229,190,97,0.55);border-radius:8px;margin-bottom:22px;">
              <tr>
                <td style="padding:18px 20px;text-align:<?= $esc($align_start) ?>;">
                  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                    <tr>
                      <td width="65%">
                        <div style="font-family:<?= $monoEn ?>;font-size:10px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('dedication_label') ?>><?= $esc($tokens['{{dedication_label}}']) ?></div>
                        <div style="font-size:21px;font-weight:800;color:<?= $esc($palette['text']) ?>;margin-top:4px;"<?= $edit('greeting') ?>><?= $esc($tokens['{{student_name}}']) ?></div>
                        <div style="font-size:12px;color:#BFDBFE;margin-top:4px;"<?= $edit('department') ?>><?= $esc($tokens['{{department}}']) ?></div>
                      </td>
                      <td width="35%" style="text-align:<?= $esc($align_end) ?>;vertical-align:top;">
                        <div style="display:inline-block;padding:4px 10px;border:1px solid <?= $esc($palette['accent']) ?>;border-radius:4px;font-family:<?= $monoEn ?>;font-size:11px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('student_code') ?>><?= $esc($tokens['{{student_code}}']) ?></div>
                        <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;margin-top:6px;"<?= $edit('honors_tier') ?>><?= $esc($tokens['{{honors_tier}}']) ?></div>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
<?php endif; ?>

            <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 24px 0;font-size:15px;line-height:1.88;color:<?= $esc($palette['text']) ?>;text-align:<?= $esc($align_start) ?>;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- 3-Column Blueprint Gold Date Grid -->
            <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid <?= $esc($palette['accent']) ?>;background-color:#071326;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:12px 6px;font-family:<?= $monoEn ?>;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid rgba(229,190,97,0.4);"<?= $edit('date_day') ?>><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:10px 6px;border-<?= $esc($align_end) ?>:1px solid rgba(229,190,97,0.4);">
                  <div style="font-family:<?= $monoEn ?>;font-size:10px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:35px;font-weight:700;color:<?= $esc($palette['text']) ?>;line-height:1.05;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-family:<?= $monoEn ?>;font-size:11px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:12px 6px;font-family:<?= $monoEn ?>;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_time') ?>><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>
<?php endif; ?>

            <?php if ($show['venue']): ?>
<div style="font-size:14px;font-weight:700;color:<?= $esc($palette['text']) ?>;"<?= $edit('venue') ?>><?= $esc($tokens['{{venue}}']) ?></div>
            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:4px;margin-bottom:22px;"><?= $joinFields(['{{batch_label}}' => 'batch_label', '{{seat_label}}' => 'seat_label'], ' &bull; ') ?></div>
<?php endif; ?>

            <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 28px;background-color:<?= $esc($palette['accent']) ?>;color:<?= $esc($palette['cta_text']) ?>;font-size:13px;font-weight:800;text-decoration:none;border-radius:6px;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a><?php endif; ?>
          </td>
        </tr>

        <tr>
          <td style="padding:16px 26px;background-color:#071326;border-top:1px solid rgba(229,190,97,0.35);text-align:center;font-size:11px;color:#93C5FD;">
            <?php if ($show['footer']): ?>
<div<?= $edit('signature') ?>><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:4px;opacity:0.8;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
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
