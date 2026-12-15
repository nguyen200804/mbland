<?php
/**
 * Section "Quy trình phát triển khai dự án".
 *
 * Usage:
 * get_template_part( 'template-parts/sections/procedure', null, array(
 *     'title' => '',        // optional
 *     'desc'  => '',        // optional
 *     'items' => array(),   // optional: mỗi phần tử gồm tag, title, desc, images (mảng ảnh ACF)
 * ) );
 * Nếu không truyền dữ liệu sẽ hiển thị nội dung mặc định.
 */
$proc_args  = isset( $args ) && is_array( $args ) ? $args : array();
$proc_items = ( ! empty( $proc_args['items'] ) && is_array( $proc_args['items'] ) ) ? $proc_args['items'] : array();

// Quy trình mặc định: lấy từ Cài đặt Theme (theme-general-settings) khi chưa có bước nào được nhập
if ( empty( $proc_items ) && function_exists( 'get_field' ) ) {
	$proc_opt_rows = get_field( 'quy_trinh_trien_khai_du_an_mac_dinh', 'option' );
	if ( ! empty( $proc_opt_rows ) && is_array( $proc_opt_rows ) ) {
		foreach ( $proc_opt_rows as $proc_opt_row ) {
			$proc_items[] = array(
				'tag'    => isset( $proc_opt_row['the'] ) ? $proc_opt_row['the'] : '',
				'title'  => isset( $proc_opt_row['tieu_de'] ) ? $proc_opt_row['tieu_de'] : '',
				'desc'   => isset( $proc_opt_row['mo_ta'] ) ? $proc_opt_row['mo_ta'] : '',
				'images' => ( ! empty( $proc_opt_row['hinh_anh_tung_quy_trinh'] ) && is_array( $proc_opt_row['hinh_anh_tung_quy_trinh'] ) ) ? $proc_opt_row['hinh_anh_tung_quy_trinh'] : array( '/wp-content/uploads/2026/11/Bat-dong-san.jpg', '/wp-content/uploads/2026/11/Bat-dong-san.jpg', '/wp-content/uploads/2026/11/Bat-dong-san.jpg' ),
			);
		}
	}
}

