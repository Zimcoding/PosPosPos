-- FluxPos 1.8.22: same rule as 1.8.4, again. The classic till flow (invoice.php) created
-- every draft with module_source 'fluxpos', so its receipts (customers WITHOUT VAT number)
-- were numbered as invoices on validation. The creation is fixed in PHP; this converts the
-- open drafts made meanwhile. Validated sales are not touched. Safe to run again.
UPDATE llx_facture SET module_source = 'takepos'
WHERE module_source = 'fluxpos' AND fk_statut = 0
AND fk_soc NOT IN (SELECT s.rowid FROM llx_societe as s WHERE s.tva_intra IS NOT NULL AND s.tva_intra <> '');
