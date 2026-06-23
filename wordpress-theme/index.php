<?php
/**
 * Fallback index template. The landing experience lives in front-page.php;
 * this loads it for any non-front query so the theme never renders blank.
 *
 * @package euroclydon
 */

get_template_part( 'front-page' );
