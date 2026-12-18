USE pr19_shop;
-- Only after all experiments; preserves FK indexes.
DROP INDEX ix_orders_date_status ON orders;
DROP INDEX ix_orders_status ON orders;
DROP INDEX ix_orders_date ON orders;
DROP INDEX ix_customers_email ON customers;
-- Composite index may replace automatically created FK index; ensure alternative first.
CREATE INDEX ix_orders_customer_reset ON orders(customer_id);
DROP INDEX ix_orders_customer_date ON orders;
