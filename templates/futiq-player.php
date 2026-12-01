<?php
$key = isset($_GET['player']) && is_string($_GET['player']) ? sanitize_key(wp_unslash($_GET['player'])) : 'mbappe';
if (!$players) {
	echo '<p>No players available.</p>';
	return;
}
if (!isset($players[$key])) $key = array_key_first($players);
list($name,$club,$pos,$alt,$price,$stats) = $players[$key];
$detailed = 'mbappe' === $key;
$groups = array('Pace','Shooting','Passing','Dribbling','Defending','Physical');
$details = array(
	array('Acceleration'=>97,'Sprint Speed'=>96),
	array('Att. Position'=>91,'Finishing'=>95,'Shot Power'=>91,'Long Shots'=>86,'Volleys'=>87,'Penalties'=>86),
	array('Vision'=>83,'Crossing'=>74,'FK. Acc.'=>70,'Short Pass'=>87,'Long Pass'=>74,'Curve'=>80),
	array('Agility'=>93,'Balance'=>82,'Reactions'=>92,'Ball Control'=>93,'Dribbling'=>92,'Composure'=>88),
	array('Interceptions'=>19,'Heading Acc.'=>78,'Def. Aware.'=>15,'Stand Tackle'=>34,'Slide Tackle'=>24),
	array('Jumping'=>90,'Stamina'=>83,'Strength'=>77,'Aggression'=>61)
);
?>
<article class="fq-profile"><?php if ($layout === 'profile') : ?><h2><?php echo esc_html($name); ?></h2>
<div class="fq-overview"><img class="fq-portrait" src="<?php echo $detailed ? esc_url( content_url('uploads/2026/11/Gold_Mbappe.webp') ) : futiq_asset($key.'.png'); ?>" alt="<?php echo esc_attr($name); ?>">
<div class="fq-bio"><section><small>Price</small><strong><img src="<?php echo futiq_asset('coins.svg'); ?>" alt=""> <?php echo esc_html(number_format($detailed ? 3150000 : $price,0,',','.')); ?></strong></section>
<section class="fq-emblems"><?php if ($detailed) : foreach (array('france.svg'=>'France','laliga.png'=>'La Liga EA Sports','madrid.png'=>'Real Madrid','gold.png'=>'Gold') as $file=>$label) : ?><span><img src="<?php echo futiq_asset($file); ?>" alt=""><?php echo esc_html($label); ?></span><?php endforeach; else : echo esc_html($club.' · '.$pos.' · '.$players[$key][7]); endif; ?></section>
<?php if ($detailed) : ?><section class="fq-skills"><?php foreach (array('Skills'=>5,'Weak Foot'=>4,'Height'=>'182cm','Foot'=>'Right','Age'=>'27 years old') as $label=>$value) : ?><span><small><?php echo esc_html(strtoupper($label)); ?></small><?php echo esc_html($value); ?><?php if (is_int($value)) : ?> <span class="fq-rating-star">★</span><?php endif; ?></span><?php endforeach; ?></section><?php endif; ?></div></div>
<?php if ($detailed) : ?><p class="fq-playstyles"><?php echo esc_html(implode(', ', $players[$key][8])); ?></p><?php endif; ?>
<?php else : ?><div class="fq-attributes"><?php foreach($groups as $i=>$label) : ?><section><h3><?php echo esc_html($label); ?><b><?php echo esc_html($stats[$i]); ?></b></h3>
<?php if ($detailed) : foreach ($details[$i] as $attribute=>$value) : ?><div><?php echo esc_html($attribute); ?><b><?php echo esc_html($value); ?></b></div><?php endforeach; endif; ?></section><?php endforeach; ?></div><?php endif; ?></article>
