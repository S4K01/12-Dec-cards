<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var array $show @var array $style @var callable $esc @var callable $edit @var callable $join @var callable $joinFields */
$serifEn = "'Cinzel','Playfair Display',Georgia,serif";
$fontBody = $lang === 'ar' ? "'Cairo','Amiri',Tahoma,sans-serif" : $serifEn;
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;700;800&family=Cinzel:wght@600;700;800&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .deco-card{width:100%!important;}
  .deco-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <table role="presentation" width="600" data-card-shell="1" class="deco-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;border:3px double <?= $esc($palette['accent']) ?>;outline:1px solid <?= $esc($palette['accent']) ?>;outline-offset:-8px;">
        <!-- Stepped Geometric Art-Deco Gold Corner Fans -->
        <tr>
          <td style="padding:10px 12px 0 12px;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td width="50%" align="<?= $esc($align_start) ?>">
                  <svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M4 50 V4 H50" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.6"/>
                    <path d="M4 36 A32 32 0 0 0 36 4" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.1"/>
                    <path d="M4 22 A18 18 0 0 0 22 4" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.1"/>
                    <line x1="4" y1="4" x2="28" y2="28" stroke="<?= $esc($palette['accent']) ?>" stroke-width="0.9"/>
                  </svg>
                </td>
                <td width="50%" align="<?= $esc($align_end) ?>">
                  <svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M6 4 H52 V50" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.6"/>
                    <path d="M20 4 A32 32 0 0 0 52 36" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.1"/>
                    <path d="M34 4 A18 18 0 0 0 52 22" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.1"/>
                    <line x1="52" y1="4" x2="28" y2="28" stroke="<?= $esc($palette['accent']) ?>" stroke-width="0.9"/>
                  </svg>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <tr>
          <td class="deco-pad" data-align-slot="1" style="padding:0 36px 32px 36px;text-align:center;">

            <?php if ($show['header']): ?>
<!-- Symmetrical Gold Sunburst Top Divider -->
            <svg width="160" height="28" viewBox="0 0 160 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="margin:0 auto 8px auto;display:block;">
              <line x1="10" y1="24" x2="150" y2="24" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.3"/>
              <line x1="80" y1="24" x2="80" y2="4" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.6"/>
              <line x1="80" y1="24" x2="54" y2="9" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.1"/>
              <line x1="80" y1="24" x2="106" y2="9" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.1"/>
              <line x1="80" y1="24" x2="36" y2="16" stroke="<?= $esc($palette['accent']) ?>" stroke-width="0.9"/>
              <line x1="80" y1="24" x2="124" y2="16" stroke="<?= $esc($palette['accent']) ?>" stroke-width="0.9"/>
            </svg>

            <div style="font-size:12px;letter-spacing:3.5px;font-weight:700;color:<?= $esc($palette['accent']) ?>;">
              <?= $joinFields(['{{brand_mark}}' => 'brand_mark', '{{edition_tag}}' => 'edition_tag'], ' &bull; ') ?>
            </div>
            <div style="font-size:12px;color:#BAE6E8;margin-top:4px;margin-bottom:18px;"<?= $edit('university') ?>><?= $esc($tokens['{{university}}']) ?></div>
<?php endif; ?>

            <div style="font-size:11px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;margin-bottom:8px;"<?= $edit('sub_headline') ?>><?= $esc($tokens['{{sub_headline}}']) ?></div>
            <h1 style="margin:0 0 20px 0;font-size:29px;line-height:1.35;color:<?= $esc($palette['text']) ?>;font-weight:800;"<?= $edit('headline') ?>>
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <?php if ($show['plaque']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['surface']) ?>;border:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:22px;">
              <tr>
                <td style="padding:18px 16px;">
                  <div style="font-size:10px;letter-spacing:2.4px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('dedication_label') ?>><?= $esc($tokens['{{dedication_label}}']) ?></div>
                  <div style="font-size:22px;font-weight:800;color:<?= $esc($palette['text']) ?>;margin-top:5px;"<?= $edit('greeting') ?>><?= $esc($tokens['{{student_name}}']) ?></div>
                  <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:5px;"><?= $joinFields(['{{department}}' => 'department', '{{honors_tier}}' => 'honors_tier'], ' &bull; ') ?></div>
                </td>
              </tr>
            </table>
<?php endif; ?>

            <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 24px 0;font-size:15px;line-height:1.9;color:<?= $esc($palette['text']) ?>;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- Art-Deco 3-Column Date Lockup -->
            <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:2px solid <?= $esc($palette['accent']) ?>;border-bottom:2px solid <?= $esc($palette['accent']) ?>;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;"<?= $edit('date_day') ?>><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:10px 6px;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;">
                  <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:36px;font-weight:800;color:<?= $esc($palette['text']) ?>;line-height:1.05;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_time') ?>><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>
<?php endif; ?>

            <?php if ($show['venue']): ?>
<div style="font-size:14px;font-weight:700;color:<?= $esc($palette['text']) ?>;"<?= $edit('venue') ?>><?= $esc($tokens['{{venue}}']) ?></div>
            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:4px;margin-bottom:22px;"><?= $joinFields(['{{doors_open}}' => 'doors_open', '{{seat_label}}' => 'seat_label'], ' &bull; ') ?></div>
<?php endif; ?>

            <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:13px 30px;background-color:<?= $esc($palette['accent']) ?>;color:<?= $esc($palette['cta_text']) ?>;font-size:13px;font-weight:800;text-decoration:none;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a><?php endif; ?>

            <?php if ($show['footer']): ?>
<div style="margin-top:22px;font-size:12px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('signature') ?>><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:5px;font-size:11px;color:#A5E1E5;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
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
