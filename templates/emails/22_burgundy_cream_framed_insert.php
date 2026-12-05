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
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;700&family=Cinzel:wght@600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .burg-matte{width:100%!important;padding:12px!important;}
  .burg-insert{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Deep Burgundy Outer Matte with Gold Shimmer Surrounding Sharp Cream Insert -->
      <table role="presentation" width="620" data-card-shell="1" class="burg-matte" cellspacing="0" cellpadding="0" border="0" style="max-width:620px;width:100%;background-color:<?= $esc($palette['primary']) ?>;background-image:radial-gradient(rgba(232,193,112,0.34) 1px,transparent 1.5px),radial-gradient(rgba(255,243,210,0.22) 1px,transparent 1.6px);background-size:22px 22px,34px 30px;border:2px solid #D4AF37;padding:22px;">
        <tr>
          <td>
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['surface']) ?>;border:1px solid <?= $esc($palette['accent']) ?>;box-shadow:inset 0 0 0 5px #FFFDF8,inset 0 0 0 6px rgba(158,119,48,0.45);">
              <!-- Antique Brass Corner Brackets -->
              <tr>
                <td style="padding:10px 12px 0 12px;">
                  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                    <tr>
                      <td width="50%" align="<?= $esc($align_start) ?>">
                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                          <path d="M2 24 V2 H24" stroke="<?= $esc($palette['accent']) ?>" stroke-width="2"/>
                        </svg>
                      </td>
                      <td width="50%" align="<?= $esc($align_end) ?>">
                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                          <path d="M2 2 H24 V24" stroke="<?= $esc($palette['accent']) ?>" stroke-width="2"/>
                        </svg>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>

              <tr>
                <td class="burg-insert" data-align-slot="1" style="padding:10px 36px 26px 36px;text-align:center;">

                  <?php if ($show['header']): ?>
<div style="font-size:11px;letter-spacing:3px;color:#7A1922;font-weight:800;">
                    <?= $joinFields(['{{brand_mark}}' => 'brand_mark', '{{university}}' => 'university'], ' &bull; ') ?>
                  </div>
                  <div style="font-size:12px;color:#6E4F4B;margin-top:4px;margin-bottom:16px;"<?= $edit('college') ?>><?= $esc($tokens['{{college}}']) ?></div>
<?php endif; ?>

                  <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;font-weight:700;margin-bottom:6px;"<?= $edit('sub_headline') ?>><?= $esc($tokens['{{sub_headline}}']) ?></div>
                  <h1 style="margin:0 0 18px 0;font-size:27px;line-height:1.38;color:<?= $esc($palette['text']) ?>;font-weight:800;"<?= $edit('headline') ?>>
                    <?= $esc($tokens['{{headline}}']) ?>
                  </h1>

                  <?php if ($show['plaque']): ?>
<div style="padding:16px 18px;border:1px solid <?= $esc($palette['accent']) ?>;background-color:#FAF4EA;margin-bottom:20px;">
                    <div style="font-size:10px;letter-spacing:2px;color:#7A1922;font-weight:700;"<?= $edit('dedication_label') ?>><?= $esc($tokens['{{dedication_label}}']) ?></div>
                    <div style="font-size:22px;font-weight:800;color:<?= $esc($palette['text']) ?>;margin-top:5px;"<?= $edit('greeting') ?>><?= $esc($tokens['{{student_name}}']) ?></div>
                    <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:4px;font-weight:700;"><?= $joinFields(['{{department}}' => 'department', '{{honors_tier}}' => 'honors_tier'], ' &bull; ') ?></div>
                  </div>
<?php endif; ?>

                  <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 22px 0;font-size:15px;line-height:1.92;color:<?= $esc($palette['text']) ?>;">
                    <?= $esc($tokens['{{custom_note}}']) ?>
                  </p>

                  <!-- Classic 3-Column Date Lockup -->
                  <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:2px solid <?= $esc($palette['accent']) ?>;border-bottom:2px solid <?= $esc($palette['accent']) ?>;margin-bottom:20px;">
                    <tr>
                      <td width="32%" style="padding:11px 6px;font-size:12px;font-weight:700;color:#7A1922;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;"<?= $edit('date_day') ?>><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                      <td width="36%" style="padding:9px 6px;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;">
                        <div style="font-size:10px;color:#7A1922;font-weight:700;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                        <div style="font-family:<?= $serifEn ?>;font-size:34px;font-weight:800;color:<?= $esc($palette['text']) ?>;line-height:1.05;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                        <div style="font-size:11px;color:#7A1922;font-weight:700;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                      </td>
                      <td width="32%" style="padding:11px 6px;font-size:12px;font-weight:700;color:#7A1922;"<?= $edit('date_time') ?>><?= $esc($tokens['{{ceremony_time}}']) ?></td>
                    </tr>
                  </table>
<?php endif; ?>

                  <?php if ($show['venue']): ?>
<div style="font-size:14px;font-weight:700;color:<?= $esc($palette['text']) ?>;"<?= $edit('venue') ?>><?= $esc($tokens['{{venue}}']) ?></div>
                  <div style="font-size:12px;color:#6E4F4B;margin-top:4px;margin-bottom:20px;"><?= $joinFields(['{{doors_open}}' => 'doors_open', '{{seat_label}}' => 'seat_label'], ' &bull; ') ?></div>
<?php endif; ?>

                  <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 28px;background-color:<?= $esc($palette['primary']) ?>;color:<?= $esc($palette['cta_text']) ?>;font-size:13px;font-weight:700;text-decoration:none;">
                    <?= $esc($tokens['{{cta_label}}']) ?>
                  </a><?php endif; ?>

                  <?php if ($show['footer']): ?>
<div style="margin-top:20px;font-size:12px;color:#6E4F4B;font-weight:700;"<?= $edit('signature') ?>><?= $esc($tokens['{{signature}}']) ?></div>
                  <div style="margin-top:4px;font-size:11px;color:#8D746A;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
<?php endif; ?>
                </td>
              </tr>

              <tr>
                <td style="padding:0 12px 10px 12px;">
                  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                    <tr>
                      <td width="50%" align="<?= $esc($align_start) ?>">
                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                          <path d="M2 2 V24 H24" stroke="<?= $esc($palette['accent']) ?>" stroke-width="2"/>
                        </svg>
                      </td>
                      <td width="50%" align="<?= $esc($align_end) ?>">
                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                          <path d="M24 2 V24 H2" stroke="<?= $esc($palette['accent']) ?>" stroke-width="2"/>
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
    </td>
  </tr>
</table>
</body>
</html>