// Nếu Cài đặt Theme cũng trống: dùng quy trình có sẵn trong code
if ( empty( $proc_items ) ) {
	$proc_default_img = '/wp-content/uploads/2026/11/Bat-dong-san.jpg';
	$proc_default_imgs = array( $proc_default_img, $proc_default_img, $proc_default_img );
	$proc_items = array(
		array(
			'tag'    => 'Research & Assessment',
			'title'  => 'Nghiên cứu & Đánh giá',
			'desc'   => 'Phân tích thị trường, khảo sát vị trí, đánh giá tiềm năng phát triển và xác định cơ hội đầu tư phù hợp.',
			'images' => $proc_default_imgs,
		),
		array(
			'tag'    => 'Investment Strategy',
			'title'  => 'Hoạch định chiến lược',
			'desc'   => 'Xây dựng phương án đầu tư, đánh giá tính khả thi, xác định nguồn lực và định hướng phát triển dự án.',
			'images' => $proc_default_imgs,
		),
		array(
			'tag'    => 'Legal & Master Planning',
			'title'  => 'Pháp lý & Quy hoạch',
			'desc'   => 'Rà soát hồ sơ pháp lý, hoàn thiện các thủ tục cần thiết và xây dựng phương án quy hoạch phù hợp.',
			'images' => $proc_default_imgs,
		),
		array(
			'tag'    => 'Design & Development',
			'title'  => 'Thiết kế & Phát triển',
			'desc'   => 'Định hình concept kiến trúc, tổ chức không gian, hệ thống tiện ích và giải pháp thiết kế tối ưu.',
			'images' => $proc_default_imgs,
		),
	);
}
$proc_title = ! empty( $proc_args['title'] ) ? $proc_args['title'] : ( function_exists( 'get_field' ) ? get_field( 'tieu_de_quy_trinh_trien_khai_du_an' ) : '' );
$proc_desc  = ! empty( $proc_args['desc'] ) ? $proc_args['desc'] : ( function_exists( 'get_field' ) ? get_field( 'mo_ta_quy_trinh_trien_khai_du_an' ) : '' );
$proc_title = ! empty( $proc_title ) ? $proc_title : ( function_exists( 'pll__' ) ? pll__( 'sectionProcedure_tieudequytrinh' ) : 'Quy trình phát triển khai dự án' );
$proc_desc  = ! empty( $proc_desc ) ? $proc_desc : ( function_exists( 'pll__' ) ? pll__( 'sectionProcedure_motaquytrinh' ) : 'Mỗi dự án được triển khai theo quy trình bài bản, từ nghiên cứu tiềm năng, hoạch định chiến lược đến phát triển và vận hành, nhằm tối ưu hiệu quả đầu tư và kiến tạo giá trị bền vững.' );
?>
<!-- ===== START SECTION PROCEDURE ===== -->
<section class="mbland_linhvuc_procedure">
	<div class="container">
		<div class="mbland_linhvuc_procedure_wrapper">
			<header class="mbland_linhvuc_procedure_heading">
				<h2 class="mbland_linhvuc_procedure_title"><?php echo esc_html( $proc_title ); ?></h2>
				<p class="mbland_linhvuc_procedure_desc"><?php echo esc_html( $proc_desc ); ?></p>
			</header>
			<div class="mbland_linhvuc_procedure_list">
				<?php if ( ! empty( $proc_items ) ) : ?>
					<?php foreach ( $proc_items as $proc_index => $proc_item ) : ?>
				<article class="mbland_linhvuc_procedure_item">
					<div class="mbland_linhvuc_procedure_itemContent">
						<span class="mbland_linhvuc_procedure_itemNumber"><?php echo esc_html( sprintf( '%02d', $proc_index + 1 ) ); ?></span>
						<div class="mbland_linhvuc_procedure_itemTexts">
							<?php if ( ! empty( $proc_item['tag'] ) ) : ?>
							<p class="mbland_linhvuc_procedure_itemTag"><?php echo esc_html( $proc_item['tag'] ); ?></p>
							<?php endif; ?>
							<h3 class="mbland_linhvuc_procedure_itemTitle"><?php echo esc_html( isset( $proc_item['title'] ) ? $proc_item['title'] : '' ); ?></h3>
							<p class="mbland_linhvuc_procedure_itemDesc"><?php echo esc_html( isset( $proc_item['desc'] ) ? $proc_item['desc'] : '' ); ?></p>
						</div>
					</div>
					<?php if ( ! empty( $proc_item['images'] ) && is_array( $proc_item['images'] ) ) : ?>
					<div class="mbland_linhvuc_procedure_itemImage">
						<ul class="mbland_linhvuc_procedure_itemImageList">
							<?php foreach ( $proc_item['images'] as $proc_img ) : ?>
								<?php
								$proc_img_url = is_array( $proc_img ) && ! empty( $proc_img['url'] ) ? $proc_img['url'] : ( is_string( $proc_img ) ? $proc_img : '' );
								if ( ! $proc_img_url ) {
									continue;
								}
								$proc_img_alt = ( is_array( $proc_img ) && ! empty( $proc_img['alt'] ) ) ? $proc_img['alt'] : ( isset( $proc_item['title'] ) ? $proc_item['title'] : '' );
								?>
							<li class="mbland_linhvuc_procedure_itemImageItem"><img class="mbland_linhvuc_procedure_itemImagePhoto" src="<?php echo esc_url( $proc_img_url ); ?>" alt="<?php echo esc_attr( $proc_img_alt ); ?>" title="<?php echo esc_attr( $proc_img_alt ); ?>" loading="lazy" decoding="async" fetchpriority="low" <?php echo trim( mbland_img_size_attr( $proc_img_url, 800, 600 ) ); ?> /></li>
							<?php endforeach; ?>
						</ul>
					</div>
					<?php endif; ?>
				</article>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
<!-- ===== END SECTION PROCEDURE ===== -->

