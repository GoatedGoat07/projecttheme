<?php
function futiq_module_layouts($screen) {
	$components = array(
		'home' => array('search'=>'Spielersuche & Filter', 'players'=>'Spielerliste'),
		'player' => array('profile'=>'Spielerkarte & PlayStyles', 'stats'=>'Attributgruppen'),
		'tactics' => array('filters'=>'Taktikfilter', 'results'=>'Taktikkarten'),
		'squads' => array('filters'=>'Squadfilter', 'results'=>'Squadkarten'),
		'tiers' => array('filters'=>'Spielerfilter', 'results'=>'Tierliste'),
	);
	return array('heading'=>'Seitentitel') + $components[$screen] + array('text'=>'Textabschnitt');
}

add_action('acf/init', function () {
	foreach (get_option('futiq_pages', array()) as $screen=>$id) {
		$layouts = array();
		foreach (futiq_module_layouts($screen) as $name=>$label) {
			$key = "fq_{$screen}_{$name}";
			$fields = array();
			$columns = array('label'=>'Abschnittstitel (optional)');
			if ($name === 'heading') $columns = array('title'=>'Titel','subtitle'=>'Untertitel');
			if ($name === 'search') $columns = array('placeholder'=>'Platzhalter der Suche');
			if ($name === 'filters') $columns = array('button'=>'Beschriftung des Filterbuttons');
			if ($name === 'text') $columns = array('body'=>'Text');
			foreach ($columns as $column=>$caption) {
				$fields[] = array('key'=>"field_{$key}_{$column}",'name'=>$column,'label'=>$caption,'type'=>$column==='body'?'wysiwyg':'text');
			}
			$layouts[] = array('key'=>'layout_'.$key,'name'=>$name,'label'=>$label,'display'=>'block','sub_fields'=>$fields,'max'=>$name==='text'?0:1);
		}
		acf_add_local_field_group(array(
			'key'=>'group_fq_modules_'.$screen,'title'=>'Seitenmodule', 'menu_order'=>-10,'hide_on_screen'=>array('the_content'),
			'location'=>array(array(array('param'=>'page','operator'=>'==','value'=>$id))),
			'fields'=>array(array('key'=>'field_fq_modules_'.$screen,'name'=>'fq_modules','label'=>'Seitenmodule','type'=>'flexible_content','layouts'=>$layouts,'button_label'=>'Modul hinzufügen')),
		));
	}
});
