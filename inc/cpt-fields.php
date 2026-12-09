<?php
/**
 * Custom Post Types + Taxonomies + Custom Fields (thay thế ACF / SCF)
 *
 * Sinh từ file scf-export-2026-11-30.json
 * Cách dùng: lưu file này vào theme (vd: /inc/cpt-fields.php) rồi thêm vào functions.php:
 *     require_once get_template_directory() . '/inc/cpt-fields.php';
 * Sau đó vào Cài đặt → Đường dẫn tĩnh → bấm "Lưu thay đổi" để flush rewrite rules.
 *
 * Dữ liệu được lưu theo ĐÚNG định dạng meta của ACF (repeater dạng
 * tenrepeater_0_tensubfield, gallery là mảng ID, ngày là Ymd...) nên dữ liệu cũ
 * vẫn đọc được và có thể bật lại ACF bất cứ lúc nào.
 */

defined( 'ABSPATH' ) || exit;

/* =====================================================================
 * 1. POST TYPES + TAXONOMIES
 * =================================================================== */

function cptf_post_type_labels( $n ) {
	return [
		'name'                  => $n,
		'singular_name'         => $n,
		'menu_name'             => $n,
		'all_items'             => "Tất cả $n",
		'add_new'               => "Thêm $n",
		'add_new_item'          => "Thêm $n",
		'new_item'              => "$n mới",
		'edit_item'             => "Sửa $n",
		'view_item'             => "Xem $n",
		'view_items'            => "Xem $n",
		'search_items'          => "Tìm $n",
		'not_found'             => "Không tìm thấy $n",
		'not_found_in_trash'    => "Không có $n nào trong thùng rác",
		'parent_item_colon'     => "$n cha:",
		'archives'              => "Lưu trữ $n",
		'attributes'            => "Thuộc tính $n",
		'item_published'        => "$n đã được đăng.",
		'item_updated'          => "$n đã được cập nhật.",
	];
}

function cptf_tax_labels( $name, $menu ) {
	return [
		'name'              => $name,
		'singular_name'     => $name,
		'menu_name'         => $menu,
		'all_items'         => "Tất cả $menu",
		'edit_item'         => "Sửa $name",
		'view_item'         => "Xem $name",
		'update_item'       => "Cập nhật $name",
		'add_new_item'      => "Thêm $name mới",
		'new_item_name'     => "Tên $name mới",
		'parent_item'       => "$name cha",
		'parent_item_colon' => "$name cha:",
		'search_items'      => "Tìm $name",
		'not_found'         => "Không tìm thấy $name",
		'no_terms'          => "Chưa có $name",
		'back_to_items'     => "← Quay lại $name",
	];
}

