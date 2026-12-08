<?php
/* Copyright (C) 2008-2011  Laurent Destailleur <eldy@users.sourceforge.net>
 * Copyright (C) 2011-2017  Juanjo Menent       <jmenent@2byte.es>
 * Copyright (C) 2021       Nicolas ZABOURI     <info@inovea-conseil.com>
 * Copyright (C) 2022       Alexandre Spangaro  <aspangaro@open-dsi.fr>
 * Copyright (C) 2024-2025	MDW					<mdeweerd@users.noreply.github.com>
 * Copyright (C) 2024       Frédéric France     <frederic.france@free.fr>
 * Copyright (C) 2026       Charlene Benke      <charlene@patas-monkey.com>
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

/**
 *	\file       htdocs/fluxpos/admin/setup.php
 *	\ingroup    fluxpos
 *	\brief      Setup page for FluxPos module
 */

// Load Dolibarr environment
require_once __DIR__.'/../mainenv.php'; // Load $user and permissions
/**
 * @var Conf $conf
 * @var DoliDB $db
 * @var HookManager $hookmanager
 * @var Translate $langs
 * @var User $user
 */
require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';
require_once DOL_DOCUMENT_ROOT.'/core/lib/files.lib.php';
require_once DOL_DOCUMENT_ROOT.'/product/class/html.formproduct.class.php';
require_once DOL_DOCUMENT_ROOT.'/core/lib/pdf.lib.php';
require_once DOL_DOCUMENT_ROOT.'/categories/class/categorie.class.php';
require_once dol_buildpath('/fluxpos/lib/fluxpos.lib.php');
require_once DOL_DOCUMENT_ROOT.'/compta/facture/class/facture.class.php';

// If socid provided by ajax company selector
if (GETPOST('FLUXPOS_ID_THIRDPARTY_id', 'alpha')) {
	$_GET['FLUXPOS_ID_THIRDPARTY'] = GETPOST('FLUXPOS_ID_THIRDPARTY_id', 'alpha');
	$_POST['FLUXPOS_ID_THIRDPARTY'] = GETPOST('FLUXPOS_ID_THIRDPARTY_id', 'alpha');
	$_REQUEST['FLUXPOS_ID_THIRDPARTY'] = GETPOST('FLUXPOS_ID_THIRDPARTY_id', 'alpha');
}

// Security check
if (!$user->admin) {
	accessforbidden();
}

$langs->loadLangs(array("admin", "fluxpos@fluxpos"));

global $db, $mysoc;

$sql = "SELECT code, libelle FROM ".MAIN_DB_PREFIX."c_paiement";
$sql .= " WHERE entity IN (".getEntity('c_paiement').")";
$sql .= " AND active = 1";
$sql .= " ORDER BY libelle";
$resql = $db->query($sql);
$paiements = array();
if ($resql) {
	while ($obj = $db->fetch_object($resql)) {
		array_push($paiements, $obj);
	}
}

$action = GETPOST('action', 'aZ09');

$error = 0;


/*
 * Actions
 */

