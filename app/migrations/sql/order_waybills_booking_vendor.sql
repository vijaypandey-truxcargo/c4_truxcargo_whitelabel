ALTER TABLE order_waybills
    ADD COLUMN IF NOT EXISTS vendor_id INT NULL
        COMMENT 'ID of the vendor account that issued the AWB, retained to identify the account for pickup.',
    ADD COLUMN IF NOT EXISTS purchase_cost DECIMAL(14,2) NULL
        COMMENT 'Purchase cost quoted by the successful vendor account at booking time, retained for cost verification.';
