USE pr19_shop;
SHOW INDEX FROM orders;
SHOW INDEX FROM customers;
SHOW GLOBAL STATUS LIKE 'Slow_queries';
SHOW GLOBAL STATUS LIKE 'Innodb_buffer_pool_read%';
SELECT table_name, data_length, index_length FROM information_schema.tables WHERE table_schema='pr19_shop';
-- Optional, requires access and TABLE log output:
-- SELECT start_time,query_time,rows_examined,sql_text FROM mysql.slow_log ORDER BY start_time DESC LIMIT 10;
