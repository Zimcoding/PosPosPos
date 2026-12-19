<?php
/* Copyright (C) 2009       Laurent Destailleur <eldy@users.sourceforge.net>
 * Copyright (C) 2022       Alexandre Spangaro  <aspangaro@open-dsi.fr>
 * Copyright (C) 2024		MDW					<mdeweerd@users.noreply.github.com>
 * Copyright (C) 2026       Jose Martinez       <jose.martinez@pichinov.com>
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
 * or see https://www.gnu.org/
 */

/**
 *	    \file       htdocs/fluxpos/lib/fluxpos.lib.php
 *		\brief      Library file with function for FluxPos module
 */

/**
 * Prepare array with list of tabs
 *
 * @return	array<array{0:string,1:string,2:string}>	Array of tabs to show
 */
function fluxpos_admin_prepare_head()
{
	global $langs, $conf;

	$h = 0;
	$head = array();

	$head[$h][0] = dol_buildpath('/fluxpos/admin/setup.php', 1);
	$head[$h][1] = $langs->trans("Parameters");
	$head[$h][2] = 'setup';
	$h++;

	$head[$h][0] = dol_buildpath('/fluxpos/admin/appearance.php', 1);
	$head[$h][1] = $langs->trans("Appearance");
	$head[$h][2] = 'appearance';
	$h++;

	$head[$h][0] = dol_buildpath('/fluxpos/admin/receipt.php', 1);
	$head[$h][1] = $langs->trans("Printers").' / '.$langs->trans("Receipt");
	$head[$h][2] = 'receipt';
	$h++;

	$head[$h][0] = dol_buildpath('/fluxpos/admin/bar.php', 1);
	$head[$h][1] = $langs->trans("BarRestaurant");
	$head[$h][2] = 'bar';
	$h++;

	$numterminals = max(1, getDolGlobalInt('FLUXPOS_NUM_TERMINALS', 1));
	for ($i = 1; $i <= $numterminals; $i++) {
		$label = getDolGlobalString('FLUXPOS_TERMINAL_NAME_'.$i, $langs->trans("TerminalName", $i));
		if (!fluxposTerminalIsEnabled($i)) {
			// A disabled terminal is greyed out but still listed, so it can be enabled again
			$label = '<span class="opacitymedium">'.$label.' ('.$langs->trans("Disabled").')</span>';
		}
		$head[$h][0] = dol_buildpath('/fluxpos/admin/terminal.php', 1).'?terminal='.$i;
		$head[$h][1] = $label;
		$head[$h][2] = 'terminal'.$i;
		$h++;
	}

	$head[$h][0] = dol_buildpath('/fluxpos/admin/audit.php', 1);
	$head[$h][1] = $langs->trans("FluxPosAuditLog");
	$head[$h][2] = 'audit';
	$h++;

	/*
	$head[$h][0] = dol_buildpath('/fluxpos/admin/other.php', 1);
	$head[$h][1] = $langs->trans("About");
	$head[$h][2] = 'other';
	$h++;
	*/

	complete_head_from_modules($conf, $langs, null, $head, $h, 'fluxpos_admin');

	complete_head_from_modules($conf, $langs, null, $head, $h, 'fluxpos_admin', 'remove');

	return $head;
}

/**
 * Tell if a FluxPos terminal can be used.
 *
 * A terminal is enabled by default: the constant is only recorded when the terminal is
 * explicitly disabled, so existing setups keep all their terminals available.
 * Disabling a terminal only hides it from the terminal selection: its past invoices
 * and its reference counter are left untouched.
 *
 * @param	int		$terminal	Terminal number (1 to FLUXPOS_NUM_TERMINALS)
 * @return	bool				True if the terminal can be used
 */
function fluxposTerminalIsEnabled($terminal)
{
	return !getDolGlobalInt('FLUXPOS_TERMINAL_DISABLED_'.((int) $terminal));
}

/**
 * Return the list of the FluxPos terminals that can be used.
 *
 * @return	int[]	Array of terminal numbers that are not disabled
 */
