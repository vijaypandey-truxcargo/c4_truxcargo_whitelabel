CREATE TABLE customer_weight_addition_rates (
    id INT NOT NULL AUTO_INCREMENT,
    customer_id INT NOT NULL,
    on_addition DECIMAL(12,2) NOT NULL,
    lower_wt_box DECIMAL(12,2) NOT NULL,
    upper_wt_box DECIMAL(12,2) NOT NULL,
    rate DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_customer_weight_range (customer_id, lower_wt_box),
    CONSTRAINT fk_customer_weight_rates_registration FOREIGN KEY (customer_id)
        REFERENCES registration (id) ON DELETE CASCADE
) ENGINE=InnoDB;