if ($action == 'set') {
	$db->begin();

	$res = dolibarr_set_const($db, "FLUXPOS_ROOT_CATEGORY_ID", GETPOST('FLUXPOS_ROOT_CATEGORY_ID', 'alpha'), 'chaine', 0, '', $conf->entity);
	$res = dolibarr_set_const($db, "FLUXPOS_SUPPLEMENTS_CATEGORY", GETPOST('FLUXPOS_SUPPLEMENTS_CATEGORY', 'alpha'), 'chaine', 0, '', $conf->entity);
	$res = dolibarr_set_const($db, "FLUXPOS_NUMPAD", GETPOST('FLUXPOS_NUMPAD', 'alpha'), 'chaine', 0, '', $conf->entity);
	$res = dolibarr_set_const($db, "FLUXPOS_SORTPRODUCTFIELD", GETPOST('FLUXPOS_SORTPRODUCTFIELD', 'alpha'), 'chaine', 0, '', $conf->entity);
	$res = dolibarr_set_const($db, "FLUXPOS_NUM_TERMINALS", GETPOST('FLUXPOS_NUM_TERMINALS', 'alpha'), 'chaine', 0, '', $conf->entity);
	$res = dolibarr_set_const($db, "FLUXPOS_ADDON", GETPOST('FLUXPOS_ADDON', 'alpha'), 'int', 0, '', $conf->entity);
	$res = dolibarr_set_const($db, "FLUXPOS_EMAIL_TEMPLATE_INVOICE", GETPOST('FLUXPOS_EMAIL_TEMPLATE_INVOICE', 'alpha'), 'chaine', 0, '', $conf->entity);
	$fluxposQrSavedModes = array_values(array_filter(preg_replace('/[^A-Za-z0-9_-]/', '', (array) GETPOST('FLUXPOS_QRCODE_PAYMENT_MODES', 'array')), 'strlen'));
	$res = dolibarr_set_const($db, "FLUXPOS_QRCODE_PAYMENT_MODES", implode(',', $fluxposQrSavedModes), 'chaine', 0, '', $conf->entity);
	$res = dolibarr_set_const($db, "FLUXPOS_QRCODE_IMAGE", GETPOST('FLUXPOS_QRCODE_IMAGE', 'alpha'), 'chaine', 0, '', $conf->entity);

	// 1.8.12: an uploaded QR image (SVG or PNG) is stored in DOL_DATA_ROOT/fluxpos and
	// served by genimg/qrcode.php; it replaces the URL/path of the previous field
	if (!empty($_FILES['FLUXPOS_QRCODE_UPLOAD']['name']) && !empty($_FILES['FLUXPOS_QRCODE_UPLOAD']['tmp_name']) && empty($_FILES['FLUXPOS_QRCODE_UPLOAD']['error'])) {
		$fluxposQrUploadName = $_FILES['FLUXPOS_QRCODE_UPLOAD']['name'];
		$fluxposQrExt = strtolower(pathinfo($fluxposQrUploadName, PATHINFO_EXTENSION));
		if (in_array($fluxposQrExt, array('png', 'svg', 'jpg', 'jpeg', 'gif', 'webp'))) {
			$fluxposQrDir = DOL_DATA_ROOT.'/fluxpos';
			dol_mkdir($fluxposQrDir);
			foreach (array('png', 'svg', 'jpg', 'jpeg', 'gif', 'webp') as $fluxposQrOldExt) {
				if ($fluxposQrOldExt != $fluxposQrExt && is_file($fluxposQrDir.'/qrcode.'.$fluxposQrOldExt)) {
					dol_delete_file($fluxposQrDir.'/qrcode.'.$fluxposQrOldExt);
				}
			}
			$fluxposQrDest = $fluxposQrDir.'/qrcode.'.$fluxposQrExt;
			if (dol_move_uploaded_file($_FILES['FLUXPOS_QRCODE_UPLOAD']['tmp_name'], $fluxposQrDest, 1) > 0) {
				dolibarr_set_const($db, 'FLUXPOS_QRCODE_IMAGE', dol_buildpath('fluxpos/genimg/qrcode.php', 1).'?v='.dol_now(), 'chaine', 0, '', $conf->entity);
				setEventMessages($langs->trans("QrCodeImageUploaded"), null, 'mesgs');
			} else {
				setEventMessages($langs->trans("QrCodeImageNotUploaded"), null, 'errors');
			}
		} else {
			setEventMessages($langs->trans("QrCodeImageBadExtension", $fluxposQrUploadName), null, 'errors');
		}
	}
	if (getDolGlobalInt('FLUXPOS_ENABLE_SUMUP')) {
		$res = dolibarr_set_const($db, "FLUXPOS_SUMUP_AFFILIATE", GETPOST('FLUXPOS_SUMUP_AFFILIATE', 'alpha'), 'chaine', 0, '', $conf->entity);
		$res = dolibarr_set_const($db, "FLUXPOS_SUMUP_APPID", GETPOST('FLUXPOS_SUMUP_APPID', 'alpha'), 'chaine', 0, '', $conf->entity);
	}
	if (isModEnabled('barcode')) {
		$res = dolibarr_set_const($db, 'FLUXPOS_BARCODE_RULE_TO_INSERT_PRODUCT', GETPOST('FLUXPOS_BARCODE_RULE_TO_INSERT_PRODUCT', 'alpha'), 'chaine', 0, '', $conf->entity);
	}

	dol_syslog("admin/fluxpos: level ".GETPOST('level', 'alpha'));

	if ($res <= 0) {
		$error++;
	}

	if (!$error) {
		$db->commit();
	} else {
		$db->rollback();
	}
} elseif ($action == 'updateMask') {
	$maskconst = GETPOST('maskconst', 'aZ09');
	$maskvalue = GETPOST('maskvalue', 'alpha');
	$res = 1;
	if ($maskconst && preg_match('/_MASK$/', $maskconst)) {
		$res = dolibarr_set_const($db, $maskconst, $maskvalue, 'chaine', 0, '', $conf->entity);
	}
	if ($res <= 0) {
		$error++;
	}
	// The FluxPos numbering wins: copy it into the TakePOS numbering that Dolibarr core uses
	fluxposCopyNumberingToTakePOS($db);
} elseif ($action == 'setrefmod') {
	$value = GETPOST('value', 'alpha');
	dolibarr_set_const($db, "FLUXPOS_REF_ADDON", $value, 'chaine', 0, '', $conf->entity);
	fluxposCopyNumberingToTakePOS($db);
}