add_action( 'init', function () {

	// ---- Post types ----
	$post_types = [
		'du-an'       => [ 'name' => 'Dự án',       'hierarchical' => true ],
		'tuyen-dung'  => [ 'name' => 'Tuyển dụng',  'hierarchical' => true ],
		'cong-ty-con' => [ 'name' => 'Công ty con', 'hierarchical' => false ],
	];

	foreach ( $post_types as $slug => $t ) {
		register_post_type( $slug, [
			'labels'              => cptf_post_type_labels( $t['name'] ),
			'public'              => true,
			'hierarchical'        => $t['hierarchical'],
			'exclude_from_search' => false,
			'publicly_queryable'  => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_admin_bar'   => true,
			'show_in_nav_menus'   => true,
			'show_in_rest'        => true,
			'rest_namespace'      => 'wp/v2',
			'menu_icon'           => 'dashicons-admin-post',
			'capability_type'     => 'post',
			'supports'            => [ 'title', 'editor', 'thumbnail', 'custom-fields' ],
			'has_archive'         => false,
			'rewrite'             => [ 'slug' => $slug, 'with_front' => true, 'feeds' => false, 'pages' => true ],
			'query_var'           => true,
			'can_export'          => true,
			'delete_with_user'    => false,
		] );
	}

	// ---- Taxonomies ----
	// column  = hiện cột trong danh sách bài viết
	// hier_url = rewrite hierarchical
	$taxonomies = [
		'danh-muc-du-an'     => [ 'name' => 'Danh mục dự án',     'menu' => 'Danh mục dự án',     'objects' => [ 'du-an' ],      'column' => false, 'hier_url' => false ],
		'du-an-noi-bat'      => [ 'name' => 'Dự án nổi bật',      'menu' => 'Dự án nổi bật',      'objects' => [ 'du-an' ],      'column' => true,  'hier_url' => false ],
		'linh-vuc'           => [ 'name' => 'Lĩnh vực',           'menu' => 'Lĩnh vực hoạt động', 'objects' => [ 'du-an' ],      'column' => true,  'hier_url' => true  ],
		'hinh-thuc-lam-viec' => [ 'name' => 'Hình thức làm việc', 'menu' => 'Hình thức làm việc', 'objects' => [ 'tuyen-dung' ], 'column' => false, 'hier_url' => false ],
		'noi-lam-viec'       => [ 'name' => 'Nơi làm việc',       'menu' => 'Nơi làm việc',       'objects' => [ 'tuyen-dung' ], 'column' => false, 'hier_url' => false ],
		'vi-tri-ung-tuyen'   => [ 'name' => 'Vị trí ứng tuyển',   'menu' => 'Vị trí ứng tuyển',   'objects' => [ 'tuyen-dung' ], 'column' => false, 'hier_url' => false ],
		'tin-noi-bat'        => [ 'name' => 'Tin nổi bật',        'menu' => 'Tin nổi bật',        'objects' => [ 'post' ],       'column' => false, 'hier_url' => false ],
	];

	foreach ( $taxonomies as $slug => $t ) {
		register_taxonomy( $slug, $t['objects'], [
			'labels'             => cptf_tax_labels( $t['name'], $t['menu'] ),
			'public'             => true,
			'publicly_queryable' => true,
			'hierarchical'       => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => true,
			'show_in_rest'       => true,
			'show_tagcloud'      => true,
			'show_in_quick_edit' => true,
			'show_admin_column'  => $t['column'],
			'rewrite'            => [ 'slug' => $slug, 'with_front' => true, 'hierarchical' => $t['hier_url'] ],
			'query_var'          => true,
		] );
	}
} );


/* =====================================================================
 * 2. KHAI BÁO CÁC NHÓM TRƯỜNG
 *    'key' là field key gốc của ACF — giữ lại để tương thích ngược.
 * =================================================================== */

