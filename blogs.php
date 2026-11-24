<?php
include("includes/php_includes_top.php");

$bcat_slug = isset($_REQUEST['bcat_slug']) ? trim($_REQUEST['bcat_slug']) : "";
$selected_bcat_id = 0;
$selected_bcat_title = "";

if (!empty($bcat_slug)) {
	$rsCat = mysqli_query($GLOBALS['conn'], "SELECT * FROM blog_category WHERE bcat_status = '1' AND bcat_slug = '" . dbStr($bcat_slug) . "' LIMIT 1");
	if ($rsCat && mysqli_num_rows($rsCat) > 0) {
		$rowCat = mysqli_fetch_object($rsCat);
		$selected_bcat_id = (int)$rowCat->bcat_id;
		$selected_bcat_title = $rowCat->bcat_title_de;
	}
}

$page_title = !empty($selected_bcat_title) ? ($selected_bcat_title . " - Blog | " . $GLOBALS['siteName']) : ("Blog & Ratgeber | " . $GLOBALS['siteName']);
$meta_keywords = "Blog, Ratgeber, Bürobedarf, Ergonomie, Schreibwaren, Deskup";
$meta_description = "Entdecken Sie aktuelle Artikel, Tipps und Ratgeber rund um Bürobedarf, Ergonomie und Organisation im Deskup Blog.";
?>
<!doctype html>
<html lang="de">