if ($action != '') {
	if (!$error) {
		setEventMessage($langs->trans('SetupSaved'));
	} else {
		setEventMessages($langs->trans('Error'), null, 'errors');
	}
}


/*
 * View
 */

$form = new Form($db);

$help_url = 'EN:Module_Point_of_sale_(FluxPos)';

llxHeader('', $langs->trans("CashDeskSetup"), $help_url, '', 0, 0, '', '', '', 'mod-fluxpos page-admin_setup');

$linkback = '<a href="'.DOL_URL_ROOT.'/admin/modules.php?restore_lastsearch_values=1">'.img_picto($langs->trans("BackToModuleList"), 'back', 'class="pictofixedwidth"').'<span class="hideonsmartphone">'.$langs->trans("BackToModuleList").'</span></a>';

print load_fiche_titre($langs->trans("CashDeskSetup").' (FluxPos)', $linkback, 'title_setup');


if (in_array($mysoc->country_code, array('FR'))) {
	$htmltext = $langs->trans("CashRegisterAlertFR", $langs->transnoentitiesnoconv("Bank"), $langs->transnoentitiesnoconv("CashControl")).' ';
	$htmltext .= $langs->trans("CashRegisterAlertFR2").'<br>';
	print info_admin($htmltext, 0, 0, 'warning');
}


$head = fluxpos_admin_prepare_head();
print dol_get_fiche_head($head, 'setup', 'FluxPos', -1, 'cash-register');

// Numbering modules
$now = dol_now();
$dirmodels = array_merge(array('/'), (array) $conf->modules_parts['models']);

// Since 1.8.4 FluxPos receipts are saved as 'takepos': Dolibarr core numbers them with the TakePOS numbering module.
// Since 1.8.6 the module and mask chosen below are copied into the TakePOS numbering (fluxposCopyNumberingToTakePOS).
print info_admin($langs->trans('FluxPosNumberingByTakePOS', DOL_URL_ROOT.'/takepos/admin/setup.php'), 0, 0, 'warning');
print load_fiche_titre($langs->trans('CashDeskRefNumberingModules'), '', '');

print '<div class="div-table-responsive-no-min">'; // You can use div-table-responsive-no-min if you don't need reserved height for your table
print '<table class="noborder centpercent">';
print '<tr class="liste_titre">';
print '<td>'.$langs->trans("Name")."</td>\n";
print '<td>'.$langs->trans("Description")."</td>\n";
print '<td class="nowrap">'.$langs->trans("Example")."</td>\n";
print '<td class="center" width="60">'.$langs->trans("Status").'</td>';
print '<td class="center" width="16">'.$langs->trans("ShortInfo").'</td>';
print '</tr>'."\n";

clearstatcache();

