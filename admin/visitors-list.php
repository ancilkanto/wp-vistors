<?php

/**
 * List Visitors in WordPress Admin Panel
 *
 * @package WP_Visitors
 * @since 1.0.0
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Load required admin files
if ( ! class_exists( 'WP_List_Table' ) ) {
	require_once( ABSPATH . 'wp-admin/includes/class-wp-list-table.php' );
}

// Ensure screen functions are available
if ( ! function_exists( 'convert_to_screen' ) ) {
	require_once( ABSPATH . 'wp-admin/includes/screen.php' );
}

/**
 * Custom table class for displaying visitors
 */
class Visitors_Table extends WP_List_Table {

	/**
	 * Constructor
	 */
	public function __construct() {
		parent::__construct( array(
			'singular' => 'visitor',
			'plural'   => 'visitors',
			'ajax'     => false,
		) );
	}

	/**
	 * Define the columns for the table
	 *
	 * @return array
	 */
	public function get_columns() {
		return array(
			'ip_address' => __( 'IP Address', 'wp-visitors' ),
			'user_agent' => __( 'User Agent', 'wp-visitors' ),
			'created_at' => __( 'Created At', 'wp-visitors' ),
		);
	}

	/**
	 * Define which columns are sortable
	 *
	 * @return array
	 */
	public function get_sortable_columns() {
		return array(
			'ip_address' => array( 'ip_address', false ),
			'created_at' => array( 'created_at', true ),
		);
	}

	/**
	 * Remove bulk actions
	 *
	 * @return array
	 */
	public function get_bulk_actions() {
		return array();
	}

	/**
	 * Message to be displayed when there are no items
	 */
	public function no_items() {
		_e( 'No visitors found.', 'wp-visitors' );
	}

	/**
	 * Prepare items for display
	 */
	public function prepare_items() {
		global $wpdb;

		// Get table name
		$table_name = $wpdb->prefix . 'wp_visitors';

		// Get per page option
		$per_page = $this->get_items_per_page( 'visitors_per_page', 20 );

		// Get current page
		$current_page = $this->get_pagenum();

		// Get search query
		$search = isset( $_REQUEST['s'] ) ? sanitize_text_field( $_REQUEST['s'] ) : '';

		// Get orderby and order
		$orderby = isset( $_GET['orderby'] ) ? sanitize_text_field( $_GET['orderby'] ) : 'created_at';
		$order   = isset( $_GET['order'] ) ? strtoupper( sanitize_text_field( $_GET['order'] ) ) : 'DESC';

		// Validate order
		if ( ! in_array( $order, array( 'ASC', 'DESC' ) ) ) {
			$order = 'DESC';
		}

		// Validate orderby - whitelist approach for security
		$allowed_orderby = array( 'ip_address', 'created_at' );
		if ( ! in_array( $orderby, $allowed_orderby ) ) {
			$orderby = 'created_at';
		}

		// Build ORDER BY clause safely (orderby is already validated against whitelist)
		// Since we've validated against whitelist, we can use directly without escaping
		$orderby_clause = $orderby . ' ' . $order;

		// Calculate offset
		$offset = ( $current_page - 1 ) * $per_page;

		// Build WHERE clause for search and count query
		if ( ! empty( $search ) ) {
			$where_clause = $wpdb->prepare(
				" WHERE ip_address LIKE %s OR user_agent LIKE %s",
				'%' . $wpdb->esc_like( $search ) . '%',
				'%' . $wpdb->esc_like( $search ) . '%'
			);
		} else {
			$where_clause = '';
		}

		// Get total items
		$total_items = $wpdb->get_var( "SELECT COUNT(*) FROM $table_name{$where_clause}" );

		// Build and execute query safely - prepare entire query at once
		if ( ! empty( $search ) ) {
			// Query with search
			$query = $wpdb->prepare(
				"SELECT * FROM $table_name WHERE (ip_address LIKE %s OR user_agent LIKE %s) ORDER BY $orderby_clause LIMIT %d OFFSET %d",
				'%' . $wpdb->esc_like( $search ) . '%',
				'%' . $wpdb->esc_like( $search ) . '%',
				$per_page,
				$offset
			);
		} else {
			// Query without search
			$query = $wpdb->prepare(
				"SELECT * FROM $table_name ORDER BY $orderby_clause LIMIT %d OFFSET %d",
				$per_page,
				$offset
			);
		}
		$items = $wpdb->get_results( $query, OBJECT );

		// Ensure items is an array (even if empty)
		if ( ! is_array( $items ) ) {
			$items = array();
		}

		// Set columns
		$columns = $this->get_columns();
		$hidden = array();
		$sortable = $this->get_sortable_columns();
		$this->_column_headers = array( $columns, $hidden, $sortable );

		// Set items
		$this->items = $items;

		// Set pagination
		$this->set_pagination_args( array(
			'total_items' => $total_items,
			'per_page'    => $per_page,
			'total_pages' => ceil( $total_items / $per_page ),
		) );
	}

