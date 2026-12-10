document.addEventListener('DOMContentLoaded', function () {
	if (typeof Swiper === 'undefined') return;

	// 1. Slider thumbnail bên dưới (chỉ khi có nhiều hơn 1 ảnh)
	var thumbsEl = document.querySelector('.mbland_singleProject_gallery_thumbs');
	var galleryThumbs = thumbsEl ? new Swiper(thumbsEl, {
		spaceBetween: 12,
		slidesPerView: 3,
		freeMode: true,
		watchSlidesProgress: true,
	}) : null;

	// 2. Slider ảnh lớn bên trên liên kết với thumbnail
	if (document.querySelector('.mbland_singleProject_gallery_main')) {
		var mainOptions = {
			spaceBetween: 16,
		};
		if (galleryThumbs) {
			mainOptions.thumbs = {
				swiper: galleryThumbs,
			};
		}
		new Swiper('.mbland_singleProject_gallery_main', mainOptions);
	}

	// 3. Slider dự án nổi bật
	if (document.querySelector('.mbland_singleProject_featuredProject_swiper')) {
		new Swiper('.mbland_singleProject_featuredProject_swiper', {
			slidesPerView: 'auto',
			spaceBetween: 0,
			loop: true,
		});
	}
});
