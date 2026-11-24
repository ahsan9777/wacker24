<?php
/**
 * Related products for blog detail page (keyword based, same scoring as search_result.php).
 *
 * The keyword search scans the whole products table (~3-4 sec), so the matched supplier_ids
 * are cached in blogs.blog_related_supplier_ids and refreshed when the blog is saved in the
 * backend or when the cache is older than BLOG_RELATED_CACHE_HOURS.
 */
if (!defined('BLOG_RELATED_CACHE_HOURS')) {
	define('BLOG_RELATED_CACHE_HOURS', 24);
}
if (!defined('BLOG_RELATED_LIMIT')) {
	define('BLOG_RELATED_LIMIT', 10);
}

function blog_related_esc($str)
{
	return mysqli_real_escape_string($GLOBALS['conn'], $str);
}

/**
 * Runs the (slow) keyword search and returns an ordered array of supplier_ids.
 */
function blog_related_search_supplier_ids($keyword, $limit = BLOG_RELATED_LIMIT)
{
	$keyword = trim((string)$keyword);
	if ($keyword == "") {
		return array();
	}
	$words = array_values(array_filter(explode(" ", trim(preg_replace('/\s+/', ' ', str_replace("-", " ", $keyword)))), function ($w) {
		return mb_strlen(trim($w)) > 1;
	}));
	if (count($words) == 0) {
		return array();
	}

	$case = "";
	$bonus = "";
	$where = "";
	$feature_where = "";
	foreach ($words as $word) {
		$word = trim($word);
		$regex = blog_related_esc(preg_quote($word));
		$like = blog_related_esc(addcslashes($word, "%_"));
		$bound = is_numeric($word) ? "0-9" : "a-zA-Z";
		$case .= "(CASE WHEN pro.pro_udx_seo_epag_title REGEXP '(^|[^" . $bound . "])" . $regex . "([^" . $bound . "]|$)' THEN 3 ELSE 0 END) + ";
		$bonus .= (!empty($bonus) ? " AND " : "") . "(pro.pro_udx_seo_epag_title REGEXP '(^|[^" . $bound . "])" . $regex . "([^" . $bound . "]|$)' OR pro.pro_manufacture_aid REGEXP '(^|[^" . $bound . "])" . $regex . "([^" . $bound . "]|$)')";
		$where .= (!empty($where) ? " OR " : "") . "pro.pro_udx_seo_epag_title LIKE '%" . $like . "%'";
		$feature_where .= (!empty($feature_where) ? " OR " : "") . "pf.pf_fvalue LIKE '%" . $like . "%'";
	}
	$case .= "(CASE WHEN " . $bonus . " THEN 5 ELSE 0 END)";
	$full = blog_related_esc($keyword);
	$full_like = blog_related_esc(addcslashes($keyword, "%_"));

	// Base table only (not vu_products): the view joins gallery/feature/price for every product and is ~4x slower
	$Query = "SELECT pro.supplier_id, (" . $case . ") AS match_count FROM products AS pro WHERE pro.pro_status = '1' AND (pro.pro_manufacture_aid LIKE '%" . $full_like . "%' OR pro.pro_ean = '" . $full . "' OR " . $where . " OR pro.supplier_id IN (SELECT pf.supplier_id FROM products_feature AS pf WHERE pf.pf_fname = 'Verwendung für Druckertyp' AND (" . $feature_where . "))) ORDER BY match_count DESC, pro.pro_id ASC LIMIT 0, " . (int)$limit;
	$ids = array();
	$rs = mysqli_query($GLOBALS['conn'], $Query);
	if ($rs) {
		while ($row = mysqli_fetch_object($rs)) {
			$ids[] = $row->supplier_id;
		}
	}
	return $ids;
}

/**
 * Re-runs the search for a blog and stores the result in the blogs table.
 */
function blog_related_refresh_cache($blog_id, $keyword)
{
	$ids = blog_related_search_supplier_ids($keyword);
	mysqli_query($GLOBALS['conn'], "UPDATE blogs SET blog_related_supplier_ids = '" . blog_related_esc(implode(",", $ids)) . "', blog_related_cdate = '" . date("Y-m-d H:i:s") . "' WHERE blog_id = '" . (int)$blog_id . "'");
	return $ids;
}

/**
 * Returns cached supplier_ids for a blog row, refreshing the cache only when needed.
 */
function blog_related_get_supplier_ids($blogRow)
{
	$keyword = isset($blogRow->blog_search_keyword) ? trim((string)$blogRow->blog_search_keyword) : "";
	if ($keyword == "") {
		return array();
	}
	$cached = isset($blogRow->blog_related_supplier_ids) ? trim((string)$blogRow->blog_related_supplier_ids) : "";
	$cdate = !empty($blogRow->blog_related_cdate) ? strtotime($blogRow->blog_related_cdate) : 0;
	if ($cdate > 0 && (time() - $cdate) < (BLOG_RELATED_CACHE_HOURS * 3600)) {
		return ($cached != "") ? explode(",", $cached) : array();
	}
	return blog_related_refresh_cache($blogRow->blog_id, $keyword);
}

/**
 * Fetches product details for the given supplier_ids (fast, indexed lookups), keeping the given order.
 */
function blog_related_products_query($supplier_ids)
{
	if (empty($supplier_ids)) {
		return false;
	}
	$in = array();
	foreach ($supplier_ids as $sid) {
		$in[] = "'" . blog_related_esc(trim($sid)) . "'";
	}
	$in = implode(",", $in);
	$Query = "SELECT pro.supplier_id, pro.pro_url, pro.pro_udx_seo_epag_title, pro.pro_udx_seo_internetbezeichung, (SELECT cm.sub_group_ids FROM category_map AS cm WHERE cm.supplier_id = pro.supplier_id LIMIT 1) AS sub_group_ids, (pbp.pbp_price_amount + (pbp.pbp_price_amount * pbp.pbp_tax)) AS pbp_price_amount, pbp.pbp_price_amount AS pbp_price_without_tax, (pbp.pbp_special_price_amount + (pbp.pbp_special_price_amount * pbp.pbp_tax)) AS pbp_special_price_amount, pbp.pbp_special_price_amount AS pbp_special_price_without_tax, pbp.pbp_tax, (SELECT pg.pg_mime_source_url FROM products_gallery AS pg WHERE pg.supplier_id = pro.supplier_id AND pg.pg_mime_purpose = 'normal' ORDER BY pg.pg_mime_order ASC LIMIT 1) AS pg_mime_source_url FROM products AS pro LEFT OUTER JOIN products_bundle_price AS pbp ON pbp.supplier_id = pro.supplier_id AND pbp.pbp_lower_bound = '1' WHERE pro.pro_status = '1' AND pro.supplier_id IN (" . $in . ") ORDER BY FIELD(pro.supplier_id, " . $in . ")";
	return mysqli_query($GLOBALS['conn'], $Query);
}
