<?php
/**
 * Partial: Panel Image Space Right
 * ACF fields: headline, text, image.
 */

$headline = get_sub_field('headline');
$text = get_sub_field('text');
$image_id = get_sub_field('image');
?>
<div class="panel-image-space-right">
  <div class="panel-image-space-right__body">
    <?php if ($headline) : ?>
      <h2 class="panel-image-space-right__headline"><?php echo esc_html($headline); ?></h2>
    <?php endif; ?>

    <?php if ($text) : ?>
      <div class="panel-image-space-right__text rte"><?php echo wp_kses_post($text); ?></div>
    <?php endif; ?>
  </div>

  <?php if ($image_id) : ?>
    <div class="panel-image-space-right__media">
      <?php
      echo wp_get_attachment_image($image_id, 'large', false, [
        'class'    => 'panel-image-space-right__image',
        'loading'  => 'lazy',
        'decoding' => 'async',
      ]);
      ?>
    </div>
  <?php endif; ?>
</div>
