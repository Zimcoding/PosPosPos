<?php
/* Copyright (C) 2026		Zimcoding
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
 *	\file       htdocs/fluxpos/admin/audit.php
 *	\ingroup    fluxpos
 *	\brief      Action log of the FluxPos receipts: who did what (1.8.21)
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

require_once dol_buildpath('/fluxpos/lib/fluxpos.lib.php');

// Security check
if (!$user->admin) {
	accessforbidden();
}

$langs->loadLangs(array("admin", "fluxpos@fluxpos"));

$actionfilter = GETPOST('actionfilter', 'aZ09');
$limit = 500;

llxHeader('', $langs->trans("FluxPosAuditLog"), '', '', 0, 0, '', '', '', 'mod-fluxpos page-admin_audit');

$head = fluxpos_admin_prepare_head();
print dol_get_fiche_head($head, 'audit', $langs->trans("ModuleSetup", "FluxPos"), -1, 'fluxpos@fluxpos');

print '<span class="opacitymedium">'.$langs->trans("FluxPosAuditLogDesc").'</span><br><br>';

/*
 * Filter on the action
 */

$actions = array(
	'' => '-',
	'create' => $langs->trans("FluxPosAuditActionCreate"),
	'pay' => $langs->trans("FluxPosAuditActionPay"),
	'refund' => $langs->trans("FluxPosAuditActionRefund"),
	'empty' => $langs->trans("FluxPosAuditActionEmpty"),
	'transfer' => $langs->trans("FluxPosAuditActionTransfer"),
	'source' => $langs->trans("FluxPosAuditActionSource"),
);

print '<form method="GET" action="'.$_SERVER["PHP_SELF"].'">';
print '<input type="hidden" name="token" value="'.newToken().'">';
print '<span class="paddingrightonly">'.$langs->trans("Filter").'</span>';
print '<select name="actionfilter" class="flat minwidth200">';
foreach ($actions as $key => $label) {
	print '<option value="'.$key.'"'.($key == $actionfilter ? ' selected' : '').'>'.$label.'</option>';
}
print '</select>';
print ' <button type="submit" class="button smallpaddingimp">'.$langs->trans("Refresh").'</button>';
print '</form>';
print '<br>';

/*
 * The log
 */

$sql = "SELECT l.rowid, l.date_creation, l.fk_user_creat, l.fk_facture, l.terminal, l.place, l.action, l.details, u.login, u.lastname, u.firstname, f.ref as facref";
$sql .= " FROM ".MAIN_DB_PREFIX."fluxpos_log as l";
$sql .= " LEFT JOIN ".MAIN_DB_PREFIX."user as u ON u.rowid = l.fk_user_creat";
$sql .= " LEFT JOIN ".MAIN_DB_PREFIX."facture as f ON f.rowid = l.fk_facture";
$sql .= " WHERE l.entity = ".((int) $conf->entity);
if ($actionfilter != '') {
	$sql .= " AND l.action = '".$db->escape($actionfilter)."'";
}
$sql .= " ORDER BY l.rowid DESC";
$sql .= " LIMIT ".((int) $limit);

$resql = $db->query($sql);
if ($resql) {
	print '<div class="div-table-responsive">';
	print '<table class="noborder centpercent">';
	print '<tr class="liste_titre">';
	print '<th class="left">'.$langs->trans("Date").'</th>';
	print '<th class="left">'.$langs->trans("FluxPosAuditUser").'</th>';
	print '<th class="left">'.$langs->trans("FluxPosAuditAction").'</th>';
	print '<th class="left">'.$langs->trans("FluxPosAuditTerminal").'</th>';
	print '<th class="left">'.$langs->trans("FluxPosAuditPlace").'</th>';
	print '<th class="left">'.$langs->trans("FluxPosAuditReceipt").'</th>';
	print '<th class="left">'.$langs->trans("FluxPosAuditDetails").'</th>';
	print '</tr>';

	$nb = 0;
	while (($obj = $db->fetch_object($resql)) && $nb < $limit) {
		$nb++;
		$audituser = '';
		if ($obj->login != '') {
			$audituser = $obj->login;
			if ($obj->firstname != '' || $obj->lastname != '') {
				$audituser .= ' ('.trim($obj->firstname.' '.$obj->lastname).')';
			}
		}

		print '<tr class="oddeven">';
		print '<td>'.dol_print_date($db->jdate($obj->date_creation), 'dayhour').'</td>';
		print '<td>'.dol_escape_htmltag($audituser).'</td>';
		print '<td>'.(isset($actions[$obj->action]) ? $actions[$obj->action] : dol_escape_htmltag($obj->action)).'</td>';
		print '<td>'.($obj->terminal != '' ? dol_escape_htmltag(getDolGlobalString('FLUXPOS_TERMINAL_NAME_'.$obj->terminal, $langs->trans("TerminalName", (int) $obj->terminal))) : '').'</td>';
		print '<td>'.dol_escape_htmltag((string) $obj->place).'</td>';
		print '<td>';
		if ($obj->facref != '') {
			print '<a href="'.DOL_URL_ROOT.'/compta/facture/card.php?id='.((int) $obj->fk_facture).'">'.dol_escape_htmltag($obj->facref).'</a>';
		}
		print '</td>';
		print '<td>'.dol_escape_htmltag((string) $obj->details).'</td>';
		print '</tr>';
	}

	if ($nb == 0) {
		print '<tr class="oddeven"><td colspan="7"><span class="opacitymedium">'.$langs->trans("FluxPosAuditNoEntries").'</span></td></tr>';
	}

	print '</table>';
	print '</div>';
	$db->free($resql);
} else {
	dol_print_error($db);
}

print dol_get_fiche_end();

llxFooter();

$db->close();