foreach ($dirmodels as $reldir) {
	$dir = dol_buildpath($reldir."core/modules/fluxpos/");

	if (is_dir($dir)) {
		$handle = opendir($dir);
		if (is_resource($handle)) {
			while (($file = readdir($handle)) !== false) {
				if (substr($file, 0, 16) == 'mod_fluxpos_ref_' && substr($file, dol_strlen($file) - 3, 3) == 'php') {
					$file = substr($file, 0, dol_strlen($file) - 4);

					require_once $dir.$file.'.php';

					$module = new $file();
					'@phan-var-force ModeleNumRefFluxPos $module';

					// Show modules according to features level
					if ($module->version == 'development' && getDolGlobalInt('MAIN_FEATURES_LEVEL') < 2) {
						continue;
					}
					if ($module->version == 'experimental' && getDolGlobalInt('MAIN_FEATURES_LEVEL') < 1) {
						continue;
					}

					if ($module->isEnabled()) {
						print '<tr class="oddeven"><td>'.$module->getName($langs)."</td><td>\n";
						print $module->info($langs);
						print '</td>';

						// Show example of numbering module
						print '<td class="nowrap">';
						$tmp = $module->getExample();
						if (preg_match('/^Error/', $tmp)) {
							$langs->load("errors");
							print '<div class="error">'.$langs->trans($tmp).'</div>';
						} elseif ($tmp == 'NotConfigured') {
							print $langs->trans($tmp);
						} else {
							print $tmp;
						}
						print '</td>'."\n";

						print '<td class="center">';
						if (getDolGlobalString('FLUXPOS_REF_ADDON', 'mod_fluxpos_ref_simple') == $file) {
							print img_picto($langs->trans("Activated"), 'switch_on');
						} else {
							print '<a href="'.$_SERVER["PHP_SELF"].'?action=setrefmod&token='.newToken().'&value='.urlencode($file).'">';
							print img_picto($langs->trans("Disabled"), 'switch_off');
							print '</a>';
						}
						print '</td>';

						// example for next value
						$invoice = new Facture($db);
						$invoice->date = $now;
						$invoice->module_source = 'fluxpos';
						$invoice->pos_source = '1';

						// Info
						$htmltooltip = '';
						$htmltooltip .= ''.$langs->trans("Version").': <b>'.$module->getVersion().'</b><br>';
						$nextval = $module->getNextValue($mysoc, $invoice);
						if ("$nextval" != $langs->trans("NotAvailable")) {  // Keep " on nextval
							$htmltooltip .= ''.$langs->trans("NextValue").': ';
							if ($nextval) {
								if (preg_match('/^Error/', $nextval) || $nextval == 'NotConfigured') {
									$nextval = $langs->trans($nextval);
								}
								$htmltooltip .= $nextval.'<br>';
							} else {
								$htmltooltip .= $langs->trans($module->error).'<br>';
							}
						}

						print '<td align="center">';
						print $form->textwithpicto('', $htmltooltip, 1, 'info');
						print '</td>';

						print "</tr>\n";
					}
				}
			}
			closedir($handle);
		}
	}
}
print "</table>\n";
print '</div>';
print "\n";

print '<br>';


print load_fiche_titre($langs->trans('Options'), '', '');

// Mode
print '<form action="'.$_SERVER["PHP_SELF"].'" method="post" enctype="multipart/form-data">';
print '<input type="hidden" name="token" value="'.newToken().'">';
print '<input type="hidden" name="action" value="set">';

print '<div class="div-table-responsive-no-min">';
print '<table class="noborder centpercent">';

print '<tr class="liste_titre">';
print '<td class="notitlefield">'.$langs->trans("Parameters").'</td><td></td>';
print "</tr>\n";

// Terminals
print '<tr class="oddeven"><td>';
print $langs->trans("NumberOfTerminals");
print '<td>';
print '<input type="number" name="FLUXPOS_NUM_TERMINALS" min="1" class="width50" value="' . getDolGlobalString('FLUXPOS_NUM_TERMINALS', '1') . '">';
print "</td></tr>\n";

// Services
if (isModEnabled("service")) {
	print '<tr class="oddeven"><td>';
	print $langs->trans("CashdeskShowServices");
	print '<td>';
	print ajax_constantonoff("FLUXPOS_SERVICES", array(), $conf->entity, 0, 0, 1, 0);
	//print $form->selectyesno("FLUXPOS_SERVICES", $conf->global->FLUXPOS_SERVICES, 1);
	print "</td></tr>\n";
}

// Root category for products
print '<tr class="oddeven"><td>';
print $form->textwithpicto($langs->trans("RootCategoryForProductsToSell"), $langs->trans("RootCategoryForProductsToSellDesc"));
print '<td>';
//print $form->selectCategories(Categorie::TYPE_PRODUCT, 'FLUXPOS_ROOT_CATEGORY_ID', null);
print img_object('', 'category', 'class="paddingright"').$form->select_all_categories(Categorie::TYPE_PRODUCT, getDolGlobalInt('FLUXPOS_ROOT_CATEGORY_ID'), 'FLUXPOS_ROOT_CATEGORY_ID', 64, 0, 0, 0, 'maxwidth500 widthcentpercentminusx');
print ajax_combobox('FLUXPOS_ROOT_CATEGORY_ID');
print "</td></tr>\n";

