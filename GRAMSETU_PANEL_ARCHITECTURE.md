# GramSetu Panel Architecture & Completion Specification

This document is the source of truth for the three operational roles in GramSetu. The word **Admin Panel** in the product brief means the **Store Owner / Dark Store / Partner Panel**. It does not mean the internal platform administrator.

## 1. Separate panels and access

| Product surface | Intended user | Existing application area |
|---|---|---|
| Customer App | Customer placing orders | Customer Flutter app / customer APIs |
| **Admin Panel (Store Panel)** | Dark store owner, local shop, approved partner | Laravel Vendor area: `/vendor`, `vendor.*` routes and `vendor-views/*` |
| Super Admin Panel | GramSetu platform owner and operations team | Laravel Admin area: `/admin`, `admin.*` routes |
| Delivery Partner App | Delivery rider | Separate delivery Flutter app / rider APIs |

A store account must never be treated as a Super Admin account. Store access is scoped to the authenticated vendor and its assigned store. Platform-wide configuration remains in Super Admin.

## 2. Store Panel (Admin Panel) modules

### A. Dashboard
- Today's orders, sales, earnings and pending settlements.
- New, accepted, preparing, ready-for-pickup, completed and cancelled order counts.
- Low-stock and out-of-stock alerts.
- Recent order activity and sales trends.
- Store open/closed state and operating-hours summary.

### B. Store onboarding and profile
- Business name/type, owner and contact details.
- Store address, village, block, district, state, pincode and map coordinates.
- Service zones and delivery coverage.
- Required documents/KYC and approval state: Pending, Approved, Rejected or Correction Required.
- Opening hours, weekly holidays, temporary closure and store availability.
- Store profile, logo and cover image.

### C. Product catalogue
- Create, edit, archive and view own products.
- Product name, description, category/subcategory, SKU/barcode, images, unit and variants.
- MRP, selling price, tax, active state and availability.
- Product review/approval status where platform approval is enabled.
- Bulk import/export where supported.
- Once an eligible product is saved and approved, it must become visible to the Customer App from the shared backend without an app rebuild.

### D. Inventory
- Current stock and reserved stock.
- Stock receive, add, reduce, correction and wastage adjustments with a reason.
- Low-stock threshold and alerts.
- In Stock, Low Stock, Out of Stock, Pre-order and Temporarily Unavailable states.
- Inventory movement history with actor, timestamp, quantity and reason.
- Prevent negative stock and prevent overselling through transactional stock reservation.
- Release reserved stock after a valid cancellation/expiry.

### E. Order management
- New/pending order queue and order detail.
- Accept or reject with a reason.
- Picking, packing, ready for pickup and handover states.
- Item substitutions/shortage reporting and customer instructions where supported.
- Cancellation and issue visibility.
- Customer/order history and printable invoice.
- Store must only update orders assigned to that store; order item/price snapshots must remain unchanged after catalogue edits.

### F. Instant and pre-order handling
- Instant orders follow accept → pick → pack → ready → rider handover.
- Pre-orders must display the platform-configured ETA to the customer.
- Store can view expected stock arrival and update operational readiness/receipt.
- Store must not override the platform's ETA rules.
- If procurement misses the promised ETA, notify Super Admin so the customer can be informed, the ETA revised or the order cancelled/refunded according to platform policy.
- On stock receipt, update inventory before the order proceeds to picking.

### G. Marketing packages
- Starter, Growth and Premium package catalogue.
- Package description, price, duration and included promotion limits.
- Purchase/renewal, active/expired status and transaction history.
- Campaign/banner/coupon performance visibility according to the purchased package.
- Store can manage only its own package and campaigns.

### H. Sales, reports and settlements
- Daily, weekly and monthly sales.
- Product-wise sales, order totals, cancellation and stock movement reports.
- Gross sales, platform fees, delivery/convenience deductions, taxes and net payable.
- Settlement history, pending/completed payouts and downloadable statements.
- COD collection and reconciliation.
- Marketing package invoices/transactions.

### I. Notifications, support and staff
- New order, order status, low-stock, package expiry and settlement alerts.
- Support tickets and issue history.
- Staff accounts with permission-limited access (orders, products, inventory, reports).
- Account, password, notification and language preferences.
- Responsive mobile and desktop layouts; Hindi and English labels.

## 3. Super Admin responsibilities (not Store Panel)

