ALTER TABLE vendor_config
    ADD COLUMN IF NOT EXISTS vendor_type VARCHAR(7) AS (
        CASE
            WHEN LOWER(TRIM(mode)) = 'surface' AND UPPER(TRIM(product_code)) = 'E' THEN 'SURFACE'
            WHEN LOWER(TRIM(mode)) = 'air' AND UPPER(TRIM(product_code)) = 'D' THEN 'DP'
            WHEN LOWER(TRIM(mode)) = 'air' AND UPPER(TRIM(product_code)) = 'A' THEN 'APEX'
        END
    ) STORED COMMENT 'Blue Dart product category for this vendor account',
    ADD UNIQUE INDEX IF NOT EXISTS uq_vendor_config_type (vendor_name, vendor_type),
    ADD UNIQUE INDEX IF NOT EXISTS uq_vendor_mode_product (vendor_name, mode, product_code),
    DROP INDEX IF EXISTS uq_vendor_mode_default,
    DROP COLUMN IF EXISTS is_default;
