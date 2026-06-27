<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Namazj_Taxonomy_Meta {

	public function __construct() {
		// Hook into course-category taxonomy
		add_action( 'course-category_add_form_fields', [ $this, 'add_category_image' ], 10, 2 );
		add_action( 'course-category_edit_form_fields', [ $this, 'edit_category_image' ], 10, 2 );
		
		add_action( 'created_course-category', [ $this, 'save_category_image' ], 10, 2 );
		add_action( 'edited_course-category', [ $this, 'save_category_image' ], 10, 2 );

		add_action( 'admin_enqueue_scripts', [ $this, 'load_media' ] );
	}

	public function load_media() {
		if ( ! isset( $_GET['taxonomy'] ) || $_GET['taxonomy'] !== 'course-category' ) {
			return;
		}
		wp_enqueue_media();
	}

	public function add_category_image( $taxonomy ) {
		?>
		<div class="form-field term-group">
			<label for="namazj-board-image"><?php esc_html_e( 'Board 3D Image', 'namazj-elementor-widgets' ); ?></label>
			<input type="hidden" id="namazj_board_image_url" name="namazj_board_image_url" value="">
			<div id="category-image-wrapper" style="margin-bottom: 10px;"></div>
			<p>
				<input type="button" class="button button-secondary namazj_tax_media_button" id="namazj_tax_media_button" name="namazj_tax_media_button" value="<?php esc_attr_e( 'Add Image', 'namazj-elementor-widgets' ); ?>" />
				<input type="button" class="button button-secondary namazj_tax_media_remove" id="namazj_tax_media_remove" name="namazj_tax_media_remove" value="<?php esc_attr_e( 'Remove Image', 'namazj-elementor-widgets' ); ?>" />
			</p>
			<p class="description"><?php esc_html_e( 'Upload the 3D character or image for this Speciality Board.', 'namazj-elementor-widgets' ); ?></p>
		</div>
		<?php $this->script(); ?>
		<?php
	}

	public function edit_category_image( $term, $taxonomy ) {
		$image_url = get_term_meta( $term->term_id, 'namazj_board_image_url', true );
		?>
		<tr class="form-field term-group-wrap">
			<th scope="row">
				<label for="namazj-board-image"><?php esc_html_e( 'Board 3D Image', 'namazj-elementor-widgets' ); ?></label>
			</th>
			<td>
				<input type="hidden" id="namazj_board_image_url" name="namazj_board_image_url" value="<?php echo esc_attr( $image_url ); ?>">
				<div id="category-image-wrapper" style="margin-bottom: 10px;">
					<?php if ( $image_url ) : ?>
						<img src="<?php echo esc_url( $image_url ); ?>" style="max-width: 150px; border-radius: 8px; background: #f1f5f9; padding: 10px;" />
					<?php endif; ?>
				</div>
				<p>
					<input type="button" class="button button-secondary namazj_tax_media_button" id="namazj_tax_media_button" name="namazj_tax_media_button" value="<?php esc_attr_e( 'Add/Edit Image', 'namazj-elementor-widgets' ); ?>" />
					<input type="button" class="button button-secondary namazj_tax_media_remove" id="namazj_tax_media_remove" name="namazj_tax_media_remove" value="<?php esc_attr_e( 'Remove Image', 'namazj-elementor-widgets' ); ?>" />
				</p>
				<p class="description"><?php esc_html_e( 'Upload the 3D character or image for this Speciality Board.', 'namazj-elementor-widgets' ); ?></p>
			</td>
		</tr>
		<?php $this->script(); ?>
		<?php
	}

	public function script() {
		?>
		<script>
			jQuery(document).ready( function($) {
				var file_frame;
				$(document).on('click', '#namazj_tax_media_button', function(e) {
					e.preventDefault();
					if ( file_frame ) {
						file_frame.open();
						return;
					}
					file_frame = wp.media.frames.file_frame = wp.media({
						title: '<?php esc_html_e( 'Select Board Image', 'namazj-elementor-widgets' ); ?>',
						button: {
							text: '<?php esc_html_e( 'Use this image', 'namazj-elementor-widgets' ); ?>',
						},
						multiple: false
					});
					file_frame.on( 'select', function() {
						var attachment = file_frame.state().get('selection').first().toJSON();
						$('#namazj_board_image_url').val(attachment.url);
						$('#category-image-wrapper').html('<img src="' + attachment.url + '" style="max-width: 150px; border-radius: 8px; background: #f1f5f9; padding: 10px;" />');
					});
					file_frame.open();
				});

				$(document).on('click', '#namazj_tax_media_remove', function(e) {
					e.preventDefault();
					$('#namazj_board_image_url').val('');
					$('#category-image-wrapper').html('');
				});
			});
		</script>
		<?php
	}

	public function save_category_image( $term_id, $tt_id ) {
		if ( isset( $_POST['namazj_board_image_url'] ) ) {
			update_term_meta( $term_id, 'namazj_board_image_url', sanitize_url( $_POST['namazj_board_image_url'] ) );
		}
	}
}

new Namazj_Taxonomy_Meta();