function cptf_groups() {
	return [

		// ---------- Dự án - sản phẩm ----------
		'du-an-san-pham' => [
			'title'  => 'Dự án - sản phẩm',
			'type'   => 'post',
			'object' => 'du-an',
			'rest'   => true,
			'fields' => [
				[ 'key' => 'field_68e4c7ae6c6b7', 'name' => 'feature_image', 'label' => 'Feature image', 'type' => 'image' ],
				[ 'key' => 'field_68e5263c72ae5', 'name' => 'banner',        'label' => 'Banner',        'type' => 'image' ],
				[ 'key' => 'field_68e4c736429cf', 'name' => 'sub_title',     'label' => 'Sub title',     'type' => 'text' ],
				[ 'key' => 'field_68e4c74a429d0', 'name' => 'short_content', 'label' => 'Short content', 'type' => 'text' ],
				[ 'key' => 'field_68e5efd9142e0', 'name' => 'content',       'label' => 'Content',       'type' => 'wysiwyg' ],
				[ 'key' => 'field_68e4c754429d1', 'name' => 'location',      'label' => 'Location',      'type' => 'wysiwyg' ],
				[ 'key' => 'field_68e4c762429d2', 'name' => 'scale',         'label' => 'Scale',         'type' => 'wysiwyg' ],
			],
		],

		// ---------- Tổng quan dự án ----------
		'tong-quan-du-an' => [
			'title'  => 'Tổng quan dự án',
			'type'   => 'post',
			'object' => 'du-an',
			'rest'   => false,
			'fields' => [
				[
					'key' => 'field_6aebd1f9af9ff', 'name' => 'thong_ke_du_an', 'label' => 'Thống kê dự án',
					'type' => 'repeater', 'button_label' => 'Thêm hàng',
					'sub_fields' => [
						[ 'key' => 'field_6aebd218afa00', 'name' => 'tieu_de', 'label' => 'Tiêu đề', 'type' => 'text' ],
						[ 'key' => 'field_6aebd230afa01', 'name' => 'mo_ta',   'label' => 'Mô tả',   'type' => 'textarea', 'rows' => 2 ],
						[ 'key' => 'field_6aebd24bafa02', 'name' => 'con_so',  'label' => 'Con số',  'type' => 'text' ],
					],
				],
				[ 'key' => 'field_6aebd2c889372', 'name' => 'gallery_anh', 'label' => 'Gallery ảnh', 'type' => 'gallery' ],
				[
					'key' => 'field_6aebd2db89373', 'name' => 'quy_trinh_trien_khai_du_an', 'label' => 'Quy trình triển khai dự án',
					'type' => 'repeater', 'button_label' => 'Thêm hàng',
					'sub_fields' => [
						[ 'key' => 'field_6aebd31189374', 'name' => 'the',     'label' => 'Thẻ',      'type' => 'text' ],
						[ 'key' => 'field_6aebd31889375', 'name' => 'tieu_de', 'label' => 'Tiêu đề',  'type' => 'text' ],
						[ 'key' => 'field_6aebd32589376', 'name' => 'mo_ta',   'label' => 'Mô tả',    'type' => 'textarea', 'rows' => 3 ],
						[ 'key' => 'field_6aebd33789377', 'name' => 'hinh_anh_tung_quy_trinh', 'label' => 'Hình ảnh từng quy trình', 'type' => 'gallery' ],
					],
				],
			],
		],

		// ---------- Tuyển dụng ----------
		'tuyen-dung' => [
			'title'  => 'Tuyển dụng',
			'type'   => 'post',
			'object' => 'tuyen-dung',
			'rest'   => false,
			'fields' => [
				[ 'key' => 'field_68e4e9d74d9f1', 'name' => 'han_nop_ho_so',      'label' => 'Hạn nộp hồ sơ',      'type' => 'date' ],
				[ 'key' => 'field_68e4ea0ce05d3', 'name' => 'muc_luong',          'label' => 'Mức lương',          'type' => 'text' ],
				[ 'key' => 'field_68e4ea1fe05d4', 'name' => 'cap_bac',            'label' => 'Cấp bậc',            'type' => 'text' ],
				[ 'key' => 'field_68e4ea42e05d5', 'name' => 'yeu_cau_kinh_nghiem', 'label' => 'Yêu cầu kinh nghiệm', 'type' => 'text' ],
			],
		],

		// ---------- Lĩnh vực hoạt động (term meta) ----------
		'linh-vuc' => [
			'title'  => 'Lĩnh vực hoạt động',
			'type'   => 'term',
			'object' => 'linh-vuc',
			'fields' => [
				[ 'key' => 'field_68e39a8a6a9c7', 'name' => 'feature_image', 'label' => 'Feature image', 'type' => 'image' ],
			],
		],
	];
}


/* =====================================================================
 * 3. ĐỌC / GHI / XOÁ DỮ LIỆU (định dạng meta giống ACF)
 *    $mt = 'post' | 'term'
 * =================================================================== */

function cptf_is_empty( $v ) {
	if ( is_array( $v ) ) {
		foreach ( $v as $x ) {
			if ( ! cptf_is_empty( $x ) ) {
				return false;
			}
		}
		return true;
	}
	return '' === trim( (string) $v );
}

function cptf_image_array( $id ) {
	$id = (int) $id;
	$p  = $id ? get_post( $id ) : null;
	if ( ! $p || 'attachment' !== $p->post_type ) {
		return false;
	}
	$meta  = wp_get_attachment_metadata( $id );
	$meta  = is_array( $meta ) ? $meta : [];
	$sizes = [];
	foreach ( get_intermediate_image_sizes() as $s ) {
		$src = wp_get_attachment_image_src( $id, $s );
		if ( $src ) {
			$sizes[ $s ]             = $src[0];
			$sizes[ $s . '-width' ]  = $src[1];
			$sizes[ $s . '-height' ] = $src[2];
		}
	}
	$mime = explode( '/', $p->post_mime_type );

	return [
		'ID'          => $id,
		'id'          => $id,
		'title'       => $p->post_title,
		'filename'    => wp_basename( (string) get_attached_file( $id ) ),
		'url'         => wp_get_attachment_url( $id ),
		'link'        => get_permalink( $id ),
		'alt'         => get_post_meta( $id, '_wp_attachment_image_alt', true ),
		'description' => $p->post_content,
		'caption'     => $p->post_excerpt,
		'name'        => $p->post_name,
		'mime_type'   => $p->post_mime_type,
		'type'        => $mime[0],
		'width'       => isset( $meta['width'] ) ? (int) $meta['width'] : 0,
		'height'      => isset( $meta['height'] ) ? (int) $meta['height'] : 0,
		'sizes'       => $sizes,
	];
}

