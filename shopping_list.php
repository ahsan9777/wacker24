<?php
include("includes/php_includes_top_user_dashboard.php");
$page = 1;

if (isset($_REQUEST['btnAdd'])) {
	//print_r($_REQUEST);die();
	$Query = "SELECT * FROM shopping_list WHERE user_id = '" . $_SESSION["UID"] . "' AND sl_title = '" . $_REQUEST['sl_title'] . "'";
	//print($Query);die();
	$rs = mysqli_query($GLOBALS['conn'], $Query);
	if (mysqli_num_rows($rs) > 0) {
		$row = mysqli_fetch_object($rs);
		//header("Location: " . $_SERVER['PHP_SELF'] . "?supplier_id=" . $_REQUEST['supplier_id'] . "&op=14");
		header("Location: einkaufslisten/14");
	} else {
		$sl_id = getMaximum("shopping_list", "sl_id");
		mysqli_query($GLOBALS['conn'], "INSERT INTO shopping_list (sl_id, user_id, sl_title) VALUES (" . $sl_id . ", '" . $_SESSION["UID"] . "','" . dbStr(trim($_REQUEST['sl_title'])) . "')") or die(mysqli_error($GLOBALS['conn']));
		//header("Location: " . $_SERVER['PHP_SELF'] . "?supplier_id=" . $_REQUEST['supplier_id'] . "&op=1");
		header("Location: einkaufslisten/1");
	}
}

if (isset($_REQUEST['updatewishlist'])) {
	mysqli_query($GLOBALS['conn'], "UPDATE wishlist SET sl_id = '" . $_REQUEST['sl_id'] . "' WHERE wl_id = " . $_REQUEST['wl_id']) or die(mysqli_error($_REQUEST['conn']));
	header("Location: einkaufslisten/2");
}
if (isset($_REQUEST['deletewishlist'])) {
	mysqli_query($GLOBALS['conn'], "DELETE FROM wishlist WHERE wl_id = " . $_REQUEST['wl_id']) or die(mysqli_error($_REQUEST['conn']));
	header("Location: einkaufslisten/3");
}
if (isset($_REQUEST['btnDeleteShoppingList']) || isset($_REQUEST['deleteshoppinglist'])) {
	$sl_id = intval($_REQUEST['sl_id']);
	mysqli_query($GLOBALS['conn'], "DELETE FROM wishlist WHERE sl_id = '" . $sl_id . "' AND user_id = '" . $_SESSION["UID"] . "'") or die(mysqli_error($GLOBALS['conn']));
	mysqli_query($GLOBALS['conn'], "DELETE FROM shopping_list WHERE sl_id = '" . $sl_id . "' AND user_id = '" . $_SESSION["UID"] . "'") or die(mysqli_error($GLOBALS['conn']));
	header("Location: einkaufslisten/3");
	exit;
}
include("includes/message.php");
?>
<!doctype html>
<html>

<head>
	<?php include("includes/html_header.php"); ?>

	<script>
		$(document).ready(function() {
			$('.grnc_tabnav_tabs > li > a').click(function(event) {
				event.preventDefault();
				var active_tab_selector = $('.grnc_tabnav_tabs > li.active > a').attr('href');
				var actived_nav = $('.grnc_tabnav_tabs > li.active');
				actived_nav.removeClass('active');
				$(this).parents('li').addClass('active');
				$(active_tab_selector).removeClass('active');
				$(active_tab_selector).addClass('hide');
				var target_tab_selector = $(this).attr('href');
				$(target_tab_selector).removeClass('hide');
				$(target_tab_selector).addClass('active');
			});
		});
	</script>
	<script>
		$(document).ready(function() {
			$(".click_list").click(function() {
				$(".list_porduct").addClass('list_class');
			});
			$(".click_th").click(function() {
				$(".list_porduct").removeClass('list_class');
			});
		});
	</script>
	<style>
		.create_list_content .create_list_heading .create_list_close,
		.create_list_content .create_list_heading .delete_list_close {
			position: absolute;
			top: 16px;
			right: 20px;
			cursor: pointer;
		}
		.grnc_tabnav_tabs > li > a {
			align-items: center;
		}
		.grnc_tabnav_tabs > li > a .delete_list_trigger {
			color: #333;
			font-size: 16px;
			padding: 2px 6px;
			border-radius: 4px;
			transition: color 0.2s ease, background-color 0.2s ease;
		}
		.grnc_tabnav_tabs > li > a .delete_list_trigger:hover {
			color: #c50000;
			background-color: rgba(0, 0, 0, 0.08);
		}
		.delete_list_popup {
			display: none;
		}
		.delete_list_popup .create_list_content p {
			font-size: 14px;
			line-height: 1.5;
			margin-bottom: 10px;
		}
	</style>
