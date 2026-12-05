<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var array $show @var array $style @var callable $esc @var callable $edit @var callable $join @var callable $joinFields */
$serifEn = "'Playfair Display','Cinzel',Georgia,serif";
$fontBody = $lang === 'ar' ? "'Amiri','Cairo',Tahoma,serif" : $serifEn;
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;700&family=Cinzel:wght@600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .trib-card{width:100%!important;}
  .trib-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;background-image:radial-gradient(rgba(232,195,106,0.18) 1px,transparent 1.5px);background-size:28px 28px;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Post-Ceremony Appreciation Tribute: Obsidian & Warm Gold Double-Framed Keepsake -->
      <table role="presentation" width="600" data-card-shell="1" class="trib-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;border:2px solid <?= $esc($palette['accent']) ?>;outline:1px solid rgba(232,195,106,0.42);outline-offset:-8px;border-radius:12px;">
        <tr>
          <td class="trib-pad" data-align-slot="1" style="padding:36px 36px;text-align:center;">

            
<?php if ($show['header']): ?>
<div style="font-size:11px;letter-spacing:3.2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;">
              &#10022; &nbsp; <?= $joinFields(['{{brand_mark}}' => 'brand_mark', '{{edition_tag}}' => 'edition_tag'], ' ') ?> &nbsp; &#10022;
            </div>
            <div style="font-size:12px;color:#EADEC5;margin-top:6px;"><?= $joinFields(['{{university}}' => 'university', '{{college}}' => 'college'], ' &bull; ') ?></div>
<?php endif; ?>

            <div style="font-size:12px;font-style:italic;color:<?= $esc($palette['accent']) ?>;margin-top:20px;margin-bottom:8px;"<?= $edit('sub_headline') ?>><?= $esc($tokens['{{sub_headline}}']) ?></div>
            <h1 style="margin:0 0 20px 0;font-size:29px;line-height:1.38;color:<?= $esc($palette['text']) ?>;font-weight:800;"<?= $edit('headline') ?>>
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <?php if ($show['plaque']): ?>
<div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"><?= $joinFields(['{{student_name}}' => 'greeting', '{{department}}' => 'department'], ' &bull; ') ?></div>
            <div style="font-size:11px;opacity:0.8;margin-top:3px;margin-bottom:20px;"><?= $joinFields(['{{honors_tier}}' => 'honors_tier', '{{batch_label}}' => 'batch_label'], ' &bull; ') ?></div>
<?php endif; ?>

            <!-- Decorative Ornamental Quotation Frame for Heartfelt Thank-You Copy -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['surface']) ?>;border:1px solid rgba(232,195,106,0.55);border-radius:10px;margin-bottom:24px;">
              <tr>
                <td style="padding:22px 24px;">
                  <div style="font-family:<?= $serifEn ?>;font-size:32px;line-height:1;color:<?= $esc($palette['accent']) ?>;opacity:0.75;">&ldquo;</div>
                  <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:4px 0 6px 0;font-size:15px;line-height:1.92;color:<?= $esc($palette['text']) ?>;">
                    <?= $esc($tokens['{{custom_note}}']) ?>
                  </p>
                  <div style="font-family:<?= $serifEn ?>;font-size:28px;line-height:1;color:<?= $esc($palette['accent']) ?>;opacity:0.75;">&rdquo;</div>
                </td>
              </tr>
            </table>

            <!-- Commemorated Ceremony 3-Column Date Lockup -->
            <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:24px;">
              <tr>
                <td width="32%" style="padding:11px 6px;font-size:11px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid rgba(232,195,106,0.4);"<?= $edit('date_day') ?>><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:9px 6px;border-<?= $esc($align_end) ?>:1px solid rgba(232,195,106,0.4);">
                  <div style="font-size:10px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:32px;font-weight:800;color:<?= $esc($palette['text']) ?>;line-height:1.05;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:11px 6px;font-size:11px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_time') ?>><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>
<?php endif; ?>

            <?php if ($show['venue']): ?>
<div style="font-size:13px;color:#EADEC5;margin-bottom:22px;"<?= $edit('venue') ?>><?= $esc($tokens['{{venue}}']) ?></div>
<?php endif; ?>

            <!-- Glowing Gold CTA Button for {{memories_link}} -->
            <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:15px 34px;background-color:<?= $esc($palette['accent']) ?>;background-image:linear-gradient(135deg,rgba(255,255,255,0.24),transparent);color:<?= $esc($palette['cta_text']) ?>;font-size:14px;font-weight:800;text-decoration:none;border-radius:999px;box-shadow:0 8px 24px rgba(232,195,106,0.34);">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a><?php endif; ?>

            <!-- PR Committee Signature Block -->
            <?php if ($show['footer']): ?>
<div style="margin-top:26px;padding-top:16px;border-top:1px solid rgba(232,195,106,0.3);font-size:13px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('signature') ?>>
              <?= $esc($tokens['{{signature}}']) ?>
            </div>
            <div style="margin-top:6px;font-size:11px;color:#B9AC92;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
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
