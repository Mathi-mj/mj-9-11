<?php
/**
 * The sidebar containing the main widget area
 * @package kulan
 */
$sidebar = 'kulan-sidebar';

if ( ! is_active_sidebar( $sidebar ) ) { 
	return;
}
?>
<div class="col-lg-4 col-md-12">
		<div id="secondary" class="title sidebar">
		<?php dynamic_sidebar( $sidebar );?>
	</div>
</div><!-- #secondary -->