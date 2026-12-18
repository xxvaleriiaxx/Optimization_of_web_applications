USE pr19_shop;
-- Run once on empty tables. Change 1 to 10 for large profile.
SET @scale=1;
CREATE TABLE pr19_gen_digits(n INT PRIMARY KEY);
INSERT INTO pr19_gen_digits VALUES (0),(1),(2),(3),(4),(5),(6),(7),(8),(9);
CREATE TEMPORARY TABLE seq(n INT PRIMARY KEY);
INSERT INTO seq SELECT 1+d0.n*1 + d1.n*10 + d2.n*100 + d3.n*1000 + d4.n*10000 + d5.n*100000 FROM pr19_gen_digits d0 CROSS JOIN pr19_gen_digits d1 CROSS JOIN pr19_gen_digits d2 CROSS JOIN pr19_gen_digits d3 CROSS JOIN pr19_gen_digits d4 CROSS JOIN pr19_gen_digits d5 WHERE d0.n*1 + d1.n*10 + d2.n*100 + d3.n*1000 + d4.n*10000 + d5.n*100000<50000*@scale AND d0.n*1 + d1.n*10 + d2.n*100 + d3.n*1000 + d4.n*10000 + d5.n*100000<1000000;
INSERT INTO categories SELECT n, CONCAT('Category ',n) FROM seq WHERE n<=50;
INSERT INTO suppliers SELECT n, CONCAT('Supplier ',n), ELT(1+MOD(n,5),'Moscow','Kazan','Perm','Omsk','Tula') FROM seq WHERE n<=500;
INSERT INTO customers SELECT n, CONCAT('Customer ',n), CONCAT('user',n,'@example.test'), ELT(1+MOD(n,5),'Moscow','Kazan','Perm','Omsk','Tula'), DATE_ADD('2022-01-01',INTERVAL MOD(n,730) DAY) FROM seq WHERE n<=5000*@scale;
INSERT INTO products SELECT n,1+MOD(n,50),1+MOD(n,500),CONCAT('Product ',n),100+MOD(n*17,9000),MOD(n,200) FROM seq WHERE n<=2000*@scale;
INSERT INTO orders SELECT n,1+MOD(n*17,5000*@scale),DATE_ADD('2024-01-01',INTERVAL MOD(n*13,730) DAY),CASE WHEN MOD(n,100)=0 THEN 'cancelled' WHEN MOD(n,10)=0 THEN 'pending' ELSE 'completed' END,0 FROM seq WHERE n<=50000*@scale;
INSERT INTO order_items SELECT (o.order_id-1)*3+d.n+1,o.order_id,p.product_id,1+MOD(o.order_id+d.n,4),p.price FROM orders o CROSS JOIN pr19_gen_digits d JOIN products p ON p.product_id=1+MOD(o.order_id*19+d.n*31,2000*@scale) WHERE d.n<3;
UPDATE orders o JOIN (SELECT order_id,SUM(quantity*price) total FROM order_items GROUP BY order_id) i ON i.order_id=o.order_id SET o.total_amount=i.total;
INSERT INTO payments SELECT order_id,order_id,order_date,total_amount FROM orders WHERE status='completed';
INSERT INTO shipments SELECT order_id,order_id,DATE_ADD(order_date,INTERVAL 1 DAY),DATE_ADD(order_date,INTERVAL 4 DAY),'delivered' FROM orders WHERE status='completed' AND MOD(order_id,9)<>0;
DROP TABLE pr19_gen_digits;
ANALYZE TABLE customers,products,orders,order_items,payments,shipments;
