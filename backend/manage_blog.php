<?php
include("../lib/session_head.php");
require_once("../lib/blog_related_products.php");

if (isset($_REQUEST['btnAdd'])) {
    $slug_input = !empty(trim($_REQUEST['blog_slug'])) ? $_REQUEST['blog_slug'] : $_REQUEST['blog_title_de'];
    $blog_slug = url_clean(convertGermanChars(trim($slug_input)));

    $Query = "SELECT * FROM blogs WHERE blog_slug ='" . dbStr($blog_slug) . "'";
    $rs = mysqli_query($GLOBALS['conn'], $Query);
    if (mysqli_num_rows($rs) > 0) {
        header("Location: " . $_SERVER['PHP_SELF'] . "?" . $qryStrURL . "op=4");
    } else {
        $blog_id = getMaximum("blogs", "blog_id");
        $mfileName = "";
        $mFile_bannerName = "";
        $dirName = "../files/blog/";
        if (!file_exists($dirName . "th/")) {
            mkdir($dirName . "th/", 0777, true);
        }
        if (!empty($_FILES["mFile"]["name"])) {
            $mfileName = $blog_id . "_" . $_FILES["mFile"]["name"];
            $mfileName = str_replace(" ", "_", strtolower($mfileName));
            if (move_uploaded_file($_FILES['mFile']['tmp_name'], $dirName . $mfileName)) {
                createThumbnail2($dirName, $mfileName, $dirName . "th/", "138", "80");
            }
        }
        if (!empty($_FILES["mFile_banner"]["name"])) {
            $mFile_bannerName = $blog_id . "_" . $_FILES["mFile_banner"]["name"];
            $mFile_bannerName = str_replace(" ", "_", strtolower($mFile_bannerName));
            if (move_uploaded_file($_FILES['mFile_banner']['tmp_name'], $dirName . $mFile_bannerName)) {
                createThumbnail2($dirName, $mFile_bannerName, $dirName . "th/", "138", "80");
            }
        }
        mysqli_query($GLOBALS['conn'], "INSERT INTO blogs (blog_id, bcat_id, blog_slug, blog_heading_de, blog_title_de, blog_details_de, blog_keywords, blog_search_keyword, blog_meta_description, blog_addedby, blog_cdate, blog_image, blog_banner_image) VALUES ('" . $blog_id . "', '" . dbStr(trim($_REQUEST['bcat_id'])) . "', '" . dbStr($blog_slug) . "', '" . dbStr(trim($_REQUEST['blog_heading_de'])) . "', '" . dbStr(trim($_REQUEST['blog_title_de'])) . "', '" . dbStr(trim($_REQUEST['blog_details_de'])) . "', '" . dbStr(trim($_REQUEST['blog_keywords'])) . "', '" . dbStr(trim($_REQUEST['blog_search_keyword'])) . "', '" . dbStr(trim($_REQUEST['blog_meta_description'])) . "', '" . $_SESSION["UserID"] . "', '" . date_time . "', '" . dbStr($mfileName) . "', '" . dbStr($mFile_bannerName) . "')") or die(mysqli_error($GLOBALS['conn']));
        blog_related_refresh_cache($blog_id, trim($_REQUEST['blog_search_keyword']));
        header("Location: " . $_SERVER['PHP_SELF'] . "?" . $qryStrURL . "op=1");
    }
} elseif (isset($_REQUEST['btnUpdate'])) {
    $slug_input = !empty(trim($_REQUEST['blog_slug'])) ? $_REQUEST['blog_slug'] : $_REQUEST['blog_title_de'];
    $blog_slug = url_clean(convertGermanChars(trim($slug_input)));

    $Query = "SELECT * FROM blogs WHERE blog_slug ='" . dbStr($blog_slug) . "' AND blog_id != '" . dbStr(trim($_REQUEST['blog_id'])) . "'";
    $rs = mysqli_query($GLOBALS['conn'], $Query);
    if (mysqli_num_rows($rs) > 0) {
        header("Location: " . $_SERVER['PHP_SELF'] . "?action=2&blog_id=" . $_REQUEST['blog_id'] . "&op=4");
    } else {
        $dirName = "../files/blog/";
        if (!file_exists($dirName . "th/")) {
            mkdir($dirName . "th/", 0777, true);
        }
        $mfileName = $_REQUEST['mfileName'];
        if (!empty($_FILES["mFile"]["name"])) {
            if (!empty($_REQUEST['mfileName'])) {
                @unlink("../files/blog/" . $_REQUEST['mfileName']);
                @unlink("../files/blog/th/" . $_REQUEST['mfileName']);
            }
            $mfileName = $_REQUEST['blog_id'] . "_" . $_FILES["mFile"]["name"];
            $mfileName = str_replace(" ", "_", strtolower($mfileName));
            if (move_uploaded_file($_FILES['mFile']['tmp_name'], $dirName . $mfileName)) {
                createThumbnail2($dirName, $mfileName, $dirName . "th/", "138", "80");
            }
        }
        $mFile_bannerName = $_REQUEST['mFile_bannerName'];
        if (!empty($_FILES["mFile_banner"]["name"])) {
            if (!empty($_REQUEST['mFile_bannerName'])) {
                @unlink("../files/blog/" . $_REQUEST['mFile_bannerName']);
                @unlink("../files/blog/th/" . $_REQUEST['mFile_bannerName']);
            }
            $mFile_bannerName = $_REQUEST['blog_id'] . "_" . $_FILES["mFile_banner"]["name"];
            $mFile_bannerName = str_replace(" ", "_", strtolower($mFile_bannerName));
            if (move_uploaded_file($_FILES['mFile_banner']['tmp_name'], $dirName . $mFile_bannerName)) {
                createThumbnail2($dirName, $mFile_bannerName, $dirName . "th/", "138", "80");
            }
        }
        mysqli_query($GLOBALS['conn'], "UPDATE blogs SET bcat_id = '" . dbStr(trim($_REQUEST['bcat_id'])) . "', blog_slug = '" . dbStr($blog_slug) . "', blog_heading_de = '" . dbStr(trim($_REQUEST['blog_heading_de'])) . "', blog_title_de = '" . dbStr(trim($_REQUEST['blog_title_de'])) . "', blog_details_de = '" . dbStr(trim($_REQUEST['blog_details_de'])) . "', blog_keywords = '" . dbStr(trim($_REQUEST['blog_keywords'])) . "', blog_search_keyword = '" . dbStr(trim($_REQUEST['blog_search_keyword'])) . "', blog_meta_description = '" . dbStr(trim($_REQUEST['blog_meta_description'])) . "', blog_updatedby = '" . $_SESSION["UserID"] . "', blog_udate = '" . date_time . "', blog_image = '" . dbStr($mfileName) . "', blog_banner_image = '" . dbStr($mFile_bannerName) . "' WHERE blog_id= '" . dbStr(trim($_REQUEST['blog_id'])) . "' ") or die(mysqli_error($GLOBALS['conn']));
        blog_related_refresh_cache($_REQUEST['blog_id'], trim($_REQUEST['blog_search_keyword']));
        header("Location: " . $_SERVER['PHP_SELF'] . "?" . $qryStrURL . "op=2");
    }
} elseif (isset($_REQUEST['action'])) {
    if ($_REQUEST['action'] == 2) {
        $rsM = mysqli_query($GLOBALS['conn'], "SELECT * FROM blogs WHERE blog_id = " . dbStr(trim($_REQUEST['blog_id'])));
        if (mysqli_num_rows($rsM) > 0) {
            $rsMem = mysqli_fetch_object($rsM);
            $bcat_id = $rsMem->bcat_id;
            $blog_slug = $rsMem->blog_slug;
            $blog_title_de = $rsMem->blog_title_de;
            $blog_heading_de = $rsMem->blog_heading_de;
            $blog_details_de = $rsMem->blog_details_de;
            $blog_keywords = $rsMem->blog_keywords;
            $blog_search_keyword = (string)$rsMem->blog_search_keyword;
            $blog_meta_description = $rsMem->blog_meta_description;
            $mfileName = $rsMem->blog_image;
            $mfile_path = !empty($rsMem->blog_image) ? $GLOBALS['siteURL'] . "files/blog/" . $rsMem->blog_image : "";
            $mFile_bannerName = $rsMem->blog_banner_image;
            $mfile_bannerName_path = !empty($rsMem->blog_banner_image) ? $GLOBALS['siteURL'] . "files/blog/" . $rsMem->blog_banner_image : "";
            $formHead = "Update Info";
        }
    } else {
        $bcat_id = 0;
        $blog_slug = "";
        $blog_title_de = "";
        $blog_heading_de = "";
        $blog_details_de = "";
        $blog_keywords = "";
        $blog_search_keyword = "";
        $blog_meta_description = "";
        $mfileName = "";
        $mfile_path = "";
        $mFile_bannerName = "";
        $mfile_bannerName_path = "";
        $formHead = "Add New";
    }
}

