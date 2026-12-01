<?php
$is_tier = 'tiers' === $screen;
$is_squad = 'squads' === $screen;
if (!$is_tier) {
	$entries = get_field('fq_entries', futiq_page_id($screen)) ?: array();
	$formations = array_column($entries, 'formation');
	$creators = array_column($entries, 'creator');
	$ranks = array_column($entries, 'rank');
}
$stat_keys = array('tem','sho','pas','dri','def','phy');
if ('filters' === $layout) :
if ( $is_tier ) :
	$rarities = array_unique(array_column($players, 7));
	?>
<form class="fq-tier-filters" aria-label="Player filters">
	<div class="fq-tier-toolbar">
		<input type="number" name="budget" min="0" step="1" inputmode="numeric" placeholder="Budget" aria-label="Maximum budget in coins" title="Maximum budget in coins">
		<div class="fq-rarity">
			<input type="text" name="rarity" autocomplete="off" placeholder="Rarity" aria-label="Rarity" aria-controls="fq-rarities">
			<div id="fq-rarities" hidden>
				<?php foreach ($rarities as $rarity) : ?>
					<button type="button" data-rarity-option="<?php echo esc_attr($rarity); ?>"><?php echo esc_html($rarity); ?></button>
				<?php endforeach; ?>
			</div>
		</div>
		<select name="position" aria-label="Position"><option value="">Position</option>
			<?php foreach (array('ST','CM','RW','CAM','LW','LM','RM') as $position) : ?>
				<option><?php echo esc_html($position); ?></option>
			<?php endforeach; ?>
		</select>
		<button type="button" aria-controls="fq-more-filters" aria-expanded="false"><?php echo esc_html($module['button'] ?: 'Filter'); ?></button>
	</div>
	<div id="fq-more-filters" hidden>
		<label>PlayStyles<select name="playstyle"><option value="">All PlayStyles</option>
			<?php foreach (array_unique(array_merge(...array_values(array_column($players, 8)))) as $style) : ?>
				<option><?php echo esc_html($style); ?></option>
			<?php endforeach; ?>
		</select></label>
		<fieldset><legend>Minimum stats</legend><div class="fq-stat-inputs">
			<?php foreach ($stat_keys as $stat) : ?>
				<label><?php echo esc_html(strtoupper($stat)); ?><input type="number" inputmode="numeric" name="<?php echo esc_attr($stat); ?>" min="0" max="99" step="1" placeholder="0"></label>
			<?php endforeach; ?>
		</div></fieldset>
	</div>
</form>
<?php else : ?>
<form class="fq-tier-filters fq-squad-filters" aria-label="<?php echo $is_squad ? 'Squad filters' : 'Tactic filters'; ?>">
	<div class="fq-tier-toolbar">
		<?php if ($is_squad) : ?>
		<input type="number" name="budget" min="0" step="1" inputmode="numeric" placeholder="Budget" aria-label="Maximum budget in coins" title="Maximum budget in coins">
		<?php else : ?>
		<select name="creator" aria-label="Creator"><option value="">Creator</option>
			<?php foreach (array_unique($creators) as $creator) : ?><option><?php echo esc_html($creator); ?></option><?php endforeach; ?>
		</select>
		<?php endif; ?>
		<select name="formation" aria-label="Formation"><option value="">Formation</option>
			<?php foreach (array_unique($formations) as $formation) : ?>
				<option><?php echo esc_html($formation); ?></option>
			<?php endforeach; ?>
		</select>
		<button type="button" aria-controls="fq-more-filters" aria-expanded="false"><?php echo esc_html($module['button'] ?: 'Filter'); ?></button>
	</div>
	<div id="fq-more-filters" hidden>
		<?php if ($is_squad) : ?>
		<label>Build By<select name="creator"><option value="">All creators</option>
			<?php foreach (array_unique($creators) as $creator) : ?>
				<option><?php echo esc_html($creator); ?></option>
			<?php endforeach; ?>
		</select></label>
		<?php endif; ?>
		<label>Meta Ranking<select name="rank"><option value="">All rankings</option>
			<?php foreach (array_unique($ranks) as $rank) : ?>
				<option><?php echo esc_html($rank); ?></option>
			<?php endforeach; ?>
		</select></label>
	</div>
