ALTER TABLE bluedart_zone_price
    ADD COLUMN IF NOT EXISTS mode VARCHAR(7) AS (
        CASE UPPER(TRIM(panel))
            WHEN 'BLUEDART SURFACE' THEN 'SURFACE'
            WHEN 'BLUEDART DP' THEN 'DP'
            WHEN 'BLUEDART AIR' THEN 'APEX'
            WHEN 'BLUEDART APEX' THEN 'APEX'
        END
    ) STORED AFTER panel,
    ADD UNIQUE INDEX IF NOT EXISTS uq_bluedart_vendor_mode_zone (vendor_id, mode, zone, customer_scope);
