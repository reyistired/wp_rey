<?php
 /**
  * Title: Call To Action
  * Slug: stratix/call-to-action
  * Categories: stratix
  */
?>

<!-- wp:cover {"url":"<?php echo esc_url( get_stylesheet_directory_uri() );?>/assets/images/cta-bg.webp","id":585,"dimRatio":80,"overlayColor":"black","isUserOverlayColor":true,"sizeSlug":"large","align":"wide","style":{"spacing":{"padding":{"top":"100px","bottom":"100px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignwide" style="padding-top:100px;padding-bottom:100px"><img class="wp-block-cover__image-background wp-image-585 size-large" alt="" src="<?php echo esc_url( get_stylesheet_directory_uri() );?>/assets/images/cta-bg.webp" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-black-background-color has-background-dim-80 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":5,"style":{"typography":{"textTransform":"none","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
<h5 class="wp-block-heading has-white-color has-text-color has-link-color" style="font-style:normal;font-weight:400;text-transform:none"><?php esc_html_e( 'Ready to take the next step', 'stratix' ); ?></h5>
<!-- /wp:heading -->

<!-- wp:heading {"style":{"typography":{"letterSpacing":"2px","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white","fontSize":"section-title","fontFamily":"cal-sans"} -->
<h2 class="wp-block-heading has-white-color has-text-color has-link-color has-cal-sans-font-family has-section-title-font-size" style="font-style:normal;font-weight:400;letter-spacing:2px"><?php esc_html_e( 'Interested? Let\'s connect and talk about your business goals.', 'stratix' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"textColor":"white","className":"is-style-outline","style":{"border":{"radius":"50px"},"spacing":{"padding":{"left":"var:preset|spacing|60","right":"var:preset|spacing|60","top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"fontSize":"small"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-white-color has-text-color has-link-color has-small-font-size has-custom-font-size wp-element-button" style="border-radius:50px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--60)"><?php esc_html_e( 'Contact us now', 'stratix' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
