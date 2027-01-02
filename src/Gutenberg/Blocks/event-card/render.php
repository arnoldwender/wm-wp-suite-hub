<?php
/**
 * Server-Side Render template for wm/event-card
 *
 * The values the editor types, nothing read live: free seats are the number entered, not a count.
 * The button goes to the booking page the editor enters. Until 1.2.2 it read "Jetzt verbindlich
 * buchen" and led to #book-event, an anchor nothing defined, a sold-out card offered a disabled
 * "Warteliste" no plugin keeps, and the fill-in notice was shown to visitors.
 *
 * @var array<string, mixed> $attributes
 * @var string               $content
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wm_suite_title       = sanitize_text_field( (string) ( $attributes['title'] ?? '' ) );
$wm_suite_category    = sanitize_text_field( (string) ( $attributes['category'] ?? '' ) );
$wm_suite_date        = sanitize_text_field( (string) ( $attributes['date'] ?? '' ) );
$wm_suite_location    = sanitize_text_field( (string) ( $attributes['location'] ?? '' ) );
$wm_suite_raw_cap     = $attributes['capacityRemaining'] ?? null;
$wm_suite_capacity    = ( null !== $wm_suite_raw_cap && '' !== $wm_suite_raw_cap && is_numeric( $wm_suite_raw_cap ) ) ? (int) $wm_suite_raw_cap : -1;
$wm_suite_price       = sanitize_text_field( (string) ( $attributes['price'] ?? '' ) );
$wm_suite_booking_url = esc_url( (string) ( $attributes['bookingUrl'] ?? '' ) );

if ( '' === trim( $wm_suite_title ) ) :
	echo wp_kses_post( wm_suite_hub_block_notice( __( 'Veranstaltungskarte noch nicht konfiguriert — bitte Titel und Veranstaltungsdaten im Block-Inspektor eintragen.', 'wm-suite-hub' ) ) );
	return;
endif;

$wm_suite_dot_class = 'wm-capacity-dot';
$wm_suite_cap_text  = '';
if ( 0 === $wm_suite_capacity ) {
	$wm_suite_dot_class .= ' wm-capacity-dot--empty';
	$wm_suite_cap_text   = __( 'Ausgebucht', 'wm-suite-hub' );
} elseif ( $wm_suite_capacity > 0 && $wm_suite_capacity < 5 ) {
	$wm_suite_dot_class .= ' wm-capacity-dot--low';
	/* translators: %d: remaining seats */
	$wm_suite_low_text = __( 'Nur noch %d Plätze', 'wm-suite-hub' );
	$wm_suite_cap_text = sprintf( $wm_suite_low_text, $wm_suite_capacity );
} elseif ( $wm_suite_capacity >= 5 ) {
	/* translators: %d: remaining seats */
	$wm_suite_free_text = __( '%d freie Plätze', 'wm-suite-hub' );
	$wm_suite_cap_text  = sprintf( $wm_suite_free_text, $wm_suite_capacity );
}
?>
<article class="wm-block-container wm-event-card">
	<div>
		<?php if ( '' !== $wm_suite_category ) : ?>
			<span class="wm-event-card__badge"><?php echo esc_html( $wm_suite_category ); ?></span>
		<?php endif; ?>
		<h3 class="wm-event-card__title"><?php echo esc_html( $wm_suite_title ); ?></h3>
		<?php if ( '' !== $wm_suite_location || '' !== $wm_suite_date || '' !== $wm_suite_price ) : ?>
			<div class="wm-event-card__meta">
				<?php if ( '' !== $wm_suite_location ) : ?>
					<span><?php echo wp_kses( wm_suite_hub_icon( 'location' ), wm_suite_hub_icon_allowed_html() ); ?> <?php echo esc_html( $wm_suite_location ); ?></span>
				<?php endif; ?>
				<?php if ( '' !== $wm_suite_date ) : ?>
					<span><?php echo wp_kses( wm_suite_hub_icon( 'calendar' ), wm_suite_hub_icon_allowed_html() ); ?> <?php echo esc_html( $wm_suite_date ); ?></span>
				<?php endif; ?>
				<?php if ( '' !== $wm_suite_price ) : ?>
					<span><?php echo wp_kses( wm_suite_hub_icon( 'tag' ), wm_suite_hub_icon_allowed_html() ); ?> <?php echo esc_html( $wm_suite_price ); ?></span>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( $wm_suite_capacity >= 0 ) : ?>
			<div class="wm-event-card__capacity">
				<span class="<?php echo esc_attr( $wm_suite_dot_class ); ?>"></span>
				<span><?php echo esc_html( $wm_suite_cap_text ); ?></span>
			</div>
		<?php endif; ?>
	</div>
	<?php if ( '' !== $wm_suite_booking_url && 0 !== $wm_suite_capacity ) : ?>
		<a href="<?php echo esc_url( $wm_suite_booking_url ); ?>" class="wm-btn-primary"><?php esc_html_e( 'Zur Buchung', 'wm-suite-hub' ); ?></a>
	<?php endif; ?>
</article>