// Sort product
print '<tr class="oddeven"><td>';
print $langs->trans("SortProductField");
print '<td>';
$array = array('rowid' => 'ID', 'ref' => 'Ref', 'label' => 'Label', 'datec' => 'DateCreation', 'tms' => 'DateModification', 'position' => $langs->trans('SortProductModePosition'), 'bestsales' => $langs->trans('SortProductModeBestSales'));
print $form->selectarray('FLUXPOS_SORTPRODUCTFIELD', $array, getDolGlobalString('FLUXPOS_SORTPRODUCTFIELD', 'rowid'), 0, 0, 0, '', 1);
print "</td></tr>\n";

print '<tr class="oddeven"><td>';
print $langs->trans('FluxPosGroupSameProduct');
print '<td>';
print ajax_constantonoff("FLUXPOS_GROUP_SAME_PRODUCT", array(), $conf->entity, 0, 0, 1, 0);
print "</td></tr>\n";

$substitutionarray = pdf_getSubstitutionArray($langs, null, null, 2);
$substitutionarray['__(AnyTranslationKey)__'] = $langs->trans("Translation");
$htmltext = '<i>'.$langs->trans("AvailableVariables").':<br>';
foreach ($substitutionarray as $key => $val) {
	$htmltext .= $key.'<br>';
}
$htmltext .= '</i>';

// Payment numpad
print '<tr class="oddeven"><td>';
print $langs->trans("Paymentnumpad");
print '<td>';
$array = array(0 => $langs->trans("Numberspad"), 1 => $langs->trans("BillsCoinsPad"));
print $form->selectarray('FLUXPOS_NUMPAD', $array, (!getDolGlobalString('FLUXPOS_NUMPAD') ? '0' : $conf->global->FLUXPOS_NUMPAD), 0);
print "</td></tr>\n";

// Numpad use payment icons
/*print '<tr class="oddeven"><td>';
print $langs->trans('FluxPosNumpadUsePaymentIcon');
print '<td colspan="2">';
print ajax_constantonoff("FLUXPOS_NUMPAD_USE_PAYMENT_ICON", array(), $conf->entity, 0, 0, 1, 0);
print "</td></tr>\n";
*/

// Direct Payment
print '<tr class="oddeven"><td>';
print $langs->trans('DirectPaymentButton');
print '<td>';
print ajax_constantonoff("FLUXPOS_DIRECT_PAYMENT", array(), $conf->entity, 0, 0, 1, 0);
//print $form->selectyesno("FLUXPOS_DIRECT_PAYMENT", $conf->global->FLUXPOS_DIRECT_PAYMENT, 1);
print "</td></tr>\n";

// Head Bar
/*print '<tr class="oddeven"><td>';
print $langs->trans('HeadBar');
print '<td colspan="2">';
print $form->selectyesno("FLUXPOS_HEAD_BAR", $conf->global->FLUXPOS_HEAD_BAR, 1);
print "</td></tr>\n";
*/

// Email template for send invoice
print '<tr class="oddeven"><td>';
print $langs->trans('EmailTemplate');
print '<td>';
include_once DOL_DOCUMENT_ROOT.'/core/class/html.formmail.class.php';
$formmail = new FormMail($db);
$formmail->fetchAllEMailTemplate('facture_send', $user, null, -1); // We set lang=null to get in priority record with no lang
$arrayofmessagename = array();
if (is_array($formmail->lines_model)) {
	foreach ($formmail->lines_model as $modelmail) {
		//var_dump($modelmail);
		$moreonlabel = '';
		if (!empty($arrayofmessagename[$modelmail->label])) {
			$moreonlabel = ' <span class="opacitymedium">('.$langs->trans("SeveralLangugeVariatFound").')</span>';
		}
		$arrayofmessagename[$modelmail->id] = $langs->trans(preg_replace('/\(|\)/', '', $modelmail->topic)).$moreonlabel;
	}
}
//var_dump($arraydefaultmessage);
//var_dump($arrayofmessagename);
print $form->selectarray('FLUXPOS_EMAIL_TEMPLATE_INVOICE', $arrayofmessagename, getDolGlobalString('FLUXPOS_EMAIL_TEMPLATE_INVOICE'), $langs->transnoentitiesnoconv('NoneOrChooseAnEmailTemplateForInvoice'), 1, 0, '', 0, 0, 0, '', 'maxwidth500 widthcentpercentminusx', 1);
// TODO Add link to go to email templates
print "</td></tr>\n";