//--------------Button Active--------------------
if (isset($_REQUEST['btnActive'])) {
    if (isset($_REQUEST['chkstatus'])) {
        for ($i = 0; $i < count($_REQUEST['chkstatus']); $i++) {
            mysqli_query($GLOBALS['conn'], "UPDATE blogs SET blog_status='1' WHERE blog_id = " . dbStr(trim($_REQUEST['chkstatus'][$i])));
        }
        $class = "alert alert-success";
        $strMSG = "Record(s) updated successfully";
    } else {
        $class = "alert alert-info";
        $strMSG = "Please Select Alteast One Checkbox";
    }
}
//--------------Button InActive--------------------
if (isset($_REQUEST['btnInactive'])) {
    if (isset($_REQUEST['chkstatus'])) {
        for ($i = 0; $i < count($_REQUEST['chkstatus']); $i++) {
            mysqli_query($GLOBALS['conn'], "UPDATE blogs SET blog_status='0' WHERE blog_id = " . dbStr(trim($_REQUEST['chkstatus'][$i])));
        }
        $class = "alert alert-success";
        $strMSG = "Record(s) updated successfully";
    } else {
        $class = "alert alert-info";
        $strMSG = "Please Select Alteast One Checkbox";
    }
}

//--------------Button Orderby--------------------
if (isset($_REQUEST['btnOrderby'])) {
    if (isset($_REQUEST['blog_id'])) {
        for ($i = 0; $i < count($_REQUEST['blog_id']); $i++) {
            mysqli_query($GLOBALS['conn'], "UPDATE blogs SET blog_orderby='" . dbStr(trim($_REQUEST['blog_orderby'][$i])) . "' WHERE blog_id = " . dbStr(trim($_REQUEST['blog_id'][$i])));
        }
        $class = "alert alert-success";
        $strMSG = "Record(s) updated successfully";
    } else {
        $class = "alert alert-info";
        $strMSG = "Please Select Alteast One Checkbox";
    }
}