/**
 * Đọc giá trị. $format = true → trả về dạng dùng ngoài front-end (như get_field của ACF).
 */
function cptf_get( $mt, $id, $f, $prefix = '', $format = false ) {
	$key = $prefix . $f['name'];
	$raw = get_metadata( $mt, $id, $key, true );

	switch ( $f['type'] ) {
		case 'repeater':
			$rows = [];
			for ( $i = 0, $n = (int) $raw; $i < $n; $i++ ) {
				$row = [];
				foreach ( $f['sub_fields'] as $s ) {
					$row[ $s['name'] ] = cptf_get( $mt, $id, $s, $key . '_' . $i . '_', $format );
				}
				$rows[] = $row;
			}
			return $rows;

		case 'gallery':
			$ids = is_array( $raw ) ? array_values( array_filter( array_map( 'absint', $raw ) ) ) : [];
			return $format ? array_values( array_filter( array_map( 'cptf_image_array', $ids ) ) ) : $ids;

		case 'image':
			return $format ? cptf_image_array( $raw ) : (int) $raw;

		case 'date':
			if ( $format && $raw ) {
				$d = DateTime::createFromFormat( 'Ymd', (string) $raw );
				if ( $d ) {
					return $d->format( 'd/m/Y' );
				}
			}
			return (string) $raw;

		case 'wysiwyg':
			$raw = is_scalar( $raw ) ? (string) $raw : '';
			return $format ? do_shortcode( shortcode_unautop( wpautop( $raw ) ) ) : $raw;

		default:
			return is_scalar( $raw ) ? (string) $raw : '';
	}
}

function cptf_sanitize( $f, $v ) {
	switch ( $f['type'] ) {
		case 'text':
			return sanitize_text_field( is_scalar( $v ) ? $v : '' );
		case 'textarea':
			return sanitize_textarea_field( is_scalar( $v ) ? $v : '' );
		case 'wysiwyg':
			$v = is_scalar( $v ) ? (string) $v : '';
			return current_user_can( 'unfiltered_html' ) ? $v : wp_kses_post( $v );
		case 'image':
			return absint( is_scalar( $v ) ? $v : 0 );
		case 'gallery':
			return is_array( $v ) ? array_values( array_unique( array_filter( array_map( 'absint', $v ) ) ) ) : [];
		case 'date':
			$v = is_scalar( $v ) ? (string) $v : '';
			$d = DateTime::createFromFormat( 'Y-m-d', $v );
			return ( $d && $d->format( 'Y-m-d' ) === $v ) ? $d->format( 'Ymd' ) : '';
	}
	return '';
}

function cptf_delete( $mt, $id, $f, $prefix = '' ) {
	$key = $prefix . $f['name'];
	if ( 'repeater' === $f['type'] ) {
		$n = (int) get_metadata( $mt, $id, $key, true );
		for ( $i = 0; $i < $n; $i++ ) {
			foreach ( $f['sub_fields'] as $s ) {
				cptf_delete( $mt, $id, $s, $key . '_' . $i . '_' );
			}
		}
	}
	delete_metadata( $mt, $id, $key );
	delete_metadata( $mt, $id, '_' . $key );
}

function cptf_save( $mt, $id, $f, $input, $prefix = '' ) {
	$key = $prefix . $f['name'];

	if ( 'repeater' === $f['type'] ) {
		cptf_delete( $mt, $id, $f, $prefix ); // xoá dữ liệu cũ rồi ghi lại
		$n = 0;
		if ( is_array( $input ) ) {
			foreach ( $input as $row ) {
				if ( ! is_array( $row ) || cptf_is_empty( $row ) ) {
					continue;
				}
				foreach ( $f['sub_fields'] as $s ) {
					cptf_save( $mt, $id, $s, isset( $row[ $s['name'] ] ) ? $row[ $s['name'] ] : null, $key . '_' . $n . '_' );
				}
				$n++;
			}
		}
		if ( $n ) {
			update_metadata( $mt, $id, $key, $n );
			update_metadata( $mt, $id, '_' . $key, $f['key'] );
		}
		return;
	}

	$v = cptf_sanitize( $f, $input );
	if ( '' === $v || array() === $v || 0 === $v ) {
		cptf_delete( $mt, $id, $f, $prefix );
		return;
	}
	update_metadata( $mt, $id, $key, $v );
	update_metadata( $mt, $id, '_' . $key, $f['key'] );
}


