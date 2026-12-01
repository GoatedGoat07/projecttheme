<?php
/**
 * Button Row Layout
 * Field: buttons (repeater: text, color, link)
 */
$buttons = get_sub_field('buttons') ?: [];
if (empty($buttons)) return;
?>

<div class="button-row">
  <?php foreach ($buttons as $button): ?>
    <?php
    $text = $button['text'] ?? '';
    $color = $button['color'] ?? '#340052';
    $color = sanitize_hex_color($color) ?: '#340052';
    $link = $button['link'] ?? [];
    $url = is_array($link) ? ($link['url'] ?? '') : '';
    $target = is_array($link) ? ($link['target'] ?? '_self') : '_self';
    $tag = $url ? 'a' : 'span';
    ?>
    <?php if ($text): ?>
      <<?php echo $tag; ?>
        <?php if ($url): ?>
          href="<?php echo esc_url($url); ?>"
          target="<?php echo esc_attr($target); ?>"
        <?php endif; ?>
        class="button-row__button"
        style="--button-row-color: <?php echo esc_attr($color); ?>;"
      >
        <?php echo esc_html($text); ?>
      </<?php echo $tag; ?>>
    <?php endif; ?>
  <?php endforeach; ?>
</div>
