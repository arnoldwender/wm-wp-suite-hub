<?php
/**
 * Server-Side Render template for wm/peppol-id-verifier
 *
 * Checks in the browser whether an ID has the form Scheme:ID (four digits, a colon, an identifier).
 * It looks nothing up: until 1.2.2 a well-formed ID was answered "Gültige Peppol / GEBA ID" under a
 * promise of automated XRechnung 4.0 / ZUGFeRD 2.5 delivery, although no participant was queried.
 *
 * @var array<string, mixed> $attributes
 * @var string               $content
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wm_suite_heading       = sanitize_text_field( (string) ( $attributes['heading'] ?? 'Peppol E-Rechnung Identifikator prüfen' ) );
$wm_suite_placeholder   = sanitize_text_field( (string) ( $attributes['placeholder'] ?? 'z.B. 0208:0843657437 oder 9958:DE...' ) );
$wm_suite_heading_level = max( 2, min( 6, (int) ( $attributes['headingLevel'] ?? 3 ) ) );
$wm_suite_heading_tag   = 'h' . $wm_suite_heading_level;
$wm_suite_input_id      = function_exists( 'wp_unique_id' ) ? wp_unique_id( 'wm-peppol-input-' ) : 'wm-peppol-input-' . substr( md5( $wm_suite_heading . '|' . $wm_suite_placeholder ), 0, 8 );
if ( ! function_exists( 'wp_unique_id' ) ) {
	static $wm_suite_peppol_seq = 0;
	$wm_suite_peppol_seq++;
	$wm_suite_input_id .= '-' . $wm_suite_peppol_seq;
}
?>
<div class="wm-block-container wm-peppol-verifier">
	<<?php echo esc_attr( $wm_suite_heading_tag ); ?> style="margin: 0 0 var(--wm-space-xs) 0; font-size: 1.125rem; font-weight: 600;">
		<?php echo wp_kses( wm_suite_hub_icon( 'document' ), wm_suite_hub_icon_allowed_html() ); ?> <?php echo esc_html( $wm_suite_heading ); ?>
	</<?php echo esc_attr( $wm_suite_heading_tag ); ?>>
	<p style="font-size: 0.8125rem; color: var(--wm-text-secondary); margin: 0 0 var(--wm-space-sm) 0;">
		<?php esc_html_e( 'Prüft im Browser, ob die Kennung dem Format Schema:ID entspricht (z. B. 0208:0843657437). Ob der Teilnehmer im Peppol-Netz erreichbar ist, prüft dieser Block nicht.', 'wm-suite-hub' ); ?>
	</p>
	<form class="wm-peppol-form" method="get" data-form-handler="wm-peppol-verifier">
		<label for="<?php echo esc_attr( $wm_suite_input_id ); ?>" class="screen-reader-text"><?php esc_html_e( 'Peppol ID', 'wm-suite-hub' ); ?></label>
		<input type="text" id="<?php echo esc_attr( $wm_suite_input_id ); ?>" class="wm-input-text wm-peppol-input" placeholder="<?php echo esc_attr( $wm_suite_placeholder ); ?>" required pattern="^[0-9]{4}:[A-Za-z0-9\-_.]+$">
		<button type="submit" class="wm-btn-primary" style="width: auto;"><?php esc_html_e( 'Prüfen', 'wm-suite-hub' ); ?></button>
	</form>
	<div class="wm-peppol-result" style="margin-top: var(--wm-space-sm); font-size: 0.875rem; font-weight: 500;" aria-live="polite"></div>
</div>
