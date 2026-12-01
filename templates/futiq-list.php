<?php $attributes = array('PAC','SHO','PAS','DRI','DEF','PHY'); ?>
<section class="fq-list" aria-label="Players">
<div class="fq-row fq-list-head" aria-hidden="true">
	<span></span><span>Player</span><span>Position</span><span>Price</span>
	<span class="fq-stats"><?php foreach ($attributes as $label) : ?><span><?php echo esc_html($label); ?></span><?php endforeach; ?></span>
</div>
<?php foreach ( $players as $key => list($name,$club,$pos,$alt,$price,$stats) ) : ?>
<a class="fq-row" data-player="<?php echo esc_attr($key); ?>" href="<?php echo esc_url( add_query_arg('player',$key,futiq_url('player')) ); ?>">
<img class="fq-card-thumb" src="<?php echo futiq_asset($key.'.png'); ?>" alt=""><span class="fq-person"><strong><?php echo esc_html($name); ?></strong><small><?php echo esc_html($club); ?></small></span>
<span class="fq-position"><?php echo esc_html($pos); ?><small><?php echo esc_html($alt); ?></small></span><span class="fq-price"><small>Price</small><img src="<?php echo futiq_asset('coins.svg'); ?>" alt=""> <?php echo esc_html( $price >= 1000000 ? number_format($price/1000000,1,',','').' M' : ($price/1000).' K' ); ?></span>
<span class="fq-stats"><?php foreach ( $stats as $i => $stat ) : ?><span><small><?php echo esc_html($attributes[$i]); ?></small><?php echo esc_html($stat); ?></span><?php endforeach; ?></span></a>
<?php endforeach; ?></section><p id="fq-empty" role="status" hidden></p>
