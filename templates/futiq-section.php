<?php
$modules = get_field('fq_modules', futiq_page_id($screen)) ?: array();
foreach ($modules as $module) {
	$layout = $module['acf_fc_layout'];
	if (!empty($module['label'])) echo '<h2>' . esc_html($module['label']) . '</h2>';
	switch ($layout) {
		case 'heading':
			$title = preg_replace('/^FUTIQ/', 'FUT<span>IQ</span>', esc_html($module['title']));
			echo '<header class="fq-title"><h1>' . $title . '</h1>';
			if (!empty($module['subtitle'])) echo '<p>' . esc_html($module['subtitle']) . '</p>';
			echo '</header>';
			break;
		case 'text':
			echo wp_kses_post($module['body']);
			break;
		case 'search':
			include __DIR__ . '/futiq-search.php';
			break;
		case 'players':
			include __DIR__ . '/futiq-list.php';
			break;
		case 'profile':
		case 'stats':
			include __DIR__ . '/futiq-player.php';
			break;
		case 'filters':
		case 'results':
			include __DIR__ . '/futiq-rankings.php';
			break;
	}
}