	/**
	 * Render a column when no column specific method exists
	 *
	 * @param object $item
	 * @param string $column_name
	 * @return mixed
	 */
	public function column_default( $item, $column_name ) {
		switch ( $column_name ) {
			case 'ip_address':
				return esc_html( $item->ip_address );
			case 'user_agent':
				return esc_html( $item->user_agent );
			case 'created_at':
				$date = strtotime( $item->created_at );
				return esc_html( date( 'd-m-Y H:i:s', $date ) );
			default:
				return print_r( $item, true );
		}
	}

	/**
	 * Display the search box
	 *
	 * @param string $text     The search button text
	 * @param string $input_id The search input id
	 */
	public function search_box( $text, $input_id ) {
		$search = isset( $_REQUEST['s'] ) ? sanitize_text_field( $_REQUEST['s'] ) : '';
		?>
		<p class="search-box">
			<label class="screen-reader-text" for="<?php echo esc_attr( $input_id ); ?>"><?php echo esc_html( $text ); ?>:</label>
			<input type="search" id="<?php echo esc_attr( $input_id ); ?>" name="s" value="<?php echo esc_attr( $search ); ?>" />
			<?php submit_button( $text, 'button', '', false, array( 'id' => 'search-submit' ) ); ?>
		</p>
		<?php
	}
}

/**
 * Main class for managing the visitors list page
 */
class WP_Visitors_List_Table {
	/**
	 * Table instance
	 *
	 * @var Visitors_Table
	 */
	private $table;

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
		add_filter( 'set-screen-option', array( $this, 'set_screen_option' ), 10, 3 );
	}

	/**
	 * Add menu page
	 */
	public function add_menu_page() {
		$hook = add_menu_page(
			__( 'Visitors', 'wp-visitors' ),
			__( 'Visitors', 'wp-visitors' ),
			'manage_options',
			'wp-visitors',
			array( $this, 'list_visitors' ),
			'dashicons-id-alt'
		);

		// Add screen options
		add_action( "load-{$hook}", array( $this, 'add_screen_options' ) );
	}

	/**
	 * Add screen options
	 */
	public function add_screen_options() {
		$option = 'per_page';
		$args   = array(
			'label'   => __( 'Number of items per page:', 'wp-visitors' ),
			'default' => 20,
			'option'  => 'visitors_per_page',
		);
		add_screen_option( $option, $args );
	}

	/**
	 * Set screen option
	 *
	 * @param mixed  $status
	 * @param string $option
	 * @param mixed  $value
	 * @return mixed
	 */
	public function set_screen_option( $status, $option, $value ) {
		if ( 'visitors_per_page' === $option ) {
			return $value;
		}
		return $status;
	}

	/**
	 * Display the visitors list
	 */
	public function list_visitors() {
		$this->table = new Visitors_Table();
		$this->table->prepare_items();
		?>
		<div class="wrap">
			<h1 class="wp-heading-inline"><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<hr class="wp-header-end">

			<?php if(isset($_REQUEST['s']) && !empty($_REQUEST['s']) && $_REQUEST['page'] === 'wp-visitors'): ?>
				<div class="wp-visitors-search-keyword">
					<h2><?php echo __( 'Searched for IP Address: ', 'wp-visitors' ) . esc_html( $_REQUEST['s'] ); ?></h2>
					<a href="<?php echo admin_url('admin.php?page=wp-visitors'); ?>" class=" wp-visitors-search-keyword-clear">
						<?php echo __( 'Back', 'wp-visitors' ); ?>
					</a>
				</div>
			<?php endif; ?>
			<form method="get">
				<input type="hidden" name="page" value="<?php echo esc_attr( $_REQUEST['page'] ); ?>" />
				<?php
				$this->table->search_box( __( 'Search Visitors', 'wp-visitors' ), 'visitor-search-input' );
				$this->table->display();
				?>
			</form>
		</div>
		<?php
	}
}
