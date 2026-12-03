<?php
if (! defined('ABSPATH')) {
	exit;
}

$title = get_field("title") ?? '';
$subtitle = get_field("subtitle") ?? '';
$signature = get_field("signature") ?? '';

$contact_email = get_field("contact_email", "options");
$phone_number = get_field("phone_number", "options");


?>

<section class="b-contact container">
	<div class="b-contact__content">
		<header class="b-contact__content-header">
			<?php if ($title): ?>
				<h2><?= esc_html($title) ?></h2>
			<?php endif; ?>
			<?php if ($subtitle): ?>
				<h3><?= esc_html($subtitle) ?></h3>
			<?php endif; ?>
		</header>
		<div class="b-contact__content-info">
			<?php if ($phone_number): ?>
				<span class="b-contact__content-info-tile"><?= esc_html($phone_number) ?></span>
			<?php endif; ?>
			<?php if ($contact_email): ?>
				<span class="b-contact__content-info-tile"><?= esc_html($contact_email) ?></span>
			<?php endif; ?>
		</div>
		<?php if ($signature): ?>
			<div class="b-contact__content-signature">
				<svg xmlns="http://www.w3.org/2000/svg" width="59" height="58" viewBox="0 0 59 58" fill="none">
					<g clip-path="url(#clip0_104_85)">
						<path d="M42.8115 8.51781C32.2716 12.2548 25.4054 19.5532 20.9246 29.5968C20.5521 29.6486 20.0388 29.7398 19.5205 29.7765C13.8217 30.217 10.634 32.8117 9.08755 38.3267C8.39021 40.8061 8.22498 43.3413 8.60004 45.8916C8.69926 46.5685 8.86878 47.2784 9.20228 47.8681C9.76055 48.8464 10.4703 48.881 11.1325 47.9207C9.5072 44.137 10.7976 37.3615 13.6952 34.4984C15.4521 32.7593 17.6557 32.2805 20.1941 32.252C20.2035 32.868 20.179 33.3841 20.2297 33.8893C20.4663 36.411 20.6036 38.9532 21.018 41.447C21.2157 42.6239 21.8461 43.7782 22.477 44.8202C23.6001 46.6853 25.2598 47.6811 27.5313 47.3032C29.8164 46.9259 31.6849 45.2077 32.1726 42.9897C32.5474 41.2848 32.3974 39.6096 31.7524 37.9888C30.5966 35.0954 28.6979 32.8363 25.9825 31.2806C25.4488 30.9765 24.9185 30.6692 24.4116 30.3729C25.6524 22.861 37.615 12.1592 43.9427 11.3356C43.0906 13.5648 40.7903 14.9825 40.7054 17.4558C41.4967 18.1836 42.0588 17.7642 42.5336 17.209C44.4465 14.9889 46.3761 12.7796 48.2162 10.5026C49.2818 9.18544 49.0504 8.29654 47.5301 7.59811C44.7171 6.31108 41.9608 4.95798 39.5854 2.91386C39.2318 2.6126 38.4992 2.75073 37.9436 2.68404C37.9243 3.24801 37.6599 4.01445 37.9244 4.33306C38.8524 5.43974 39.9344 6.42246 41.017 7.38479C41.5187 7.83058 42.1622 8.11117 42.815 8.51453L42.8115 8.51781ZM23.3385 33.098C26.9148 34.0473 29.9848 38.054 29.7883 41.3024C29.7568 41.8251 29.6224 42.3715 29.402 42.847C28.9532 43.8316 28.1105 44.3027 27.0541 44.4603C25.9224 44.6289 25.3248 43.9043 24.8833 43.0933C23.1881 39.9602 22.9902 36.6065 23.3352 33.0945L23.3385 33.098Z" fill="#FFC107" />
					</g>
					<defs>
						<clipPath id="clip0_104_85">
							<rect width="26.4795" height="55.8338" fill="white" transform="matrix(0.682438 0.730943 0.730943 -0.682438 0 38.1031)" />
						</clipPath>
					</defs>
				</svg>
				<span><?= esc_html($signature) ?></span>
			</div>
		<?php endif; ?>
	</div>
	<div class="b-contact__container">
		<?= do_shortcode('[contact-form-7 id="b93e448" title="Contact form 1" html_class="b-contact__form"]'); ?>
	</div>
</section>