// Control cash box at opening pos
print '<tr class="oddeven"><td>';
print $langs->trans('ControlCashOpening');
print '<td>';
print ajax_constantonoff("FLUXPOS_CONTROL_CASH_OPENING", array(), $conf->entity, 0, 0, 1, 0);
print "</td></tr>\n";

// Delayed Pay Button
print '<tr class="oddeven"><td>';
print $langs->trans('AllowDelayedPayment');
print '<td>';
print ajax_constantonoff("FLUXPOS_DELAYED_PAYMENT", array(), $conf->entity, 0, 0, 1, 0);
print "</td></tr>\n";

// QR code shown when a payment mode is clicked (1.8.10, dropdown since 1.8.12)
$fluxposQrArray = array();
$sql = "SELECT code, libelle as label FROM ".MAIN_DB_PREFIX."c_paiement";
$sql .= " WHERE entity IN (".getEntity('c_paiement').")";
$sql .= " AND active = 1";
$sql .= " ORDER BY libelle";
$resql = $db->query($sql);
if ($resql) {
	while ($obj = $db->fetch_object($resql)) {
		$fluxposQrLabel = $langs->trans("PaymentTypeShort".$obj->code);
		$fluxposQrArray[$obj->code] = ($fluxposQrLabel != "PaymentTypeShort".$obj->code ? $fluxposQrLabel : $obj->label);
	}
}
print '<tr class="oddeven"><td>';
print $form->textwithpicto($langs->trans('QrCodeOnPayment'), $langs->trans('QrCodeOnPaymentDesc'));
print '<td>';
print $form->multiselectarray('FLUXPOS_QRCODE_PAYMENT_MODES', $fluxposQrArray, explode(',', getDolGlobalString('FLUXPOS_QRCODE_PAYMENT_MODES')), 0, 0, 'minwidth300', 0, '100%');
print "</td></tr>\n";

print '<tr class="oddeven"><td>';
print $form->textwithpicto($langs->trans('QrCodeImage'), $langs->trans('QrCodeImageDesc'));
print '<td>';
print '<input type="text" name="FLUXPOS_QRCODE_IMAGE" value="'.dol_escape_htmltag(getDolGlobalString('FLUXPOS_QRCODE_IMAGE')).'">';
print "</td></tr>\n";

print '<tr class="oddeven"><td>';
print $form->textwithpicto($langs->trans('QrCodeImageUpload'), $langs->trans('QrCodeImageUploadDesc'));
print '<td>';
print '<input type="file" name="FLUXPOS_QRCODE_UPLOAD">';
print "</td></tr>\n";

// Show price without vat
print '<tr class="oddeven"><td>';
print $langs->trans('ShowPriceHT');
print '<td>';
print ajax_constantonoff("FLUXPOS_SHOW_HT", array(), $conf->entity, 0, 0, 1, 0);
print "</td></tr>\n";

// Use price excl. taxes (HT) and not price incl. taxes (TTC)
print '<tr class="oddeven"><td>';
print $langs->trans('UsePriceHT');
print '</td><td>';
print ajax_constantonoff("FLUXPOS_CHANGE_PRICE_HT", array(), $conf->entity, 0, 0, 1, 0);
print "</td></tr>\n";

// disable freezone product
print '<tr class="oddeven"><td>';
print $form->textwithpicto($langs->trans('NoFreeZoneProduct'), $langs->trans('NoFreeZoneProductDesc'));
print '</td><td>';
print ajax_constantonoff("FLUXPOS_NO_FREE_ZONE_PRODUCT", array(), $conf->entity, 0, 0, 1, 0);
print "</td></tr>\n";

