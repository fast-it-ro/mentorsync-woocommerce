<?php
/**
 * WooCommerce > MentorSync: account key, account state and what the connector would sync.
 */

defined( 'ABSPATH' ) || exit;

final class MentorSync_Admin {

	const PAGE = 'mentorsync';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ), 60 );
		add_action( 'admin_post_mentorsync_save', array( __CLASS__, 'save' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( MENTORSYNC_WC_FILE ), array( __CLASS__, 'links' ) );
	}

	public static function menu() {
		add_submenu_page( 'woocommerce', 'MentorSync', 'MentorSync', 'manage_woocommerce', self::PAGE, array( __CLASS__, 'render' ) );
	}

	public static function links( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=' . self::PAGE ) ) . '">' . esc_html__( 'Setări', 'mentorsync-woocommerce' ) . '</a>' );
		return $links;
	}

	public static function save() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'Nu ai dreptul să schimbi aceste setări.', 'mentorsync-woocommerce' ), 403 );
		}
		check_admin_referer( 'mentorsync_save' );

		$key = isset( $_POST['mentorsync_key'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['mentorsync_key'] ) ) ) : '';
		if ( isset( $_POST['disconnect'] ) || '' === $key ) {
			delete_option( MentorSync_Api::OPT_KEY );
			delete_option( MentorSync_Api::OPT_STATUS );
		} else {
			update_option( MentorSync_Api::OPT_KEY, $key, false );
			MentorSync_Api::verify( $key );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=' . self::PAGE ) );
		exit;
	}

	public static function render() {
		$key    = MentorSync_Api::key();
		$status = MentorSync_Api::status();
		$counts = MentorSync_Events::counts();

		$states = array(
			'none'        => array( 'info', __( 'Magazinul nu este legat de un cont MentorSync.', 'mentorsync-woocommerce' ) ),
			'waitlist'    => array( 'success', __( 'Cheia este validă. Contul tău este pe lista de acces anticipat: sincronizarea cu WinMENTOR nu este pornită încă și pluginul nu trimite nicio comandă. Te anunțăm pe e-mail când o pornim.', 'mentorsync-woocommerce' ) ),
			'active'      => array( 'success', __( 'Contul este activ. Pornirea sincronizării se face împreună cu echipa MentorSync.', 'mentorsync-woocommerce' ) ),
			'invalid'     => array( 'error', __( 'Cheia nu este recunoscută. Verifică dacă ai copiat-o întreagă.', 'mentorsync-woocommerce' ) ),
			'unreachable' => array( 'warning', __( 'Serverul MentorSync nu a putut fi contactat. Încearcă din nou mai târziu.', 'mentorsync-woocommerce' ) ),
		);
		$state = isset( $states[ $status['state'] ] ) ? $states[ $status['state'] ] : $states['none'];

		$labels = array(
			'order_created'   => __( 'Comenzi noi', 'mentorsync-woocommerce' ),
			'order_paid'      => __( 'Comenzi în procesare', 'mentorsync-woocommerce' ),
			'order_completed' => __( 'Comenzi finalizate', 'mentorsync-woocommerce' ),
			'order_cancelled' => __( 'Comenzi anulate', 'mentorsync-woocommerce' ),
			'refund_created'  => __( 'Rambursări', 'mentorsync-woocommerce' ),
			'stock_changed'   => __( 'Modificări de stoc', 'mentorsync-woocommerce' ),
		);
		?>
		<div class="wrap">
			<h1>MentorSync</h1>
			<p><?php esc_html_e( 'MentorSync trimite comenzile magazinului în WinMENTOR și aduce înapoi stocul. Prelucrarea se face pe serverul MentorSync; pluginul doar leagă magazinul de contul tău.', 'mentorsync-woocommerce' ); ?></p>

			<div class="notice notice-<?php echo esc_attr( $state[0] ); ?> inline"><p>
				<?php echo esc_html( $state[1] ); ?>
				<?php if ( ! empty( $status['message'] ) ) : ?><br><?php echo esc_html( $status['message'] ); ?><?php endif; ?>
			</p></div>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="mentorsync_save">
				<?php wp_nonce_field( 'mentorsync_save' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="mentorsync_key"><?php esc_html_e( 'Cheie de cont', 'mentorsync-woocommerce' ); ?></label></th>
						<td>
							<input type="password" class="regular-text code" id="mentorsync_key" name="mentorsync_key" value="<?php echo esc_attr( $key ); ?>" autocomplete="off">
							<p class="description">
								<?php
								printf(
									/* translators: %s: link to mentorsync.ro */
									esc_html__( 'Nu ai o cheie? Cere acces anticipat pe %s.', 'mentorsync-woocommerce' ),
									'<a href="https://mentorsync.ro/?utm_source=plugin&amp;utm_medium=woocommerce&amp;utm_campaign=cheie" target="_blank" rel="noopener">mentorsync.ro</a>'
								);
								?>
							</p>
							<?php if ( ! empty( $status['checked'] ) ) : ?>
								<p class="description">
									<?php
									/* translators: %s: date and time */
									printf( esc_html__( 'Ultima verificare: %s', 'mentorsync-woocommerce' ), esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $status['checked'] ) ) );
									?>
								</p>
							<?php endif; ?>
						</td>
					</tr>
				</table>
				<?php submit_button( __( 'Salvează și verifică', 'mentorsync-woocommerce' ), 'primary', 'submit', false ); ?>
				<?php if ( '' !== $key ) : ?>
					<?php submit_button( __( 'Deconectează', 'mentorsync-woocommerce' ), 'secondary', 'disconnect', false ); ?>
				<?php endif; ?>
			</form>

			<h2><?php esc_html_e( 'Ce ar fi sincronizat', 'mentorsync-woocommerce' ); ?></h2>
			<?php if ( empty( $counts['since'] ) ) : ?>
				<p><?php esc_html_e( 'Încă nu a avut loc nicio comandă sau modificare de stoc de la instalarea pluginului.', 'mentorsync-woocommerce' ); ?></p>
			<?php else : ?>
				<p>
					<?php
					/* translators: %s: date */
					printf( esc_html__( 'Evenimente din magazin numărate din %s. Doar numărul lor este păstrat, în acest site; nimic nu este trimis.', 'mentorsync-woocommerce' ), esc_html( wp_date( get_option( 'date_format' ), $counts['since'] ) ) );
					?>
				</p>
				<table class="widefat striped" style="max-width:420px">
					<tbody>
					<?php foreach ( $labels as $type => $label ) : ?>
						<tr><td><?php echo esc_html( $label ); ?></td><td style="text-align:right"><?php echo esc_html( number_format_i18n( isset( $counts[ $type ] ) ? $counts[ $type ] : 0 ) ); ?></td></tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
		<?php
	}
}