//--------------Button Delete--------------------
if (isset($_REQUEST['btnDelete'])) {
    if (isset($_REQUEST['chkstatus'])) {
        for ($i = 0; $i < count($_REQUEST['chkstatus']); $i++) {
            $Query = "SELECT * FROM blogs WHERE blog_id = '" . dbStr(trim($_REQUEST['chkstatus'][$i])) . "'";
            $rs = mysqli_query($GLOBALS['conn'], $Query);
            if (mysqli_num_rows($rs) > 0) {
                while ($row = mysqli_fetch_object($rs)) {
                    if (!empty($row->blog_image)) {
                        @unlink("../files/blog/" . $row->blog_image);
                        @unlink("../files/blog/th/" . $row->blog_image);
                    }
                    if (!empty($row->blog_banner_image)) {
                        @unlink("../files/blog/" . $row->blog_banner_image);
                        @unlink("../files/blog/th/" . $row->blog_banner_image);
                    }
                }
            }
            mysqli_query($GLOBALS['conn'], "DELETE FROM blogs WHERE blog_id = " . dbStr(trim($_REQUEST['chkstatus'][$i]))) or die(mysqli_error($GLOBALS['conn']));
        }
        $class = "alert alert-success";
        $strMSG = "Record(s) deleted successfully";
    } else {
        $class = " alert alert-info ";
        $strMSG = "Please check atleast one checkbox";
    }
}

include("includes/messages.php");
?>
<!DOCTYPE html>
<html lang="de">

<head>
    <?php include("includes/html_header.php"); ?>
</head>