</head>

<body>
	<div id="container" align="center">

		<!--LOCATION_POPUP_START-->
		<?php include("includes/popup.php"); ?>
		<!--LOCATION_POPUP_END-->

		<!--CREATE_LIST_POPUP_START-->
		<div class="create_list_popup" id="create_list_modal">
			<div class="inner_popup">
				<form class="create_list_content" name="frm" id="frmaddress" method="post" action="<?php print($_SERVER['PHP_SELF'] . "?" . $_SERVER['QUERY_STRING']); ?>" role="form" enctype="multipart/form-data">
					<div class="create_list_heading">Liste erstellen <div class="create_list_close"><i class="fa fa-times"></i></div>
					</div>
					<div class="create_list_content_inner">
						<p>Listenname (erforderlich)</p>
						<input type="text" class="input_list" required name="sl_title" id="sl_title">
						<div class="create_button">
							<button class="gerenric_btn" type="submit" name="btnAdd">hinzufügen</button>
							<div class="gerenric_btn create_list_close">Abbrechen</div>
						</div>
					</div>
				</form>
			</div>
		</div>
		<!--CREATE_LIST_POPUP_END-->

		<!--DELETE_LIST_POPUP_START-->
		<div class="create_list_popup delete_list_popup" id="delete_list_modal">
			<div class="inner_popup">
				<form class="create_list_content" name="frm_delete_list" id="frm_delete_list" method="post" action="<?php print($_SERVER['PHP_SELF'] . "?" . $_SERVER['QUERY_STRING']); ?>" role="form">
					<div class="create_list_heading">Liste löschen <div class="delete_list_close"><i class="fa fa-times"></i></div>
					</div>
					<div class="create_list_content_inner">
						<input type="hidden" name="sl_id" id="delete_sl_id" value="">
						<p>Sind Sie sicher, dass Sie die Liste <strong id="delete_sl_title"></strong> und alle darin enthaltenen Artikel löschen möchten?</p>
						<div class="create_button">
							<button class="gerenric_btn" type="submit" name="btnDeleteShoppingList">Löschen</button>
							<div class="gerenric_btn delete_list_close">Abbrechen</div>
						</div>
					</div>
				</form>
			</div>
		</div>
		<!--DELETE_LIST_POPUP_END-->

		<!--HEADER_SECTION_START-->
		<?php include("includes/navigation.php"); ?>
		<!--HEADER_SECTION_END-->

		<!--BREADCRUMB_SECTION_START-->
		<div class="gerenric_breadcrumb">
			<div class="page_width_1480">
				<div class="breadcrumb_inner">
					<ul>
						<li><a href="benutzerprofile">Meine Daten</a></li>
						<li><a href="javascript:void(0)">Meine Einkaufslisten</a></li>
					</ul>
				</div>
			</div>
		</div>
		<!--BREADCRUMB_SECTION_END-->

		<!--CONTENT_SECTION_START-->
		<section id="content_section">
			<div class="new_shopping_list_page gerenric_padding">
				<div class="page_width_1480">
					<?php if ($class != "") { ?>
						<div class="<?php print($class); ?>"><?php print($strMSG); ?><a href="javascript:void(0);" class="close" data-dismiss="alert">×</a></div>
					<?php } ?>
					<div class="shopping_list_inner">
						<div class="shopping_list_left">
							<div class="grnc_tabnav">
								<ul class="grnc_tabnav_tabs ">
									<?php
									$count = 0;
									$Query1 = "SELECT * FROM shopping_list WHERE user_id = '" . $_SESSION["UID"] . "' ORDER BY sl_id ASC";
									$rs1 = mysqli_query($GLOBALS['conn'], $Query1);
									if (mysqli_num_rows($rs1) > 0) {
										while ($row1 = mysqli_fetch_object($rs1)) {
											$count++;
									?>
											<li <?php print(($count == 1) ? 'class="active"' : ''); ?>>
												<a href="#tab<?php print($row1->sl_id); ?>">
													<div class="tab_title"><?php print($row1->sl_title); ?></div>
													<span class="delete_list_trigger" data-id="<?php print($row1->sl_id); ?>" data-title="<?php print(htmlspecialchars($row1->sl_title, ENT_QUOTES, 'UTF-8')); ?>" title="Liste löschen"><i class="fa fa-trash"></i></span>
													<!--<div class="tab_private"><?php print(($_SESSION["Utype"] == 3) ? 'Privatkunde' : 'Geschäftskunde'); ?></div>-->
												</a>
											</li>
									<?php
										}
									}
									?>
								</ul>
							</div>
						</div>
						<div class="shopping_list_right">
							<div class="grnc_tabnav_content">
								<div class="shopping_list_detail">
									<div class="shopping_list_title">
										<div class="shopping_list_profile">
											<div class="list_name"><?php print($_SESSION["FirstName"]); ?> <span> <?php print(($_SESSION["Utype"] == 3) ? 'Privatkunde' : 'Geschäftskunde'); ?></span></div>
										</div>
										<div class="shopping_list_create create_list_trigger">Eine neue Liste erstellen</div>
									</div>
									<div class="list_type_row">
										<ul>
											<li class="click_th"><i class="fa fa-th"></i></li>
											<li class="click_list"><i class="fa fa-list"></i></li>
										</ul>
										<!--<div class="list_type_search">
											<input type="text" class="list_search_input">
											<button class="search_button"><i class="fa fa-search"></i></button>
										</div>-->
									</div>
									<?php
									$count = 0;
									$Query2 = "SELECT * FROM shopping_list WHERE user_id = '" . $_SESSION["UID"] . "' ORDER BY sl_id ASC";
									$rs2 = mysqli_query($GLOBALS['conn'], $Query2);
									if (mysqli_num_rows($rs2) > 0) {
										while ($row2 = mysqli_fetch_object($rs2)) {
											$count++;
									?>
											<div class="list_porduct list_class <?php print(($count == 1) ? 'active' : 'hide'); ?>" id="tab<?php print($row2->sl_id); ?>">
												<div class="gerenric_product">
													<div class="gerenric_product_inner">
														<?php
														$special_price = "";
														$Query3 = "SELECT wl.*, cm.cat_id, cm.sub_group_ids, cm.cm_type, pro.pro_id, pro.pro_type, pro.pro_description_short, pro.pro_udx_seo_epag_title, (pbp.pbp_price_amount + (pbp.pbp_price_amount * pbp.pbp_tax)) AS pbp_price_amount,  pbp.pbp_price_amount AS pbp_price_without_tax, (pbp.pbp_special_price_amount + (pbp.pbp_special_price_amount * pbp.pbp_tax)) AS pbp_special_price_amount, pbp.pbp_special_price_amount AS pbp_special_price_without_tax, pbp.pbp_tax, pg.pg_mime_source_url FROM wishlist AS wl LEFT OUTER JOIN category_map AS cm ON cm.supplier_id = wl.supplier_id LEFT OUTER JOIN products AS pro ON pro.supplier_id = wl.supplier_id LEFT OUTER JOIN products_bundle_price AS pbp ON pbp.supplier_id = wl.supplier_id AND pbp.pbp_lower_bound = '1' LEFT OUTER JOIN products_gallery AS pg ON pg.supplier_id = wl.supplier_id AND pg.pg_mime_purpose = 'normal' AND pg.pg_mime_order = '1' WHERE wl.sl_id = '" . $row2->sl_id . "' ORDER BY wl.wl_id ASC";
														//print($Query);die();
														$rs3 = mysqli_query($GLOBALS['conn'], $Query3);
														if (mysqli_num_rows($rs3) > 0) {
															while ($row3 = mysqli_fetch_object($rs3)) {
																$sub_group_ids = explode(",", $row3->sub_group_ids);
																$cat_id_one = $sub_group_ids[1];
																$cat_id_two = $sub_group_ids[0];
																//if (isset($_SESSION["UID"]) && $_SESSION["UID"] > 0) {
																$special_price = user_special_price("supplier_id", $row3->supplier_id);

																if (!$special_price) {
																	$special_price = user_special_price("level_two", $cat_id_two);
																}

																if (!$special_price) {
																	$special_price = user_special_price("level_one", $cat_id_one);
																}
																$pq_status = $pq_physical_quantity = returnName("pq_status", "products_quantity", "supplier_id", $row3->supplier_id);;
																$ci_qty_type = 0;
																if ($pq_status == 'true') {
																	$ci_qty_type = 1;
																}
														?>
																<div class="pd_card">
																	<div class="pd_image"><a href="<?php print(product_detail_url($row3->supplier_id)); ?>"><img src="<?php print(get_image_link(160, $row3->pg_mime_source_url)); ?>" alt=""></a></div>
																	<div class="pd_detail">
																		<h5><a href="<?php print(product_detail_url($row3->supplier_id)); ?>"> <?php print($row3->pro_udx_seo_epag_title); ?> </a></h5>
																		<?php
																		$quantity_lenght = 0;
																		$Query4 = "SELECT * FROM products_quantity WHERE supplier_id = '" . dbStr(trim($row3->supplier_id)) . "'";
																		//print();
																		$rs4 = mysqli_query($GLOBALS['conn'], $Query4);
																		if (mysqli_num_rows($rs4) > 0) {
																			$row4 = mysqli_fetch_object($rs4);
																			$pq_quantity = $row4->pq_quantity;
																			$pq_upcomming_quantity = $row4->pq_upcomming_quantity;
																			$pq_status = $row4->pq_status;
																			$ci_qty_type = 0;
																			if ($pq_status == 'true') {
																				$ci_qty_type = 1;
																			}
																			if ($pq_quantity == 0 && $pq_status == 'true') {
																				$quantity_lenght = $pq_upcomming_quantity;
																				print('<div class="product_order_title green"> ' . $pq_upcomming_quantity . ' Stück Kurzfristig lieferbar</div>');
																			} elseif ($pq_quantity > 0 && $pq_status == 'false') {
																				$quantity_lenght = $pq_quantity;
																				print('<div class="product_order_title green"> ' . $pq_quantity . ' Stück sofort verfügbar</div>');
																			} elseif (($pq_quantity == 0 || $pq_quantity < 0) && $pq_status == 'false') {
																				print('<div class="product_order_title">Auf Anfrage</div>');
																			}
																		} else {
																			if ($row->pro_type > 0) {
																				$ci_qty_type = 0;
																				$quantity_lenght = 1;
																			} else {
																				print('<div class="product_order_title">Auf Anfrage</div>');
																			}
																		}
																		?>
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
																			<div class="pd_prise price_without_tex" <?php print($price_without_tex_display); ?>> <?php print("<del>" . price_format(((config_site_special_price > 0 && $row3->pbp_special_price_without_tax) ? $row3->pbp_special_price_without_tax : $row3->pbp_price_without_tax)) . "€</del> <span class='pd_prise_discount'>" . price_format(discounted_price($special_price['usp_price_type'], ((config_site_special_price > 0 && $row3->pbp_special_price_without_tax) ? $row3->pbp_special_price_without_tax : $row3->pbp_price_without_tax), $special_price['usp_discounted_value'])) . "€ <span class='pd_prise_discount_value'>" . $special_price['usp_discounted_value'] . (($special_price['usp_price_type'] > 0) ? '€' : '%') . "</span> </span>"); ?> </div>
																			<div class="pd_prise pbp_price_with_tex" <?php print($pbp_price_with_tex_display); ?>> <?php print("<del>" . price_format(((config_site_special_price > 0 && $row3->pbp_special_price_amount) ? $row3->pbp_special_price_amount : $row3->pbp_price_amount)) . "€</del> <span class='pd_prise_discount'>" . price_format(discounted_price($special_price['usp_price_type'], ((config_site_special_price > 0 && $row3->pbp_special_price_amount) ? $row3->pbp_special_price_amount : $row3->pbp_price_amount), $special_price['usp_discounted_value'], $row3->pbp_tax)) . "€ <span class='pd_prise_discount_value'>" . $special_price['usp_discounted_value'] . (($special_price['usp_price_type'] > 0) ? '€' : '%') . "</span> </span>"); ?> </div>
																		<?php } else { ?>
																			<div class="pd_prise price_without_tex" <?php print($price_without_tex_display); ?>><?php print(price_format(((config_site_special_price > 0 && $row3->pbp_special_price_without_tax) ? $row3->pbp_special_price_without_tax : $row3->pbp_price_without_tax))); ?>€</div>
																			<div class="pd_prise pbp_price_with_tex" <?php print($pbp_price_with_tex_display); ?>><?php print(price_format(((config_site_special_price > 0 && $row3->pbp_special_price_amount) ? $row3->pbp_special_price_amount : $row3->pbp_price_amount))); ?>€</div>
																		<?php } ?>
																		<div class="pd_action">
																			<ul>
																				<!--<li><a href="javascript:void(0)"><i class="fa fa-eye"></i></a></li>
																				<li><a href="javascript:void(0)"><i class="fa fa-edit"></i></a></li>-->
																				<li><a href="<?php print($_SERVER['PHP_SELF'] . "?deletewishlist&wl_id=" . $row3->wl_id); ?>" onclick="return confirm('Are you sure you want to delete selected item(s)?');"><i class="fa fa-trash"></i></a></li>
																				<li>
																					<select class="pd_slt sl_id" name="sl_id" id="sl_id_<?php print($row3->wl_id); ?>" data-id="<?php print($row3->wl_id); ?>">
																						<option value="0">Verschieben</option>
																						<?php
																						$count = 0;
																						$Query4 = "SELECT * FROM shopping_list WHERE user_id = '" . $_SESSION["UID"] . "' AND sl_id != '" . $row3->sl_id . "' ORDER BY sl_id ASC";
																						$rs4 = mysqli_query($GLOBALS['conn'], $Query4);
																						if (mysqli_num_rows($rs4) > 0) {
																							while ($row4 = mysqli_fetch_object($rs4)) {
																								$count++;
																						?>
																								<option value="<?php print($row4->sl_id); ?>"><?php print($row4->sl_title); ?></option>
																						<?php
																							}
																						}
																						?>
																					</select>
																				</li>
																			</ul>
																		</div>
																		<div class="pd_btn">
																			<a class="<?php print(($quantity_lenght > 0) ? 'add_to_card' : ''); ?>" href="javascript:void(0)" data-id="<?php print($row3->pro_id); ?>">
																				<input type="hidden" id="pro_id_<?php print($row3->pro_id); ?>" name="pro_id" value="<?php print($row3->pro_id); ?>">
																				<input type="hidden" id="pro_type_<?php print($row3->pro_id); ?>" name="pro_type" value="<?php print($row3->pro_type); ?>">
																				<input type="hidden" id="supplier_id_<?php print($row3->pro_id); ?>" name="supplier_id" value="<?php print($row3->supplier_id); ?>">
																				<input type="hidden" id="ci_type_<?php print($row3->pro_id); ?>" name="ci_type" value="0">
																				<input type="hidden" id="ci_qty_<?php print($row3->pro_id); ?>" name="ci_qty" value="1">
																				<input type="hidden" id="ci_discount_type_<?php print($row3->pro_id); ?>" name="ci_discount_type" value="<?php print((!empty($special_price)) ? $special_price['usp_price_type'] : '0'); ?>">
																				<input type="hidden" id="ci_discount_value_<?php print($row3->pro_id); ?>" name="ci_discount_value" value="<?php print((!empty($special_price)) ? $special_price['usp_discounted_value'] : '0'); ?>">
																				<input type="hidden" id="ci_qty_type_<?php print($row3->pro_id); ?>" name="ci_qty_type" value="<?php print($ci_qty_type); ?>">
																				<div class="gerenric_btn">In den Einkaufswagen</div>
																			</a>
																		</div>
																	</div>
																</div>
														<?php
															}
														} else {
															print('<div class="margin_top_30 txt_align_center wd_100">Leerer Eintrag!</div>');
														}
														?>
													</div>
												</div>
											</div>
									<?php

										}
									}
									?>
								</div>
							</div>
						</div>
					</div>

				</div>
				<div class="hm_section_3 margin_top_30">
					<div class="gerenric_white_box">
						<div class="gerenric_product full_column mostviewed padding_left_right_10">
							<h2>Kategorie Gläser</h2>
							<div class="gerenric_slider_mostviewed">
								<?php
								$special_price = "";
								$Query = "SELECT * FROM vu_category_map AS cm  WHERE cm.cat_id = '90502' AND cm.cm_type = '0' ORDER BY  RAND() LIMIT 0,12";
								//print($Query);die();
								$rs = mysqli_query($GLOBALS['conn'], $Query);
								if (mysqli_num_rows($rs) > 0) {
									while ($rw = mysqli_fetch_object($rs)) {
								?>
										<div>
											<div class="pd_card txt_align_left">
												<div class="pd_image"><a href="<?php print(product_detail_url($rw->supplier_id)); ?>"><img src="<?php print(get_image_link(160, $rw->pg_mime_source_url)); ?>" alt=""></a></div>
												<div class="pd_detail">
													<h5><a href="<?php print(product_detail_url($rw->supplier_id)); ?>"> <?php print($rw->pro_udx_seo_epag_title); ?> </a></h5>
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
														<div class="pd_prise price_without_tex" <?php print($price_without_tex_display); ?>> <?php print("<del>" . price_format(((config_site_special_price > 0 && $rw->pbp_special_price_without_tax > 0) ? $rw->pbp_special_price_without_tax : $rw->pbp_price_without_tax)) . "€</del> <span class='pd_prise_discount'>" . price_format(discounted_price($special_price['usp_price_type'], ((config_site_special_price > 0 && $rw->pbp_special_price_without_tax > 0) ? $rw->pbp_special_price_without_tax : $rw->pbp_price_without_tax), $special_price['usp_discounted_value'])) . "€ <span class='pd_prise_discount_value'>" . $special_price['usp_discounted_value'] . (($special_price['usp_price_type'] > 0) ? '€' : '%') . "</span> </span>"); ?> </div>
														<div class="pd_prise pbp_price_with_tex" <?php print($pbp_price_with_tex_display); ?>> <?php print("<del>" . price_format(((config_site_special_price > 0 && $rw->pbp_special_price_amount > 0) ? $rw->pbp_special_price_amount : $rw->pbp_price_amount)) . "€</del> <span class='pd_prise_discount'>" . price_format(discounted_price($special_price['usp_price_type'], ((config_site_special_price > 0 && $rw->pbp_special_price_amount > 0) ? $rw->pbp_special_price_amount : $rw->pbp_price_amount), $special_price['usp_discounted_value'], $rw->pbp_tax)) . "€ <span class='pd_prise_discount_value'>" . $special_price['usp_discounted_value'] . (($special_price['usp_price_type'] > 0) ? '€' : '%') . "</span> </span>"); ?> </div>
													<?php } else { ?>
														<div class="pd_prise price_without_tex" <?php print($price_without_tex_display); ?>><?php print(price_format(((config_site_special_price > 0 && $rw->pbp_special_price_without_tax > 0) ? $rw->pbp_special_price_without_tax : $rw->pbp_price_without_tax))); ?>€</div>
														<div class="pd_prise pbp_price_with_tex" <?php print($pbp_price_with_tex_display); ?>><?php print(price_format(((config_site_special_price > 0 && $rw->pbp_special_price_amount > 0) ? $rw->pbp_special_price_amount : $rw->pbp_price_amount))); ?>€</div>
													<?php } ?>
												</div>
											</div>
										</div>
								<?php
									}
								}
								?>
							</div>
						</div>
					</div>
				</div>
				<div class="hm_section_3">
					<div class="gerenric_white_box">
						<div class="gerenric_product full_column mostviewed padding_left_right_10">
							<div class="gerenric_slider_mostviewed">
								<?php
								$special_price = "";
								$Query = "SELECT * FROM vu_category_map AS cm  WHERE cm.cat_id = '90502' AND cm.cm_type = '0' ORDER BY  RAND() LIMIT 0,12";
								//print($Query);die();
								$rs = mysqli_query($GLOBALS['conn'], $Query);
								if (mysqli_num_rows($rs) > 0) {
									while ($rw = mysqli_fetch_object($rs)) {
								?>
										<div>
											<div class="pd_card txt_align_left">
												<div class="pd_image"><a href="<?php print(product_detail_url($rw->supplier_id)); ?>"><img src="<?php print(get_image_link(160, $rw->pg_mime_source_url)); ?>" alt=""></a></div>
												<div class="pd_detail">
													<h5><a href="<?php print(product_detail_url($rw->supplier_id)); ?>"> <?php print($rw->pro_udx_seo_epag_title); ?> </a></h5>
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
														<div class="pd_prise price_without_tex" <?php print($price_without_tex_display); ?>> <?php print("<del>" . price_format(((config_site_special_price > 0 && $rw->pbp_special_price_without_tax > 0) ? $rw->pbp_special_price_without_tax : $rw->pbp_price_without_tax)) . "€</del> <span class='pd_prise_discount'>" . price_format(discounted_price($special_price['usp_price_type'], ((config_site_special_price > 0 && $rw->pbp_special_price_without_tax > 0) ? $rw->pbp_special_price_without_tax : $rw->pbp_price_without_tax), $special_price['usp_discounted_value'])) . "€ <span class='pd_prise_discount_value'>" . $special_price['usp_discounted_value'] . (($special_price['usp_price_type'] > 0) ? '€' : '%') . "</span> </span>"); ?> </div>
														<div class="pd_prise pbp_price_with_tex" <?php print($pbp_price_with_tex_display); ?>> <?php print("<del>" . price_format(((config_site_special_price > 0 && $rw->pbp_special_price_amount > 0) ? $rw->pbp_special_price_amount : $rw->pbp_price_amount)) . "€</del> <span class='pd_prise_discount'>" . price_format(discounted_price($special_price['usp_price_type'], ((config_site_special_price > 0 && $rw->pbp_special_price_amount > 0) ? $rw->pbp_special_price_amount : $rw->pbp_price_amount), $special_price['usp_discounted_value'], $rw->pbp_tax)) . "€ <span class='pd_prise_discount_value'>" . $special_price['usp_discounted_value'] . (($special_price['usp_price_type'] > 0) ? '€' : '%') . "</span> </span>"); ?> </div>
													<?php } else { ?>
														<div class="pd_prise price_without_tex" <?php print($price_without_tex_display); ?>><?php print(price_format(((config_site_special_price > 0 && $rw->pbp_special_price_without_tax > 0) ? $rw->pbp_special_price_without_tax : $rw->pbp_price_without_tax))); ?>€</div>
														<div class="pd_prise pbp_price_with_tex" <?php print($pbp_price_with_tex_display); ?>><?php print(price_format(((config_site_special_price > 0 && $rw->pbp_special_price_amount > 0) ? $rw->pbp_special_price_amount : $rw->pbp_price_amount))); ?>€</div>
													<?php } ?>
												</div>
											</div>
										</div>
								<?php
									}
								}
								?>
							</div>
						</div>
					</div>

				</div>
			</div>
		</section>
		<!--CONTENT_SECTION_END-->

		<!--FOOTER_SECTION_START-->
		
		<?php include("includes/footer.php"); ?>
		<!--FOOTER_SECTION_END-->

	</div>

