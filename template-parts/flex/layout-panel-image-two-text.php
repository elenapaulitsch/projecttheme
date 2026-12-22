<?php
/**
 * Partial: Panel Image Two Text
 * ACF fields: image, headline_1, text_1, headline_2, text_2.
 */

$image_id = get_sub_field('image');
$headline_1 = get_sub_field('headline_1');
$text_1 = get_sub_field('text_1');
$headline_2 = get_sub_field('headline_2');
$text_2 = get_sub_field('text_2');
?>
<div class="panel-image-two-text row g-0 align-items-stretch">
  <div class="panel-image-two-text__body col-12<?php echo $image_id ? ' col-md-6' : ''; ?>">
    <?php if ($headline_1 || $text_1) : ?>
      <div class="panel-image-two-text__group">
        <?php if ($headline_1) : ?>
          <h2 class="panel-image-two-text__headline"><?php echo esc_html($headline_1); ?></h2>
        <?php endif; ?>

        <?php if ($text_1) : ?>
          <div class="panel-image-two-text__text rte"><?php echo wp_kses_post($text_1); ?></div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if ($headline_2 || $text_2) : ?>
      <div class="panel-image-two-text__group">
        <?php if ($headline_2) : ?>
          <h2 class="panel-image-two-text__headline"><?php echo esc_html($headline_2); ?></h2>
        <?php endif; ?>

        <?php if ($text_2) : ?>
          <div class="panel-image-two-text__text rte"><?php echo wp_kses_post($text_2); ?></div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

  <?php if ($image_id) : ?>
    <div class="panel-image-two-text__media col-12 col-md-6">
      <?php
      echo wp_get_attachment_image($image_id, 'large', false, [
        'class'    => 'panel-image-two-text__image',
        'loading'  => 'lazy',
        'decoding' => 'async',
      ]);
      ?>
    </div>
  <?php endif; ?>
</div>
