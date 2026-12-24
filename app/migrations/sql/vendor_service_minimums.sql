ALTER TABLE vendor
    ADD COLUMN surface_min_weight DECIMAL(10,2) NULL,
    ADD COLUMN surface_min_freight DECIMAL(11,2) NULL,
    ADD COLUMN dp_min_weight DECIMAL(10,2) NULL,
    ADD COLUMN dp_min_freight DECIMAL(11,2) NULL,
    ADD COLUMN apex_min_weight DECIMAL(10,2) NULL,
    ADD COLUMN apex_min_freight DECIMAL(11,2) NULL;

-- Unclassified legacy rates applied generally. Preserve them for all services.
UPDATE vendor SET
    surface_min_weight = CASE WHEN COALESCE(mode,'') NOT IN ('1','2','ROAD','SURFACE','AIR') OR (mode IN ('2','ROAD','SURFACE')) THEN min_weight END,
    surface_min_freight = CASE WHEN COALESCE(mode,'') NOT IN ('1','2','ROAD','SURFACE','AIR') OR (mode IN ('2','ROAD','SURFACE')) THEN min_freight END,
    dp_min_weight = CASE WHEN COALESCE(mode,'') NOT IN ('1','2','ROAD','SURFACE','AIR') OR (mode IN ('1','AIR') AND (COALESCE(air_service,'') NOT IN ('DP','APEX') OR air_service = 'DP')) THEN min_weight END,
    dp_min_freight = CASE WHEN COALESCE(mode,'') NOT IN ('1','2','ROAD','SURFACE','AIR') OR (mode IN ('1','AIR') AND (COALESCE(air_service,'') NOT IN ('DP','APEX') OR air_service = 'DP')) THEN min_freight END,
    apex_min_weight = CASE WHEN COALESCE(mode,'') NOT IN ('1','2','ROAD','SURFACE','AIR') OR (mode IN ('1','AIR') AND (COALESCE(air_service,'') NOT IN ('DP','APEX') OR air_service = 'APEX')) THEN min_weight END,
    apex_min_freight = CASE WHEN COALESCE(mode,'') NOT IN ('1','2','ROAD','SURFACE','AIR') OR (mode IN ('1','AIR') AND (COALESCE(air_service,'') NOT IN ('DP','APEX') OR air_service = 'APEX')) THEN min_freight END;
