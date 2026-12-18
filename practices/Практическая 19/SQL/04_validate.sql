USE pr19_shop;
SELECT 'categories' AS table_name, COUNT(*) AS row_count FROM categories
UNION ALL
SELECT 'suppliers' AS table_name, COUNT(*) AS row_count FROM suppliers
UNION ALL
SELECT 'customers' AS table_name, COUNT(*) AS row_count FROM customers
UNION ALL
SELECT 'products' AS table_name, COUNT(*) AS row_count FROM products
UNION ALL
SELECT 'orders' AS table_name, COUNT(*) AS row_count FROM orders
UNION ALL
SELECT 'order_items' AS table_name, COUNT(*) AS row_count FROM order_items
UNION ALL
SELECT 'payments' AS table_name, COUNT(*) AS row_count FROM payments
UNION ALL
SELECT 'shipments' AS table_name, COUNT(*) AS row_count FROM shipments;
SELECT status,COUNT(*) FROM orders GROUP BY status;
SELECT COUNT(*) AS inconsistent_totals FROM orders o JOIN (SELECT order_id,SUM(quantity*price) total FROM order_items GROUP BY order_id) i USING(order_id) WHERE o.total_amount<>i.total;