function fluxposEnabledTerminals()
{
	$result = array();
	$numterminals = max(1, getDolGlobalInt('FLUXPOS_NUM_TERMINALS', 1));
	for ($i = 1; $i <= $numterminals; $i++) {
		if (fluxposTerminalIsEnabled($i)) {
			$result[] = $i;
		}
	}
	return $result;
}

/**
 * Receipt or invoice: the point of sale (module_source) to store on a FluxPos sale, same rule as the webshop.
 * - customer WITHOUT VAT number: 'takepos' = receipt. Dolibarr core numbers 'takepos' sales with the
 *   TakePOS numbering module and mask (TakePOS setup), on the till and in the back office.
 * - customer WITH VAT number: 'fluxpos' = invoice. Dolibarr core uses the normal invoice numbering (Peppol).
 *
 * @param	DoliDB	$db		Database handler
 * @param	int		$socid	Customer of the sale
 * @return	string			'takepos' or 'fluxpos'
 */
function fluxposSaleSource($db, $socid)
{
	$socid = (int) $socid;
	if ($socid > 0) {
		$resql = $db->query("SELECT tva_intra FROM ".MAIN_DB_PREFIX."societe WHERE rowid = ".$socid);
		if ($resql && ($obj = $db->fetch_object($resql)) && trim((string) $obj->tva_intra) !== '') {
			return 'fluxpos';
		}
	}

	return 'takepos';
}

/**
 * Put the receipt/invoice rule right on a draft sale just before it is validated
 * (its customer may have changed since the sale was created).
 *
 * @param	DoliDB	$db			Database handler
 * @param	Facture	$invoice	Draft sale
 * @return	void
 */
function fluxposApplySaleSource($db, $invoice)
{
	if ((int) $invoice->status != Facture::STATUS_DRAFT || !in_array($invoice->module_source, array('fluxpos', 'takepos'))) {
		return;
	}
	$source = fluxposSaleSource($db, $invoice->socid);
	// 1.8.23: make the decision visible in the action log (also when nothing changes):
	// the entry shows the customer of the draft, whether a VAT number was found and
	// which point of sale (receipt numbering or invoice numbering) the number will use
	$auditvat = '';
	if ((int) $invoice->socid > 0) {
		$resqlvat = $db->query("SELECT tva_intra FROM ".MAIN_DB_PREFIX."societe WHERE rowid = ".((int) $invoice->socid));
		if ($resqlvat && ($objvat = $db->fetch_object($resqlvat))) {
			$auditvat = trim((string) $objvat->tva_intra);
		}
	}
	if (function_exists('fluxposLogAction')) {
		fluxposLogAction('source', (int) $invoice->id, 'customer '.((int) $invoice->socid).', vat '.($auditvat != '' ? 'yes' : 'no').', source '.$source.($source != $invoice->module_source ? ' (was '.$invoice->module_source.')' : ''));
	}
	if ($source != $invoice->module_source) {
		$db->query("UPDATE ".MAIN_DB_PREFIX."facture SET module_source = '".$db->escape($source)."' WHERE rowid = ".((int) $invoice->id));
		dol_syslog(__FUNCTION__." sale ".$invoice->id." customer ".$invoice->socid." point of sale ".$invoice->module_source." -> ".$source, LOG_DEBUG);
		$invoice->module_source = $source;
	}
}

/**
 * The FluxPos numbering setup is the one to edit: copy it into the TakePOS numbering constants.
 * Dolibarr core numbers every 'takepos' sale (FluxPos receipts, webshop receipts, back-office validation) with
 * TAKEPOS_REF_ADDON and TAKEPOS_REF_UNIVERSAL_MASK, so copying them makes the FluxPos setting win everywhere.
 * Nothing is copied while no FluxPos numbering module was chosen, and an empty mask never overwrites the TakePOS one.
 *
 * @param	DoliDB	$db		Database handler
 * @return	int				1 copied, 0 nothing to copy, -1 error
 */
