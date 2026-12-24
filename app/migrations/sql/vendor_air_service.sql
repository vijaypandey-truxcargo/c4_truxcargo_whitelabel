-- Apply once on the server before uploading the updated Vendor CRUD files.
ALTER TABLE vendor ADD COLUMN air_service VARCHAR(4) NULL DEFAULT NULL AFTER mode;
-- Existing mode IDs remain unchanged: 1 = Air, 2 = Surface (formerly Road).
-- max_weight is retained for compatibility but is no longer entered/imported.
