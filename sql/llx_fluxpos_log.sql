-- This program is free software: you can redistribute it and/or modify
-- it under the terms of the GNU General Public License as published by
-- the Free Software Foundation, either version 3 of the License, or
-- (at your option) any later version.
--
-- This program is distributed in the hope that it will be useful,
-- but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
-- GNU General Public License for more details.
--
-- You should have received a copy of the GNU General Public License
-- along with this program. If not, see https://www.gnu.org/licenses.


-- 1.8.21: one row per action applied to a receipt (creation, payment, refund,
-- emptied cart, transfer to another terminal), with the user, the terminal and
-- the place. Written by fluxposLogAction() of lib/fluxpos.lib.php, shown in
-- admin/audit.php (the Action log tab of the module setup).
CREATE TABLE llx_fluxpos_log(
    rowid integer AUTO_INCREMENT PRIMARY KEY,
    entity integer DEFAULT 1 NOT NULL,
    date_creation datetime NOT NULL,
    fk_user_creat integer,
    fk_facture integer,
    terminal varchar(16),
    place varchar(64),
    action varchar(32) NOT NULL,
    details varchar(255)
) ENGINE=innodb;
