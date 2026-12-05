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
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;700;800&family=Cinzel:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .marb-card{width:100%!important;}
  .marb-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Dark Obsidian Slate with Diagonal Gold Marble Vein SVGs -->
      <table role="presentation" width="600" data-card-shell="1" class="marb-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;background-image:linear-gradient(128deg,transparent 0%,rgba(223,186,91,0.14) 24%,transparent 25.5%,transparent 62%,rgba(223,186,91,0.12) 63%,transparent 64.5%);border:2px solid <?= $esc($palette['accent']) ?>;overflow:hidden;">
        <tr>
          <td style="padding:0;">
            <svg width="100%" height="26" viewBox="0 0 600 26" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="display:block;">
              <path d="M0,22 Q160,2 340,18 T600,6" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.2" fill="none" opacity="0.72"/>
              <path d="M40,26 Q240,8 460,22 T600,14" stroke="#FFF2C6" stroke-width="0.7" fill="none" opacity="0.45"/>
            </svg>
          </td>
        </tr>

        <tr>
          <td class="marb-pad" data-align-slot="1" style="padding:18px 34px 32px 34px;text-align:center;">

            <?php if ($show['header']): ?>
<div style="font-family:<?= $serifEn ?>;font-size:13px;letter-spacing:5px;font-weight:700;color:<?= $esc($palette['accent']) ?>;">
              <?= $joinFields(['{{brand_mark}}' => 'brand_mark', '{{edition_tag}}' => 'edition_tag'], ' &bull; ') ?>
            </div>
            <div style="font-size:11px;letter-spacing:2px;color:#CBD5E1;margin-top:6px;margin-bottom:20px;"><?= $joinFields(['{{university}}' => 'university', '{{college}}' => 'college'], ' &mdash; ') ?></div>
<?php endif; ?>

            <div style="font-size:11px;letter-spacing:2.4px;color:<?= $esc($palette['accent']) ?>;font-weight:700;margin-bottom:8px;"<?= $edit('sub_headline') ?>><?= $esc($tokens['{{sub_headline}}']) ?></div>
            <h1 style="margin:0 0 22px 0;font-family:<?= $lang === 'ar' ? $fontBody : $serifEn ?>;font-size:28px;line-height:1.35;color:<?= $esc($palette['text']) ?>;font-weight:700;"<?= $edit('headline') ?>>
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <!-- Inner Metallic Gold Plaque -->
            <?php if ($show['plaque']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['surface']) ?>;border:1px solid <?= $esc($palette['accent']) ?>;outline:1px solid rgba(223,186,91,0.3);outline-offset:-5px;margin-bottom:22px;">
              <tr>
                <td style="padding:20px 18px;">
                  <div style="font-size:10px;letter-spacing:2.6px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('dedication_label') ?>><?= $esc($tokens['{{dedication_label}}']) ?></div>
                  <div style="font-size:22px;font-weight:800;color:<?= $esc($palette['text']) ?>;margin-top:6px;"<?= $edit('greeting') ?>><?= $esc($tokens['{{student_name}}']) ?></div>
                  <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:5px;"><?= $joinFields(['{{department}}' => 'department', '{{honors_tier}}' => 'honors_tier'], ' &bull; ') ?></div>
                </td>
              </tr>
            </table>
<?php endif; ?>

            <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 24px 0;font-size:15px;line-height:1.9;color:<?= $esc($palette['text']) ?>;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- Sharp 3-Column Date Strip -->
            <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid <?= $esc($palette['accent']) ?>;background-color:#0B0C0E;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:13px 6px;font-size:11px;letter-spacing:2px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;"<?= $edit('date_day') ?>><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:11px 6px;border-<?= $esc($align_end) ?>:1px solid <?= $esc($palette['accent']) ?>;">
                  <div style="font-size:10px;letter-spacing:2.4px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:36px;font-weight:800;color:<?= $esc($palette['text']) ?>;line-height:1.05;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;letter-spacing:2.4px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:13px 6px;font-size:11px;letter-spacing:2px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_time') ?>><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>
<?php endif; ?>

            <?php if ($show['venue']): ?>
<div style="font-size:14px;font-weight:700;color:<?= $esc($palette['text']) ?>;"<?= $edit('venue') ?>><?= $esc($tokens['{{venue}}']) ?></div>
            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:4px;margin-bottom:22px;"><?= $joinFields(['{{batch_label}}' => 'batch_label', '{{seat_label}}' => 'seat_label'], ' &bull; ') ?></div>
<?php endif; ?>

            <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:13px 30px;background-color:<?= $esc($palette['accent']) ?>;color:<?= $esc($palette['cta_text']) ?>;font-size:13px;font-weight:800;text-decoration:none;letter-spacing:1.2px;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a><?php endif; ?>

            <?php if ($show['footer']): ?>
<div style="margin-top:22px;font-size:12px;color:#B8B4AA;"<?= $edit('signature') ?>><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:5px;font-size:11px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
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
