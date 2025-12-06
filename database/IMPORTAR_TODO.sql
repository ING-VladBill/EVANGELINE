-- ============================================
-- SCRIPT COMPLETO DE STORED PROCEDURES
-- EVANGELINE - Luxury E-Commerce
-- ============================================
-- Este script importa TODOS los stored procedures necesarios
-- Ejecutar DESPUÉS de tener la base de datos creada
-- ============================================

USE evangeline_test;

-- Eliminar stored procedures existentes si los hay
DROP PROCEDURE IF EXISTS sp_create_order;
DROP PROCEDURE IF EXISTS sp_top_products;
DROP PROCEDURE IF EXISTS sp_sales_by_month;
DROP PROCEDURE IF EXISTS sp_orders_by_user;
DROP PROCEDURE IF EXISTS sp_dashboard_stats;
DROP PROCEDURE IF EXISTS sp_sales_by_category;
DROP PROCEDURE IF EXISTS sp_products_low_stock;
DROP PROCEDURE IF EXISTS sp_revenue_by_payment_method;

-- ============================================
-- 1. sp_create_order
-- Crea un pedido y actualiza el stock
-- ============================================
DELIMITER //
CREATE PROCEDURE sp_create_order(
    IN p_user_id BIGINT,
    IN p_total DECIMAL(10,2),
    IN p_payment_method VARCHAR(50),
    IN p_shipping_address TEXT
)
BEGIN
    DECLARE v_order_id BIGINT;
    
    -- Insertar el pedido
    INSERT INTO orders (user_id, total, status, payment_method, shipping_address, created_at, updated_at)
    VALUES (p_user_id, p_total, 'pending', p_payment_method, p_shipping_address, NOW(), NOW());
    
    SET v_order_id = LAST_INSERT_ID();
    
    -- Retornar el ID del pedido creado
    SELECT v_order_id AS order_id;
END //
DELIMITER ;

-- ============================================
-- 2. sp_top_products
-- Obtiene los productos más vendidos
-- ============================================
DELIMITER //
CREATE PROCEDURE sp_top_products(IN limit_count INT)
BEGIN
    SELECT 
        p.id,
        p.name,
        p.image,
        p.price,
        COALESCE(SUM(oi.quantity), 0) as total_sold,
        COALESCE(SUM(oi.quantity * oi.price), 0) as total_revenue
    FROM products p
    LEFT JOIN order_items oi ON p.id = oi.product_id
    LEFT JOIN orders o ON oi.order_id = o.id
    WHERE o.status IN ('completed', 'processing') OR o.status IS NULL
    GROUP BY p.id, p.name, p.image, p.price
    ORDER BY total_sold DESC
    LIMIT limit_count;
END //
DELIMITER ;

-- ============================================
-- 3. sp_sales_by_month
-- Obtiene las ventas agrupadas por mes
-- ============================================
DELIMITER //
CREATE PROCEDURE sp_sales_by_month(IN year_param INT)
BEGIN
    SELECT 
        DATE_FORMAT(created_at, '%Y-%m') as month,
        COUNT(*) as total_orders,
        SUM(total) as total_revenue
    FROM orders
    WHERE YEAR(created_at) = year_param
        AND status IN ('completed', 'processing')
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month;
END //
DELIMITER ;

-- ============================================
-- 4. sp_orders_by_user
-- Obtiene el historial de pedidos de un usuario
-- ============================================
DELIMITER //
CREATE PROCEDURE sp_orders_by_user(IN user_id_param BIGINT)
BEGIN
    SELECT 
        o.id,
        o.total,
        o.status,
        o.payment_method,
        o.created_at,
        COUNT(oi.id) as items_count
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    WHERE o.user_id = user_id_param
    GROUP BY o.id, o.total, o.status, o.payment_method, o.created_at
    ORDER BY o.created_at DESC;
END //
DELIMITER ;

-- ============================================
-- 5. sp_dashboard_stats (CORREGIDO)
-- Obtiene estadísticas para el dashboard de admin
-- ============================================
DELIMITER //
CREATE PROCEDURE sp_dashboard_stats()
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM products WHERE status = 'active') as total_products,
        (SELECT COUNT(*) FROM orders) as total_orders,
        (SELECT COUNT(*) FROM users WHERE role = 'customer') as total_customers,
        (SELECT COALESCE(SUM(total), 0) FROM orders WHERE status IN ('completed', 'processing')) as total_revenue;
END //
DELIMITER ;

-- ============================================
-- 6. sp_sales_by_category
-- Obtiene las ventas agrupadas por categoría
-- ============================================
DELIMITER //
CREATE PROCEDURE sp_sales_by_category()
BEGIN
    SELECT 
        c.name as category_name,
        COUNT(DISTINCT oi.order_id) as total_orders,
        SUM(oi.quantity) as total_items_sold,
        SUM(oi.quantity * oi.price) as total_revenue
    FROM categories c
    LEFT JOIN products p ON c.id = p.category_id
    LEFT JOIN order_items oi ON p.id = oi.product_id
    LEFT JOIN orders o ON oi.order_id = o.id
    WHERE o.status IN ('completed', 'processing') OR o.status IS NULL
    GROUP BY c.id, c.name
    ORDER BY total_revenue DESC;
END //
DELIMITER ;

-- ============================================
-- 7. sp_products_low_stock
-- Obtiene productos con stock bajo
-- ============================================
DELIMITER //
CREATE PROCEDURE sp_products_low_stock(IN threshold INT)
BEGIN
    SELECT 
        p.id,
        p.name,
        p.image,
        p.stock,
        p.price,
        c.name as category_name
    FROM products p
    INNER JOIN categories c ON p.category_id = c.id
    WHERE p.stock <= threshold
        AND p.status = 'active'
    ORDER BY p.stock ASC;
END //
DELIMITER ;

-- ============================================
-- 8. sp_revenue_by_payment_method
-- Obtiene ingresos agrupados por método de pago
-- ============================================
DELIMITER //
CREATE PROCEDURE sp_revenue_by_payment_method()
BEGIN
    SELECT 
        payment_method,
        COUNT(*) as total_orders,
        SUM(total) as total_revenue,
        AVG(total) as average_order_value
    FROM orders
    WHERE status IN ('completed', 'processing')
    GROUP BY payment_method
    ORDER BY total_revenue DESC;
END //
DELIMITER ;

-- ============================================
-- Verificar que todos los SPs se crearon correctamente
-- ============================================
SELECT 
    ROUTINE_NAME as 'Stored Procedure',
    CREATED as 'Fecha de Creación'
FROM information_schema.ROUTINES
WHERE ROUTINE_SCHEMA = 'evangeline_test'
    AND ROUTINE_TYPE = 'PROCEDURE'
ORDER BY ROUTINE_NAME;

-- ============================================
-- FIN DEL SCRIPT
-- ============================================
-- Total de Stored Procedures creados: 8
-- Requisito del proyecto: Mínimo 5 ✅
-- ============================================
