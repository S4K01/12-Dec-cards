<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var array $show @var array $style @var callable $esc @var callable $edit @var callable $join @var callable $joinFields */
$serifEn = "'Playfair Display','Cinzel',Georgia,serif";
$fontBody = $lang === 'ar' ? "'Amiri','Cairo',Tahoma,sans-serif" : $serifEn;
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
  .rb-wrap{width:100%!important;}
  .rb-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Majestic Royal Blue & Brushed Platinum-Silver Double Frame -->
      <table role="presentation" width="600" data-card-shell="1" class="rb-wrap" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;border:2px solid <?= $esc($palette['accent']) ?>;outline:1px solid #E2E8F0;outline-offset:-8px;">
        <tr>
          <td class="rb-pad" data-align-slot="1" style="padding:36px 36px;text-align:center;">

            <?php if ($show['header']): ?>
<!-- Silver Botanical Branch Divider (Zero images/logos) -->
            <svg width="140" height="28" viewBox="0 0 140 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="margin:0 auto 10px auto;display:block;">
              <path d="M10 18 C35 10, 52 14, 65 20" stroke="#CBD5E1" stroke-width="1.3"/>
              <path d="M130 18 C105 10, 88 14, 75 20" stroke="#CBD5E1" stroke-width="1.3"/>
              <path d="M26 14 C25 7, 33 6, 35 11Z" fill="#E2E8F0" opacity="0.85"/>
              <path d="M44 13 C44 6, 52 6, 53 12Z" fill="#CBD5E1" opacity="0.85"/>
              <path d="M114 14 C115 7, 107 6, 105 11Z" fill="#E2E8F0" opacity="0.85"/>
              <path d="M96 13 C96 6, 88 6, 87 12Z" fill="#CBD5E1" opacity="0.85"/>
              <circle cx="70" cy="20" r="3" fill="#FFFFFF"/>
            </svg>

            <div style="font-family:<?= $serifEn ?>;font-size:13px;letter-spacing:3.5px;font-weight:700;color:#E2E8F0;">
              <?= $joinFields(['{{brand_mark}}' => 'brand_mark', '{{edition_tag}}' => 'edition_tag'], ' &bull; ') ?>
            </div>
            <div style="font-size:12px;color:#CBD5E1;margin-top:6px;"<?= $edit('university') ?>><?= $esc($tokens['{{university}}']) ?></div>
            <div style="font-size:11px;color:#93C5FD;margin-top:3px;margin-bottom:20px;"<?= $edit('college') ?>><?= $esc($tokens['{{college}}']) ?></div>
<?php endif; ?>

            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;letter-spacing:1.4px;margin-bottom:8px;"<?= $edit('sub_headline') ?>><?= $esc($tokens['{{sub_headline}}']) ?></div>
            <h1 style="margin:0 0 18px 0;font-size:28px;line-height:1.38;color:<?= $esc($palette['text']) ?>;font-weight:800;"<?= $edit('headline') ?>>
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <?php if ($show['plaque']): ?>
<div style="padding:18px 20px;background-color:<?= $esc($palette['surface']) ?>;border:1px solid #CBD5E1;margin-bottom:22px;">
              <div style="font-size:10px;letter-spacing:2.2px;color:#CBD5E1;"<?= $edit('dedication_label') ?>><?= $esc($tokens['{{dedication_label}}']) ?></div>
              <div style="font-size:22px;font-weight:800;color:<?= $esc($palette['text']) ?>;margin-top:6px;"<?= $edit('greeting') ?>><?= $esc($tokens['{{student_name}}']) ?></div>
              <div style="font-size:12px;color:#E2E8F0;margin-top:5px;"><?= $joinFields(['{{department}}' => 'department', '{{honors_tier}}' => 'honors_tier'], ' &bull; ') ?></div>
            </div>
<?php endif; ?>

            <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 24px 0;font-size:15px;line-height:1.9;color:<?= $esc($palette['text']) ?>;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- 3-Column Silver Honors Date Lockup -->
            <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:2px solid #CBD5E1;border-bottom:2px solid #CBD5E1;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:#CBD5E1;border-<?= $esc($align_end) ?>:1px solid #94A3B8;"<?= $edit('date_day') ?>><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:10px 6px;border-<?= $esc($align_end) ?>:1px solid #94A3B8;">
                  <div style="font-size:10px;color:#CBD5E1;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:35px;font-weight:800;color:<?= $esc($palette['text']) ?>;line-height:1.05;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:#CBD5E1;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:#CBD5E1;"<?= $edit('date_time') ?>><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>
<?php endif; ?>

            <?php if ($show['venue']): ?>
<div style="font-size:14px;font-weight:700;color:<?= $esc($palette['text']) ?>;"<?= $edit('venue') ?>><?= $esc($tokens['{{venue}}']) ?></div>
            <div style="font-size:12px;color:#CBD5E1;margin-top:4px;margin-bottom:22px;"><?= $joinFields(['{{doors_open}}' => 'doors_open', '{{seat_label}}' => 'seat_label'], ' &bull; ') ?></div>
<?php endif; ?>

            <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 30px;background-color:<?= $esc($palette['accent']) ?>;color:<?= $esc($palette['cta_text']) ?>;font-size:13px;font-weight:800;text-decoration:none;border-radius:6px;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a><?php endif; ?>

            <?php if ($show['footer']): ?>
<div style="margin-top:22px;font-size:12px;color:#CBD5E1;"<?= $edit('signature') ?>><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:5px;font-size:11px;color:#93C5FD;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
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
