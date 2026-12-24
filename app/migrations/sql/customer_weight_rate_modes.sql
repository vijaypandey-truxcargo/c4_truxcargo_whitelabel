ALTER TABLE customer_weight_addition_rates ADD COLUMN IF NOT EXISTS rate_mode ENUM('ALL','SURFACE','AIR','DP') NOT NULL DEFAULT 'ALL' AFTER customer_id;
