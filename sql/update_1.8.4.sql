-- FluxPos 1.8.4/1.8.5: same rule as the webshop. A sale for a customer WITHOUT VAT number is a receipt:
-- module_source 'takepos', so Dolibarr core numbers it with the TakePOS numbering (TakePOS setup), also when it
-- is validated in the back office. A customer WITH VAT number keeps 'fluxpos' and gets the invoice numbering.
-- Open tickets (drafts) made by older versions are converted. Validated sales are not touched. Safe to run again.
UPDATE llx_facture SET module_source = 'takepos'
WHERE module_source = 'fluxpos' AND fk_statut = 0
AND fk_soc NOT IN (SELECT s.rowid FROM llx_societe as s WHERE s.tva_intra IS NOT NULL AND s.tva_intra <> '');