- Approve/reject stores, partners and delivery accounts.
- Manage customer/store/delivery accounts and platform-wide roles.
- Master catalogue, category and product approval.
- Configure village/block/pincode service zones.
- Configure instant/pre-order eligibility and 24-hour ETA rules.
- Configure fees, commissions, delivery charges, taxes/GST and payment methods.
- Manage global banners, coupons, marketing packages and platform promotions.
- Dispatch oversight, settlements, payouts, reports and audit logs.
- Platform settings and operational controls.

## 4. Mandatory authorization and data rules

1. Derive the active store ID from the authenticated vendor session/token; never trust a client-submitted `store_id`.
2. Every store-owned product, inventory row, order action, report, package transaction and settlement query must be constrained to the authenticated store.
3. Store A must not be able to read or mutate Store B data by changing a URL ID, request body or query parameter.
4. Only approved stores in an enabled service zone may sell to customers.
5. Only approved and active products with valid price, tax and availability may be purchased.
6. Product and inventory writes must update the canonical backend used by customer APIs.
7. Stock reservation/release and order transitions must be transactional and concurrency-safe.
8. Archive products instead of deleting historical order references.
9. Store users may not edit global service zones, tax/fee rules, platform packages or Super Admin ETA policy.
10. Every important state/stock/settlement change should retain an audit trail.

## 5. Customer-facing product sync acceptance checks

- An approved store creates an approved product; the eligible customer catalogue returns it without a mobile app update.
- A price change is reflected in the customer catalogue and future carts.
- A zero-stock item is not purchasable as an in-stock item.
- Unapproved, inactive, suspended or out-of-zone listings are not purchasable.
- Store A cannot access Store B product/inventory/order records.
- Two concurrent orders cannot reserve more stock than is available.
- Cancelling an order releases its reservation exactly once.
- Archived products remain present in historical order snapshots.
- Pre-order ETA shown to the customer matches the platform-configured rule.

## 6. Existing code areas to build on

- Store Panel routes: `NutriBasket-AdminPanel/routes/vendor.php`.
- Store Panel views: `NutriBasket-AdminPanel/resources/views/vendor-views/`.
- Store/vendor domain models: `app/Models/Store.php`, `app/Models/Vendor.php`.
- Store scoping helper/scope: `app/Scopes/StoreScope.php` and the authenticated vendor store context.
- Super Admin routes/views: `routes/admin.php`, `routes/admin/routes.php`, `resources/views/admin-views/`.
- Super Admin navigation: `resources/views/layouts/admin/partials/_sidebar_gramsetu_superadmin.blade.php`.

The existing Laravel Vendor area is the starting point for the Store Panel; do not create a second unrelated admin login for store owners. The existing Admin area remains the platform operations surface. Before enabling any module in production, verify its controller, route middleware, store scoping, migrations, UI, and end-to-end acceptance checks against this specification.


## 7. Exact Store Marketing Packages

Package names and inclusions must be presented as follows. Super Admin controls package pricing, billing duration, availability, campaign limits and placement rules; store owners can view, purchase and renew packages.

### Package 1 — Starter
- Store and product listing.
- Standard search visibility.
- Order and sales reports.

### Package 2 — Growth
- Everything included in Starter.
- Priority placement in the relevant category.
- Banner and offer promotion.
- One monthly social media post.

### Package 3 — Premium
- Everything included in Growth.
- Featured spot on the Customer App home screen.
- Push notification campaigns.
- One monthly performance report.

### Package and ranking behavior
- Paid visibility must be implemented as a ranking/placement entitlement, not by changing a product's actual price, stock or relevance data.
- Priority category placement applies only in the matching category and active service area.
- Premium home-screen feature and push campaigns run only during the active package/campaign period and within Super Admin configured limits.
- Clearly label paid/sponsored placements in the Customer App so customers can distinguish promotion from organic results.
- Expired, paused or unpaid packages lose paid placement automatically; the store's normal listing remains subject to approval, stock, relevance and serviceability.
- Do not promise a guaranteed rank or top position for every search. Placement depends on the package entitlement, active campaign, category, service area and available slots.
- Record package purchase, renewal, expiry, campaign impressions/clicks and social post/report fulfillment for audit and reporting.

## 8. Detailed product listing and offer entry

The Store Panel's Add/Edit Product flow must collect complete, useful product information rather than only a name and price.

