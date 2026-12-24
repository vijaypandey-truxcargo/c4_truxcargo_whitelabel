ALTER TABLE bluedart_zone_price
    ADD COLUMN IF NOT EXISTS vendor_id INT NULL COMMENT 'Vendor account owning the zone matrix; NULL for legacy shared rates',
    ADD COLUMN IF NOT EXISTS customer_scope INT AS (IFNULL(login_id, 0)) STORED,
    ADD UNIQUE INDEX IF NOT EXISTS uq_bluedart_account_price (vendor_id, panel, zone, customer_scope);
