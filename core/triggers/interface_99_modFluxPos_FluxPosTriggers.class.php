<?php
/* Copyright (C) 2026       FluxPos contributors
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
 * \file    fluxpos/core/triggers/interface_99_modFluxPos_FluxPosTriggers.class.php
 * \ingroup fluxpos
 * \brief   A credit note of a receipt is a receipt too.
 *
 * A receipt is an invoice with point of sale 'takepos' (FluxPos till, webshop customers without VAT number).
 * Dolibarr core numbers 'takepos' invoices with the TakePOS numbering (the receipt mask, set in the FluxPos setup).
 * A credit note made in the back office (or by another module) from such a receipt has no point of sale, so it
 * would get the normal invoice number. On creation of the credit note, it takes the point of sale and terminal of
 * the receipt it credits; its number is given at validation, so it then gets the receipt numbering.
 */

require_once DOL_DOCUMENT_ROOT.'/core/triggers/dolibarrtriggers.class.php';

/**
 *  Triggers of module FluxPos
 */
class InterfaceFluxPosTriggers extends DolibarrTriggers
{
	/**
	 * Constructor
	 *
	 * @param DoliDB $db Database handler
	 */
	public function __construct($db)
	{
		$this->db = $db;

		$this->name = preg_replace('/^Interface/i', '', get_class($this));
		$this->family = "financial";
		$this->description = "FluxPos triggers: a credit note of a receipt is a receipt.";
		$this->version = self::VERSIONS['prod'];
		$this->picto = 'cash-register';
	}

	/**
	 * Function called when a Dolibarr business event is done.
	 *
	 * @param string 		$action 	Event action code
	 * @param CommonObject 	$object 	Object
	 * @param User 			$user 		Object user
	 * @param Translate 	$langs 		Object langs
	 * @param Conf 			$conf 		Object conf
	 * @return int<-1,1>              	Return integer <0 if KO, 0 if no triggered ran, >0 if OK
	 */
	public function runTrigger($action, $object, User $user, Translate $langs, Conf $conf)
	{
		if ($action != 'BILL_CREATE' || !isModEnabled('fluxpos')) {
			return 0;
		}
		if ((int) $object->type != Facture::TYPE_CREDIT_NOTE || empty($object->fk_facture_source) || (string) $object->module_source === 'takepos') {
			return 0;
		}

		$sql = "SELECT module_source, pos_source FROM ".$this->db->prefix()."facture WHERE rowid = ".((int) $object->fk_facture_source);
		$resql = $this->db->query($sql);
		if (!$resql || !($src = $this->db->fetch_object($resql)) || (string) $src->module_source !== 'takepos') {
			return 0;
		}

		$sql = "UPDATE ".$this->db->prefix()."facture SET module_source = 'takepos', pos_source = '".$this->db->escape((string) $src->pos_source)."'";
		$sql .= " WHERE rowid = ".((int) $object->id)." AND fk_statut = ".Facture::STATUS_DRAFT;
		if (!$this->db->query($sql)) {
			$this->error = $this->db->lasterror();
			return -1;
		}
		$object->module_source = 'takepos';
		$object->pos_source = $src->pos_source;
		dol_syslog(__METHOD__." credit note ".$object->id." of receipt ".$object->fk_facture_source.": point of sale takepos, terminal ".$src->pos_source, LOG_DEBUG);

		return 1;
	}
}
