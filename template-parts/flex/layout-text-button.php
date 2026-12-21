<?php
/**
 * Partial: Text button
 * Fields: headline, body, button_link.
 */

$headline = get_sub_field('headline');
$body = get_sub_field('body');
$button_link = get_sub_field('button_link');
$button_url = is_array($button_link) ? ($button_link['url'] ?? '') : '';
$button_title = is_array($button_link) ? ($button_link['title'] ?? '') : '';
$button_target = is_array($button_link) ? ($button_link['target'] ?? '_self') : '_self';
?>
<div class="text-button">
  <div class="text-button__content">
    <?php if ($headline) : ?>
      <h2 class="text-button__headline"><?php echo esc_html($headline); ?></h2>
    <?php endif; ?>

    <?php if ($body) : ?>
      <div class="text-button__body rte"><?php echo wp_kses_post($body); ?></div>
    <?php endif; ?>
  </div>

  <?php if ($button_url) : ?>
    <div class="text-button__action">
      <a class="text-button__link"
         href="<?php echo esc_url($button_url); ?>"
         target="<?php echo esc_attr($button_target); ?>"
         <?php echo $button_target === '_blank' ? 'rel="noopener noreferrer"' : ''; ?>>
        <?php echo esc_html($button_title ?: __('Mehr über Uns', 'projecttheme')); ?>
      </a>
    </div>
  <?php endif; ?>
</div>
