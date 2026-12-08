<?php
/* Copyright (C) 2026	FluxPos		<fluxpos@example.com>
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

// This page streams the QR code image uploaded in the FluxPos setup (admin/setup.php).
// The uploaded file is stored in DOL_DATA_ROOT/fluxpos as qrcode.<ext> and this endpoint
// serves it with the right Content-Type, so the setting FLUXPOS_QRCODE_IMAGE can just
// point here (it is set automatically after a successful upload).
// The file is inside the documents directory (not web reachable), so a logged in user
// session is required (no NOLOGIN, unlike genimg/qr.php which is a public scan-to-pay page).

if (!defined('NOREQUIRESOC')) {
	define('NOREQUIRESOC', '1');
}
if (!defined('NOTOKENRENEWAL')) {
	define('NOTOKENRENEWAL', '1');
}
if (!defined('NOREQUIREMENU')) {
	define('NOREQUIREMENU', '1');
}
if (!defined('NOREQUIREHTML')) {
	define('NOREQUIREHTML', '1');
}
if (!defined('NOREQUIREAJAX')) {
	define('NOREQUIREAJAX', '1');
}

require_once __DIR__.'/../mainenv.php'; // Load $user and permissions

/**
 * @var Conf $conf
 * @var DoliDB $db
 */

if (!isModEnabled('fluxpos')) {
	accessforbidden('Module not enabled');
}


/*
 * View
 */

$fluxposQrTypes = array(
	'png' => 'image/png',
	'svg' => 'image/svg+xml',
	'jpg' => 'image/jpeg',
	'jpeg' => 'image/jpeg',
	'gif' => 'image/gif',
	'webp' => 'image/webp'
);

foreach ($fluxposQrTypes as $fluxposQrExt => $fluxposQrContentType) {
	$fluxposQrFile = DOL_DATA_ROOT.'/fluxpos/qrcode.'.$fluxposQrExt;
	if (is_readable($fluxposQrFile)) {
		top_httphead();
		header('Content-Type: '.$fluxposQrContentType);
		header('Content-Length: '.filesize($fluxposQrFile));
		header('Cache-Control: private, max-age=0, must-revalidate');
		readfile($fluxposQrFile);
		exit;
	}
}

http_response_code(404);
top_httphead();
header('Content-Type: text/plain');
print 'No QR code image uploaded';
