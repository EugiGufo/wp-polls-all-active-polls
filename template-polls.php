<?php
/**
 * Template Name: WP-Polls – All Active Polls
 * Description: Displays all active polls created with the WP-Polls plugin.
 *
 * @package WP_Polls_All_Active_Polls
 */

get_header();

if ( shortcode_exists( 'poll' ) ) :
	global $wpdb;
	$polls_table = $wpdb->prefix . 'pollsq';
	$polls_query = $wpdb->prepare(
		"SELECT pollq_id, pollq_timestamp
		FROM {$polls_table}
		WHERE pollq_active = %d
		ORDER BY pollq_timestamp DESC",
		1
	);
	$polls = $wpdb->get_results( $polls_query );
	if ( ! empty( $polls ) ) :
		$poll_number = count( $polls );
		foreach ( $polls as $poll ) :
			$poll_date = wp_date(
				get_option( 'date_format' ),
				(int) $poll->pollq_timestamp
			);
			?>

			<div class="wp-polls-active-poll">
				<h4>
					<?php
					echo esc_html(
						sprintf(
							/* translators: 1: poll number, 2: publication date. */
							__( 'Poll No. %1$d (published %2$s)', 'wp-polls-all-active-polls' ),
							$poll_number,
							$poll_date
						)
					);
					?>
				</h4>

				<?php
				echo do_shortcode(
					'[poll id="' . absint( $poll->pollq_id ) . '"]'
				);
				?>

			</div>
			<hr>

			<?php
			--$poll_number;
		endforeach;
	else :
		?>
		<p><?php esc_html_e( 'No active polls found.', 'wp-polls-all-active-polls' ); ?></p>
		<?php
	endif;
else :
	?>
	<p><?php esc_html_e( 'WP-Polls is not installed or activated. Please install and activate WP-Polls to display the polls.', 'wp-polls-all-active-polls' ); ?></p>
	<?php
endif;

<p class="wp-polls-copyright">
    &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
    <a href="https://eugigufo.net/en/">Eugi Gufo</a>. Licensed under the GNU General Public License v2.0 or later.
</p>

get_footer();