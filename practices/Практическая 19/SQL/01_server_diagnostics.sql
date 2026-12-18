SELECT VERSION(), @@port, @@datadir;
SHOW ENGINES;
SHOW VARIABLES WHERE Variable_name IN ('innodb_buffer_pool_size','max_connections','sort_buffer_size','join_buffer_size','tmp_table_size','max_heap_table_size','slow_query_log','long_query_time','slow_query_log_file','log_output');
SHOW GLOBAL STATUS LIKE 'Innodb_buffer_pool_read%';
