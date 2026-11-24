<?php
include("includes/php_includes_top.php");

$blog_slug = isset($_REQUEST['blog_slug']) ? trim($_REQUEST['blog_slug']) : "";
$blog_id = 0;
$bcat_id = 0;
$bcat_title = "";
$bcat_slug = "";
$blog_title = "";
$blog_heading = "";
$blog_details = "";
$blog_image = "";
$blog_banner_image = "";
$blog_cdate = "";
$blog_search_keyword = "";

$Query1 = "SELECT blg.*, bcat.bcat_title_de AS bcat_title, bcat.bcat_slug FROM blogs AS blg LEFT OUTER JOIN blog_category AS bcat ON bcat.bcat_id = blg.bcat_id WHERE blg.blog_status = '1' AND blg.blog_slug = '" . dbStr($blog_slug) . "' LIMIT 1";
$rs1 = mysqli_query($GLOBALS['conn'], $Query1);
if ($rs1 && mysqli_num_rows($rs1) > 0) {
	$row1 = mysqli_fetch_object($rs1);
	$blog_id = (int)$row1->blog_id;
	$bcat_id = (int)$row1->bcat_id;
	$bcat_title = $row1->bcat_title;
	$bcat_slug = $row1->bcat_slug;
	$blog_slug = $row1->blog_slug;
	$blog_title = $row1->blog_title_de;
	$blog_heading = $row1->blog_heading_de;
	$blog_details = $row1->blog_details_de;
	$page_title = $blog_title . " - Blog | " . $GLOBALS['siteName'];
	$meta_keywords = !empty($row1->blog_keywords) ? $row1->blog_keywords : "";
	$meta_description = !empty($row1->blog_meta_description) ? $row1->blog_meta_description : "";
	$blog_image = (!empty($row1->blog_image) && file_exists("files/blog/" . $row1->blog_image)) ? get_optimized_image("files/blog/" . $row1->blog_image, 640, 80) : "";
	$blog_banner_image = (!empty($row1->blog_banner_image) && file_exists("files/blog/" . $row1->blog_banner_image)) ? get_optimized_image("files/blog/" . $row1->blog_banner_image, 1280, 82) : "";
	$blog_cdate = !empty($row1->blog_cdate) ? date("d.m.Y", strtotime($row1->blog_cdate)) : "";
	$blog_search_keyword = !empty($row1->blog_search_keyword) ? trim($row1->blog_search_keyword) : "";
} else {
	header("Location: " . $GLOBALS['siteURL'] . "blog");
	exit;
}

//--------------Related products by blog search keyword (cached, see lib/blog_related_products.php)--------------------
require_once("lib/blog_related_products.php");
$rsRelatedProducts = blog_related_products_query(blog_related_get_supplier_ids($row1));
?>
<!doctype html>
<html lang="de">

