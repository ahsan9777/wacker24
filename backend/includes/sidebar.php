<?php
$pageName = basename($_SERVER["PHP_SELF"]);
$posName = strpos($pageName, '.php');
$pageName = (substr($pageName, 0, $posName));
$pg = $pageName;
$c = 'style="max-height: 300px;"';
$cu = 'active';
?>
<aside class="sidebar">

    <div class="logo">
        <img src="<?php print(config_site_logo)?>" style="width: 100%;" alt="">
    </div>

    <nav>
        <ul class="accordion-menu">
            <li>
                <a href="index.php" title="Dashboard Management" ><span class="material-icons icon">dashboard</span><span class="text">Dashboard</span></a>
            </li>

            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link accordion <?php echo ( $pg == 'manage_category' || $pg == 'manage_sub_category_level_two' || $pg == 'manage_sub_category' || $pg == 'manage_category_sidefilters') ? $cu : ''; ?>"><span class="material-icons icon">category</span> <span class="text">Kategorien</span></a>
                <ul class="sub-menu panel" <?php echo ( $pg == 'manage_category' || $pg == 'manage_sub_category_level_two' || $pg == 'manage_sub_category' || $pg == 'manage_category_sidefilters') ? $c : ''; ?>>
                    <li><a href="manage_category.php" title="Hauptkategorien Management" ><span class="text">Hauptkategorien</span></a></li>
                    <li><a href="manage_sub_category_level_two.php" title="Unterkategorie Ebene zwei Management" ><span class="text">Unterkategorie Ebene zwei</span></a></li>
                    <li><a href="manage_sub_category.php" title="Unterkategorien Management" ><span class="text">Unterkategorien</span></a></li>
                </ul>
            </li>
            <li>
                <a href="manage_special_category.php" title="Special Category Management" ><span class="material-icons icon">category</span> <span class="text">Sonderkategorie</span> </a>
            </li>
            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link accordion <?php echo ( $pg == 'manage_manufacture' || $pg == 'manage_products' || $pg == 'manage_sales_system' || $pg == 'manage_custom_products' || $pg == 'manage_products_bundle_price' || $pg == 'manage_products_feature' || $pg == 'manage_products_keyword' || $pg == 'manage_products_quantity' || $pg == 'manage_products_gallery') ? $cu : ''; ?>"><span class="material-icons icon">add</span> <span class="text">Artikel</span></a>
                <ul class="sub-menu panel" <?php echo ( $pg == 'manage_manufacture' || $pg == 'manage_products' || $pg == 'manage_sales_system' || $pg == 'manage_custom_products' || $pg == 'manage_products_bundle_price' || $pg == 'manage_products_feature' || $pg == 'manage_products_keyword' || $pg == 'manage_products_quantity' || $pg == 'manage_products_gallery') ? $c : ''; ?>>
                    <li><a href="manage_manufacture.php" title="Manufacture Management"><span class="text">Manufacture</span></a></li>
                    <li><a href="manage_products.php" title="Article Management"><span class="text">View All Article</span></a></li>
                    <li><a href="manage_custom_products.php" title="Add Custom Article Management"><span class="text">Add Custom Article</span></a></li>
                    <li><a href="manage_sales_system.php" title="Sales System Management"><span class="text">Sales System</span></a></li>
                </ul>
            </li>
            <li>
                <a href="manage_product_info_request.php" title="Anfrage zu Artikelinformationen" ><span class="material-icons icon">info</span> <span class="text">Anfrage zu Artikelinformationen</span> </a>
            </li>
            <li>
                <a href="manage_return_request.php" title="Vertrag widerrufen" ><span class="material-icons icon">info</span> <span class="text">Vertrag widerrufen</span> </a>
            </li>
            
            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link accordion <?php echo ( $pg == 'manage_free_product_category' || $pg == 'manage_free_products') ? $cu : ''; ?>"><span class="material-symbols-outlined icon">hand_package</span> <span class="text">Gratis</span></a>
                <ul class="sub-menu panel" <?php echo ( $pg == 'manage_free_product_category' || $pg == 'manage_free_products') ? $c : ''; ?>>
                    <li><a href="manage_free_product_category.php" title="Gratis Kategorie" ><span class="text">Gratis Kategorie</span></a></li>
                    <li><a href="manage_free_products.php" title="Gratis Atrium" ><span class="text">Gratis Atrium</span></a></li>
                </ul>
            </li>
            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link accordion <?php echo ( $pg == 'manage_appointment' || $pg == 'manage_appointment_category' || $pg == 'manage_appointment_schedule' || $pg == 'manage_appointment_holidays') ? $cu : ''; ?>"><span class="material-icons icon">schedule</span> <span class="text">Appointment</span></a>
                <ul class="sub-menu panel" <?php echo ( $pg == 'manage_appointment' || $pg == 'manage_appointment_category' || $pg == 'manage_appointment_schedule' || $pg == 'manage_appointment_holidays') ? $c : ''; ?>>
                    <li><a href="manage_appointment.php" title="Appointment Management"><span class="text">Appointment</span></a></li>
                    <li><a href="manage_appointment_category.php" title="Category Management"><span class="text">Category</span></a></li>
                    <li><a href="manage_appointment_schedule.php" title="Schedule Management"><span class="text">Schedule</span></a></li>
                    <li><a href="manage_appointment_holidays.php" title="Holidays Management"><span class="text">Holidays</span></a></li>
                </ul>
            </li>
            <li>
                <a href="manage_users.php" title="Kunden Management" ><span class="material-icons icon">face</span> <span class="text">Kunden</span> </a>
            </li>
            <li>
                <a href="manage_brands.php" title="Marken Management" ><span class="material-icons icon">star</span> <span class="text">Marken</span> </a>
            </li>
            <li>
                <a href="manage_most_sale_articles.php" title="Meistverkaufte Artikel" ><span class="material-symbols-outlined icon">award_star</span> <span class="text">Meistverkaufte Artikel</span> </a>
            </li>
            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link accordion <?php echo ( $pg == 'manage_orders' || $pg == 'manage_order_return') ? $cu : ''; ?>"><span class="material-icons icon">inventory</span> <span class="text">Auftragsverwaltung</span></a>
                <ul class="sub-menu panel" <?php echo ( $pg == 'manage_orders' || $pg == 'manage_order_return') ? $c : ''; ?>>
                    <li><a href="manage_orders.php" title="Auftragsverwaltung Management" ><span class="text">Auftragsverwaltung</span> </a></li>
                    <li><a href="manage_order_return.php" title="Verwaltung von Rücksendungen" ><span class="text">Bestellrückgabe</span> </a></li>
                </ul>
            </li>
            <li>
                <a href="manage_contact_request.php" title="Kontakt Formular Management" ><span class="material-icons icon">mail</span> <span class="text">Kontakt Formular</span> </a>
            </li>
        </ul>
        <ul class="accordion-menu border-top border-black">
            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link accordion <?php echo ( $pg == 'manage_report_search_keywords' || $pg == 'manage_report_cart_products') ? $cu : ''; ?>"><span class="material-symbols-outlined icon">analytics</span> <span class="text">Reports</span></a>
                <ul class="sub-menu panel" <?php echo ( $pg == 'manage_report_search_keywords' || $pg == 'manage_report_cart_products') ? $c : ''; ?>>
                    <li><a href="manage_report_search_keywords.php" title="Search Keyword Reports" ><span class="text">Search Keyword</span></a></li>
                    <li><a href="manage_report_cart_products.php" title="Add to cart Product Reports" ><span class="text">Add to cart Product</span></a></li>
                </ul>
            </li>
            <li>
                <a href="manage_admin_users.php" title="Benutzerverwaltung Management" ><span class="material-icons icon">admin_panel_settings</span><span class="text">Benutzerverwaltung</span></a>
            </li>
            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link accordion <?php echo ( $pg == 'manage_blog_category' || $pg == 'manage_blog') ? $cu : ''; ?>"><span class="material-icons icon">article</span> <span class="text">Blog</span></a>
                <ul class="sub-menu panel" <?php echo ( $pg == 'manage_blog_category' || $pg == 'manage_blog') ? $c : ''; ?>>
                    <li><a href="manage_blog_category.php" title="Blog Category Management" ><span class="text" >Blog Category</span></a></li>
                    <li><a href="manage_blog.php" title="Blog Management" ><span class="text" >Blog</span></a></li>
                </ul>
            </li>
            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link accordion <?php echo ( $pg == 'manage_banner' || $pg == 'manage_site_setting' || $pg == 'manage_footer_sections' || $pg == 'manage_content' || $pg == 'manage_content_section' || $pg == 'manage_social_media_links') ? $cu : ''; ?>"><span class="material-icons icon">settings</span> <span class="text">CMS</span></a>
                <ul class="sub-menu panel" <?php echo ( $pg == 'manage_banner' || $pg == 'manage_site_setting' || $pg == 'manage_footer_sections' || $pg == 'manage_content' || $pg == 'manage_content_section' || $pg == 'manage_social_media_links') ? $c : ''; ?>>
                    <li><a href="manage_banner.php" title="Banner Management" ><span class="text" >Banner</span></a></li>
                    <li><a href="manage_footer_sections.php" title="Footer Section Management" ><span class="text" >Footer Section</span></a></li>
                    <li><a href="manage_content.php" title="Content Management" ><span class="text" >Content</span></a></li>
                    <li><a href="manage_site_setting.php" title="Site Setting Management" ><span class="text" >Site Setting</span></a></li>
                    <li><a href="manage_social_media_links.php" title="Social Media Link Management" ><span class="text" >Social Media Link</span></a></li>
                </ul>
            </li>
            <li>
                <a href="manage_payment_methods.php" title="Payment Method Management" ><span class="material-icons icon">payments</span><span class="text">Zahlungsarten</span></a>
            </li>
        </ul>
    </nav>
</aside>