// Barcode rule to insert product
if (isModEnabled('barcode')) {
	print '<tr class="oddeven"><td>';
	print $form->textwithpicto($langs->trans("FluxPosBarcodeRuleToInsertProduct"), $langs->trans("FluxPosBarcodeRuleToInsertProductDesc"), 1, 'help', '', 0, 3, 'barcoderuleonsmartphone');
	print '<td>';
	print '<input type="text" name="FLUXPOS_BARCODE_RULE_TO_INSERT_PRODUCT" value="' . (getDolGlobalString('FLUXPOS_BARCODE_RULE_TO_INSERT_PRODUCT')) . '">';
	print "</td></tr>\n";
}

// Numbering module
//print '<tr class="oddeven"><td>';
//print $langs->trans("BillsNumberingModule");
//print '<td colspan="2">';
//$array = array(0=>$langs->trans("Default"), "terminal"=>$langs->trans("ByTerminal"));
//$dirmodels = array_merge(array('/'), (array) $conf->modules_parts['models']);
//foreach ($dirmodels as $reldir)
//{
//	$dir = dol_buildpath($reldir."core/modules/facture/");
//    if (is_dir($dir))
//    {
//        $handle = opendir($dir);
//        if (is_resource($handle))
//        {
//            while (($file = readdir($handle)) !== false)
//            {
//                if (!is_dir($dir.$file) || (substr($file, 0, 1) <> '.' && substr($file, 0, 3) <> 'CVS'))
//                {
//                    $filebis = $file;
//                    $classname = preg_replace('/\.php$/', '', $file);
//                    // For compatibility
//                    if (!is_file($dir.$filebis))
//                    {
//                        $filebis = $file."/".$file.".modules.php";
//                        $classname = "mod_facture_".$file;
//                    }
//                    // Check if there is a filter on country
//                    preg_match('/\-(.*)_(.*)$/', $classname, $reg);
//                    if (!empty($reg[2]) && $reg[2] != strtoupper($mysoc->country_code)) continue;
//
//                    $classname = preg_replace('/\-.*$/', '', $classname);
//                    if (!class_exists($classname) && is_readable($dir.$filebis) && (preg_match('/mod_/', $filebis) || preg_match('/mod_/', $classname)) && substr($filebis, dol_strlen($filebis) - 3, 3) == 'php')
//                    {
//                        // Charging the numbering class
//                        require_once $dir.$filebis;
//
//                        $module = new $classname($db);
//
//                        // Show modules according to features level
//                        if ($module->version == 'development' && $conf->global->MAIN_FEATURES_LEVEL < 2) continue;
//                        if ($module->version == 'experimental' && $conf->global->MAIN_FEATURES_LEVEL < 1) continue;
//
//                        if ($module->isEnabled())
//                        {
//							$array[preg_replace('/\-.*$/', '', preg_replace('/\.php$/', '', $file))] = preg_replace('/\-.*$/', '', preg_replace('/mod_facture_/', '', preg_replace('/\.php$/', '', $file)));
//                        }
//                    }
//                }
//            }
//            closedir($handle);
//        }
//    }
//}
//
//print $form->selectarray('FLUXPOS_ADDON', $array, (empty($conf->global->FLUXPOS_ADDON) ? '0' : $conf->global->FLUXPOS_ADDON), 0);
//print "</td></tr>\n";

print '</table>';
print '</div>';


// Sumup options
if (getDolGlobalInt('FLUXPOS_ENABLE_SUMUP')) {
	print '<br>';

	print '<div class="div-table-responsive-no-min">';
	print '<table class="noborder centpercent">';

	print '<tr class="liste_titre">';
	print '<td class="titlefield">'.$langs->trans("Sumup").'</td><td></td>';
	print "</tr>\n";

	print '<tr class="oddeven"><td>';
	print $langs->trans("SumupAffiliate");
	print '<td colspan="2">';
	print '<input type="text" name="FLUXPOS_SUMUP_AFFILIATE" value="' . getDolGlobalString('FLUXPOS_SUMUP_AFFILIATE').'"></input>';
	print "</td></tr>\n";
	print '<tr class="oddeven"><td>';
	print $langs->trans("SumupAppId");
	print '<td colspan="2">';
	print '<input type="text" name="FLUXPOS_SUMUP_APPID" value="' . getDolGlobalString('FLUXPOS_SUMUP_APPID').'"></input>';
	print "</td></tr>\n";

	print '</table>';
	print '</div>';
}

print $form->buttonsSaveCancel("Save", '');

print "</form>\n";

llxFooter();
$db->close();