function fluxposCopyNumberingToTakePOS($db)
{
	global $conf;

	$addon = getDolGlobalString('FLUXPOS_REF_ADDON');
	if (!preg_match('/^mod_(?:fluxpos|takepos)_ref_(\w+)$/', $addon, $reg)) {
		return 0;
	}
	$target = 'mod_takepos_ref_'.$reg[1];
	if (!file_exists(DOL_DOCUMENT_ROOT.'/core/modules/takepos/'.$target.'.php')) {
		dol_syslog(__FUNCTION__." no TakePOS numbering module ".$target." in Dolibarr core", LOG_WARNING);
		return -1;
	}
	if ($reg[1] == 'universal') {
		$mask = getDolGlobalString('FLUXPOS_REF_UNIVERSAL_MASK');
		if ($mask === '') {
			return 0;
		}
		dolibarr_set_const($db, 'TAKEPOS_REF_UNIVERSAL_MASK', $mask, 'chaine', 0, '', $conf->entity);
	}
	dolibarr_set_const($db, 'TAKEPOS_REF_ADDON', $target, 'chaine', 0, '', $conf->entity);
	dol_syslog(__FUNCTION__." TAKEPOS_REF_ADDON = ".$target.($reg[1] == 'universal' ? ", mask ".getDolGlobalString('FLUXPOS_REF_UNIVERSAL_MASK') : ''), LOG_INFO);

	return 1;
}

/**
 * 1.8.21: record an action on a receipt (who did what): creation, payment, refund,
 * emptied cart, transfer between terminals. Shown in admin/audit.php (the Action log
 * tab of the module setup). Best effort: a logging problem never breaks the sale
 * flow, and the table is created on the fly when it is missing, so the log also
 * works right after a plain file update without reactivating the module.
 *
 * @param  string $action    Action code: create, empty, pay, refund, transfer
 * @param  int    $fkfacture Id of the receipt (0 when it does not exist anymore)
 * @param  string $details   Free details (ref, payment mode, ...)
 * @return void
 */
function fluxposLogAction($action, $fkfacture = 0, $details = '')
{
	global $conf, $db, $user;

	$terminal = '';
	if (!empty($_SESSION["fluxposterminal"])) {
		$terminal = (string) (int) $_SESSION["fluxposterminal"];
	}
	$place = GETPOST('place', 'aZ09');

	$sqlInsert = "INSERT INTO ".MAIN_DB_PREFIX."fluxpos_log";
	$sqlInsert .= " (entity, date_creation, fk_user_creat, fk_facture, terminal, place, action, details)";
	$sqlInsert .= " VALUES (".((int) $conf->entity).", '".$db->idate(dol_now())."', ".((int) $user->id).", ".((int) $fkfacture).", '".$db->escape($terminal)."', '".$db->escape($place)."', '".$db->escape($action)."', '".$db->escape(dol_trunc($details, 255))."')";
	$resql = $db->query($sqlInsert);
	if (!$resql) {
		// The module was updated by files only and never reactivated: create the
		// table now (same structure as sql/llx_fluxpos_log.sql) and try once more
		$sqlCreate = "CREATE TABLE IF NOT EXISTS ".MAIN_DB_PREFIX."fluxpos_log (";
		$sqlCreate .= " rowid integer AUTO_INCREMENT PRIMARY KEY,";
		$sqlCreate .= " entity integer DEFAULT 1 NOT NULL,";
		$sqlCreate .= " date_creation datetime NOT NULL,";
		$sqlCreate .= " fk_user_creat integer,";
		$sqlCreate .= " fk_facture integer,";
		$sqlCreate .= " terminal varchar(16),";
		$sqlCreate .= " place varchar(64),";
		$sqlCreate .= " action varchar(32) NOT NULL,";
		$sqlCreate .= " details varchar(255)";
		$sqlCreate .= ") ENGINE=innodb";
		$db->query($sqlCreate);
		$resql = $db->query($sqlInsert);
	}
	if (!$resql) {
		dol_syslog('fluxposLogAction: cannot log action '.$action.': '.$db->lasterror(), LOG_WARNING);
	}
}
