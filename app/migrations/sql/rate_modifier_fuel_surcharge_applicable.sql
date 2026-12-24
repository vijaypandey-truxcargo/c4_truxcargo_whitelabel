ALTER TABLE rate_modifier
    ADD COLUMN is_fuel_surcharge_applicable TINYINT(1) NOT NULL DEFAULT 0 AFTER is_destination_oda;

UPDATE rate_modifier rm
JOIN charge c ON c.id = rm.charge_id
SET rm.is_fuel_surcharge_applicable = 1
WHERE c.is_fsc_applicable_sales = 1;