<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var array $show @var array $style @var callable $esc @var callable $edit @var callable $join @var callable $joinFields */
$serifEn = "'Playfair Display',Georgia,serif";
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
  .ala-card{width:100%!important;}
  .ala-pad{padding:26px 18px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;">
  <tr>
    <td align="center" style="padding:40px 14px;">
      <!-- Crisp Alabaster Minimal Single Gold Frame + Opposite Olive-Gold Botanical Branches -->
      <table role="presentation" width="600" data-card-shell="1" class="ala-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['surface']) ?>;border:1px solid <?= $esc($palette['accent']) ?>;">
        <tr>
          <td style="padding:16px 20px 0 20px;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td width="50%" align="<?= $esc($align_start) ?>">
                  <svg width="88" height="36" viewBox="0 0 88 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M4 32 C26 24, 48 12, 80 6" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.2"/>
                    <path d="M22 24 C19 16, 28 14, 30 20Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.72"/>
                    <path d="M44 14 C42 6, 51 5, 53 11Z" fill="#7D8C5A" opacity="0.65"/>
                  </svg>
                </td>
                <td width="50%" align="<?= $esc($align_end) ?>" style="font-size:11px;letter-spacing:2.5px;color:<?= $esc($palette['accent']) ?>;font-weight:700;">
                  <span dir="ltr"<?= $edit('brand_mark') ?>><?= $esc($tokens['{{brand_mark}}']) ?></span>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <tr>
          <td class="ala-pad" data-align-slot="1" style="padding:20px 44px 36px 44px;text-align:center;">

            
<?php if ($show['header']): ?>
<div style="font-size:11px;letter-spacing:2.4px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('university') ?>>
              <?= $esc($tokens['{{university}}']) ?>
            </div>
            <div style="font-size:12px;color:#5B6254;margin-top:4px;margin-bottom:26px;"<?= $edit('college') ?>><?= $esc($tokens['{{college}}']) ?></div>
<?php endif; ?>

            <div style="font-size:12px;font-style:italic;color:<?= $esc($palette['accent']) ?>;margin-bottom:8px;"<?= $edit('sub_headline') ?>><?= $esc($tokens['{{sub_headline}}']) ?></div>
            <h1 style="margin:0 0 22px 0;font-size:28px;line-height:1.4;color:<?= $esc($palette['text']) ?>;font-weight:700;"<?= $edit('headline') ?>>
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <div style="margin:0 auto 22px auto;width:54px;height:1px;background-color:<?= $esc($palette['accent']) ?>;"></div>

            <?php if ($show['plaque']): ?>
<div style="font-size:11px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('dedication_label') ?>><?= $esc($tokens['{{dedication_label}}']) ?></div>
            <div style="font-size:23px;font-weight:700;color:<?= $esc($palette['text']) ?>;margin:8px 0 4px 0;"<?= $edit('greeting') ?>><?= $esc($tokens['{{student_name}}']) ?></div>
            <div style="font-size:12px;color:#5B6254;margin-bottom:24px;"><?= $joinFields(['{{department}}' => 'department', '{{honors_tier}}' => 'honors_tier'], ' &bull; ') ?></div>
<?php endif; ?>

            <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 28px 0;font-size:15px;line-height:2;color:<?= $esc($palette['text']) ?>;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- Generous Whitespace 3-Column Date Lockup -->
            <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:26px;">
              <tr>
                <td width="32%" style="padding:14px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid rgba(158,130,60,0.4);"<?= $edit('date_day') ?>><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:12px 6px;border-<?= $esc($align_end) ?>:1px solid rgba(158,130,60,0.4);">
                  <div style="font-size:10px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:34px;font-weight:700;color:<?= $esc($palette['text']) ?>;line-height:1.05;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:14px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_time') ?>><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>
<?php endif; ?>

            <?php if ($show['venue']): ?>
<div style="font-size:14px;font-weight:700;color:<?= $esc($palette['text']) ?>;"<?= $edit('venue') ?>><?= $esc($tokens['{{venue}}']) ?></div>
            <div style="font-size:12px;color:#5B6254;margin-top:4px;margin-bottom:24px;"<?= $edit('doors_open') ?>><?= $esc($tokens['{{doors_open}}']) ?></div>
<?php endif; ?>

            <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:12px 28px;border:1px solid <?= $esc($palette['accent']) ?>;color:<?= $esc($palette['cta_text']) ?>;font-size:13px;font-weight:700;text-decoration:none;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a><?php endif; ?>

            <?php if ($show['footer']): ?>
<div style="margin-top:24px;font-size:12px;color:#5B6254;"<?= $edit('signature') ?>><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:5px;font-size:11px;color:#7D8475;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
<?php endif; ?>
          </td>
        </tr>

        <tr>
          <td style="padding:0 20px 14px 20px;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td width="50%">&nbsp;</td>
                <td width="50%" align="<?= $esc($align_end) ?>">
                  <svg width="88" height="32" viewBox="0 0 88 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M84 4 C62 12, 40 24, 8 28" stroke="<?= $esc($palette['accent']) ?>" stroke-width="1.2"/>
                    <path d="M62 12 C64 20, 55 22, 53 16Z" fill="<?= $esc($palette['accent']) ?>" opacity="0.72"/>
                  </svg>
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
