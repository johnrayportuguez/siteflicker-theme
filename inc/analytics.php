<?php
/**
 * GA4, loaded only for logged-out visitors once the browser is idle.
 *
 * @package siteflicker
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_footer',
	function () {
		$id = get_option( 'sf_ga4_id', '' );
		if ( ! $id || is_user_logged_in() || is_preview() ) {
			return;
		}
		?>
<script>
(function(){var id=<?php echo wp_json_encode( $id ); ?>;function load(){var s=document.createElement('script');s.async=true;s.src='https://www.googletagmanager.com/gtag/js?id='+id;document.head.appendChild(s);window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}window.gtag=gtag;gtag('js',new Date());gtag('config',id,{anonymize_ip:true});}
if('requestIdleCallback' in window){requestIdleCallback(load,{timeout:3500});}else{setTimeout(load,2500);}})();
</script>
		<?php
	},
	99
);