/* =====================================================================
 * 4. GIAO DIỆN ADMIN (meta box + term fields)
 * =================================================================== */

function cptf_render_field( $field, $name, $value ) {
	switch ( $field['type'] ) {

		case 'text':
			printf( '<input type="text" class="widefat" name="%s" value="%s">', esc_attr( $name ), esc_attr( $value ) );
			break;

		case 'textarea':
			printf(
				'<textarea class="widefat" rows="%d" name="%s">%s</textarea>',
				isset( $field['rows'] ) ? (int) $field['rows'] : 4,
				esc_attr( $name ),
				esc_textarea( $value )
			);
			break;

		case 'date':
			$v = '';
			if ( $value ) {
				$d = DateTime::createFromFormat( 'Ymd', (string) $value );
				$v = $d ? $d->format( 'Y-m-d' ) : '';
			}
			printf( '<input type="date" name="%s" value="%s">', esc_attr( $name ), esc_attr( $v ) );
			break;

		case 'wysiwyg':
			// Lưu ý: wysiwyg chưa hỗ trợ bên trong repeater.
			wp_editor( (string) $value, 'cptf_' . sanitize_key( str_replace( [ '[', ']' ], '_', $name ) ), [
				'textarea_name' => $name,
				'textarea_rows' => 10,
				'media_buttons' => true,
			] );
			break;

		case 'image':
			$id  = (int) $value;
			$img = $id ? wp_get_attachment_image( $id, 'medium' ) : '';
			printf(
				'<div class="cptf-image%s"><input type="hidden" name="%s" value="%s"><div class="cptf-preview">%s</div><button type="button" class="button cptf-pick">Chọn ảnh</button><a href="#" class="cptf-remove">Xóa ảnh</a></div>',
				$img ? ' has-image' : '',
				esc_attr( $name ),
				esc_attr( $id ? $id : '' ),
				$img // phpcs:ignore WordPress.Security.EscapeOutput
			);
			break;

		case 'gallery':
			echo '<div class="cptf-gallery" data-name="' . esc_attr( $name ) . '"><ul>';
			foreach ( (array) $value as $id ) {
				$id = (int) $id;
				if ( ! $id ) {
					continue;
				}
				echo '<li data-id="' . $id . '">' . wp_get_attachment_image( $id, 'thumbnail' ) // phpcs:ignore WordPress.Security.EscapeOutput
					. '<input type="hidden" name="' . esc_attr( $name ) . '[]" value="' . $id . '">'
					. '<button type="button" class="cptf-g-remove">&times;</button></li>';
			}
			echo '</ul><button type="button" class="button cptf-add">Thêm ảnh</button></div>';
			break;

		case 'repeater':
			$rows = is_array( $value ) ? $value : [];
			echo '<div class="cptf-repeater" data-next="' . count( $rows ) . '">';
			echo '<table class="widefat striped cptf-table"><thead><tr><th class="cptf-handle"></th>';
			foreach ( $field['sub_fields'] as $s ) {
				echo '<th>' . esc_html( $s['label'] ) . '</th>';
			}
			echo '<th></th></tr></thead><tbody>';
			foreach ( $rows as $i => $row ) {
				cptf_render_row( $field, $name, $i, $row );
			}
			echo '</tbody></table>';
			echo '<template class="cptf-tpl">';
			cptf_render_row( $field, $name, '__i__', [] );
			echo '</template>';
			echo '<p><button type="button" class="button cptf-add-row">' . esc_html( isset( $field['button_label'] ) ? $field['button_label'] : 'Thêm hàng' ) . '</button></p>';
			echo '</div>';
			break;
	}
}

function cptf_render_row( $field, $name, $i, $row ) {
	echo '<tr><td class="cptf-handle"><span class="dashicons dashicons-menu"></span></td>';
	foreach ( $field['sub_fields'] as $s ) {
		echo '<td>';
		cptf_render_field( $s, $name . '[' . $i . '][' . $s['name'] . ']', isset( $row[ $s['name'] ] ) ? $row[ $s['name'] ] : '' );
		echo '</td>';
	}
	echo '<td><button type="button" class="button-link cptf-remove-row" aria-label="Xóa hàng">&times;</button></td></tr>';
}

