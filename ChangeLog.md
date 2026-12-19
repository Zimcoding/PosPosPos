## 1.8.23

- New (**the receipt/invoice decision is logged**): every time a sale is about to be numbered, the decision (receipt = TakePOS numbering, or invoice = invoice numbering) is written to the Action log as a **"Receipt or invoice decided"** entry with the customer of the draft, whether a VAT number was found on that customer, the decision itself and the point of sale it had before. The **Receipt created** entries now also show the chosen source and the customer. This makes a wrong numbering diagnosable from the Action log tab alone: it shows whether the draft still carried another customer (the terminal default) or whether the sale reached the numbering as an invoice.
- Service worker cache renewed (`fluxpos-offline-v37`).
- Module version 1.8.23.

## 1.8.22

- Fix (**the till made invoices instead of receipts**): the classic till flow (invoice.php) created every sale with point of sale 'fluxpos' and never corrected it, so a sale for a customer **without** VAT number was numbered with the invoice numbering on validation instead of the receipt numbering - it became an invoice instead of a bon. The sync path already applied the receipt/invoice rule; now the till does the same: the rule (customer **with** VAT number = invoice, **without** = receipt) is applied when the draft is created, again just before the number is given (both validation paths), and on credit notes created on the till (the module trigger stays as the backstop for credit notes made in the back office). Open drafts made meanwhile are converted by `sql/update_1.8.22.sql` (same rule as `update_1.8.4.sql`, safe to run again, validated sales are not touched).
- Service worker cache renewed (`fluxpos-offline-v36`).
- Module version 1.8.22.

## 1.8.21

- New (**action log: who did what on the receipts**): the module now records the actions applied to a receipt - **created**, **payment taken**, **refund**, **emptied** and **transferred to another terminal** - with the user, the terminal, the place, the moment and free details (ref, payment mode, old/new terminal). The new table `llx_fluxpos_log` is created when the module is activated, and also on the fly after a plain file update; logging is best effort and can never block a sale. The entries are shown in the new **Action log** tab of the module setup (admins), filterable by action, each receipt linked to its invoice card. Note: the user is the Dolibarr login of the terminal - if all terminals share one login, the terminal column tells the sessions apart.
- Service worker cache renewed (`fluxpos-offline-v35`).
- Module version 1.8.21.

## 1.8.20

- Fix (**the terminal name in the transfer popup was shown as PHP code**): the popup asked "Transfer the open receipt to .dol_escape_js($fluxposTerminalName).?" for every terminal except the first - a missing closing quote in the button line of the terminal popup left the concatenation inside the string, so the function was printed literally instead of called. The real terminal name is now passed to FluxPosAskTransfer() again.
- Service worker cache renewed (`fluxpos-offline-v34`).
- Module version 1.8.20.

## 1.8.19

- New (**compact header on narrow screens**): the dark top bar no longer wraps into two or three rows on a phone. Below 768px it is forced into a single row: the **search field collapses into a magnifying glass** (tapping it opens the field as an overlay over the bar, tapping again closes it), and the **parallel sales strip, the backoffice home link and the user dropdown move under a hamburger menu** (top right). On wider screens everything stays where it was. The location name is truncated with an ellipsis instead of pushing the bar into another line, and the date is dropped first on narrow screens.
- Service worker cache renewed (`fluxpos-offline-v33`).
- Module version 1.8.19.

## 1.8.18

- New (**transfer an open receipt to the other terminal**): when a receipt is open on the current terminal and another terminal is selected, a popup asks **"Transfer the open receipt to <terminal>?"** with two answers: **Transfer and switch** (the open draft of the place moves to the new terminal - customer, lines, discounts, everything: the sale continues there) or **Switch without transferring** (the receipt stays on the old terminal, like before). Terminals without an open receipt switch directly, without a question. If the same place is already in use on the target terminal, the receipt lands on the first free place there. Only the open receipt of the place is checked: a purely offline pending cart (never synced) stays on its terminal, and while offline the switch is direct.
- Service worker cache renewed (`fluxpos-offline-v32`).
- Module version 1.8.18.

## 1.8.17

- Fix (**the 1.8.16 app shell targeted the wrong element**): the 1.8.16 shell rules used direct-child selectors of the body, but the markup has the header AND the POS area (`.posmain`) wrapped together inside a `<div class="container">` that only closes after the POS area - so the shell never applied to `.posmain`. Worse, the container itself was made a non-shrinkable flex item, so the whole frame grew to its content height: the POS became larger than the screen (bottom clipped) and the tabs slid under the banner. The shell now lives on `.container` (flex column of the exact viewport height, mirrored in the inline critical layout and in `pos11.css.php`): the header takes its natural height and `.posmain` takes exactly the rest. The container also can never scroll or add padding of its own anymore.
- Service worker cache renewed (`fluxpos-offline-v31`).
- Module version 1.8.17.

## 1.8.16

- Fix (**the POS always fits the screen exactly**): the height of the POS was computed as *viewport minus a fixed 50px top bar*. On a phone the dark blue top bar wraps into two rows (the screen is not wide enough for everything), the layout grew ~50px past the viewport, the elements at the bottom of the cart (payment block) were clipped, and after scrolling down to reach them the category tabs at the top were gone. The page is a flex shell now: the top bar takes its natural height (one, two, three rows - whatever it needs) and the POS area takes **exactly the rest of the screen**, so the cart footer is always reachable and the category tabs never scroll away. The same fix protects narrow desktop windows where the top bar also wraps.
- Service worker cache renewed (`fluxpos-offline-v30`).
- Module version 1.8.16.

## 1.8.15

- Fix (**QR popup centered and adapted to the screen**): the QR code popup of the cart footer was small on a phone (40% width, 200px minimum) and was cut off at the bottom of a normal 16:9 screen (the top margin is a percentage of the screen **width** - on a wide screen it pushed the popup down, and the square QR image made it taller than the viewport). The popup is centered both ways now and sizes itself to the screen: almost the whole width on a phone, capped by the height on wide screens so it always fits. The QR image on the payment screen (Reported payment) is bigger too, especially on a phone.
- Service worker cache renewed (`fluxpos-offline-v29`).
- Module version 1.8.15.

## 1.8.14