<head>
	<link rel="canonical" href="<?php print($GLOBALS['siteURL'] . "blog" . (!empty($bcat_slug) ? "/kategorie/" . $bcat_slug : "")); ?>">
	<?php include("includes/html_header.php"); ?>
	<style>
		.blog_page_wrapper { padding: 35px 0 60px; text-align: left; }
		.blog_hero_box { background: linear-gradient(135deg, #232f3e 0%, #37475a 100%); color: #fff; border-radius: 16px; padding: 36px 32px; margin-bottom: 28px; text-align: center; }
		.blog_hero_box h1 { font-size: 32px; font-weight: 700; color: #fff; margin: 0 0 10px; }
		.blog_hero_box p { font-size: 16px; color: rgba(255,255,255,0.85); max-width: 680px; margin: 0 auto; line-height: 1.5; }
		.blog_categories_nav { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; margin-bottom: 30px; }
		.blog_cat_pill { display: inline-block; padding: 9px 20px; border-radius: 30px; background: #fff; color: #232f3e; font-weight: 600; font-size: 14px; text-decoration: none; border: 1px solid rgba(0,0,0,0.1); transition: all 0.2s ease; }
		.blog_cat_pill:hover, .blog_cat_pill.active { background: #232f3e; color: #fff; border-color: #232f3e; }
		.blog_grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
		.blog_card { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 3px 14px rgba(0,0,0,0.06); border: 1px solid rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.25s ease, box-shadow 0.25s ease; }
		.blog_card:hover { transform: translateY(-6px); box-shadow: 0 10px 24px rgba(0,0,0,0.12); }
		.blog_card_img_wrap { position: relative; width: 100%; height: 220px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; overflow: hidden; }
		.blog_card_img_wrap img { width: 100%; height: 100%; object-fit: contain; padding: 15px; box-sizing: border-box; transition: transform 0.3s ease; }
		.blog_card:hover .blog_card_img_wrap img { transform: scale(1.04); }
		.blog_card_badge { position: absolute; top: 14px; left: 14px; background: #232f3e; color: #fff; font-size: 12px; font-weight: 600; padding: 5px 12px; border-radius: 20px; }
		.blog_card_body { padding: 22px; display: flex; flex-direction: column; flex: 1; }
		.blog_card_date { font-size: 13px; color: #6c757d; margin-bottom: 8px; display: flex; align-items: center; gap: 6px; }
		.blog_card_title { font-size: 20px; font-weight: 700; color: #232f3e; margin: 0 0 10px; line-height: 1.35; }
		.blog_card_title a { color: inherit; text-decoration: none; }
		.blog_card_title a:hover { color: #e47911; }
		.blog_card_excerpt { font-size: 14px; color: #555; line-height: 1.6; margin-bottom: 18px; flex: 1; }
		.blog_card_footer { padding-top: 14px; border-top: 1px solid #f0f0f0; display: flex; align-items: center; justify-content: space-between; }
		.blog_read_more { font-size: 14px; font-weight: 700; color: #232f3e; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
		.blog_read_more:hover { color: #e47911; }
		.sr_only_text { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
		@media screen and (max-width: 1024px) {
			.blog_grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
		}
		@media screen and (max-width: 650px) {
			.blog_grid { grid-template-columns: minmax(0, 1fr); }
			.blog_hero_box { padding: 24px 18px; }
			.blog_hero_box h1 { font-size: 24px; }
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
				<div class="blog_page_wrapper">
					<?php
					$QueryCat = "SELECT bcat_id, bcat_slug, bcat_title_de AS bcat_title FROM blog_category WHERE bcat_status = '1' ORDER BY bcat_orderby ASC, bcat_id ASC";
					$rsCatList = mysqli_query($GLOBALS['conn'], $QueryCat);
					if ($rsCatList && mysqli_num_rows($rsCatList) > 0) {
					?>
						<div class="blog_categories_nav">
							<a href="blog" class="blog_cat_pill <?php print(($selected_bcat_id == 0) ? 'active' : ''); ?>">Alle Beiträge</a>
							<?php while ($catRow = mysqli_fetch_object($rsCatList)) { ?>
								<a href="blog/kategorie/<?php print($catRow->bcat_slug); ?>" class="blog_cat_pill <?php print(($selected_bcat_id == (int)$catRow->bcat_id) ? 'active' : ''); ?>">
									<?php print($catRow->bcat_title); ?>
								</a>
							<?php } ?>
						</div>
					<?php } ?>

					<div class="blog_grid">
						<?php
						$whereClause = "WHERE blg.blog_status = '1'";
						if ($selected_bcat_id > 0) {
							$whereClause .= " AND blg.bcat_id = '" . $selected_bcat_id . "'";
						}
						$QueryBlogs = "SELECT blg.*, bcat.bcat_title_de AS bcat_title, bcat.bcat_slug FROM blogs AS blg LEFT OUTER JOIN blog_category AS bcat ON bcat.bcat_id = blg.bcat_id " . $whereClause . " ORDER BY blg.blog_orderby ASC, blg.blog_id DESC";
						$rsBlogs = mysqli_query($GLOBALS['conn'], $QueryBlogs);
						if ($rsBlogs && mysqli_num_rows($rsBlogs) > 0) {
							while ($blogRow = mysqli_fetch_object($rsBlogs)) {
								$blog_img = "files/no_img_1.jpg";
								if (!empty($blogRow->blog_image) && file_exists("files/blog/" . $blogRow->blog_image)) {
									$blog_img = "files/blog/" . $blogRow->blog_image;
								} elseif (!empty($blogRow->blog_banner_image) && file_exists("files/blog/" . $blogRow->blog_banner_image)) {
									$blog_img = "files/blog/" . $blogRow->blog_banner_image;
								}
								$blog_img_opt = get_optimized_image($blog_img, 400, 78);
								$blog_url = "blog/" . $blogRow->blog_slug;
								$plain_text = trim(strip_tags(html_entity_decode($blogRow->blog_details_de, ENT_QUOTES, 'UTF-8')));
								$excerpt = mb_strlen($plain_text) > 155 ? mb_substr($plain_text, 0, 155) . "..." : $plain_text;
								$date_formatted = !empty($blogRow->blog_cdate) ? date("d.m.Y", strtotime($blogRow->blog_cdate)) : "";
						?>
								<article class="blog_card">
									<div>
										<a href="<?php print($blog_url); ?>" title="<?php print(htmlspecialchars($blogRow->blog_title_de)); ?>" class="blog_card_img_wrap">
											<?php if (!empty($blogRow->bcat_title)) { ?>
												<span class="blog_card_badge"><?php print($blogRow->bcat_title); ?></span>
											<?php } ?>
											<img src="<?php print($blog_img_opt); ?>" alt="<?php print(htmlspecialchars($blogRow->blog_title_de)); ?>" loading="lazy">
										</a>
										<div class="blog_card_body">
											<?php if (!empty($date_formatted)) { ?>
												<div class="blog_card_date"><i class="fa fa-calendar"></i> <?php print($date_formatted); ?></div>
											<?php } ?>
											<h2 class="blog_card_title">
												<a href="<?php print($blog_url); ?>" title="<?php print(htmlspecialchars($blogRow->blog_title_de)); ?>">
													<?php print($blogRow->blog_title_de); ?>
												</a>
											</h2>
											<div class="blog_card_excerpt"><?php print($excerpt); ?></div>
											<div class="blog_card_footer">
												<a href="<?php print($blog_url); ?>" class="blog_read_more" aria-label="Weiterlesen: <?php print(htmlspecialchars($blogRow->blog_title_de)); ?>">Weiterlesen<span class="sr_only_text">: <?php print(htmlspecialchars($blogRow->blog_title_de)); ?></span> <i class="fa fa-arrow-right"></i></a>
											</div>
										</div>
									</div>
								</article>
						<?php
							}
						} else {
							print('<div style="grid-column: 1 / -1; text-align: center; padding: 40px; background: #fff; border-radius: 12px;">Keine Blogbeiträge gefunden.</div>');
						}
						?>
					</div>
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

</html>
