<?php
/**
 * Title Layout
 * Fields: title, subtitle
 */
$title    = get_sub_field('title');
$subtitle = get_sub_field('subtitle');
?>

<?php if ($title || $subtitle): ?>
  <header class="title-module">
    <?php if ($title): ?>
      <?php
      $safe_title = esc_html($title);
      $safe_title = str_replace(
        'FUTIQ',
        'FUT<span class="title-module__brand-accent">IQ</span>',
        $safe_title
      );
      ?>
      <h1 class="title-module__title"><?php echo $safe_title; ?></h1>
    <?php endif; ?>
    <?php if ($subtitle): ?>
      <p class="title-module__subtitle"><?php echo esc_html($subtitle); ?></p>
    <?php endif; ?>
  </header>
<?php endif; ?>
