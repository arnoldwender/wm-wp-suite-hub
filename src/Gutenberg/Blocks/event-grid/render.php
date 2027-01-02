<?php
/**
 * Server-Side Render template for wm/event-grid
 *
 * Lists the active events of WM Cyber Events Core, each with a link to its event page. Until 1.2.2
 * that link read "Jetzt verbindlich buchen" (a click books nothing) and fell back to #booking, an
 * anchor nothing defined, and the empty state told visitors to insert event-card blocks, which the
 * editor of this block cannot hold.
 *
 * @var array<string, mixed> $attributes
 * @var string               $content
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Until 1.2.2 a categoryFilter setting filtered on a `category` field the events table of WM Cyber
// Events Core does not have, so the control changed nothing; it is gone.
$wm_suite_has_events_plugin = class_exists( 'CyberEvents_Database' ) && method_exists( 'CyberEvents_Database', 'get_active_events' );
$wm_suite_columns           = max( 1, (int) ( $attributes['columns'] ?? 3 ) );
$wm_suite_limit             = max( 1, (int) ( $attributes['limit'] ?? 6 ) );

$wm_suite_active_events = [];
if ( '' === trim( $content ) && class_exists( 'CyberEvents_Database' ) && method_exists( 'CyberEvents_Database', 'get_active_events' ) ) {
	$wm_suite_raw_events = \CyberEvents_Database::get_active_events();
	if ( is_array( $wm_suite_raw_events ) ) {
		foreach ( $wm_suite_raw_events as $wm_suite_event_row ) {
			$wm_suite_event_obj = is_array( $wm_suite_event_row ) ? (object) $wm_suite_event_row : $wm_suite_event_row;
			if ( ! is_object( $wm_suite_event_obj ) ) {
				continue;
			}
			$wm_suite_ev_title = sanitize_text_field( (string) ( $wm_suite_event_obj->title ?? '' ) );
			if ( '' === $wm_suite_ev_title ) {
				continue;
			}
			$wm_suite_active_events[] = $wm_suite_event_obj;
			if ( count( $wm_suite_active_events ) >= $wm_suite_limit ) {
				break;
			}
		}
	}
}

if ( '' === trim( $content ) && empty( $wm_suite_active_events ) ) {
	if ( ! $wm_suite_has_events_plugin ) {
		echo wp_kses_post( wm_suite_hub_missing_plugin_notice( 'WM Cyber Events Core' ) );
	} else {
		/* translators: %s: name of the events plugin */
		$wm_suite_no_events = __( '„%s“ meldet keine aktiven Veranstaltungen; Besucher sehen den Block bis dahin nicht.', 'wm-suite-hub' );
		echo wp_kses_post( wm_suite_hub_block_notice( sprintf( $wm_suite_no_events, 'WM Cyber Events Core' ) ) );
	}
	return;
}
?>
<section class="wm-block-container wm-event-grid-container" style="--wm-grid-cols: <?php echo esc_attr( (string) $wm_suite_columns ); ?>;">
	<div class="wm-event-grid">
		<?php if ( '' !== trim( $content ) ) : ?>
			<?php echo wp_kses_post( $content ); ?>
		<?php elseif ( ! empty( $wm_suite_active_events ) ) : ?>
			<?php foreach ( $wm_suite_active_events as $wm_suite_event_obj ) : ?>
				<?php
				$wm_suite_ev_title    = sanitize_text_field( (string) ( $wm_suite_event_obj->title ?? '' ) );
				$wm_suite_ev_category = sanitize_text_field( (string) ( $wm_suite_event_obj->category ?? '' ) );
				$wm_suite_ev_location = sanitize_text_field( (string) ( $wm_suite_event_obj->location ?? '' ) );
				$wm_suite_ev_date_raw = sanitize_text_field( (string) ( $wm_suite_event_obj->start_date ?? '' ) );
				$wm_suite_ev_date     = '' !== $wm_suite_ev_date_raw ? substr( $wm_suite_ev_date_raw, 0, 10 ) : '';
				$wm_suite_ev_price    = '';
				if ( ! empty( $wm_suite_event_obj->is_paid ) && isset( $wm_suite_event_obj->ticket_price ) && is_numeric( $wm_suite_event_obj->ticket_price ) && (float) $wm_suite_event_obj->ticket_price > 0 ) {
					$wm_suite_ev_price = number_format( (float) $wm_suite_event_obj->ticket_price, 2, ',', '.' ) . ' €';
				}
				$wm_suite_ev_url = '';
				if ( ! empty( $wm_suite_event_obj->wp_post_id ) && function_exists( 'get_permalink' ) ) {
					$wm_suite_permalink = get_permalink( (int) $wm_suite_event_obj->wp_post_id );
					if ( is_string( $wm_suite_permalink ) && '' !== $wm_suite_permalink ) {
						$wm_suite_ev_url = $wm_suite_permalink;
					}
				}
				$wm_suite_ev_remaining = isset( $wm_suite_event_obj->remaining_capacity ) && is_numeric( $wm_suite_event_obj->remaining_capacity )
					? (int) $wm_suite_event_obj->remaining_capacity
					: null;
				$wm_suite_ev_max_cap   = isset( $wm_suite_event_obj->max_capacity ) && is_numeric( $wm_suite_event_obj->max_capacity )
					? (int) $wm_suite_event_obj->max_capacity
					: 0;
				?>
				<article class="wm-event-card">
					<div>
						<?php if ( '' !== $wm_suite_ev_category ) : ?>
							<span class="wm-event-card__badge"><?php echo esc_html( $wm_suite_ev_category ); ?></span>
						<?php endif; ?>
						<h3 class="wm-event-card__title"><?php echo esc_html( $wm_suite_ev_title ); ?></h3>
						<?php if ( '' !== $wm_suite_ev_location || '' !== $wm_suite_ev_date || '' !== $wm_suite_ev_price ) : ?>
							<div class="wm-event-card__meta">
								<?php if ( '' !== $wm_suite_ev_location ) : ?>
									<span><?php echo wp_kses( wm_suite_hub_icon( 'location' ), wm_suite_hub_icon_allowed_html() ); ?> <?php echo esc_html( $wm_suite_ev_location ); ?></span>
								<?php endif; ?>
								<?php if ( '' !== $wm_suite_ev_date ) : ?>
									<span><?php echo wp_kses( wm_suite_hub_icon( 'calendar' ), wm_suite_hub_icon_allowed_html() ); ?> <?php echo esc_html( $wm_suite_ev_date ); ?></span>
								<?php endif; ?>
								<?php if ( '' !== $wm_suite_ev_price ) : ?>
									<span><?php echo wp_kses( wm_suite_hub_icon( 'tag' ), wm_suite_hub_icon_allowed_html() ); ?> <?php echo esc_html( $wm_suite_ev_price ); ?></span>
								<?php endif; ?>
							</div>
						<?php endif; ?>
						<?php if ( null !== $wm_suite_ev_remaining ) : ?>
							<?php
							$wm_suite_dot_class = 'wm-capacity-dot';
							if ( $wm_suite_ev_remaining <= 0 ) {
								$wm_suite_dot_class .= ' wm-capacity-dot--empty';
								$wm_suite_cap_text   = __( 'Ausgebucht', 'wm-suite-hub' );
							} elseif ( $wm_suite_ev_remaining < 5 ) {
								$wm_suite_dot_class .= ' wm-capacity-dot--low';
								/* translators: %d: remaining seats */
								$wm_suite_low_text = __( 'Nur noch %d Plätze', 'wm-suite-hub' );
								$wm_suite_cap_text = sprintf( $wm_suite_low_text, $wm_suite_ev_remaining );
							} else {
								/* translators: %d: remaining seats */
								$wm_suite_free_text = __( '%d freie Plätze', 'wm-suite-hub' );
								$wm_suite_cap_text  = sprintf( $wm_suite_free_text, $wm_suite_ev_remaining );
							}
							?>
							<div class="wm-event-card__capacity">
								<span class="<?php echo esc_attr( $wm_suite_dot_class ); ?>"></span>
								<span><?php echo esc_html( $wm_suite_cap_text ); ?></span>
							</div>
						<?php elseif ( $wm_suite_ev_max_cap > 0 ) : ?>
							<div class="wm-event-card__capacity">
								<span class="wm-capacity-dot"></span>
								<span>
									<?php
									/* translators: %d: maximum total capacity */
									$wm_suite_max_text = __( 'Max. %d Plätze', 'wm-suite-hub' );
									echo esc_html( sprintf( $wm_suite_max_text, $wm_suite_ev_max_cap ) );
									?>
								</span>
							</div>
						<?php endif; ?>
					</div>
					<?php if ( '' !== $wm_suite_ev_url ) : ?>
						<a href="<?php echo esc_url( $wm_suite_ev_url ); ?>" class="wm-btn-primary"><?php esc_html_e( 'Zur Veranstaltung', 'wm-suite-hub' ); ?></a>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
</section>