// ---- Meta box cho post type ----
add_action( 'add_meta_boxes', function () {
	foreach ( cptf_groups() as $gid => $g ) {
		if ( 'post' !== $g['type'] ) {
			continue;
		}
		add_meta_box( 'cptf_' . $gid, $g['title'], 'cptf_render_post_box', $g['object'], 'normal', 'default', [ 'group' => $gid ] );
	}
} );

function cptf_render_post_box( $post, $box ) {
	$gid    = $box['args']['group'];
	$groups = cptf_groups();
	wp_nonce_field( 'cptf_save_' . $gid, 'cptf_nonce_' . $gid );

	foreach ( $groups[ $gid ]['fields'] as $f ) {
		echo '<div class="cptf-field"><label class="cptf-label">' . esc_html( $f['label'] ) . '</label>';
		cptf_render_field( $f, 'cptf[' . $f['name'] . ']', cptf_get( 'post', $post->ID, $f ) );
		echo '</div>';
	}
}

add_action( 'save_post', function ( $post_id, $post ) {
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( cptf_groups() as $gid => $g ) {
		if ( 'post' !== $g['type'] || $g['object'] !== $post->post_type ) {
			continue;
		}
		$nonce = 'cptf_nonce_' . $gid;
		if ( ! isset( $_POST[ $nonce ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $nonce ] ) ), 'cptf_save_' . $gid ) ) {
			continue;
		}
		$input = isset( $_POST['cptf'] ) ? wp_unslash( $_POST['cptf'] ) : []; // phpcs:ignore WordPress.Security
		foreach ( $g['fields'] as $f ) {
			cptf_save( 'post', $post_id, $f, isset( $input[ $f['name'] ] ) ? $input[ $f['name'] ] : null );
		}
	}
}, 10, 2 );

// ---- Trường cho taxonomy (term meta) ----
add_action( 'admin_init', function () {
	foreach ( cptf_groups() as $gid => $g ) {
		if ( 'term' !== $g['type'] ) {
			continue;
		}
		$tax = $g['object'];

		// Form "Thêm mới"
		add_action( $tax . '_add_form_fields', function () use ( $gid, $g ) {
			wp_nonce_field( 'cptf_save_' . $gid, 'cptf_nonce_' . $gid );
			foreach ( $g['fields'] as $f ) {
				echo '<div class="form-field cptf-field"><label>' . esc_html( $f['label'] ) . '</label>';
				cptf_render_field( $f, 'cptf[' . $f['name'] . ']', '' );
				echo '</div>';
			}
		} );

		// Form "Sửa"
		add_action( $tax . '_edit_form_fields', function ( $term ) use ( $gid, $g ) {
			$first = true;
			foreach ( $g['fields'] as $f ) {
				echo '<tr class="form-field cptf-field"><th scope="row"><label>' . esc_html( $f['label'] ) . '</label></th><td>';
				if ( $first ) {
					wp_nonce_field( 'cptf_save_' . $gid, 'cptf_nonce_' . $gid );
					$first = false;
				}
				cptf_render_field( $f, 'cptf[' . $f['name'] . ']', cptf_get( 'term', $term->term_id, $f ) );
				echo '</td></tr>';
			}
		} );

		// Lưu
		$save = function ( $term_id ) use ( $gid, $g ) {
			$nonce = 'cptf_nonce_' . $gid;
			if ( ! isset( $_POST[ $nonce ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $nonce ] ) ), 'cptf_save_' . $gid ) ) {
				return;
			}
			if ( ! current_user_can( 'edit_term', $term_id ) ) {
				return;
			}
			$input = isset( $_POST['cptf'] ) ? wp_unslash( $_POST['cptf'] ) : []; // phpcs:ignore WordPress.Security
			foreach ( $g['fields'] as $f ) {
				cptf_save( 'term', $term_id, $f, isset( $input[ $f['name'] ] ) ? $input[ $f['name'] ] : null );
			}
		};
		add_action( 'created_' . $tax, $save );
		add_action( 'edited_' . $tax, $save );
	}
} );


/* =====================================================================
 * 5. CSS + JS ADMIN (media picker, gallery, repeater)
 * =================================================================== */

