USE pr19_shop;
-- Execute each block separately; capture before and after. Run once.
-- 1. Простой индекс
EXPLAIN SELECT * FROM orders WHERE order_date = '2024-03-15';
EXPLAIN ANALYZE SELECT * FROM orders WHERE order_date = '2024-03-15';
CREATE INDEX ix_orders_date ON orders(order_date);
ANALYZE TABLE orders,customers;
EXPLAIN SELECT * FROM orders WHERE order_date = '2024-03-15';
EXPLAIN ANALYZE SELECT * FROM orders WHERE order_date = '2024-03-15';

-- 2. Селективность
EXPLAIN SELECT * FROM orders WHERE status='cancelled';
EXPLAIN ANALYZE SELECT * FROM orders WHERE status='cancelled';
CREATE INDEX ix_orders_status ON orders(status);
ANALYZE TABLE orders,customers;
EXPLAIN SELECT * FROM orders WHERE status='cancelled';
EXPLAIN ANALYZE SELECT * FROM orders WHERE status='cancelled';

-- 3. Условие WHERE
EXPLAIN SELECT * FROM orders WHERE DATE(order_date)='2024-03-15';
EXPLAIN ANALYZE SELECT * FROM orders WHERE DATE(order_date)='2024-03-15';
EXPLAIN SELECT * FROM orders WHERE order_date >= '2024-03-15' AND order_date < '2024-03-16';
EXPLAIN ANALYZE SELECT * FROM orders WHERE order_date >= '2024-03-15' AND order_date < '2024-03-16';

-- 4. Составной индекс
EXPLAIN SELECT order_id,order_date FROM orders WHERE customer_id=18 ORDER BY order_date DESC LIMIT 10;
EXPLAIN ANALYZE SELECT order_id,order_date FROM orders WHERE customer_id=18 ORDER BY order_date DESC LIMIT 10;
CREATE INDEX ix_orders_customer_date ON orders(customer_id,order_date);
ANALYZE TABLE orders,customers;
EXPLAIN SELECT order_id,order_date FROM orders WHERE customer_id=18 ORDER BY order_date DESC LIMIT 10;
EXPLAIN ANALYZE SELECT order_id,order_date FROM orders WHERE customer_id=18 ORDER BY order_date DESC LIMIT 10;

-- 5. JOIN
EXPLAIN SELECT o.order_id,c.full_name FROM customers c JOIN orders o USING(customer_id) WHERE c.email='user18@example.test';
EXPLAIN ANALYZE SELECT o.order_id,c.full_name FROM customers c JOIN orders o USING(customer_id) WHERE c.email='user18@example.test';
CREATE INDEX ix_customers_email ON customers(email);
ANALYZE TABLE orders,customers;
EXPLAIN SELECT o.order_id,c.full_name FROM customers c JOIN orders o USING(customer_id) WHERE c.email='user18@example.test';
EXPLAIN ANALYZE SELECT o.order_id,c.full_name FROM customers c JOIN orders o USING(customer_id) WHERE c.email='user18@example.test';

-- 6. GROUP BY
EXPLAIN SELECT status,COUNT(*) FROM orders WHERE order_date >= '2024-03-01' AND order_date < '2024-04-01' GROUP BY status;
EXPLAIN ANALYZE SELECT status,COUNT(*) FROM orders WHERE order_date >= '2024-03-01' AND order_date < '2024-04-01' GROUP BY status;
CREATE INDEX ix_orders_date_status ON orders(order_date,status);
ANALYZE TABLE orders,customers;
EXPLAIN SELECT status,COUNT(*) FROM orders WHERE order_date >= '2024-03-01' AND order_date < '2024-04-01' GROUP BY status;
EXPLAIN ANALYZE SELECT status,COUNT(*) FROM orders WHERE order_date >= '2024-03-01' AND order_date < '2024-04-01' GROUP BY status;