<body>
    <div class="container_main">
        <!-- Sidebar -->
        <?php include("includes/sidebar.php"); ?>

        <!-- Main content -->
        <div class="main-content">
            <!-- Top bar -->
            <?php include("includes/topbar.php"); ?>

            <!-- Content -->
            <section class="content" id="main-content">
                <?php if ($class != "") { ?>
                    <div class="<?php print($class); ?>"><?php print($strMSG); ?><a class="close" data-dismiss="alert">×</a></div>
                <?php } ?>
                <?php if (isset($_REQUEST['action'])) { ?>
                    <div class="main_container">
                        <h2 class="text-white">
                            <?php print($formHead); ?> Blog
                        </h2>
                        <form name="frm" id="frm" method="post" action="<?php print($_SERVER['PHP_SELF'] . "?" . $_SERVER['QUERY_STRING']); ?>" role="form" enctype="multipart/form-data">
                            <div class="row">
                                <?php if (!empty($mfile_bannerName_path)) { ?>
                                    <div class="col-md-12 col-12 mt-3">
                                        <label for="">Banner Image</label>
                                        <img src="<?php print($mfile_bannerName_path); ?>" width="100%" alt="">
                                    </div>
                                <?php } ?>
                                <?php if (!empty($mfile_path)) { ?>
                                    <div class="col-md-12 col-12 mt-3">
                                        <label for="">Image</label>
                                        <img src="<?php print($mfile_path); ?>" width="30%" alt="">
                                    </div>
                                <?php } ?>
                                <div class="col-md-6 col-12 mt-3">
                                    <label for="">Blog Category</label>
                                    <select class="input_style" name="bcat_id" id="bcat_id">
                                        <option value="0">N/A</option>
                                        <?php FillSelected2("blog_category", "bcat_id", "bcat_title_de AS bcat_title", $bcat_id, "bcat_status > 0"); ?>
                                    </select>
                                </div>
                                <div class="col-md-6 col-12 mt-3">
                                    <label for="">URL Slug</label>
                                    <input type="text" required class="input_style" name="blog_slug" id="blog_slug" value="<?php print($blog_slug); ?>" placeholder="Slug (Like: abc or abc-abc)">
                                </div>
                                <div class="col-md-6 col-12 mt-3">
                                    <label for="">Title</label>
                                    <input type="text" required class="input_style" name="blog_title_de" id="blog_title_de" value="<?php print($blog_title_de); ?>" placeholder="Title">
                                </div>
                                <div class="col-md-6 col-12 mt-3">
                                    <label for="">Heading</label>
                                    <input type="text" class="input_style" name="blog_heading_de" id="blog_heading_de" value="<?php print($blog_heading_de); ?>" placeholder="Heading">
                                </div>
                                <div class="col-md-12 col-12 mt-3">
                                    <label for="">Related Products Search Keyword (Like: Brother HL-L5210DW Laserdrucker)</label>
                                    <input type="text" class="input_style" name="blog_search_keyword" id="blog_search_keyword" value="<?php print(htmlspecialchars((string)$blog_search_keyword)); ?>" placeholder="Search Keyword for related products">
                                </div>
                                <div class="col-md-12 col-12 mt-3">
                                    <label for="">Meta Keyword (Separate Each Keyword With ',' (Car, Bus, Bike))</label>
                                    <textarea rows="5" type="text" class="input_style" name="blog_keywords" id="blog_keywords" placeholder="Meta Keyword"><?php print($blog_keywords); ?></textarea>
                                </div>
                                <div class="col-md-12 col-12 mt-3">
                                    <label for="">Meta Description (Separate Each Description With ',' (Car, Bus, Bike))</label>
                                    <textarea rows="5" type="text" class="input_style" name="blog_meta_description" id="blog_meta_description" placeholder="Meta Description"><?php print($blog_meta_description); ?></textarea>
                                </div>
                                <div class="col-md-12 col-12 mt-3">
                                    <label for="">Detail</label>
                                    <textarea rows="5" type="text" class="input_style ckeditor_one" name="blog_details_de" id="blog_details_de" placeholder="Detail"><?php print($blog_details_de); ?></textarea>
                                </div>
                                <div class="col-md-12 col-12 mt-3">
                                    <label for="">Banner</label>
                                    <div class="">
                                        <label for="file-banner-upload" class="upload-btn">
                                            <span class="material-icons">cloud_upload</span>
                                            <span>Upload Files</span>
                                        </label>
                                        <input id="file-banner-upload" type="file" class="file-input" name="mFile_banner">
                                    </div>
                                </div>
                                <div class="col-md-12 col-12 mt-3">
                                    <label for="">File ( Size: 1122 × 1402 px)</label>
                                    <div class="">
                                        <label for="file-upload" class="upload-btn">
                                            <span class="material-icons">cloud_upload</span>
                                            <span>Upload Files</span>
                                        </label>
                                        <input id="file-upload" type="file" class="file-input" name="mFile">
                                    </div>
                                </div>
                                <div class="col-md-12 col-12 mt-3">
                                    <button class="btn btn-primary" type="submit" name="<?php print(($_REQUEST['action'] == 1) ? 'btnAdd' : 'btnUpdate'); ?>">Upload</button>
                                    <?php if ($_REQUEST['action'] == 2) { ?>
                                        <input type="hidden" name="mFile_bannerName" value="<?php print($mFile_bannerName); ?>" />
                                        <input type="hidden" name="mfileName" value="<?php print($mfileName); ?>" />
                                    <?php } ?>
                                    <button type="button" name="btnBack" class="btn btn-light" onClick="javascript: window.location = '<?php print($_SERVER['PHP_SELF'] . "?" . $qryStrURL); ?>';">Cancel</button>
                                </div>
                            </div>
                        </form>
                    </div>
                <?php } else { ?>
                    <div class="table-controls">
                        <h1 class="text-white">Blog Management</h1>
                        <div class="d-flex gap-1">
                            <a href="<?php print($_SERVER['PHP_SELF'] . "?" . $qryStrURL . "action=1"); ?>" class="add-new"><span class="material-icons icon">add</span> <span class="text">Add New</span></a>
                        </div>
                    </div>
                    <div class="main_table_container">
                        <form class="table_responsive" name="frm" id="frm" method="post" action="<?php print($_SERVER['PHP_SELF'] . "?" . $_SERVER['QUERY_STRING']); ?>" role="form" enctype="multipart/form-data">
                            <table>
                                <thead>
                                    <tr>
                                        <th width="50"><input type="checkbox" name="chkAll" onClick="setAll();"></th>
                                        <th>Image</th>
                                        <th>Blog Category</th>
                                        <th>Slug</th>
                                        <th>Title</th>
                                        <th>Search Keyword</th>
                                        <th>Meta Keyword</th>
                                        <th>Meta Description</th>
                                        <th width="100">Order By</th>
                                        <th width="100">Featured</th>
                                        <th width="50">Status</th>
                                        <th width="120">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $Query = "SELECT blg.blog_id, bcat.bcat_title_de AS bcat_title, blg.blog_slug, blg.blog_title_de AS blog_title, blg.blog_image, blg.blog_keywords, blg.blog_search_keyword, blg.blog_meta_description, blg.blog_orderby, blg.blog_featured, blg.blog_status FROM blogs AS blg LEFT OUTER JOIN blog_category AS bcat ON bcat.bcat_id = blg.bcat_id ORDER BY blg.bcat_id, blg.blog_orderby ASC, blg.blog_id DESC";
                                    $counter = 0;
                                    $limit = 25;
                                    $start = $p->findStart($limit);
                                    $count = mysqli_num_rows(mysqli_query($GLOBALS['conn'], $Query));
                                    $pages = $p->findPages($count, $limit);
                                    $rs = mysqli_query($GLOBALS['conn'], $Query . " LIMIT " . $start . ", " . $limit);
                                    if (mysqli_num_rows($rs) > 0) {
                                        while ($row = mysqli_fetch_object($rs)) {
                                            $counter++;
                                            $blog_image = "";
                                            if (!empty($row->blog_image)) {
                                                $blog_image = '<div class="popup_container" style="width:100px"><div class="container__img-holder"><img src="' . $GLOBALS['siteURL'] . "files/blog/" . $row->blog_image . '"></div></div>';
                                            }
                                    ?>
                                            <tr>
                                                <td><input type="checkbox" name="chkstatus[]" value="<?php print($row->blog_id); ?>"></td>
                                                <td><?php print($blog_image); ?></td>
                                                <td><?php print($row->bcat_title); ?></td>
                                                <td><?php print($row->blog_slug); ?></td>
                                                <td><?php print($row->blog_title); ?></td>
                                                <td><?php print($row->blog_search_keyword); ?></td>
                                                <td><?php print($row->blog_keywords); ?></td>
                                                <td><?php print($row->blog_meta_description); ?></td>
                                                <td>
                                                    <input type="hidden" name="blog_id[]" id="blog_id" value="<?php print($row->blog_id); ?>">
                                                    <input type="number" class="input_style" name="blog_orderby[]" id="blog_orderby" value="<?php print($row->blog_orderby); ?>">
                                                </td>
                                                <td>
                                                    <input type="checkbox" class="blog_featured" id="blog_featured" data-id="<?php print($row->blog_id); ?>" data-toggle="toggle" data-onstyle="success" data-offstyle="danger" data-size="sm" <?php print(($row->blog_featured == 1) ? 'checked' : ''); ?>>
                                                </td>
                                                <td>
                                                    <?php
                                                    if ($row->blog_status == 0) {
                                                        echo '<span class="btn btn-danger btn-style-light w-auto">Offline</span>';
                                                    } else {
                                                        echo '<span class="btn btn-success btn-style-light w-auto">Live</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-xs btn-primary btn-style-light w-auto" title="Edit" onClick="javascript: window.location = '<?php print($_SERVER['PHP_SELF'] . "?action=2&" . $qryStrURL . "blog_id=" . $row->blog_id); ?>';"><span class="material-icons icon material-xs">edit</span></button>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        print('<tr><td colspan="100%" class="text-center">No record found!</td></tr>');
                                    }
                                    ?>
                                </tbody>
                            </table>
                            <?php if ($counter > 0) { ?>
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td><?php print("Page <b>" . $_GET['page'] . "</b> of " . $pages); ?></td>
                                        <td style="float: right;">
                                            <ul class="pagination" style="margin: 0px;">
                                                <?php
                                                $pageList = $p->pageList($_GET['page'], $pages, '&' . $qryStrURL);
                                                print($pageList);
                                                ?>
                                            </ul>
                                        </td>
                                    </tr>
                                </table>
                            <?php } ?>

                            <div class="row">
                                <div class="col-md-auto col-12 mt-2">
                                    <input type="submit" name="btnActive" value="Active" class="btn btn-primary btn-style-light w-auto">
                                </div>
                                <div class="col-md-auto col-12 mt-2">
                                    <input type="submit" name="btnInactive" value="In Active" class="btn btn-warning btn-style-light w-auto">
                                </div>
                                <div class="col-md-auto col-12 mt-2">
                                    <input type="submit" name="btnOrderby" value="Order Update" class="btn btn-success btn-style-light w-auto">
                                </div>
                                <div class="col-md-auto col-12 mt-2">
                                    <input type="submit" name="btnDelete" value="Delete" class="btn btn-danger btn-style-light w-auto" onclick="return confirm('Are you sure you want to delete selected item(s)?');">
                                </div>
                            </div>
                        </form>

                    </div>
                <?php } ?>
            </section>
        </div>
    </div>
    <?php include("includes/bottom_js.php"); ?>
</body>
<script>
    $(document).ready(function() {
        $('.blog_featured').change(function() {
            let id = $(this).attr('data-id');
            let set_field_data = 0;
            if ($(this).prop('checked')) {
                set_field_data = 1;
            }
            $.ajax({
                url: 'ajax_calls.php?action=btn_toggle',
                method: 'POST',
                data: {
                    table: "blogs",
                    set_field: "blog_featured",
                    set_field_data: set_field_data,
                    where_field: "blog_id",
                    id: id
                },
                success: function(response) {
                    const obj = JSON.parse(response);
                    if (obj.status == 1 && set_field_data == 1) {
                        $.toast({
                            heading: 'Success',
                            text: 'Toggle is ON',
                            icon: 'success',
                            position: 'top-right'
                        });
                    } else if (obj.status == 1 && set_field_data == 0) {
                        $.toast({
                            heading: 'Warning',
                            text: 'Toggle is OFF',
                            icon: 'warning',
                            position: 'top-right'
                        });
                    }
                }
            });
        });
    });
</script>

</html>