add_action( 'admin_enqueue_scripts', function () {
	$screen = get_current_screen();
	if ( ! $screen ) {
		return;
	}
	$needed = false;
	foreach ( cptf_groups() as $g ) {
		if ( 'post' === $g['type'] && 'post' === $screen->base && $screen->post_type === $g['object'] ) {
			$needed = true;
		}
		if ( 'term' === $g['type'] && in_array( $screen->base, [ 'edit-tags', 'term' ], true ) && $screen->taxonomy === $g['object'] ) {
			$needed = true;
		}
	}
	if ( ! $needed ) {
		return;
	}

	wp_enqueue_media();
	wp_register_script( 'cptf-admin', false, [ 'jquery', 'jquery-ui-sortable', 'media-editor' ], '1.0', true );
	wp_enqueue_script( 'cptf-admin' );
	wp_add_inline_script( 'cptf-admin', cptf_admin_js() );

	wp_register_style( 'cptf-admin', false, [], '1.0' );
	wp_enqueue_style( 'cptf-admin' );
	wp_add_inline_style( 'cptf-admin', cptf_admin_css() );
} );

function cptf_admin_css() {
	return <<<'CSS'
.cptf-field{margin:0 0 20px}
.cptf-label{display:block;font-weight:600;margin-bottom:6px}
.cptf-image .cptf-preview img{display:block;max-width:240px;height:auto;margin-bottom:8px;padding:2px;background:#fff;border:1px solid #dcdcde}
.cptf-image .cptf-remove{display:none;margin-left:10px;color:#b32d2e}
.cptf-image.has-image .cptf-remove{display:inline}
.cptf-gallery ul{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 8px;padding:0;list-style:none}
.cptf-gallery li{position:relative;width:90px;height:90px;margin:0;background:#fff;border:1px solid #dcdcde;cursor:move}
.cptf-gallery li img{display:block;width:100%;height:100%;object-fit:cover}
.cptf-gallery .cptf-g-remove{position:absolute;top:2px;right:2px;width:20px;height:20px;padding:0;line-height:18px;color:#fff;background:#b32d2e;border:0;border-radius:50%;cursor:pointer}
.cptf-table th,.cptf-table td{vertical-align:top}
.cptf-handle{width:24px;text-align:center;color:#8c8f94;cursor:move}
.cptf-remove-row{color:#b32d2e!important;font-size:20px;text-decoration:none}
CSS;
}

function cptf_admin_js() {
	return <<<'JS'
(function ($) {
	function thumb(a) { return (a.sizes && a.sizes.thumbnail) ? a.sizes.thumbnail.url : a.url; }

	function openFrame(opts, cb) {
		var f = wp.media($.extend({ title: 'Chọn ảnh', library: { type: 'image' }, button: { text: 'Chọn' } }, opts));
		f.on('select', function () { cb(f.state().get('selection')); });
		f.open();
	}

	function clearImage($b) {
		$b.find('input[type=hidden]').val('');
		$b.find('.cptf-preview').empty();
		$b.removeClass('has-image');
	}

	function initSort(ctx) {
		if (!$.fn.sortable) { return; }
		var $c = $(ctx || document);
		$c.find('.cptf-gallery ul').not('.ui-sortable').sortable({ tolerance: 'pointer' });
		$c.find('.cptf-repeater > table > tbody').not('.ui-sortable').sortable({
			handle: '.cptf-handle', axis: 'y',
			helper: function (e, tr) {
				var $o = tr.children(), $h = tr.clone();
				$h.children().each(function (i) { $(this).width($o.eq(i).width()); });
				return $h;
			}
		});
	}

	// ---- Image ----
	$(document).on('click', '.cptf-image .cptf-pick', function (e) {
		e.preventDefault();
		var $b = $(this).closest('.cptf-image');
		openFrame({ multiple: false }, function (sel) {
			var a = sel.first().toJSON();
			$b.find('input[type=hidden]').val(a.id);
			$b.find('.cptf-preview').html($('<img>', { src: thumb(a) }));
			$b.addClass('has-image');
		});
	});
	$(document).on('click', '.cptf-image .cptf-remove', function (e) {
		e.preventDefault();
		clearImage($(this).closest('.cptf-image'));
	});

	// ---- Gallery ----
	$(document).on('click', '.cptf-gallery .cptf-add', function (e) {
		e.preventDefault();
		var $b = $(this).closest('.cptf-gallery'), name = $b.attr('data-name');
		openFrame({ multiple: 'add' }, function (sel) {
			sel.each(function (m) {
				var a = m.toJSON();
				if ($b.find('li[data-id="' + a.id + '"]').length) { return; }
				var $li = $('<li>').attr('data-id', a.id)
					.append($('<img>', { src: thumb(a) }))
					.append($('<input>', { type: 'hidden', name: name + '[]', value: a.id }))
					.append($('<button>', { type: 'button', 'class': 'cptf-g-remove', html: '&times;' }));
				$b.find('ul').append($li);
			});
		});
	});
	$(document).on('click', '.cptf-g-remove', function () { $(this).closest('li').remove(); });

	// ---- Repeater ----
	$(document).on('click', '.cptf-repeater .cptf-add-row', function (e) {
		e.preventDefault();
		var $r = $(this).closest('.cptf-repeater'), i = parseInt($r.attr('data-next'), 10) || 0;
		var html = $.trim($r.children('template.cptf-tpl').html()).replace(/__i__/g, i);
		var $row = $($.parseHTML(html));
		$r.attr('data-next', i + 1);
		$r.children('table').children('tbody').append($row);
		initSort($row);
	});
	$(document).on('click', '.cptf-remove-row', function (e) {
		e.preventDefault();
		if (window.confirm('Xóa hàng này?')) { $(this).closest('tr').remove(); }
	});

	// Reset field ảnh sau khi thêm term bằng AJAX
	$(document).ajaxComplete(function (e, xhr, settings) {
		if (settings && typeof settings.data === 'string' && settings.data.indexOf('action=add-tag') > -1) {
			$('#addtag .cptf-image').each(function () { clearImage($(this)); });
		}
	});

	$(function () { initSort(); });
})(jQuery);
JS;
}


/* =====================================================================
 * 6. HÀM ĐỌC DỮ LIỆU Ở FRONT-END (thay get_field / the_field của ACF)
 *    Chỉ khai báo khi ACF/SCF đã bị tắt → template cũ không cần sửa.
 * =================================================================== */

function cptf_resolve( $post_id ) {
	if ( $post_id instanceof WP_Term ) {
		return [ 'term', $post_id->term_id, $post_id->taxonomy ];
	}
	if ( $post_id instanceof WP_Post ) {
		return [ 'post', $post_id->ID, $post_id->post_type ];
	}
	// 'term_12' hoặc 'linh-vuc_12'
	if ( is_string( $post_id ) && preg_match( '/^(.+)_(\d+)$/', $post_id, $m ) && ( 'term' === $m[1] || taxonomy_exists( $m[1] ) ) ) {
		$t = get_term( (int) $m[2] );
		return ( $t && ! is_wp_error( $t ) ) ? [ 'term', $t->term_id, $t->taxonomy ] : null;
	}
	$id = $post_id ? (int) $post_id : (int) get_the_ID();
	return $id ? [ 'post', $id, get_post_type( $id ) ] : null;
}

function cptf_find_field( $mt, $object, $name ) {
	foreach ( cptf_groups() as $g ) {
		if ( $g['type'] !== $mt || $g['object'] !== $object ) {
			continue;
		}
		foreach ( $g['fields'] as $f ) {
			if ( $f['name'] === $name ) {
				return $f;
			}
		}
	}
	return null;
}

if ( ! function_exists( 'get_field' ) ) {
	/**
	 * get_field( 'banner' )                      // bài viết hiện tại
	 * get_field( 'banner', $post_id )
	 * get_field( 'feature_image', $term )        // WP_Term
	 * get_field( 'feature_image', 'term_12' )
	 *
	 * Ảnh → mảng (id, url, alt, sizes...), gallery → mảng các ảnh,
	 * repeater → mảng các hàng, ngày → d/m/Y.
	 */
	function get_field( $selector, $post_id = false, $format_value = true ) {
		$ctx = cptf_resolve( $post_id );
		if ( ! $ctx ) {
			return null;
		}
		list( $mt, $id, $object ) = $ctx;
		$f = cptf_find_field( $mt, $object, $selector );
		if ( ! $f ) {
			return get_metadata( $mt, $id, $selector, true ); // trường không khai báo → đọc meta thô
		}
		return cptf_get( $mt, $id, $f, '', $format_value );
	}
}

if ( ! function_exists( 'the_field' ) ) {
	function the_field( $selector, $post_id = false ) {
		$v = get_field( $selector, $post_id );
		if ( is_scalar( $v ) ) {
			echo $v; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
}