</form>
<?php endif; ?>
<?php else : ?>
<?php if ( $is_tier ) : ?>
<section class="fq-tier-board" aria-label="Player tiers">
<?php foreach ( array('S','A','B','C','D') as $tier ) : ?><div class="fq-tier"><h2><?php echo esc_html($tier); ?></h2><div>
<?php foreach ( $players as $key => list($name,$club,$pos,$alt,$price,$stats,$rank,$rarity,$styles) ) : if ($rank !== $tier) continue; ?>
<a data-item data-budget="<?php echo esc_attr($price); ?>" data-rarity="<?php echo esc_attr($rarity); ?>" data-playstyle="<?php echo esc_attr(implode(', ', $styles)); ?>" <?php foreach ($stat_keys as $index => $stat) printf(' data-%s="%d"', esc_attr($stat), $stats[$index]); ?> data-position="<?php echo esc_attr(str_replace('ZM','CM',$pos).', '.$alt); ?>" href="<?php echo esc_url(add_query_arg('player',$key,futiq_url('player'))); ?>"><img src="<?php echo futiq_asset($key.'.png'); ?>" alt="<?php echo esc_attr($name); ?>"></a>
<?php endforeach; ?></div></div><?php endforeach; ?></section>
<?php else : ?>
<div class="fq-meta-results">
<?php foreach ( $formations as $i => $formation ) :
	$title = $is_squad ? 'Best Squad' : 'Best Tactic';
	$facts = array('Formation' => array('formation',$formation));
	if ($is_squad) $facts['Price'] = array('coins',number_format(($entries[$i]['price'] ?? 0),0,',','.'));
	else {
		$facts['Build-Up Style'] = array('buildup',$entries[$i]['build']);
		$facts['Defensive Approach'] = array('defense',$entries[$i]['depth']);
	}
	$facts[$is_squad ? 'Build By' : 'Creator'] = array('creator',$creators[$i]);
	$facts['Meta Ranking'] = array('rank',$ranks[$i]);
?>
<article class="fq-meta" data-item data-creator="<?php echo esc_attr($creators[$i]); ?>" data-rank="<?php echo esc_attr($ranks[$i]); ?>" data-budget="<?php echo esc_attr(($entries[$i]['price'] ?? 0)); ?>" data-formation="<?php echo esc_attr($formation); ?>">
<div class="fq-pitch"><h2><img src="<?php echo futiq_asset('badge.svg'); ?>" alt=""><span>#<b data-list-position><?php echo (int) $i + 1; ?></b> <?php echo esc_html($title); ?></span></h2>
<img src="<?php echo futiq_asset(($is_squad ? 'squad-' : 'tactic-').$entries[$i]['image'].'.jpg'); ?>" alt="<?php echo esc_attr($formation.' lineup'); ?>"></div>
<div class="fq-facts"><?php foreach ($facts as $label => list($icon,$value)) : ?><div><img src="<?php echo futiq_asset($icon.'.svg'); ?>" alt=""><span><?php echo esc_html($label); ?></span><strong><?php echo esc_html($value); ?></strong></div><?php endforeach; ?>
<?php if (!$is_squad) : ?><section class="fq-code"><strong>Tactic Code</strong><small>Copy this Code in EAFC27</small><button type="button" data-copy="<?php echo esc_attr($entries[$i]['code']); ?>"><?php echo esc_html($entries[$i]['code']); ?></button><span role="status"></span></section><?php endif; ?></div></article>
<?php endforeach; ?>
</div>
<?php endif; ?><p id="fq-empty" role="status" hidden>No results for these filters.</p>
<?php endif; ?>
