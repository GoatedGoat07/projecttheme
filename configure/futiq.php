<?php
function futiq_screen() {
	if ( is_front_page() ) {
		return isset( $_GET['player'] ) && is_string( $_GET['player'] ) && array_key_exists( sanitize_key( wp_unslash( $_GET['player'] ) ), futiq_players() ) ? 'player' : 'home';
	}
	return (string) get_post_meta(get_queried_object_id(), '_futiq_screen', true);
}

function futiq_page_id($screen) {
	$pages = get_option('futiq_pages', array());
	return $pages[$screen] ?? 0;
}

function futiq_url($screen) {
	$id = futiq_page_id($screen);
	return $id ? get_permalink($id) : home_url('/');
}

add_shortcode('futiq_section', function () {
	$screen = futiq_screen();
	if (!in_array($screen, array('home','player','tactics','squads','tiers'), true)) return '';
	$players = futiq_players();
	ob_start();
	include get_theme_file_path('templates/futiq-section.php');
	return ob_get_clean();
});

add_shortcode('futiq_count', function () {
	return '<small id="fq-result-count" aria-live="polite"></small>';
});

function futiq_asset( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/futiq/' . $file ) );
}

function futiq_initial_players() {
	// Name, club, positions, price in coins, six card attributes and design tier.
	return array(
		'mbappe' => array( 'Kylian Mbappé', 'Real Madrid', 'ST', 'LW, LM', 2900000, array(96,91,80,92,29,76), 'S', 'Gold', array('Quick Step', 'Finesse Shot', 'Acrobatic', 'Low Driven', 'Gamechanger', 'Rapid', 'First Touch') ),
		'haaland' => array( 'Erling Haaland', 'Manchester City', 'ST', '', 64000, array(87,92,71,80,47,89), 'C', 'Gold', array() ),
		'putellas' => array( 'Alexia Putellas', 'London City Lionesses', 'CM', 'CAM, ST', 844000, array(80,90,91,92,72,75), 'A', 'Gold', array() ),
		'kane' => array( 'Harry Kane', 'FC Bayern München', 'ST', '', 33000, array(62,94,83,82,49,83), 'D', 'Gold', array() ),
		'dembele' => array( 'Ousmane Dembele', 'Paris Saint Germain', 'ST', 'RM, CAM, RW', 1600000, array(90,89,83,93,55,70), 'S', 'Gold', array() ),
		'bonmati' => array( 'Aitana Bonmati', 'FC Barcelona', 'ZM', 'CAM', 259000, array(80,85,86,88,75,72), 'A', 'Gold', array() ),
		'yamal' => array( 'Lamine Yamal', 'FC Barcelona', 'RW', 'RM', 198000, array(86,84,87,93,38,61), 'B', 'Gold', array() ),
	);
}

add_filter( 'template_include', function ( $template ) {
	return futiq_screen() ? get_theme_file_path( 'templates/futiq.php' ) : $template;
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( ! futiq_screen() ) return;
	foreach ( array( 'css', 'js' ) as $type ) {
		$file = "assets/$type/futiq.$type";
		$version = filemtime( get_theme_file_path( $file ) );
		if ( 'css' === $type ) wp_enqueue_style( 'futiq', get_theme_file_uri( $file ), array( 'projecttheme-theme' ), $version );
		else wp_enqueue_script( 'futiq', get_theme_file_uri( $file ), array(), $version, true );
	}
}, 20 );

function futiq_players() {
	$players = array();
	$tiers = get_field('fq_tiers', futiq_page_id('tiers')) ?: array();
	$ranks = array_column($tiers, 'tier', 'card');
	foreach (get_field('fq_players', futiq_page_id('home')) ?: array() as $row) {
		$key = $row['card'];
		$stats = array();
		foreach (array('pac','sho','pas','dri','def','phy') as $stat) {
			$stats[] = (int) $row[$stat];
		}
		$players[$key] = array($row['name'], $row['club'], $row['position'], $row['alternate'], (int)$row['price'],
			$stats, $ranks[$key] ?? 'D', $row['rarity'], array_values(array_filter(array_map('trim', explode(',', (string)$row['styles'])))));
	}
	return $players;
}

add_action('acf/init', function () {
	$cards = array_map(function ($row) { return $row[0]; }, futiq_initial_players());
	$groups = array(
		'home' => array('fq_players', 'Player cards', array('card'=>$cards,'name'=>'text','club'=>'text','position'=>'text','alternate'=>'text','price'=>'number','pac'=>'number','sho'=>'number','pas'=>'number','dri'=>'number','def'=>'number','phy'=>'number','rarity'=>'text','styles'=>'text')),
		'tiers' => array('fq_tiers', 'Player tiers', array('card'=>$cards, 'tier'=>array_combine(range('A','D'),range('A','D')) + array('S'=>'S'))),
		'tactics' => array('fq_entries','Tactics',array('image'=>array(1=>'4-3-1-2',2=>'4-2-1-3',3=>'4-4-1-1 (2)'), 'formation'=>'text','creator'=>'text','rank'=>'text','build'=>'text','depth'=>'number','code'=>'text')),
		'squads' => array('fq_entries','Squads',array('image'=>array(1=>'Squad 1',2=>'Squad 2',3=>'Squad 3'),'formation'=>'text','creator'=>'text','rank'=>'text','price'=>'number')),
	);
	foreach ($groups as $screen => list($name,$label,$columns)) {
		$id = futiq_page_id($screen);
		if (!$id) continue;
		$fields = array();
		foreach ($columns as $column=>$type) {
			$field = array('key'=>"field_fq_{$screen}_{$column}",'name'=>$column,'label'=>ucfirst($column),'type'=>is_array($type)?'select':$type);
			if (is_array($type)) $field['choices'] = $type;
			$fields[] = $field;
		}
		acf_add_local_field_group(array('key'=>'group_fq_'.$screen, 'title'=>'FUTIQ · '.$label,
			'fields'=>array(array('key'=>'field_fq_'.$screen.'_rows','name'=>$name,'label'=>$label,'type'=>'repeater','layout'=>'block','collapsed'=>$fields[0]['key'],'sub_fields'=>$fields)),
			'location'=>array(array(array('param'=>'page','operator'=>'==','value'=>$id))), 'menu_order'=>-1));
	}
});

// The student boilerplate hides the classic editor when its legacy modules are shown.
add_filter('acf/location/rule_match', function ($match, $rule, $screen, $group) {
	if (in_array($group['key'] ?? '', array('group_seitenmodule_001','group_68e0eaea13c68','group_starter_page_fields'), true)
		&& in_array((int)($screen['post_id'] ?? 0), get_option('futiq_pages', array()), true)) return false;
	return $match;
}, 99, 4);

require_once __DIR__ . '/futiq-modules.php';
