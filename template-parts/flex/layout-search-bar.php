<?php
/**
 * Search Bar Layout
 * Field: placeholder
 */
$placeholder = get_sub_field('placeholder') ?: __('Suche...', 'projecttheme');
$search_value = get_search_query();
$input_id = wp_unique_id('search-bar-input-');
?>

<form class="search-bar" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
  <label class="visually-hidden" for="<?php echo esc_attr($input_id); ?>">
    <?php esc_html_e('Suche', 'projecttheme'); ?>
  </label>
  <div class="search-bar__field">
    <svg class="search-bar__icon" aria-hidden="true" viewBox="0 0 24 24" focusable="false">
      <circle cx="11" cy="11" r="6.5"></circle>
      <path d="m16 16 5 5"></path>
    </svg>
    <input
      class="search-bar__input"
      id="<?php echo esc_attr($input_id); ?>"
      type="search"
      name="s"
      value="<?php echo esc_attr($search_value); ?>"
      placeholder="<?php echo esc_attr($placeholder); ?>"
    >
  </div>
</form>