### Product information fields
- Product name and short title.
- Full description, key features/highlights and usage/storage information where relevant.
- Multiple clear product images; allow the store to choose a primary/cover image, reorder images and replace/remove them.
- Category and subcategory, brand/manufacturer where applicable, SKU/barcode.
- Unit/measurement, pack size, variants and variant-specific price/stock where applicable.
- MRP, selling price, tax, stock quantity and low-stock threshold.
- Availability, service area, preparation/dispatch lead time and pre-order eligibility.
- Product status: Draft, Pending Approval, Approved, Rejected, Active, Inactive or Archived.
- Offer controls: enable/disable offer, offer price or discount, offer start/end date and time, optional coupon/offer label, and a preview of the final customer-facing price.
- Validate that selling/offer price and discount are sensible; calculate displayed discount from MRP and active offer price on the server. Expired/future offers must not be displayed as currently active.
- Preserve price, product title and product image snapshots on completed orders/invoices.

### Customer App product detail layout
On the product detail page, show the store/seller information directly below the product description (and product highlights/specifications). This section must identify the actual store fulfilling that listing, not a generic platform address.

Display:
- Store name and logo.
- Store rating/review summary when available.
- Complete store address: house/shop address, village/locality, block/tehsil, district, state and PIN code.
- A **View on Google Maps / Get Directions** link built from the saved verified map coordinates or Google Maps place link.
- Store contact/action details only where the store and platform have explicitly enabled them.
- Store open/closed or temporarily unavailable state and relevant delivery/serviceability information.
- Other products from the same store, where useful.

If multiple stores list the same catalogue product, the customer must see the correct seller, price, offer, stock and ETA for the selected listing. Never show one store's location/details under another store's listing. Tapping the store card can open a dedicated Store Profile page with its full public details and available products.

## 9. Store profile location capture and verification

The Store Panel profile must have a guided location setup so the owner can enter accurate A-to-Z business details.

### Location capture options
1. **Use current location:** only after the owner grants browser/device location permission. Capture latitude/longitude and reverse-geocode an address for the owner to review and correct.
2. **Search on map:** allow the owner to search a shop name/address/place, select the correct Google Maps result where Maps Platform integration is configured, and confirm the pin.
3. **Pin on map:** allow manual pin placement or pin adjustment when GPS/geocoding is unavailable or inaccurate.
4. **Manual address:** allow the owner to enter and edit address fields without granting location permission.

### Required store profile fields
- Store/business display name and business type.
- Owner/contact person name, phone and email.
- Shop/door number, building/market/street and landmark.
- Village/locality, gram panchayat where applicable, block/tehsil, district, state and PIN code.
- Country, latitude, longitude and a public Google Maps directions/place URL when available.
- Store logo, cover photo, description, opening hours, weekly off-days and temporary closure status.
- Service zone(s), delivery coverage and operational details.
- KYC/business documents and approval status in the private owner/admin area.

### Location and privacy rules
- Location permission is optional; refusal must not block manual address entry.
- Ask for location permission only when the owner chooses the current-location option; do not silently track location.
- Show a map preview and the resolved address and require owner confirmation before saving.
- Store precise coordinates and the normalized address as structured fields; do not rely only on a free-text Google Maps URL.
- Generate a directions link from verified coordinates/place ID. If a Google Maps API key or Places/Geocoding integration is not configured, provide manual address and pin entry rather than pretending an automatic Google lookup is working.
- Public customer pages show the approved business location/address only. Keep owner personal details, KYC documents and private contact data hidden unless explicitly approved for public display.
- Super Admin can review/correct/approve store location and service-zone eligibility.

## 10. Additional acceptance checks for offers, location and marketing

- Store can add multiple product images and a complete description; the customer detail page displays them correctly.
- An active offer shows the correct offer price and calculated discount; an expired offer stops displaying automatically.
- Customer product detail shows the exact listing store's name, address and map directions link beneath the description.
- Location permission denied still allows manual address and map-pin entry.
- Saved map pin, structured address and directions link point to the same confirmed store location.
- Customer cannot see private KYC or owner-only profile fields.
- Growth category placement and Premium home feature are visible only while the corresponding package/campaign is active and within configured slots.
- Paid placement is marked as promoted/sponsored; expiry removes the promotion without deleting the store or its organic product listing.
- Monthly social post and monthly performance report fulfillment can be tracked against the correct store and package period.
