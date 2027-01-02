<?php
/**
 * Server-Side Render template for wm/lksg-esg-scorecard
 *
 * Three percentages exactly as the editor typed them; the block computes and checks nothing. Until
 * 1.2.2 it captioned them "Transparenzbericht über Tier-1 und Tier-2 Auditprüfungen gemäß §§ 4-10
 * LkSG" and showed its fill-in notice to visitors.
 *
 * @var array<string, mixed> $attributes
 * @var string               $content
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wm_suite_raw_hr  = $attributes['humanRightsScore'] ?? null;
$wm_suite_raw_env = $attributes['environmentScore'] ?? null;
$wm_suite_raw_gov = $attributes['governanceScore'] ?? null;

$wm_suite_hr_score  = ( null !== $wm_suite_raw_hr && '' !== $wm_suite_raw_hr && is_numeric( $wm_suite_raw_hr ) ) ? (int) $wm_suite_raw_hr : -1;
$wm_suite_env_score = ( null !== $wm_suite_raw_env && '' !== $wm_suite_raw_env && is_numeric( $wm_suite_raw_env ) ) ? (int) $wm_suite_raw_env : -1;
$wm_suite_gov_score = ( null !== $wm_suite_raw_gov && '' !== $wm_suite_raw_gov && is_numeric( $wm_suite_raw_gov ) ) ? (int) $wm_suite_raw_gov : -1;

$wm_suite_is_unconfigured = ( $wm_suite_hr_score < 0 && $wm_suite_env_score < 0 && $wm_suite_gov_score < 0 );

if ( $wm_suite_is_unconfigured ) {
	echo wp_kses_post( wm_suite_hub_block_notice( __( 'Noch keine geprüften LkSG-Kennzahlen eingetragen — bitte Werte im Block-Inspektor hinterlegen.', 'wm-suite-hub' ) ) );
	return;
}

$wm_suite_format_score = static function ( int $value ): string {
	if ( $value < 0 ) {
		return '—';
	}
	$clamped = max( 0, min( 100, $value ) );
	return (string) $clamped . '%';
};
$wm_suite_heading_level = max( 2, min( 6, (int) ( $attributes['headingLevel'] ?? 3 ) ) );
$wm_suite_heading_tag   = 'h' . $wm_suite_heading_level;
?>
<section class="wm-block-container wm-privacy-center">
	<<?php echo esc_attr( $wm_suite_heading_tag ); ?> style="margin: 0 0 var(--wm-space-md) 0; font-size: 1.25rem;">
		<?php echo wp_kses( wm_suite_hub_icon( 'leaf' ), wm_suite_hub_icon_allowed_html() ); ?> <?php esc_html_e( 'Lieferketten-Sorgfaltspflicht (LkSG & CSDDD)', 'wm-suite-hub' ); ?>
	</<?php echo esc_attr( $wm_suite_heading_tag ); ?>>

	<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: var(--wm-space-sm); text-align: center;">
		<div style="background: var(--wm-color-bg); padding: var(--wm-space-md); border-radius: var(--wm-radius-sm); border: 1px solid var(--wm-color-border);">
			<div style="font-size: 1.5rem; font-weight: 700; color: var(--wm-badge-emerald);"><?php echo esc_html( $wm_suite_format_score( $wm_suite_hr_score ) ); ?></div>
			<div style="font-size: 0.75rem; color: var(--wm-text-muted); margin-top: var(--wm-space-xs);"><?php esc_html_e( 'Menschenrechte', 'wm-suite-hub' ); ?></div>
		</div>
		<div style="background: var(--wm-color-bg); padding: var(--wm-space-md); border-radius: var(--wm-radius-sm); border: 1px solid var(--wm-color-border);">
			<div style="font-size: 1.5rem; font-weight: 700; color: var(--wm-badge-sky);"><?php echo esc_html( $wm_suite_format_score( $wm_suite_env_score ) ); ?></div>
			<div style="font-size: 0.75rem; color: var(--wm-text-muted); margin-top: var(--wm-space-xs);"><?php esc_html_e( 'Umweltschutz', 'wm-suite-hub' ); ?></div>
		</div>
		<div style="background: var(--wm-color-bg); padding: var(--wm-space-md); border-radius: var(--wm-radius-sm); border: 1px solid var(--wm-color-border);">
			<div style="font-size: 1.5rem; font-weight: 700; color: var(--wm-badge-violet);"><?php echo esc_html( $wm_suite_format_score( $wm_suite_gov_score ) ); ?></div>
			<div style="font-size: 0.75rem; color: var(--wm-text-muted); margin-top: var(--wm-space-xs);"><?php esc_html_e( 'Gute Governance', 'wm-suite-hub' ); ?></div>
		</div>
	</div>
</section>
