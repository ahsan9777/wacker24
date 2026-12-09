<?php
include("includes/php_includes_top.php");
$cu_name = "";
$cu_email = "";
$cu_phone = "";
$cu_subject = "";
$cu_message = "";

if (isset($_REQUEST['btn_contactus'])) {
	if (isset($_REQUEST['confirm_code']) && isset($_REQUEST['reconfirm_code']) && $_REQUEST['confirm_code'] != $_REQUEST['reconfirm_code']) {
		$cu_name = $_REQUEST['cu_name'];
		$cu_email = $_REQUEST['cu_email'];
		$cu_phone = $_REQUEST['cu_phone'];
		$cu_subject = $_REQUEST['cu_subject'];
		$cu_message = $_REQUEST['cu_message'];

		$class = "alert alert-danger";
		$strMSG = "Sehr geehrter Kunde,<br> Der Bestätigungscode passt nicht!";
	} else {
		$cu_id = getMaximum("contact_us_request", "cu_id");
		mysqli_query($GLOBALS['conn'], "INSERT INTO contact_us_request (cu_id, cu_name, cu_email, cu_phone, cu_subject, cu_message, cu_date) VALUES ('" . $cu_id . "', '" . dbStr(trim($_REQUEST['cu_name'])) . "', '" . dbStr(trim($_REQUEST['cu_email'])) . "', '" . dbStr(trim($_REQUEST['cu_phone'])) . "', '" . dbStr(trim($_REQUEST['cu_subject'])) . "', '" . dbStr(trim($_REQUEST['cu_message'])) . "', '" . date_time . "')") or die(mysqli_error($GLOBALS['conn']));
		header("Location: kontakt/8");
		exit;
	}
}

include("includes/message.php");
?>
<!doctype html>
<html lang="de">

<head>
	<link rel="canonical" href="<?php print($GLOBALS['siteURL'] . "kontakt"); ?>">
	<?php include("includes/html_header.php"); ?>
</head>