- Fix (**the tile size buttons no longer crowd the category tabs**, issue #52): the S/M/L tile density control left the tab row - on a phone it took a big bite out of the space available for the category tabs. It moved into the **More actions popup** (the **...** button of the cart footer): two taps away, but never in the way.
- New (**tile size as a terminal setting**): the default tile size (S / M / L) is a per terminal setting on the page of each terminal (**FluxPos - Terminals**); empty falls back to the global constant `FLUXPOS_TILE_SIZE` (default M). The S/M/L buttons in the More actions popup still work: that choice is remembered in the browser of the device and wins over the setting.
- The highlighted tile size button now follows the remembered device choice (before, the highlight only followed the setting until a button was clicked again).
- Service worker cache renewed (`fluxpos-offline-v28`).
- Module version 1.8.14.

## 1.8.13

- Fix (**blank screen when saving the QR image upload**): the save of the setup form died with a fatal error when a QR image was uploaded - `files.lib.php` (where `dol_mkdir`, `dol_delete_file` and `dol_move_uploaded_file` live) is not loaded by the Dolibarr environment by default and was never included by the setup page. It is required now.
- Service worker cache renewed (`fluxpos-offline-v27`).
- Module version 1.8.13.

## 1.8.12

- New (**QR code per terminal**): the payment modes that show the QR code can be set per terminal now. The setting moved to the page of each terminal (**FluxPos - Terminals**) as a dropdown of the payment modes of the database (replaces the typed comma-separated list in the setup). A list saved on a terminal applies to that terminal only; an empty list on a terminal falls back to the list of the general setup, which is also a dropdown now.
- New (**uploadable QR code image**): the QR image does not need a URL or an FTP upload anymore - a file (SVG, PNG, JPG, GIF or WEBP) can be uploaded in the setup. It is stored with the documents of Dolibarr (`DOL_DATA_ROOT/fluxpos/qrcode.<ext>`) and served by the new `genimg/qrcode.php` endpoint (logged in users only, like the other genimg pages); the `QR code image` setting is filled automatically after a successful upload.
- Service worker cache renewed (`fluxpos-offline-v26`).
- Module version 1.8.12.

# CHANGELOG FLUXPOS FOR [DOLIBARR ERP CRM](https://www.dolibarr.org)

## 1.8.11

- New (**delete a cart line from the line-edit popup**): the popup that opens when a cart line is tapped (its quantity, price, discount or the line itself) has a **Delete** key now - one tap and the line is gone. No trash button on every line of the cart, so nothing can be deleted by accident. In the offline cart the line goes away by operation (the `remove` line operation already existed, it is just reachable now) and in the online cart the same request as the old trash key of the numberpad is sent. A pending line of the offline cart (not on the server yet, it cannot open the popup) keeps a small trash after its steppers.
- Service worker cache renewed (`fluxpos-offline-v25`).
- Module version 1.8.11.

## 1.8.10

- New (**QR code on payment**): two new settings. **QR code on payment**: a comma-separated list of payment mode codes (e.g. `CB`, `QRI`) - clicking such a payment mode (cart footer button or a button on the payment screen) first shows a fixed QR code for the customer to scan and pay with his banking app; the payment is only recorded after the operator confirms (Validate). **QR code image**: the fixed SVG or PNG file to show - a full URL, an absolute path, or a file name relative to the FluxPos module directory (e.g. `myqr.png` uploaded next to the module files). Leave the list empty to disable. Works online and in the offline flow (the payment is booked as usual after confirmation).
- Service worker cache renewed (`fluxpos-offline-v24`).
- Module version 1.8.10.

## 1.8.9

- New (**the receipt of a delayed payment can be mailed**): with the "Reported" (delayed payment) button the invoice is validated without being paid, so it stays in status VALIDATED and the receipt screen showed no buttons at all - the "Send Ticket" button only appeared for fully paid (CLOSED) receipts. The "Send Ticket" button now also shows on the receipt screen of a validated but unpaid invoice (behind the existing `FLUXPOS_EMAIL_TEMPLATE_INVOICE` setup), so a customer who pays later can still receive the receipt by mail. Fully paid receipts behave exactly as before. `receipt.php` already renders a validated unpaid ticket correctly (with the "TEMPORARY RECEIPT" mention).
- Service worker cache renewed (`fluxpos-offline-v23`).
- Module version 1.8.9.

## 1.8.8

- Fix (**the "..." button of the cart footer did nothing on mobile**): the popup with the other actions (`#ModalActions`) was rendered **inside** `.posleft`, and on the cart step of the mobile layout `.posleft` is `display: none` - a modal inside a hidden element can never be shown, so tapping "..." on a phone (or tablet below 1024px) did nothing. The same was true for the **line-edit popup** (`#ModalLineEdit`) that opens when a cart line is tapped. Both modals now live outside the product/cart columns (directly in the body, like the other modals of the screen), where `position: fixed` works on every step. On desktop nothing changes.
- The two popups take almost the whole width on a phone now (40% of a phone screen left three cramped buttons).
- Service worker cache renewed (`fluxpos-offline-v22`; the activate handler deletes every older cache, so terminals on v14-v21 renew cleanly).
- Module version 1.8.8.

## 1.8.7

- New (**a credit note of a receipt is a receipt**): trigger `BILL_CREATE` (new `core/triggers/interface_99_modFluxPos_FluxPosTriggers.class.php`, module part triggers enabled): a credit note made from a receipt (point of sale `takepos`), in the back office or by another module (e.g. webshop refunds), takes the point of sale and terminal of that receipt. Its number is given at validation, so it gets the receipt numbering (TakePOS mask) instead of the invoice numbering. Credit notes of invoices (customers with VAT number) are not touched. **Disable and enable the module** after the upload so the trigger is registered.
- Service worker cache renewed (`fluxpos-offline-v21`).
- Module version 1.8.7.

## 1.8.6

- New (**the FluxPos numbering setting wins**): the receipt numbering is set in the FluxPos setup again. Choosing a numbering module or saving the mask there copies it into the TakePOS numbering constants that Dolibarr core uses for every receipt (`TAKEPOS_REF_ADDON`, `TAKEPOS_REF_UNIVERSAL_MASK`): FluxPos receipts, webshop receipts and back-office validation all follow it. `mod_fluxpos_ref_simple` maps to `mod_takepos_ref_simple`, `mod_fluxpos_ref_universal` to `mod_takepos_ref_universal`. New `fluxposCopyNumberingToTakePOS()` in `lib/fluxpos.lib.php`, also run when the module is enabled.
- Safety: nothing is copied while no FluxPos numbering module was ever chosen, and an empty FluxPos mask never overwrites the TakePOS mask.
- A change made in the TakePOS setup is overwritten at the next save in the FluxPos setup (the setup page says so).
- Service worker cache renewed (`fluxpos-offline-v20`).
- Module version 1.8.6.

## 1.8.5

- New (**receipt or invoice by the customer, same rule as the webshop**): a sale for a customer **without VAT number** is a receipt (`module_source = 'takepos'`, TakePOS numbering); a customer **with VAT number** gets a normal invoice (`module_source = 'fluxpos'`, invoice numbering, e.g. for Peppol). New `fluxposSaleSource()` / `fluxposApplySaleSource()` in `lib/fluxpos.lib.php`. The rule is applied when a sale is created (till, offline sync, split, credit note), when the customer is changed on the till, and once more just before the till validates the sale.
- A sale validated in the **back office** is numbered by what is stored on it: the customer chosen on the till decides. If you change the customer on the invoice card in the back office, the receipt/invoice choice does not follow; set the customer on the till, or change "Point of sale" on the invoice card too.
- `update_1.8.4.sql`: only open tickets of customers without VAT number are converted to `takepos`.
- Service worker cache renewed (`fluxpos-offline-v19`).
- Module version 1.8.5.

## 1.8.4

- Change (**receipt numbers also when a FluxPos sale is validated in the back office**): 1.8.3 only numbered sales paid on the till; a FluxPos invoice validated on the Dolibarr invoice card (e.g. custom products) still got the normal invoice number, because Dolibarr core only uses a POS numbering for `module_source = 'takepos'` and has no hook there. FluxPos sales are now saved with `module_source = 'takepos'` (receipts, credit notes, split tickets, offline sync), so Dolibarr core gives them the **TakePOS numbering module and mask** everywhere: till and back office, one series.
- Removed: the forced FluxPos numbering of 1.8.3 (`fluxposValidate()`); FluxPos calls `validate()` as before. The FluxPos numbering modules in the FluxPos setup are no longer used for sales; the setup page says so and links to the TakePOS setup.
- Every check on the point of sale accepts both `fluxpos` (older sales) and `takepos`. Note: FluxPos and TakePOS sales can no longer be told apart by `module_source`; modules that count TakePOS sales (cash control, cash book) now count FluxPos sales too.
- `update_1.8.4.sql`: open tickets (drafts) of older versions are converted to `takepos`; validated sales keep `fluxpos`. **Disable and enable the module after the upload** so the script runs.
- Service worker cache renewed (`fluxpos-offline-v18`).
- Module version 1.8.4.

## 1.8.3

- Fix (**FluxPos sales were numbered as invoices instead of receipts**): Dolibarr core only uses a POS numbering module for invoices with `module_source = 'takepos'` (`Facture::getNextNumRef`); every other invoice, FluxPos sales included, got the normal invoice numbering (`FACTURE_ADDON`). The numbering module chosen in the FluxPos setup (`FLUXPOS_REF_ADDON`, and its mask) was only used for the example on the setup page. FluxPos now computes the number itself with that module and passes it to `validate()` as forced number (new `fluxposValidate()` in `lib/fluxpos.lib.php`), for receipts and credit notes, online (invoice.php) and offline sync (ajax.php). If the numbering module gives no number (for example the universal mask is empty), the sale is refused with "Not configured (FluxPos numbering module)" instead of silently getting an invoice number.
- Note: the active module is the one shown as activated in the FluxPos setup (default "simple", prefix TC). Check it before the first sale after the upgrade.
- Service worker cache renewed (`fluxpos-offline-v17`).
- Module version 1.8.3.

## 1.8.2

- Fix (**in mobile mode the text of the not-selected tab was not visible**): the step navigation took the text color of the theme header ("text of the header menu" - white on a dark header). On the light background of the step navigation that white label disappeared, only the selected tab stayed readable. The step tabs now use fixed readable colors (dark text, the selected tab on a light grey background), independent of the theme; the same colors are also in the critical inline layout, so an old stylesheet copy cannot bring the problem back.
- Fix (**the amount of the cart was shown several times, with the euro sign alternately in front and behind**): on the cart step of the mobile layout the total existed three times (in the step navigation, in the header of the cart table and in the sticky footer), and the local renderer and the server fragment disagreed about the position of the currency symbol - the locale of the browser (via `Intl.NumberFormat`) puts `€` in front for some languages while the server puts it behind for others, so the amounts jumped from side to side on every re-render. Now:
  - the offline renderer formats amounts exactly like the `price()` function of the server (same symbol position, same decimal and thousand separators; index.php sends them from the language of the Dolibarr installation);
  - on the mobile cart step, the amount shows **once**, in the sticky footer of the cart - the copies in the step navigation and in the header of the cart table are hidden there (the summary in the step navigation keeps showing on the products step).
- Module version 1.8.2.

## 1.8.1

- Fix (**the cart shifted up and down on every product added**): the synchronization status pill above the cart existed only while it had a message ("1 order waiting" while a tap was being confirmed, gone again a second later) - its appearance and disappearance moved the whole cart. The pill now exists always with its height reserved: idle it is invisible, offline red, pending orange, and the cart no longer moves.
- Fix (**products without an image were re-requested on every product added**): the thumbnails of a cart line ask the server for the product image, but a product without an image has no answer to give - and every render of the ticket (every addition) repeated the request. A failed image is now remembered in the session (tab) and its request is not repeated; a product that got an image during the session asks for it again on the next ticket of the session (or in a new tab).
- Fix (**the deposit lines of Deposito were shown above the drinks**): the cart shows the newest line first (newest line at the top, like the server screen reversed), and the automatic deposit lines, written by the triggers of Deposito after the drink lines, were therefore at the top of the ticket. They now always print at the **bottom**, after the products (like on a deposit receipt).
- New (**payment footer of the custom layout like the default mode**): with `FLUXPOS_PAYMENT_BLOCK<term>` configured, all buttons used to share one small row. Now the payment items (`pay`, `paymodes`) render as the **large payment grid** of the default mode (2 columns, big buttons) and the other items (`new`, `freezone`, `direct`, `print`, `actions`) as the **small row** below or above them; the configured order is kept (buttons are grouped into consecutive runs of payment and quick items).
- Module version 1.8.1.

## 1.8.0

- New (**shared open tickets, two-way synchronization by operations**): the open ticket of a place can be handled from several devices (devices that share tickets use the same terminal number). The terminal no longer sends copies of its cart: every tap, +/-, quantity pad or removal is an **operation** with a unique id, kept in an outbox per ticket and applied **once** by the new endpoint `applyOps`, which answers the full ticket. Operations are changes, so the changes of several devices on one ticket add up instead of overwriting each other. The screen always shows the last state of the server with the operations not confirmed yet on top of it, so a tap made while a request is on its way can no longer disappear. Other devices read the ticket every 4 seconds through the new endpoint `getTicket` (it answers "unchanged" while nothing changed). Changes made by the screens of the server (payment popup, discount, free line, price or discount pad, customer) are read back after every fragment of invoice.php.
- New (**pay offline, also a ticket that is on the server**): offline, the ticket becomes a sale with its own id (booked exactly once, as before). The sale carries the operations the server had not confirmed yet: at booking, the server applies the ones it had not applied (once, by their ids), then takes the sold quantities off the ticket product by product - what another device added meanwhile stays open. A ticket left empty is removed. The till is no longer blocked when the connection drops before the customer pays, and an offline payment never waits for a sending in progress.
- Lines already sent to the kitchen or bar printer are ordinary lines of the ticket (charged and booked offline too); a new tap of that product starts a new line, as on the server.
- The offline payment asks and books the products and their deposits; free lines and discount lines stay on the ticket (the cashier is asked first).
- New (**sales to check**): an offline sale is marked to check (`llx_fluxpos_sale.status` = 1 with a note) when its ticket was already closed elsewhere (possibly paid twice) or when the booked total differs from the total the terminal charged.
- Change (**Deposito**): the automatic deposit lines (`deposito_auto` > 0) are written by the Deposito triggers on the server only; the catalog carries the deposit data of every drink, so the terminal shows the deposit lines of the operations not confirmed yet. A deposit product sold by hand (a crate, a deposit alone) is an ordinary line. Returned empties are counted as a positive number on the terminal and kept negative by Deposito.
- A change of a line that is gone on the server (removed or paid on another device) never reopens the ticket; a direct payment no longer draws the old ticket over the receipt; changes made by version 1.7 and not sent yet are kept at the upgrade.
- Removed: the set mode, sending the whole cart, reading the cart back from the screen (adoption, snapshots) and the mirror rows for deposit lines.
- Fix: a terminal without tables (place "0") was refused by the synchronization ("Bad request").
- Fix (security): the place sent by a terminal is cleaned before it is used in a reference or in SQL.
- Fix: when a ticket has the same product on two lines, a change goes to one line and never doubles the other.
- New tables `llx_fluxpos_op`; new columns `status` and `note` on `llx_fluxpos_sale` (update_1.8.0.sql).

**After updating:** disable and enable the module once, so the new table and columns are created. Until then the changes of the terminals stay in their outbox.

**Known limits:** offline, the price or discount of a line cannot be changed (the quantity can); free lines and discount lines of a ticket cannot be booked by an offline sale (they stay on the ticket, the cashier is asked first); invoice date, payment date and the cash closing check use the moment of synchronization.

- Module version 1.8.0.

## 1.7.1

- Fix (**products captured offline disappeared from the view when the connection came back**): the `online` event reloaded the order fragment of the server after every recovery attempt, even when the local cart had just been re-sent and the server did not hold it yet (or the send failed) - the ticket on the screen was replaced by the stale order of the server, then the captured products "reappeared" when a payment forced their synchronization again. Worse, after that reload every new product disappeared a second later and the cart cleared: the refresh was followed by a new render cycle whose push erased the lines. Both are gone: after a recovery the terminal now only reloads the server fragment when its own cart is empty, and the set semantics are **stricter** - set mode (lines removed, quantities lowered) is only used once the server has answered the exact content of the cart (its answer mirrors the line ids and prices back); a cart adopted from a screen or from a snapshot of the order merges additively first, so a stale image of the order can never erase the lines on the server. The order of the capture is also corrected: the lines currently displayed on the screen (their freshest image) are adopted before the cached snapshot.
- Fix (**deposit lines of the Deposito module are added automatically to the ticket now**): the deposit lines are written on the draft by the triggers of the Deposito module (a deposit line per sold drink, plus its returned empties), so they were never in the capture of the terminal - and the set semantics of the unified flow then deleted them from the draft again on every synchronization. Two changes: the set reconciliation never deletes a line whose product is a deposit product of Deposito (its quantity follows the drink lines exactly through the triggers of that module), and the answer of every synchronization returns the **label** of every line so lines the terminal did not capture itself are **mirrored into the local cart** and displayed in the ticket like any other line (marked as server-owned: no +/- steppers, quantities never sent back - the server owns them). The ticket of the terminal and the draft of the place now show the same lines and the same total, the deposit charges included.
- Fix (**the noisy information texts in the cart are gone**): the cart showed up to five explanatory paragraphs (order adopted, order synchronized in background, order stored offline, empty-cart hint, Deposito note, last-sale note). The ticket is now only the ticket: same lines, same total as the server. The connection state stays visible in the status pill of the top bar; the stored-offline note remains only while a validated sale is still waiting offline. If the terminal still shows stray text in the cart, please send the screenshot again.
- Module version 1.7.1.

## 1.7.0

- New (**offline and online are one flow - the local cart is always the ticket, online it is synchronized instantly**): the split between the online flow (the server fragment rendered by invoice.php) and the offline flow (the local cart of the terminal) is gone. There is no mode switching and no cart switching anymore: **every** tap and every quantity change goes into the single local cart of the place (IndexedDB), exactly the same offline and online. When the terminal is online, each change is pushed to the server draft **immediately** (debounced, and every push answers with the exact line ids, quantities and totals of the server order, so the local cart mirrors the server draft down to the line); when the terminal is offline, the same cart stays local and the existing background sync replays it when the connection is back - the flow after the network is lost or restored does not change at all.
  - The cart is pushed in **set semantics** whenever it mirrors the full server order (after an adoption or a first successful sync): products removed from the cart are removed from the draft, quantities are set exactly (also lowered). A cart that was captured fresh without the order of the screen is still pushed additively, so server lines can never be wiped by a partial capture. Manual lines, free lines, supplement lines and deposito lines on the server are never touched by either reconciliation.
  - Every server-driven change of the ticket (line edited on the server via the popup pads, discount, invoice-level changes, refresh) is read back into the local cart (`replaceCartFromScreen`), so the cart and the screen cannot diverge.
  - Payments (cash, cheque, credit card, More) wait for the pending synchronization before they open: the payment screens always read a draft that matches what the user sees. `New` and a completed payment clear the local cart as well as the server order. Reducing a quantity below the server value and removing lines are therefore representable at last - the raise-only restriction of the adopted lines is lifted.
  - The popup line pads (per-line quantity, price, discount, weighing) require a line that exists on the server; a line not synchronized yet closes the pad with a note instead of sending a bogus line id.
  - Offline: unchanged behavior - an order registered on the server still cannot be paid offline (it would be paid twice), the alert says so.
- Module version 1.7.0.

## 1.6.2

- Fix (**a product tapped while offline was refused, still adding nothing**): a tap could only become a line of the local cart when the product was found in the catalog that the terminal cached while online. When that cache was missing, incomplete or stored under another third party of the screen, every tap hit the only remaining hard dependency of the offline flow and was refused with the "not in the catalog cached" alert. A tap now never depends on that cache: the label and the price are read **from the product tile that was tapped** (the same tile the user sees, formatted amount parsed by a tolerant separator parser that understands both the European and the US formatting). The cached catalog stays the primary source (it holds the better reference and label data), the tile is the fallback - the tap is captured in every case, since the background merge only sends the product id and the quantity anyway (the server recalcutes its own lines and prices). The refusal alert now only happens when truly nothing about the product can be read at all. The amount parser is extracted as the shared helper `FluxPosOffline.parseAmountText()` (also used by the adopted-from-screen parser).
- Module version 1.6.2.

## 1.6.1

- Fix (**price badge of the product tiles**: white text on a white background, unreadable): the badge is the only rule of the stylesheet that read the theme colors **without a fallback** (`var(--colorbackhmenu1)` / `var(--colortextbackhmenu)`). When the theme variables are not defined on the screen, the background became transparent and the text inherited the tile color - on the white tile that is invisible or unreadable (compare: the badge showed blue, then plain black price text, then white-on-white depending on the context). The badge now falls back to the Dolibarr blue with white text, like every other rule of this stylesheet.
- Fix (**prices overflow to the side, clipped invisibly**): the total of a cart line fell behind the right edge of the cart column - the columns of the line table (product thumbnail, +/- steppers, quantities, total) are wider than a 300-460px cart column or a phone screen together, and the wrapper that should turn that into a scrollbar (`.div-table-responsive-no-min`, a Dolibarr core rule) is not always loaded on this screen, so the pane clipped it silently. Fix on three levels:
  - the line columns inside the cart column are compacted (28px thumbnails, 22px steppers, tighter value and cell paddings, long names wrap instead of widening the table) so the natural table fits the column;
  - the responsive wrapper is defined in this stylesheet too, so an over-wide table scrolls instead of being silently clipped;
  - the price badge of a tile is capped to its tile (the unbreakable price string used to extend the invisible badge box past the tile edge) and goes down to 1.3em on the step-through screens where the tile is half as wide.
- Module version 1.6.1.

## 1.6.0

- New (**offline works like online, in one ticket**): the offline mode no longer forks into a second, "separate" order. Whatever is captured on the terminal while offline - on an empty place or on a place with an order registered on the server - stays one order and is synchronized in the background: as soon as the connection is back, an background sync replays the captured products into the draft invoice of the place on the server (quantities raised to the captured ones, the prices and discounts of the server lines are kept; add lines are added on top), exactly like a ticket built while online. The caller never has to press New or pay twice: captured products flow into the online ticket automatically.
  - The order shown on the screen is adopted into the local cart even when no snapshot of it was cached before the connection dropped: the lines displayed on the screen are read back (product ids, quantities, totals).
  - "New" while offline only discards the order captured on this terminal (nothing unsent is synchronized); the order on the server stays intact and is shown again with its merged lines when the connection is back.
- Fix (**offline cart layout**): the offline cart rendered a table of its own with foreign classes, so the layout of the cart changed as soon as the terminal went offline. It now renders the exact same markup as the online order of the server (same wrapper, same table id and classes, same header columns Disc. / Qty / Total, same line classes, same sticky total): offline and online look and behave the same.
- New (**the line total is the tap target of the unit price**): 1.4.0 removed the Price key from the line-edit popup, which left the unit price of a line without any entry point. The total of each cart line is now tappable like the Qty and Disc. cells and opens the line-edit popup on the price mode (changes the unit price of the line; the discount of the line is already on the Disc. cell). Not shown when line editing is not allowed.

## 1.5.0

- New (**compatible with Deposito, the deposit on returnable packaging module**): a sale that needs no code change was already covered - FluxPos creates its receipts through the standard invoice class, so the Deposito trigger adds the deposit line of every product that names a deposit product, follows the quantities and forces 0% VAT / no discount on deposit and leeggoed lines, and FluxPos receipts are recognised by Deposito from its 0.2.5. Two gaps are closed now:
  - **Returned empties are no longer blocked by the terminal stock guard.** With FLUXPOS_QTY_IN_STOCK enabled, adding or raising a leeggoed product that is not (yet) in stock was refused with "stock is not enough" - although a return puts the empties back INTO stock at validation. Leeggoed products (Deposito field: Leeggoed ticked) are now exempt from that guard on the addline and the merge-into-same-line paths.
  - **The offline cart says what the server will book.** The offline cart lives on the terminal without the deposit lines the server will add, so its total can differ from the booked total (the payment is capped to the booked amount server-side, money is safe). When the Deposito module is enabled, the offline view shows a notice that deposit charges and returned empties are applied server-side.
- New **docs/DEPOSITO.md**: how to run Deposito with FluxPos (products, behaviour at the till, credit notes for empties-only sales, the offline caveat).
- Module version 1.5.0.

## 1.4.0

- Change (**payment mode buttons pay directly by default**): after 1.3.0 the cash/card/check buttons still opened the payment screen popup because the new behaviour was opt-in. Now the default is flipped: **FLUXPOS_PAYMENT_MODE_DIRECT<term> defaults to yes** - the buttons pay the full remaining amount directly with their mode, no popup. Only an explicitly saved "no" opens the payment screen (pad) from those buttons again; the More button always keeps the payment screen as the escape hatch (split payments, other amounts).
- Change (**line-edit popup simplified**): the Qty / Discount popup now carries **only the digits, a backspace and one OK button** - no mode keys (Qty/Price/Disc.) and no trash can anymore. The mode the change applies to comes from the tapped cell (qty, price or line discount); OK applies the typed number with that mode and closes the popup, an empty entry just closes.
- Fix (**small screens**): the mobile step-through Products/Cart tabs now also apply on small tablets and narrow desktop windows - the breakpoint is raised from **767px to 1023px** (also in the inline critical CSS and in the layout force of the browser). Below 1024px one pane is shown at a time with the step navigation, so the running **total is always visible on the products page** and the cart column is always cleanly visible.
- Fix (**cart column width**): the cart column is a bit wider now (a third of the screen, between 300 and 460px, `clamp()` instead of the previous 28% with min/max) and the inline layout-force uses the same value - as a flex-basis set with `clamp()` it can never be squeezed below its minimum nor push the products out of the viewport: no horizontal scrollbar, no column falling off the screen.
- Fix (**product grid on small screens**): the minimum track size of the grid is now `min(tile width, 100%)`, tiles get `min-width:0; overflow:hidden` and long product names wrap/break inside the tile - the last column can no longer clip at the right edge of the products area.
- Module version 1.4.0.

## 1.3.0

- Bug fix (**customer selection**): clicking on a customer in the customer window re-initialised the customer list instead of selecting the customer. Root cause: the rows of the list run the core `societe/list.php` block `action=change`, which is gated on the **takepos** permission - on an install that only runs FluxPos that check fails silently and the iframe just re-renders the list. FluxPos now owns the flow: a capture-phase tap interception on the customer iframe (`FluxPosHookCustomerFrame`, re-attached on every iframe load for search/pagination) forwards the tapped row to the new FluxPos endpoint `ajax.php?action=setcustomer`, which fetches or creates the draft of the place (same creation as invoice.php, with the FluxPos constants), updates its `fk_soc` with a status guard (only a still-open draft can change customer), and the cart is reloaded. The same dead core path was also used by the barcode/search flow (`ChangeThirdparty`) - it is rerouted to the same endpoint. Selecting a customer requires the connection (offline sales keep their customer).
- Bug fix (**line-edit popup mode**): clicking on the discount of a cart line opened the popup with **Qty** as its preset mode. The discount and the qty cells of the cart lines are now individually clickable and open the line-edit popup on the matching mode (disc. → line discount, qty → qty), with the pad pre-synced (the OK state sits on the mode of the tapped cell). The row tap keeps the default qty mode.
- New (**payment mode buttons**): the cash / card / check buttons of the cart footer gave all the same payment screen popup. With the new per-terminal option **FLUXPOS_PAYMENT_MODE_DIRECT<term>** they pay directly with that mode (the full remaining amount, same as the direct cash payment button); the More button keeps the payment screen as the escape hatch (split payments, another amount).
- New (**invoice discount on the Disc. header**): the Disc. header above the cart is now clickable and opens the invoice (total) discount popup, when a still-open draft of the place can be edited.
- New (**free text product accessible**): the FreeZone button moved from the overflow menu to the quick row of the cart footer.
- New (**payment block option**): per-terminal option **FLUXPOS_PAYMENT_BLOCK<term>**: when it holds an item list, the whole cart footer renders as ONE row in that configured order - items: `new`, `freezone`, `direct`, `paymodes`, `pay` (payment screen button), `print`, `actions`. Empty = the default two rows of today (with the freezone quick button added).
- Fix (**qty alignment**): the qty value between the +/- steppers is an aligned, centered value in its own inline box (it sat a little off against the buttons before).
- Module version 1.3.0.

## 1.2.2

- Bug fix (**root cause of the whole stacked-layout saga found**): the container of the POS layout printed its class without a separating space since 1.1.0 - `class="posmainwithhead"` instead of `class="posmain posmainwithhead"`. CSS class selectors match whole tokens, so **every rule that starts with `.posmain` never matched anything**: not in pos11.css.php, not in the inline critical block, not the media queries, and in the JavaScript guards. The page has been rendering itself as plain block stacking (cart below the products) since 1.1.0, and every subsequent stylesheet cache fix was correct but irrelevant: the selectors were dead on arrival. The 1.2.1 self-diagnosis strip exposed it in one go: screen 1920x1083, posleft yes, cartcolumn yes, inline critical css yes - and posmain **missing**, which is impossible for a descendant unless the class token itself is wrong. The markup now prints `posmain posmainwithhead` as two separate tokens.
- Safety: `FluxPosRepairLayout` now also **self-heals** any page that still carries the broken token (adds the `posmain` class when the browser only finds a `[class*="posmain"]` element), so terminals on a stale cached page get the working layout without waiting for a clean reload.
- The diagnosis strip is **slimmed down as promised**: on a healthy desktop screen there is no strip anymore, only a line in the console; the fixed bar appears only when something is actually wrong (and then reports the facts). On a narrow screen the mobile step-through note stays in the console as before. Module version 1.2.2.

## 1.2.1

- Bug fix (decisive attempt): the stacked layout survived even the inline critical CSS (1.1.8) and the mobile step-through (1.2.0). The two-column layout is now **forced with inline element styles** (`display:flex;flex-direction:row;...` with `!important` set directly on `.posmain`, `.posleft` and `.cartcolumn` in the browser itself) - an element style cannot be overridden by any stylesheet copy in any cache, theme or other module, so the stacked result is no longer possible as long as the DOM has the right elements. The force only applies on a screen of 768px or wider and is cleared below 768px (also on resize), so the mobile step-through keeps working.
- New: **self-diagnosis strip** (temporarily, to find what was actually going wrong): a fixed bar on the very top of the viewport reports the facts of this terminal in plain text - viewport size, whether `.posmain` exists, the computed display and flex-direction, the actual children of `.posmain`, presence of the inline critical CSS and the list of the loaded pos stylesheets. It is attached to `document.body` itself, so it also appears on an old or partially served page, where the former guard (banner inside `.cartcolumn`) was silent exactly when things were wrong. Red strip with a clear conclusion when this page turns out not to be the 1.1+ structure at all (old document served); yellow/confirming strip when the two-column layout is active. This strip will be slimmed down again after the cause is confirmed. Module version 1.2.1.

## 1.2.0

- New: **mobile step-through layout** — a narrow screen (browser window under 768 pixels wide, a phone or a zoomed terminal) no longer shows a huge crammed page with the cart full-width at the bottom: the POS is now two steps. A navigation bar on top has a **Products** tab and a **Cart** tab; the customer and the carts strip stay in the header above, and the running total of the sale is shown in the cart tab itself, on both steps. The Products step shows the category tabs and the tiles; the Cart step shows the order lines and the payment block, reloaded fresh when the step opens (the fragment of the server, or the local cart while offline). The used step is remembered per terminal, on desktop nothing changes (both columns side by side as before). This also replaces the former stacked fallback, so "fullscreen stays stacked" on a narrow screen is now a real usable layout instead of an accident.
- Bug fix: the numberpad popup ("modify") popped up after **every** product click. The cart fragment selects the line just added with a programmatic `.click()`, and that synthetic click bubbled into the delegated tap handler of the cart lines, which opened the line-edit popup. A synthetic click is now ignored (`isTrigger`), so only a real tap on a cart line opens the popup anymore. Module version 1.2.0.

## 1.1.8

- Bug fix: the layout with the cart on the right column did not appear on the terminal although the deployed files were correct and every cache layer had already been neutralized (1.1.1 cache-buster, 1.1.4 file rename, 1.1.5 network-first service worker). The critical layout declarations (products area on the left, 28% cart column on the right, full-height flex row) are now printed **inside the POS page itself** as an inline style block, so the two-column structure no longer depends on any external `pos11.css.php` copy that an intermediary (browser HTTP cache, LiteSpeed cache or an old service worker) can serve from before 1.1; the external stylesheet only decorates now (colors, sizes, animations). On top of that the screen got a **layout guard**: if the cart is still not a right column although the screen is wide enough, the page itself shows a red banner above the cart with the measured facts (viewport width, applied flex direction) and the remedy, and it logs the stylesheet URL that did not apply. The guard also distinguishes the case of a terminal whose viewport is genuinely under 768px (browser zoom or narrow window): the stacked layout is then applied by design and the banner says to reduce the zoom (Ctrl+0) or widen the window instead. Module version 1.1.8.

## 1.1.7

- Bug fix: pressing **New** did not remove the cart: it stayed in the strip of open sales and "only the time changed". The delete action of `invoice.php` (inherited unchanged from TakePOS) does not delete anything of the cart: it empties the lines of the draft invoice and then **keeps the shell**, resetting its customer and even rewriting its creation date to "now" — the date that the strip of parallel sales displays as start time of the sale. So the cart stayed open with a new start time, and the cart of the place could never be removed. The draft invoice of the place is now deleted entirely (lines, extrafields and the LINEBILL_DELETE triggers included) as soon as New is pressed while it is still a draft; on the next tap of a product a fresh draft is created automatically for the place (that creation path already existed, it just never ran while a shell was kept). A cart that the terminal had stored while offline is dropped from the local storage too when New is pressed while online, and the stale snapshot of the deleted server order is removed from the terminal as well, so the offline capture cannot re-adopt an order that no longer exists. Module version 1.1.7.

## 1.1.6

- Bug fix: the product tiles showed the price with a literal `&nbsp;` instead of the space before the currency. The formatted price that the catalog returns carries HTML entities on purpose (`&nbsp;` between amount and currency) and is inserted as HTML, but the tile renderer ran it a second time through the HTML escaper, which broke the entity into visible text. The price is inserted raw again (the labels and references of user data keep their escaping). The buttons of the line-edit popup (numberpad, Qty, Price, Line discount, trash) each showed a literal `\n`: the numpad HTML is assembled in single-quoted PHP strings, where `\n` is the two characters backslash-n and not a newline — 16 buttons cleaned, the popup shows only its labels now. Module version 1.1.6.

## 1.1.5

- Bug fix: the console showed `Failed to load .../custom/public/theme/common/nophoto.png. A ServiceWorker intercepted the request and encountered an unexpected error` and it also turned out that the promised network-first serving of the module css/js (1.1.3) was never actually deployed: the rewrite of the fetch handler had silently missed the commit, so the service worker kept running a pure cache-first strategy — this time over the new pos11 filenames, which would have recreated exactly the same stale screen after the next deployment. The 1.1.5 rewrite makes the service worker minimal and safe: module stylesheets and scripts are served **network first** with a cached copy only when the server cannot be reached (now really in the code and verified in the commit), **images are no longer intercepted at all** (product, category and placeholder images and their redirects go straight to the browser HTTP cache, so the nophoto redirect of `genimg/index.php` can never fail inside the service worker again), the unused cache-first helper is removed and a failing cache write can no longer reject a request (it is logged and dropped). Thumbnails that cannot load (for example while offline) hide themselves instead of showing a broken image (`onerror` on the cart thumbnails and the product tiles). The precache list no longer contains the unused `genimg/empty.png`. Service worker cache renewed (`fluxpos-offline-v14`). Module version 1.1.5.

## 1.1.4

- Bug fix (decisive): the POS screen on the production terminal kept running with the old layout although the server files were verified correct — the caches in the chain (browser HTTP cache, LiteSpeed server cache and the service worker of older deployments) all kept copies of `css/pos.css.php` and `js/offline.js` under URLs known for years, and the 1.1.1 cache-buster cannot help a terminal whose cached HTML still links the files without the suffix, or a cache layer that ignores query strings. The two files are therefore **renamed**: `css/pos11.css.php` and `js/offline11.js`. A URL that never existed before cannot be served stale anywhere — even a service worker with a pure cache-first strategy misses and goes to the network. All the POS screens (main screen, payment, floors, reduction, popup) and the service worker precache list now point to the new names; the offline engine recognizes its own script file by the new name when the page global is missing. The stylesheet itself is now served with `Cache-Control: no-cache, must-revalidate` (a cheap revalidation instead of an unconditional 3-hour cache), and it starts with a marker comment `/* FluxPos CSS - pos11 ... */` so it can be recognized in the browser network tab. `css/pos.css.php` and `js/offline.js` stay in place (frozen) for one release cycle so nothing breaks on terminals that would still request them. Service worker cache renewed (`fluxpos-offline-v13`). Module version 1.1.4.

## 1.1.3

- Bug fix: the 1.1 layout still did not appear on the production terminal after the deployment, even after cache-busting the stylesheet URL (1.1.1): **the offline service worker itself was serving an old copy**. Its fetch handler answered every request in the module `css/` and `js/` directories (and any static file) with a pure **cache-first** strategy without any expiry, so `css/pos.css.php` and `js/offline.js` pre-captured at some earlier date were served straight from the IndexedDB cache — before the network, before the browser HTTP cache, and in practice unchanged by a hard refresh. Stylesheets and scripts of the module are now served **network first with a cached fallback only when the server cannot be reached** (which is also what the offline engine needs), so every update reaches the terminal as soon as the connection is up; the cache-first strategy is kept for real static images. The service worker cache is renewed (`fluxpos-offline-v12`), which also deletes every stale URL captured by the previous versions. Module version 1.1.3.

## 1.1.2

- **Category tab bar**: the legacy TakePOS paging is gone. Every category of the terminal is rendered at once in a single scrollable strip that uses the full width of the product area; arrows appear in front of and behind the strip only when it actually overflows (and only on the side with hidden tabs), and the strip can also be scrolled directly on a touch screen. The historical DOM ids (`catdivN`, `catimgN`, `catdescN`) and the `LoadProducts(position)` contract are kept, and `PrintCategories`/`MoreCategories` stay as harmless shims for any external caller.
- **Tile density control (S/M/L)** moves onto the tab row, right after the tabs, sitting a bit lower, so it no longer takes space inside the product area.
- **Offline / synchronization status pill** leaves its fixed position over the top-right corner (where it covered the tabs and the payment controls) and is docked at the top of the cart column, just above the cart lines.
- Service worker cache renewed (`fluxpos-offline-v11`). Module version 1.1.2.

## 1.1.1

- Bug fix: after updating, the new 1.1 layout did not appear and the cart stacked under the product grid instead of standing as a right column: `css/pos.css.php` is served with `Cache-Control: max-age=10800` (copied from stock TakePOS) while the POS screen linked it without any cache-busting parameter, so Firefox (and LiteSpeed in front of it) kept serving the pre-1.1 stylesheet for up to three hours after the files were replaced — the 1.1 HTML rendered without the 1.1 CSS, exactly what the screenshot showed. The stylesheet URL of the POS screen, the payment screen, the floors screen and the reduction popup now carries `?v=<filemtime of pos.css.php>` (the same mechanism the POS javascript files already used), the cart column returns to the right without any manual action, and every future CSS change reaches the terminals immediately. The `$dolibarr_nocache` guard of stock TakePOS was restored inside `css/pos.css.php` for good measure. Module version 1.1.1.

## 1.1.0

- New POS screen layout ("Proposal A" of `docs/LAYOUT_PROPOSAL.md`, designed from Square, Shopify POS, Lightspeed and Loyverse): the product area becomes the hero of the screen with a **fluid CSS-grid** (`#productgrid`) that renders the whole category at once — no 24-tile fixed pool, no page arrows, the area scrolls instead — and the cart becomes a **right column** of the screen (28%, 300–420 px) containing the order lines, a **sticky total**, the **payment modes as a block** and a quick-row of actions. Minimum supported screen is 1280 x 800. On narrow screens the cart stacks under the product area until the dedicated mobile step-through layout lands (next phase).
- The **numberpad is no longer a permanent third of the screen**: it opens as a contextual popup on the line currently edited (tap a cart line), and closes automatically once qty, price or reduction is applied. The constant `FLUXPOS_DISPLAY_NUMBERPAD` selects the mode: `lineedit` (default), `never`, or `always` (docked in the cart column, the escape hatch for terminals that use it all day).
- **Tile density** control (S/M/L, `FLUXPOS_TILE_SIZE`) in the corner of the product grid, remembered per terminal in the browser (`localStorage['fluxposTileSize<terminal>']`), so the same screen fits a counter behind glasses or a back-office at distance.
- **Product ordering**: `FLUXPOS_SORTPRODUCTFIELD` now also accepts `position` (the order of the category-product link, or its position column when present) and `bestsales` (the best sold quantities over a window of `FLUXPOS_BESTSELLER_DAYS` days, 90 by default); both are dedicated SQL because the generic sort field of `getObjectsInCateg` applies to the product table only, and both are guarded so missing data can never break the catalog. The same order is delivered through `getCatalog` so the offline cache keeps it.
- **Search** filters the tiles of the grid in place (limit 500): no popup list; Escape or emptying the search box goes back to the category. The single exact barcode behaviors are kept (third-party switch or product inserted at once).
- **Cart visibility**: order lines get a product thumbnail and +/- quantity steppers (quantity steps go through the server with pre-computed values, so weight products keep their fractional quantities), and the offline cart mirror renders the same thumbnails, steppers and sticky total (service worker cache renewed, `fluxpos-offline-v10`).
- **Payment block**: every payment mode configured for the terminal is directly clickable (`pay.php` opens with this mode preselected via the new `paycode` parameter, highlighted button); "More" opens the full payment screen. The other actions move into a quick-row (New/Place, direct payment when enabled, print receipt) plus an overflow modal (`#ModalActions`) that keeps every hook-registered button working.
- Translation strings for the new interface added to `langs/en_US/fluxpos.lang` (`FluxPosTileSize`, `FluxPosOtherPaymentModes`, `FluxPosLineEditTitle`, `FluxPosMoreActions`); the proposal document stays on its own branch and is not part of the release.

## 1.0.15

- Bug fix: the terminal setup page (admin/terminal.php) ended in a Dolibarr technical error page, `SQL syntax ... near ':=:1)` on llxos_bank_account`, when opening it. The terminal setup fills the bank accounts with `$form->select_comptes(...)` and passed the account-type filter in the Dolibarr REST API filter syntax (`(courant:=:1)`), but `select_comptes` appends its filter raw to the SQL (unlike the third-party select and the category product searches, which convert their filters through the universal search criteria) so MariaDB refused the page. The five filters now use the raw SQL syntax that TakePOS core itself passes (`courant=2` for the cash account, `courant=1` for cheque, card and SumUp). Module version 1.0.15.

## 1.0.14

- All messages of the offline engine are translatable: every user-facing string (the notices of the offline status indicator, the messages shown when a product is added, quantities are changed or the cart is validated while offline, and the notices of the cart display) goes through the translation of the module (`langs/en_US/fluxpos.lang`, keys `FluxPosOffline*`), delivered to the terminal with the `fluxposlang` object of the POS screen and resolved at call time with an English fallback. The console messages stay technical English on purpose (they are for debugging, not for the cashier). A translation into Dutch or French can now simply be added as `langs/nl_NL/fluxpos.lang` or `langs/fr_FR/fluxpos.lang`.
- The service worker cache is renewed (`fluxpos-offline-v9`) so terminals load the updated offline.js.

## 1.0.13

- Bug fix: when the server of a terminal that was working offline became reachable again, the recovery could end in the console error `self.getCart is not a function` (markServerUp): the function used the local variable `self` inside its callbacks without declaring it, so JavaScript fell back on the global `self` (the browser window) and the display was not given back to the server after a synchronization. The missing local variable is declared, and in the same way as the other engine functions already did. The service worker cache is renewed (`fluxpos-offline-v8`) so terminals load the fixed offline.js.

## 1.0.12

- Phase 4 requirements draft added: `docs/PHASE4_REQUIREMENTS.md` collects the requirements for the next development phase (production readiness) — terminal synchronization panel with explicit error text and retry/discard, completion of the adopted-order capture (lowering/deleting lines of a server order while offline via the line identifiers), setup pre-flight checks (duplicate module copies, missing `llx_fluxpos_sale`, legacy constants, terminal/customer setup, browser self-test), translation of the offline engine through `fluxpos.lang` and `fluxposlang`, server-side synchronization traceability, catalog size guard, and the conflict policy for adopted orders, with an acceptance test matrix and a suggested delivery order. No code change in this version (documentation only); module version 1.0.12.

## 1.0.11

- A place whose order is already registered on the server can finally be captured while offline: the order is adopted into the local cart of the place at the first product tap (this used to be the "Press New" notice). The terminal keeps a snapshot of the order of each place while the connection is up (stored on the terminal like the catalog and the carts), so going offline keeps the lines of the order on display, the new product taps keep working (the quantities of lines already on the server can only be raised while offline — the merge raises, never duplicates), and a background synchronization merges the whole cart into the existing draft invoice of the place as soon as the connection is back, with the same endpoint and the same rules as an order started offline. The payment of such an order stays on the server as today (only an order started offline can be paid whole from the terminal). When no snapshot of the order is available (the order was never shown on this screen), the cashier is guided to "New" as before. Discount lines and sub-lines are excluded, like the server merge already does.
- The service worker cache is renewed (`fluxpos-offline-v7`) so terminals load the new offline.js.
(Capture offline on a place whose order exists on the server (adopt the server order))

## 1.0.10

- Deployment hardening: the browser of a terminal can keep serving its own cached old `offline.js` long after a deployment (its service worker cache only renews when the engine itself changes, but the plain HTTP cache never expires reliably), and an old engine calls the server on the obsolete URL with an obsolete token: catalog synchronization refused 403 again although the fixed code was on the server. The module scripts of the POS screen are now loaded with the modification time of the file on disk as a version (`offline.js?v=...`), so any terminal drops its cached copy as soon as the files are updated on the server.

## 1.0.9

- Since the custom-placement rework, the offline engine resolved the root URL of the module and the security token into its own properties while the file loaded from the `<head>` of the page, that is before the POS page defines them: every offline-engine call (catalog synchronization, ping, sale/order synchronization) went to `/fluxpos/ajax/ajax.php` instead of `/custom/fluxpos/ajax/ajax.php`, with an empty token, and was refused (`HTTP 403`, `token=` empty in the console). The product catalog was therefore never cached on the terminals: offline product taps found no product and offline category switching showed nothing (products are not added, with or without a visible notice). The module URL and the token are now resolved at call time (and fall back on the location of offline.js itself), so the engine reaches the endpoints with the current token on any placement. This also restores correct amounts and translations in the offline cart display.
- The service worker cache is renewed (`fluxpos-offline-v6`) so terminals load the fixed offline.js.

## 1.0.8

- The moment the server becomes unreachable (network gone, but the terminal still thinks it is online), the first product taps went through the server call only: the addline fragment load had no failure handling, so the tap hung or failed without any visible result ("failing silently"). A failed line-entry load now falls back on the terminal: on a network failure the product goes into the local cart of the place exactly like a direct offline tap; if the place already has an order on the server, the cashier gets the "press New" notice. A failed refresh of the order switches the display to the local cart as soon as the connection drops, instead of leaving stale lines on screen.
- The home (backoffice) button of the POS header opened the Dolibarr home without a security token, so the CSRF check refused it (the repeated "GET /index.php refused by CSRF protection - Token not provided" in the log). The link now carries the token.
- The service worker cache is renewed (`fluxpos-offline-v5`) so terminals load the new offline.js.

## 1.0.7

- After a deployment, a terminal whose service worker still serves the offline.js of the previous version ran the new POS page with an older offline engine: tapping a product while offline threw "FluxPosOffline.notifyBlockedCapture is not a function" and stopped the sale entry. Every call to the offline engine from the POS page is now checked before use, so an out-of-date script can only log a hint asking for a reload instead of breaking the page.

## 1.0.6

- On the server, the CSRF protection refused every call of a POS screen opened before the last update (`HTTP/2 403`, `token=` empty in the console). A screen that stays open for days keeps the token it was born with; when Dolibarr refuses it, every call and every product tap silently did nothing, and the catalog could not be synchronized into the offline storage. The offline engine now detects the refused token (HTTP 403 CSRF check) and reloads the POS screen once by itself to get a fresh token (orders captured offline live in IndexedDB and survive the reload); if the fresh screen is refused too (server problem), an alert asks for a manual reload instead of looping.
- Tapping a product while offline on a place whose order already exists on the server did nothing (such an order cannot be modified from a terminal offline). The cashier now gets a notice explaining it and inviting to press New, which starts a separate order on this terminal (already supported).
- The service worker cache is renewed (`fluxpos-offline-v4`) so terminals load the new offline.js.

## 1.0.5

- The main POS screen (index.php) called `isALNERunningVersion()` from the core blockedlog library. That function only exists in Dolibarr 23; on Dolibarr 22 it threw a "Call to undefined function" fatal error with no SQL or log entry, and the page stopped rendering after the numpad: the action buttons, the category tabs and the payment area never appeared. The call is now guarded so the page renders on Dolibarr 22 the same way the core TakePOS screen does.
- The same ALNE helpers are called by receipt.php, pay.php, the receipt setup pages and the receipt printer class. Missing shims return "false" on Dolibarr lower than 23, which matches the behaviour of the core TakePOS screens of those versions.
- The printer name lookup `dol_getIdFromCode(... 'printer_receipt' ...)` in index.php and invoice.php ran even when the core "Receipt Printer" module is not enabled (so the `llx_printer_receipt` table does not exist). Since Dolibarr 22 a query on a missing table throws and aborts the invoice fragment. The lookup is now skipped when the module is disabled and no printer is configured, and the print button falls back to browser printing.
- phone.php used `getDolCurrency()`, a helper that does not exist in Dolibarr 22, when displaying a product price; the currency is now taken from `$conf->currency` as the core TakePOS phone page does.

## 1.0.4

- The dialogs of the POS (Customer, Contact, History, cash fence create/detail/report) linked to the Dolibarr pages with a relative path ("../societe/list.php") that only resolved when the module was installed in htdocs/fluxpos. From htdocs/custom/fluxpos the request went to /custom/societe/... and the dialog showed a 404 or the home dashboard instead of the list. All these links now use DOL_URL_ROOT.

## 1.0.3

- Fixed a PHP syntax error (stray quote) in the "back to module list" link on every module setup page (admin/setup.php, appearance.php, bar.php, receipt.php, terminal.php). The setup screens returned a blank HTTP 500 because the page did not compile.
- A GitHub Actions workflow now runs `php -l` on every PHP file and a syntax check on every JS file on each push and pull request, so a compile error can no longer reach main unnoticed.
- The base URL of the module (used by the offline engine to reach ajax/ajax.php and the service worker) is now derived from the actual location of the running page instead of `dol_buildpath('/fluxpos/', 1)`. `dol_buildpath()` cannot resolve the URL of a directory, so it returned the url of the core location and the catalog synchronization was sent to `/fluxpos/ajax/ajax.php` and refused (HTTP 403) on a custom installation.
- The service worker cache is renewed (`fluxpos-offline-v3`), so terminals drop their cached pages and scripts after the update.

## 1.0.2

- The module can be installed in any directory (`htdocs/fluxpos/`, `htdocs/custom/fluxpos/`, ...). A shared loader `mainenv.php` finds the Dolibarr environment instead of relative includes, which gave a blank page (HTTP 500) on every screen in the custom placement.
- The module setup pages no longer call `dolBuildUrl()`, which only exists in recent Dolibarr versions.
- CSS and JS files are linked with `dol_buildpath()`, so styles and scripts load in the custom placement too.

## 1.0.1

- A sale paid offline is booked exactly once. Each paid sale gets its own id on the terminal; the server stores it with a unique key (new table `llx_fluxpos_sale`) in the same transaction as the invoice and payments. A sale sent again (lost answer, two tabs) returns the first invoice instead of a second one.
- After paying offline, the order of the place is emptied at once: the next customer can be served while the paid sale waits for the connection.
- Offline mode also starts when Wi-Fi is up but the server cannot be reached (no answer, timeout, gateway error). A product tap that fails goes into the local order, or the cashier is told it was not added: never lost silently. A light check every 15 seconds finds out when the server is back.
- Offline, "New" on an order stored on the server starts a separate order on the terminal. It is kept apart and never merged into the order on the server.
- Calls to a local print server no longer switch the terminal offline or online.
- A sale whose products were all deleted is refused instead of being booked as an empty invoice.
- A refused sale no longer blocks the others; the status shows how many were refused.
- The service worker cache is renewed, so terminals load the new files.

**After updating:** disable and enable the module once, so the table `llx_fluxpos_sale` is created. Until then offline sales are kept on the terminals and shown as refused by the server.

**Known limits:**
- Invoice date, payment date and the cash closing check use the moment of synchronization, not the moment of sale.
- A receipt is printed by the server when the sale is synchronized, not when it is paid offline.
- A separate order started offline and not paid stays on the terminal; it is not shown again once the connection is back.