</body>
<?php include("includes/bottom_js.php"); ?>
<script>
	$(window).load(function() {
		/*2 popup 1 hide 1 show*/
		$(".create_list_trigger").click(function() {
			$('#create_list_modal').show();
			$('#create_list_modal').resize();
			$('body').css({
				'overflow': 'hidden'
			});
		});
		$('.create_list_close').click(function() {
			$('#create_list_modal').hide();
			$('body').css({
				'overflow': 'inherit'
			});
		});

		$(".delete_list_trigger").click(function(event) {
			event.preventDefault();
			event.stopPropagation();
			var sl_id = $(this).attr("data-id");
			var sl_title = $(this).attr("data-title");
			$("#delete_sl_id").val(sl_id);
			$("#delete_sl_title").text('"' + sl_title + '"');
			$('#delete_list_modal').show();
			$('#delete_list_modal').resize();
			$('body').css({
				'overflow': 'hidden'
			});
		});
		$('.delete_list_close').click(function() {
			$('#delete_list_modal').hide();
			$('body').css({
				'overflow': 'inherit'
			});
		});

	});
</script>
<script>
	$('.gerenric_product .pd_detail .pd_action ul li .pd_slt').change(function() {
		var text = $(this).find('option:selected').text()
		var $aux = $('<select/>').append($('<option/>').text(text))
		$(this).after($aux)
		$(this).width($aux.width())
		$aux.remove()
	}).change()
</script>
<script>
	$(".sl_id").on("change", function() {
		let wl_id = $(this).attr("data-id");
		let sl_id = $("#sl_id_" + $(this).attr("data-id")).val();
		//console.log("wl_id: "+wl_id+" sl_id: "+sl_id);
		window.location = "<?php print($_SERVER['PHP_SELF']) ?>?updatewishlist&wl_id=" + wl_id + "&sl_id=" + sl_id;
	});
</script>
<script src="js/slick.js"></script>
<script>
	$(".gerenric_slider_mostviewed").slick({
		slidesToShow: 10,
		slidesToScroll: 1,
		autoplay: true,
		dots: false,
		autoplaySpeed: 2000,
		infinite: true,
		responsive: [

			{
				breakpoint: 1024,
				settings: {
					slidesToShow: 4,
					slidesToScroll: 1,
				}
			},
			{
				breakpoint: 650,
				settings: {
					slidesToShow: 3,
					slidesToScroll: 1
				}
			},
			{
				breakpoint: 480,
				settings: {
					slidesToShow: 2,
					slidesToScroll: 1
				}
			}
		]
	});
</script>

</html>