<body class="body-white">
	<div id="container" align="center">

		<!--LOCATION_POPUP_START-->
		<?php include("includes/popup.php"); ?>
		<!--LOCATION_POPUP_END-->

		<!--HEADER_SECTION_START-->
		<?php include("includes/navigation.php"); ?>
		<!--HEADER_SECTION_END-->

		<!--CONTENT_SECTION_START-->
		<section id="content_section">
			<div class="contact_page">
				<div class="contact_container">

					<!-- HERO SECTION -->
					<div class="contact_hero">
						<div class="contact_hero_left">
							<h1>Kontakt &amp;<br>Kundenservice</h1>
							<p class="contact_hero_lead">Sie haben Fragen, möchten ein Angebot anfordern oder benötigen Unterstützung? Hier finden Sie den passenden Kontakt für Ihr Anliegen.</p>
							<div class="contact_hero_actions">
								<a href="tel:0632191240" class="contact_hero_btn contact_hero_btn_primary">
									<span class="contact_hero_btn_icon">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
									</span>
									<span class="contact_hero_btn_text">
										<small>Telefon Zentrale</small>
										<strong>06321 9124-0</strong>
									</span>
								</a>
								<a href="mailto:mail@wacker24.de" class="contact_hero_btn contact_hero_btn_secondary">
									<span class="contact_hero_btn_icon">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
									</span>
									<span class="contact_hero_btn_text">
										<small>E-Mail Zentrale</small>
										<strong>mail@wacker24.de</strong>
									</span>
								</a>
							</div>
						</div>
						<div class="contact_hero_right">
							<img src="images/contact_building.jpg" alt="Wacker Bürocenter Gebäude">
						</div>
					</div>

					<!-- MAIN TWO-COLUMN SECTION: DIRECT CONTACTS & FORM -->
					<div class="contact_main_grid">

						<!-- LEFT: IHR DIREKTER KONTAKT -->
						<div class="contact_direct_col">
							<div class="contact_section_heading">
								<span class="contact_heading_badge">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
								</span>
								<h2>Ihr direkter Kontakt</h2>
							</div>

							<div class="contact_directory_card">
								<div class="contact_directory_header">
									<div class="cd_col_dept">Anliegen / Kontakt</div>
									<div class="cd_col_email">E-Mail</div>
									<div class="cd_col_phone">Telefon</div>
								</div>

								<div class="contact_directory_list">
									<!-- Row 1 -->
									<div class="contact_directory_row">
										<div class="cd_col_dept">
											<span class="cd_dept_icon">
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
											</span>
											<span class="cd_dept_name">Zentrale &amp; Kundenservice</span>
										</div>
										<div class="cd_col_email" data-label="E-Mail">
											<a href="mailto:mail@wacker24.de">mail@wacker24.de</a>
										</div>
										<div class="cd_col_phone" data-label="Telefon">
											<a href="tel:0632191240">06321 9124-0</a>
										</div>
									</div>

									<!-- Row 2 -->
									<div class="contact_directory_row">
										<div class="cd_col_dept">
											<span class="cd_dept_icon">
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
											</span>
											<span class="cd_dept_name">Anfragen &amp; Angebote</span>
										</div>
										<div class="cd_col_email" data-label="E-Mail">
											<a href="mailto:anfrage@wacker24.de">anfrage@wacker24.de</a>
										</div>
										<div class="cd_col_phone" data-label="Telefon">
											<a href="tel:06321912430">06321 9124-30</a>
										</div>
									</div>

									<!-- Row 3 -->
									<div class="contact_directory_row">
										<div class="cd_col_dept">
											<span class="cd_dept_icon">
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
											</span>
											<span class="cd_dept_name">Bestellungen &amp; Aufträge</span>
										</div>
										<div class="cd_col_email" data-label="E-Mail">
											<a href="mailto:bestellung@wacker24.de">bestellung@wacker24.de</a>
										</div>
										<div class="cd_col_phone" data-label="Telefon">
											<a href="tel:06321912480">06321 9124-80</a>
										</div>
									</div>

									<!-- Row 4 -->
									<div class="contact_directory_row">
										<div class="cd_col_dept">
											<span class="cd_dept_icon">
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 9V6a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v3"/><path d="M3 16a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5a2 2 0 0 0-4 0v2H7v-2a2 2 0 0 0-4 0Z"/><path d="M5 18v2"/><path d="M19 18v2"/></svg>
											</span>
											<span class="cd_dept_name">Beratung Möbel</span>
										</div>
										<div class="cd_col_email" data-label="E-Mail">
											<a href="mailto:anfrage@wacker24.de">anfrage@wacker24.de</a>
										</div>
										<div class="cd_col_phone" data-label="Telefon">
											<a href="tel:06321912440">06321 9124-40</a>
										</div>
									</div>

									<!-- Row 5 -->
									<div class="contact_directory_row">
										<div class="cd_col_dept">
											<span class="cd_dept_icon">
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
											</span>
											<span class="cd_dept_name">Beratung Technik</span>
										</div>
										<div class="cd_col_email" data-label="E-Mail">
											<a href="mailto:anfrage@wacker24.de">anfrage@wacker24.de</a>
										</div>
										<div class="cd_col_phone" data-label="Telefon">
											<a href="tel:06321912450">06321 9124-50</a>
										</div>
									</div>

									<!-- Row 6 -->
									<div class="contact_directory_row">
										<div class="cd_col_dept">
											<span class="cd_dept_icon">
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
											</span>
											<span class="cd_dept_name">Technik – Service</span>
										</div>
										<div class="cd_col_email" data-label="E-Mail">
											<a href="mailto:technik@wacker24.de">technik@wacker24.de</a>
										</div>
										<div class="cd_col_phone" data-label="Telefon">
											<a href="tel:06321912422">06321 9124-22</a>
										</div>
									</div>

									<!-- Row 7 -->
									<div class="contact_directory_row">
										<div class="cd_col_dept">
											<span class="cd_dept_icon">
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="16" y1="14" x2="16" y2="18"/><path d="M16 10h.01"/><path d="M12 10h.01"/><path d="M8 10h.01"/><path d="M12 14h.01"/><path d="M8 14h.01"/><path d="M12 18h.01"/><path d="M8 18h.01"/></svg>
											</span>
											<span class="cd_dept_name">Kassensysteme – Service</span>
										</div>
										<div class="cd_col_email" data-label="E-Mail">
											<a href="mailto:kassen@wacker24.de">kassen@wacker24.de</a>
										</div>
										<div class="cd_col_phone" data-label="Telefon">
											<a href="tel:06321912423">06321 9124-23</a>
										</div>
									</div>

									<!-- Row 8 -->
									<div class="contact_directory_row">
										<div class="cd_col_dept">
											<span class="cd_dept_icon">
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 16V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v9m16 0H4m16 0 1.28 2.55a1 1 0 0 1-.9 1.45H3.62a1 1 0 0 1-.9-1.45L4 16"/></svg>
											</span>
											<span class="cd_dept_name">IT-Service &amp; Support</span>
										</div>
										<div class="cd_col_email" data-label="E-Mail">
											<a href="mailto:support@wacker24.de">support@wacker24.de</a>
										</div>
										<div class="cd_col_phone" data-label="Telefon">
											<a href="tel:06321912424">06321 9124-24</a>
										</div>
									</div>

									<!-- Row 9 -->
									<div class="contact_directory_row">
										<div class="cd_col_dept">
											<span class="cd_dept_icon">
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
											</span>
											<span class="cd_dept_name">Fachmarkt Neustadt</span>
										</div>
										<div class="cd_col_email" data-label="E-Mail">
											<a href="mailto:fachmarkt@wacker24.de">fachmarkt@wacker24.de</a>
										</div>
										<div class="cd_col_phone" data-label="Telefon">
											<a href="tel:06321912470">06321 9124-70</a>
										</div>
									</div>

									<!-- Row 10 -->
									<div class="contact_directory_row">
										<div class="cd_col_dept">
											<span class="cd_dept_icon">
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
											</span>
											<span class="cd_dept_name">Copyshop &amp; Druckstudio</span>
										</div>
										<div class="cd_col_email" data-label="E-Mail">
											<a href="mailto:copyshop@wacker24.de">copyshop@wacker24.de</a>
										</div>
										<div class="cd_col_phone" data-label="Telefon">
											<a href="tel:06321912460">06321 9124-60</a>
										</div>
									</div>

									<!-- Row 11 -->
									<div class="contact_directory_row">
										<div class="cd_col_dept">
											<span class="cd_dept_icon">
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>
											</span>
											<span class="cd_dept_name">Buchhaltung</span>
										</div>
										<div class="cd_col_email" data-label="E-Mail">
											<a href="mailto:buchhaltung@wacker24.de">buchhaltung@wacker24.de</a>
										</div>
										<div class="cd_col_phone" data-label="Telefon">
											<a href="tel:06321912410">06321 9124-10</a>
										</div>
									</div>

									<!-- Row 12 -->
									<div class="contact_directory_row">
										<div class="cd_col_dept">
											<span class="cd_dept_icon">
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
											</span>
											<span class="cd_dept_name">Lager, Logistik &amp; Disposition</span>
										</div>
										<div class="cd_col_email" data-label="E-Mail">
											<a href="mailto:dispo@wacker24.de">dispo@wacker24.de</a>
										</div>
										<div class="cd_col_phone" data-label="Telefon">
											<a href="tel:06321912480">06321 9124-80</a>
										</div>
									</div>
								</div>
							</div>

							<div class="contact_directory_hint">
								<span class="contact_hint_icon">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
								</span>
								<p>Sie sind unsicher, welcher Kontakt für Ihr Anliegen zuständig ist? Schreiben Sie uns an <a href="mailto:mail@wacker24.de">mail@wacker24.de</a>. Wir kümmern uns um die Weiterleitung.</p>
							</div>
						</div>

						<!-- RIGHT: SCHREIBEN SIE UNS -->
						<div class="contact_form_col">
							<div class="contact_section_heading">
								<span class="contact_heading_badge">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
								</span>
								<h2>Schreiben Sie uns</h2>
							</div>
							<p class="contact_form_intro">Sie möchten uns eine Nachricht senden? Nutzen Sie einfach unser Kontaktformular.</p>

							<div class="contact_form_card">
								<?php if ($class != "") { ?>
									<div class="<?php print($class); ?>"><?php print($strMSG); ?><a href="javascript:void(0);" class="close" data-dismiss="alert">×</a></div>
								<?php } ?>
								<form class="contact_modern_form" name="frm" id="frm" method="post" action="<?php print($_SERVER['PHP_SELF'] . (!empty($_SERVER['QUERY_STRING']) ? "?" . $_SERVER['QUERY_STRING'] : "")); ?>" role="form" enctype="multipart/form-data">
									<div class="cmf_group">
										<label for="cu_name">Name <span>*</span></label>
										<input type="text" class="cmf_input" name="cu_name" id="cu_name" required value="<?php print(htmlspecialchars($cu_name)); ?>" placeholder="Ihr Name">
									</div>

									<div class="cmf_group">
										<label for="cu_email">E-Mail-Adresse <span>*</span></label>
										<input type="email" class="cmf_input" name="cu_email" id="cu_email" required value="<?php print(htmlspecialchars($cu_email)); ?>" placeholder="Ihre E-Mail-Adresse">
									</div>

									<div class="cmf_group">
										<label for="cu_phone">Telefonnummer <span class="cmf_optional">(optional)</span></label>
										<input type="tel" class="cmf_input" name="cu_phone" id="cu_phone" value="<?php print(htmlspecialchars($cu_phone)); ?>" placeholder="Ihre Telefonnummer">
									</div>

									<div class="cmf_group">
										<label for="cu_subject">Thema <span>*</span></label>
										<select class="cmf_input cmf_select" name="cu_subject" id="cu_subject" required>
											<option value="" <?php print((($cu_subject == '' || $cu_subject == 'Bitte auswählen' || $cu_subject == 'Bitte Thema auswählen') ? 'selected' : '')); ?>>Bitte Thema auswählen</option>
											<option value="Lieferung & Versand" <?php print( (($cu_subject == 'Lieferung & Versand')? 'selected' : '') ); ?> >Lieferung & Versand</option>
											<option value="Reklamation & Rückgabe" <?php print( (($cu_subject == 'Reklamation & Rückgabe')? 'selected' : '') ); ?> >Reklamation & Rückgabe</option>
											<option value="Produktanfrage & Beratung" <?php print( (($cu_subject == 'Produktanfrage & Beratung')? 'selected' : '') ); ?> >Produktanfrage & Beratung</option>
											<option value="Angebot anfordern" <?php print( (($cu_subject == 'Angebot anfordern')? 'selected' : '') ); ?> >Angebot anfordern</option>
											<option value="Dienstleistungsanfrage" <?php print( (($cu_subject == 'Dienstleistungsanfrage')? 'selected' : '') ); ?> >Dienstleistungsanfrage</option>
											<option value="Technischer Support & Wartung" <?php print( (($cu_subject == 'Technischer Support & Wartung')? 'selected' : '') ); ?> >Technischer Support & Wartung</option>
											<option value="Terminvereinbarung" <?php print( (($cu_subject == 'Terminvereinbarung')? 'selected' : '') ); ?> >Terminvereinbarung</option>
											<option value="Kundenkonto & Datenänderung" <?php print( (($cu_subject == 'Kundenkonto & Datenänderung')? 'selected' : '') ); ?> >Kundenkonto & Datenänderung</option>
											<option value="Datenauskunft anfordern" <?php print( (($cu_subject == 'Datenauskunft anfordern')? 'selected' : '') ); ?> >Datenauskunft anfordern</option>
											<option value="Datenlöschung beantragen" <?php print( (($cu_subject == 'Datenlöschung beantragen')? 'selected' : '') ); ?> >Datenlöschung beantragen</option>
											<option value="Allgemeine Anfrage" <?php print( (($cu_subject == 'Allgemeine Anfrage')? 'selected' : '') ); ?> >Allgemeine Anfrage</option>
										</select>
									</div>

									<div class="cmf_group">
										<label for="cu_message">Nachricht <span>*</span></label>
										<textarea class="cmf_input cmf_textarea" name="cu_message" id="cu_message" required placeholder="Ihre Nachricht ..."><?php print(htmlspecialchars(trim($cu_message))); ?></textarea>
									</div>

									<div class="cmf_privacy_note">
										Informationen zur Verarbeitung Ihrer Angaben finden Sie in unserer <a href="datenschutz">Datenschutzerklärung</a>.
									</div>

									<div class="cmf_group">
										<?php
											$digits = 4;
											$confirm_code = rand(pow(10, $digits - 1), pow(10, $digits) - 1);
										?>
										<div class="form_label">Bitte Bestätigungscode eingeben: <?php print($confirm_code); ?></div>
										<input type="hidden" name="confirm_code" id="confirm_code" value="<?php print($confirm_code); ?>">
										<div class="form_field"><input type="text" class="gerenric_input" name="reconfirm_code" id="reconfirm_code" maxlength="4" required autocomplete="off" onKeyPress="if(this.value.length==4) return false;" ></div>
									</div>

									<button class="cmf_submit_btn" type="submit" name="btn_contactus">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
										<span>Nachricht senden</span>
									</button>
								</form>
							</div>
						</div>

					</div>

					<!-- HÄUFIGE ANLIEGEN -->
					<div class="contact_faq_section">
						<div class="contact_section_heading">
							<span class="contact_heading_badge">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>
							</span>
							<h2>Häufige Anliegen</h2>
						</div>

						<div class="contact_faq_grid">
							<!-- Card 1 -->
							<a href="bestellstatus" class="contact_faq_card">
								<div class="cfc_icon">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
								</div>
								<div class="cfc_body">
									<div class="cfc_title_row">
										<h3>Bestellstatus &amp; Sendungsverfolgung</h3>
										<span class="cfc_arrow">→</span>
									</div>
									<p>Bestellinformationen und verfügbare Sendungsverfolgung</p>
								</div>
							</a>

							<!-- Card 2 -->
							<a href="versand-lieferung" class="contact_faq_card">
								<div class="cfc_icon">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
								</div>
								<div class="cfc_body">
									<div class="cfc_title_row">
										<h3>Versand &amp; Lieferung</h3>
										<span class="cfc_arrow">→</span>
									</div>
									<p>Lieferarten, Versandkosten und Liefermöglichkeiten</p>
								</div>
							</a>

							<!-- Card 3 -->
							<a href="rueckgabe-reklamation" class="contact_faq_card">
								<div class="cfc_icon">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><polyline points="23 20 23 14 17 14"/><path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4-4.64 4.36A9 9 0 0 1 3.51 15"/></svg>
								</div>
								<div class="cfc_body">
									<div class="cfc_title_row">
										<h3>Rückgabe &amp; Reklamation</h3>
										<span class="cfc_arrow">→</span>
									</div>
									<p>Rücksendungen, Beanstandungen und Rückgabebedingungen</p>
								</div>
							</a>

							<!-- Card 4 -->
							<a href="zahlungsarten" class="contact_faq_card">
								<div class="cfc_icon">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
								</div>
								<div class="cfc_body">
									<div class="cfc_title_row">
										<h3>Zahlungsarten</h3>
										<span class="cfc_arrow">→</span>
									</div>
									<p>Verfügbare Zahlungsmöglichkeiten und Bedingungen</p>
								</div>
							</a>

							<!-- Card 5 -->
							<a href="abholung-fachmarkt" class="contact_faq_card">
								<div class="cfc_icon">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
								</div>
								<div class="cfc_body">
									<div class="cfc_title_row">
										<h3>Abholung im Fachmarkt</h3>
										<span class="cfc_arrow">→</span>
									</div>
									<p>Bereitstellung, Abholinformationen und Ablauf</p>
								</div>
							</a>

							<!-- Card 6 -->
							<a href="serviceannahme-werkstatt" class="contact_faq_card">
								<div class="cfc_icon">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
								</div>
								<div class="cfc_body">
									<div class="cfc_title_row">
										<h3>Serviceannahme &amp; Werkstatt</h3>
										<span class="cfc_arrow">→</span>
									</div>
									<p>Geräteservice, Wartung, Reparaturen und Serviceablauf</p>
								</div>
							</a>

							<!-- Card 7 -->
							<a href="termine" class="contact_faq_card">
								<div class="cfc_icon">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="m9 16 2 2 4-4"/></svg>
								</div>
								<div class="cfc_body">
									<div class="cfc_title_row">
										<h3>Beratungstermin vereinbaren</h3>
										<span class="cfc_arrow">→</span>
									</div>
									<p>Persönlichen Termin für ausgewählte Beratungen buchen</p>
								</div>
							</a>

							<!-- Card 8 -->
							<a href="kundenkonto-vorteile" class="contact_faq_card">
								<div class="cfc_icon">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
								</div>
								<div class="cfc_body">
									<div class="cfc_title_row">
										<h3>Kundenkonto &amp; Vorteile</h3>
										<span class="cfc_arrow">→</span>
									</div>
									<p>Informationen zu Kundenkonto, Funktionen und Vorteilen</p>
								</div>
							</a>
						</div>
					</div>

					<!-- ERREICHBARKEIT & ÖFFNUNGSZEITEN -->
					<div class="contact_hours_section" id="oeffnungszeiten">
						<div class="contact_section_heading">
							<span class="contact_heading_badge">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
							</span>
							<h2>Erreichbarkeit &amp; Öffnungszeiten</h2>
						</div>

						<div class="contact_hours_grid">
							<div class="contact_hours_card">
								<div class="chc_header">
									<span class="chc_icon">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
									</span>
									<h3>Telefonische Erreichbarkeit</h3>
								</div>
								<ul class="chc_list">
									<li>
										<span>Montag bis Freitag</span>
										<strong>08:00–18:00 Uhr</strong>
									</li>
									<li>
										<span>Samstag</span>
										<strong>09:00–13:00 Uhr</strong>
									</li>
									<li>
										<span>Sonntag</span>
										<strong>geschlossen</strong>
									</li>
								</ul>
							</div>

							<div class="contact_hours_card">
								<div class="chc_header">
									<span class="chc_icon">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
									</span>
									<h3>Öffnungszeiten Fachmarkt</h3>
								</div>
								<ul class="chc_list">
									<li>
										<span>Montag bis Freitag</span>
										<strong>09:00–18:00 Uhr</strong>
									</li>
									<li>
										<span>Samstag</span>
										<strong>09:00–13:00 Uhr</strong>
									</li>
									<li>
										<span>Sonntag</span>
										<strong>geschlossen</strong>
									</li>
								</ul>
							</div>
						</div>
					</div>

					<!-- STANDORT & ANFAHRT -->
					<div class="contact_location_section" id="standort-anfahrt">
						<div class="contact_section_heading">
							<span class="contact_heading_badge">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
							</span>
							<h2>Standort &amp; Anfahrt</h2>
						</div>

						<div class="contact_location_grid">
							<div class="contact_location_info">
								<h3>Wacker Bürocenter GmbH</h3>
								<p class="cli_address">
									Chemnitzer Straße 1<br>
									67433 Neustadt an der Weinstraße<br>
									Deutschland
								</p>
								<p class="cli_parking">Kostenlose Kundenparkplätze stehen direkt am Fachmarkt zur Verfügung.</p>
								<div class="cli_buttons">
									<a href="https://www.google.com/search?q=Wacker+B%C3%BCrocenter+GmbH&stick=H4sIAAAAAAAA_-NgU1I1qDAxtzQzsUi1NEtKTDO1MDG1MqhIs7A0TDNLsUw2TDJKtbAwWsQqHp6YnJ1apOB0eE9RfnJqXgmQ7Z6b5AEAXjAIjkMAAAA&hl=de&mat=Cbh_72XHVzSBElYBzAmVZpk6LuUoYGdKpP_dgiIOHPlBWKOUw8mem6oQjYsZCpqhJ69K_gTOC_W275QYIs9H_oeTv8Y4nqXPuwZit-IuRMfxj_epiUFZQNQRcOxtVpG4Ww&authuser=0&ved=1t:350944" target="_blank" class="cli_btn cli_btn_primary">
										<span>Öffnungszeiten &amp; Anfahrt</span>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
									</a>
									<a href="https://www.google.com/maps/place/Wacker+Office+Center+GmbH/@49.3454452,8.1595303,15z/data=!4m5!3m4!1s0x0:0xf891f6d9c1b2e882!8m2!3d49.3454539!4d8.1594747" target="_blank" rel="noopener noreferrer" class="cli_btn cli_btn_outline">
										<span>Route planen</span>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
									</a>
								</div>
							</div>

							<div class="contact_location_map">
								<a href="https://www.google.com/maps/place/Wacker+Office+Center+GmbH/@49.3454452,8.1595303,15z/data=!4m5!3m4!1s0x0:0xf891f6d9c1b2e882!8m2!3d49.3454539!4d8.1594747" target="_blank" rel="noopener noreferrer" title="Wacker Bürocenter GmbH auf Google Maps öffnen">
									<img src="images/contact_map.jpg" alt="Standort Wacker Bürocenter GmbH, Chemnitzer Straße 1, 67433 Neustadt">
								</a>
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

</html>