<head>
	<link rel="canonical" href="<?php print($GLOBALS['siteURL'] . "blog/" . $blog_slug); ?>">
	<?php include("includes/html_header.php"); ?>
	<style>
		.blog_detail_wrapper { padding: 30px 0 60px; text-align: left; }
		.blog_breadcrumb { font-size: 14px; color: #666; margin-bottom: 20px; display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
		.blog_breadcrumb a { color: #232f3e; text-decoration: none; font-weight: 500; }
		.blog_breadcrumb a:hover { color: #e47911; }
		.blog_detail_card { background: #fff; border-radius: 18px; overflow: hidden; box-shadow: 0 3px 16px rgba(0,0,0,0.06); border: 1px solid rgba(0,0,0,0.05); margin-bottom: 40px; }
		.blog_detail_banner { width: 100%; max-height: 360px; overflow: hidden; background: #232f3e; }
		.blog_detail_banner img { width: 100%; height: 100%; max-height: 360px; object-fit: cover; display: block; }
		.blog_detail_inner { padding: 36px 40px; }
		.blog_detail_meta { display: flex; flex-wrap: wrap; align-items: center; gap: 14px; margin-bottom: 14px; font-size: 14px; color: #6c757d; }
		.blog_detail_cat_badge { background: #232f3e; color: #fff; padding: 5px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; text-decoration: none; }
		.blog_detail_cat_badge:hover { background: #e47911; color: #fff; }
		.blog_detail_title { font-size: 32px; font-weight: 700; color: #232f3e; margin: 0 0 12px; line-height: 1.3; }
		.blog_detail_heading { font-size: 20px; font-weight: 600; color: #4a5568; margin: 0 0 24px; line-height: 1.4; }
		.blog_detail_body_grid { display: flex; gap: 32px; align-items: flex-start; }
		.blog_detail_side_img { flex: 0 0 320px; max-width: 320px; background: #f8f9fa; border-radius: 14px; padding: 18px; text-align: center; border: 1px solid rgba(0,0,0,0.05); }
		.blog_detail_side_img img { max-width: 100%; height: auto; object-fit: contain; }
		.blog_detail_content { flex: 1; font-size: 16px; color: #333; line-height: 1.75; }
		.blog_detail_content h2, .blog_detail_content h3 { color: #232f3e; margin-top: 22px; margin-bottom: 10px; }
		.blog_detail_content p { margin-bottom: 16px; }
		.blog_related_products { margin-top: 0; text-align: left; }
		.blog_related_products .gerenric_product h2 { font-size: 24px; font-weight: 700; color: #232f3e; margin-bottom: 20px; }
		.blog_product_slider:not(.slick-initialized) { display: flex; overflow: hidden; }
		.blog_product_slider:not(.slick-initialized) > div { flex: 0 0 16.666%; max-width: 16.666%; }
		.blog_product_slider:not(.slick-initialized) > div:nth-child(n+7) { display: none; }
		@media screen and (max-width: 1024px) {
			.blog_product_slider:not(.slick-initialized) > div { flex: 0 0 25%; max-width: 25%; }
		}
		@media screen and (max-width: 650px) {
			.blog_product_slider:not(.slick-initialized) > div { flex: 0 0 33.333%; max-width: 33.333%; }
		}
		@media screen and (max-width: 480px) {
			.blog_product_slider:not(.slick-initialized) > div { flex: 0 0 50%; max-width: 50%; }
		}
		@media screen and (max-width: 900px) {
			.blog_detail_body_grid { flex-direction: column; }
			.blog_detail_side_img { flex: 1 1 auto; max-width: 100%; width: 100%; box-sizing: border-box; }
			.blog_detail_inner { padding: 24px 20px; }
			.blog_detail_title { font-size: 24px; }
		}
	</style>
</head>

<body>
	<div id="container" align="center">

		<!--LOCATION_POPUP_START-->
		<?php include("includes/popup.php"); ?>
		<!--LOCATION_POPUP_END-->

		<!--HEADER_SECTION_START-->
		<?php include("includes/navigation.php"); ?>
		<!--HEADER_SECTION_END-->

		<!--CONTENT_SECTION_START-->
		<main id="main_content" role="main">
		<section id="content_section">
			<div class="page_width_1480">
				<div class="blog_detail_wrapper">
					<div class="blog_breadcrumb">
						<a href="<?php print($GLOBALS['siteURL']); ?>">Startseite</a>
						<span>/</span>
						<a href="blog">Blog</a>
						<?php if (!empty($bcat_title)) { ?>
							<span>/</span>
							<a href="blog/kategorie/<?php print($bcat_slug); ?>"><?php print($bcat_title); ?></a>
						<?php } ?>
						<span>/</span>
						<span><?php print($blog_title); ?></span>
					</div>

					<article class="blog_detail_card">
						<?php if (!empty($blog_banner_image)) { ?>
							<div class="blog_detail_banner">
								<img src="<?php print($blog_banner_image); ?>" alt="<?php print(htmlspecialchars($blog_title)); ?>">
							</div>
						<?php } ?>
						<div class="blog_detail_inner">
							<div class="blog_detail_meta">
								<?php if (!empty($bcat_title)) { ?>
									<a href="blog/kategorie/<?php print($bcat_slug); ?>" class="blog_detail_cat_badge"><?php print($bcat_title); ?></a>
								<?php } ?>
								<?php if (!empty($blog_cdate)) { ?>
									<span><i class="fa fa-calendar"></i> <?php print($blog_cdate); ?></span>
								<?php } ?>
							</div>
							<h1 class="blog_detail_title"><?php print($blog_title); ?></h1>
							<?php if (!empty($blog_heading)) { ?>
								<div class="blog_detail_heading"><?php print($blog_heading); ?></div>
							<?php } ?>

							<div class="blog_detail_body_grid">
								<?php if (!empty($blog_image)) { ?>
									<div class="blog_detail_side_img">
										<img src="<?php print($blog_image); ?>" alt="<?php print(htmlspecialchars($blog_title)); ?>">
									</div>
								<?php } ?>
								<div class="blog_detail_content">
									<?php print($blog_details); ?>
								</div>
							</div>
						</div>
					</article>

					<?php if ($rsRelatedProducts && mysqli_num_rows($rsRelatedProducts) > 0) { ?>
						<div class="blog_related_products">
							<div class="gerenric_white_box gray_bg">
								<div class="gerenric_product full_column">
									<h2>Ähnliche Produkte</h2>
									<div class="gerenric_slider blog_product_slider">
										<?php
										while ($rpRow = mysqli_fetch_object($rsRelatedProducts)) {
											$rp_sub_group_ids = explode(",", $rpRow->sub_group_ids);
											$rp_cat_id_one = isset($rp_sub_group_ids[1]) ? $rp_sub_group_ids[1] : 0;
											$rp_cat_id_two = isset($rp_sub_group_ids[0]) ? $rp_sub_group_ids[0] : 0;
											$special_price = user_special_price("supplier_id", $rpRow->supplier_id);
											if (!$special_price) {
												$special_price = user_special_price("level_two", $rp_cat_id_two);
											}
											if (!$special_price) {
												$special_price = user_special_price("level_one", $rp_cat_id_one);
											}
											$pd_url = product_detail_url($rpRow->supplier_id);
											$pd_img = get_image_link(160, $rpRow->pg_mime_source_url);
										?>
											<div>
												<div class="pd_card">
													<div class="pd_image"><a href="<?php print($pd_url); ?>" title="<?php print($rpRow->pro_udx_seo_internetbezeichung); ?>"><img loading="lazy" src="<?php print($pd_img); ?>" width="160" height="160" decoding="async" alt="<?php print($rpRow->pro_udx_seo_internetbezeichung); ?>"></a></div>
													<div class="pd_detail">
														<h3 class="pd_card_title"><a href="<?php print($pd_url); ?>" title="<?php print($rpRow->pro_udx_seo_internetbezeichung); ?>"> <?php print($rpRow->pro_udx_seo_epag_title); ?> </a></h3>
														<div class="pd_rating">
															<ul>
																<li>
																	<div class="fa fa-star"></div>
																	<div class="fa fa-star"></div>
																	<div class="fa fa-star"></div>
																	<div class="fa fa-star"></div>
																	<div class="fa fa-star"></div>
																</li>
															</ul>
														</div>
														<?php if (!empty($special_price)) { ?>
															<div class="pd_prise price_without_tex" <?php print($price_without_tex_display); ?>> <?php print("<del>" . price_format(((config_site_special_price > 0 && $rpRow->pbp_special_price_without_tax > 0) ? $rpRow->pbp_special_price_without_tax : $rpRow->pbp_price_without_tax)) . "€</del> <span class='pd_prise_discount'>" . price_format(discounted_price($special_price['usp_price_type'], ((config_site_special_price > 0 && $rpRow->pbp_special_price_without_tax > 0) ? $rpRow->pbp_special_price_without_tax : $rpRow->pbp_price_without_tax), $special_price['usp_discounted_value'])) . "€ <span class='pd_prise_discount_value'>" . $special_price['usp_discounted_value'] . (($special_price['usp_price_type'] > 0) ? '€' : '%') . "</span> </span>"); ?> </div>
															<div class="pd_prise pbp_price_with_tex" <?php print($pbp_price_with_tex_display); ?>> <?php print("<del>" . price_format(((config_site_special_price > 0 && $rpRow->pbp_special_price_amount > 0) ? $rpRow->pbp_special_price_amount : $rpRow->pbp_price_amount)) . "€</del> <span class='pd_prise_discount'>" . price_format(discounted_price($special_price['usp_price_type'], ((config_site_special_price > 0 && $rpRow->pbp_special_price_amount > 0) ? $rpRow->pbp_special_price_amount : $rpRow->pbp_price_amount), $special_price['usp_discounted_value'], $rpRow->pbp_tax)) . "€ <span class='pd_prise_discount_value'>" . $special_price['usp_discounted_value'] . (($special_price['usp_price_type'] > 0) ? '€' : '%') . "</span> </span>"); ?> </div>
														<?php } else { ?>
															<div class="pd_prise price_without_tex" <?php print($price_without_tex_display); ?>><?php print(price_format(((config_site_special_price > 0 && $rpRow->pbp_special_price_without_tax > 0) ? $rpRow->pbp_special_price_without_tax : $rpRow->pbp_price_without_tax))); ?>€</div>
															<div class="pd_prise pbp_price_with_tex" <?php print($pbp_price_with_tex_display); ?>><?php print(price_format(((config_site_special_price > 0 && $rpRow->pbp_special_price_amount > 0) ? $rpRow->pbp_special_price_amount : $rpRow->pbp_price_amount))); ?>€</div>
														<?php } ?>
													</div>
												</div>
											</div>
										<?php } ?>
									</div>
								</div>
							</div>
						</div>
					<?php } ?>
				</div>
			</div>
		</section>
		</main>
		<!--CONTENT_SECTION_END-->

		<!--FOOTER_SECTION_START-->
		<?php include("includes/footer.php"); ?>
		<!--FOOTER_SECTION_END-->

	</div>
</body>
<?php include("includes/bottom_js.php"); ?>
<?php if ($rsRelatedProducts && mysqli_num_rows($rsRelatedProducts) > 0) { ?>
	<script src="js/slick.js"></script>
	<script type="text/javascript">
		$(".blog_product_slider").slick({
			slidesToShow: 6,
			slidesToScroll: 1,
			autoplay: false,
			dots: false,
			autoplaySpeed: 2000,
			infinite: true,
			responsive: [
				{ breakpoint: 1024, settings: { slidesToShow: 4, slidesToScroll: 1 } },
				{ breakpoint: 650, settings: { slidesToShow: 3, slidesToScroll: 1 } },
				{ breakpoint: 480, settings: { slidesToShow: 2, slidesToScroll: 1 } }
			]
		});
	</script>
<?php } ?>

</html>
