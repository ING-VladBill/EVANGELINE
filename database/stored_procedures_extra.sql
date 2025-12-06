-- ============================================
-- STORED PROCEDURES ADICIONALES - NIVEL GOD
-- ============================================

DELIMITER $$

-- ============================================
-- 6. sp_sales_by_category
-- Ventas por categoría (para análisis de rendimiento)
-- ============================================
DROP PROCEDURE IF EXISTS sp_sales_by_category$$

CREATE PROCEDURE sp_sales_by_category()
BEGIN
    SELECT 
        c.id,
        c.name as category_name,
        COUNT(DISTINCT o.id) as total_orders,
        SUM(oi.quantity) as total_units_sold,
        SUM(oi.quantity * oi.price) as total_revenue,
        AVG(oi.price) as average_price
    FROM categories c
    INNER JOIN products p ON c.id = p.category_id
    INNER JOIN order_items oi ON p.id = oi.product_id
    INNER JOIN orders o ON oi.order_id = o.id
    WHERE o.status != 'cancelado'
    GROUP BY c.id, c.name
    ORDER BY total_revenue DESC;
END$$

-- ============================================
-- 7. sp_products_low_stock
-- Productos con stock bajo (alertas de inventario)
-- ============================================
DROP PROCEDURE IF EXISTS sp_products_low_stock$$

CREATE PROCEDURE sp_products_low_stock(
    IN p_threshold INT
)
BEGIN
    SELECT 
        p.id,
        p.name,
        p.stock,
        c.name as category_name,
        p.price,
        COALESCE(SUM(oi.quantity), 0) as total_sold,
        p.status
    FROM products p
    INNER JOIN categories c ON p.category_id = c.id
    LEFT JOIN order_items oi ON p.id = oi.product_id
    WHERE p.stock < p_threshold 
        AND p.status = 'active'
    GROUP BY p.id, p.name, p.stock, c.name, p.price, p.status
    ORDER BY p.stock ASC, total_sold DESC;
END$$

-- ============================================
-- 8. sp_revenue_by_payment_method
-- Ingresos por método de pago (análisis financiero)
-- ============================================
DROP PROCEDURE IF EXISTS sp_revenue_by_payment_method$$

CREATE PROCEDURE sp_revenue_by_payment_method()
BEGIN
    SELECT 
        payment_method,
        COUNT(*) as total_orders,
        SUM(total) as total_revenue,
        AVG(total) as average_order_value,
        MIN(total) as min_order,
        MAX(total) as max_order,
        ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM orders WHERE status != 'cancelado')), 2) as percentage_of_orders
    FROM orders
    WHERE status != 'cancelado'
        AND payment_method IS NOT NULL
    GROUP BY payment_method
    ORDER BY total_revenue DESC;
END$$

DELIMITER ;

-- ============================================
-- FIN DE STORED PROCEDURES ADICIONALES
-- ============================================
