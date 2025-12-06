-- ============================================
-- CORRECCIÓN: sp_dashboard_stats
-- Actualiza el stored procedure para devolver las columnas correctas
-- ============================================

DELIMITER $$

DROP PROCEDURE IF EXISTS sp_dashboard_stats$$

CREATE PROCEDURE sp_dashboard_stats()
BEGIN
    DECLARE v_total_sales DECIMAL(10,2);
    DECLARE v_total_orders INT;
    DECLARE v_total_customers INT;
    DECLARE v_total_products INT;
    DECLARE v_low_stock_products INT;
    DECLARE v_pending_orders INT;
    DECLARE v_monthly_sales DECIMAL(10,2);
    DECLARE v_monthly_orders INT;
    
    -- Total de ventas (todos los tiempos, excluyendo cancelados)
    SELECT COALESCE(SUM(total), 0) INTO v_total_sales
    FROM orders
    WHERE status != 'cancelado';
    
    -- Total de pedidos
    SELECT COUNT(*) INTO v_total_orders
    FROM orders
    WHERE status != 'cancelado';
    
    -- Total de clientes registrados
    SELECT COUNT(*) INTO v_total_customers
    FROM users
    WHERE role = 'cliente' AND status = 'active';
    
    -- Total de productos activos
    SELECT COUNT(*) INTO v_total_products
    FROM products
    WHERE status = 'active';
    
    -- Productos con stock bajo (menos de 10 unidades)
    SELECT COUNT(*) INTO v_low_stock_products
    FROM products
    WHERE stock < 10 AND status = 'active';
    
    -- Pedidos pendientes de procesar
    SELECT COUNT(*) INTO v_pending_orders
    FROM orders
    WHERE status IN ('pendiente', 'pagado');
    
    -- Ventas del mes actual
    SELECT COALESCE(SUM(total), 0) INTO v_monthly_sales
    FROM orders
    WHERE MONTH(created_at) = MONTH(CURDATE())
        AND YEAR(created_at) = YEAR(CURDATE())
        AND status != 'cancelado';
    
    -- Pedidos del mes actual
    SELECT COUNT(*) INTO v_monthly_orders
    FROM orders
    WHERE MONTH(created_at) = MONTH(CURDATE())
        AND YEAR(created_at) = YEAR(CURDATE())
        AND status != 'cancelado';
    
    -- Retornar todas las estadísticas con los nombres correctos
    SELECT 
        v_total_sales as total_revenue,
        v_total_orders as total_orders,
        v_total_customers as total_customers,
        v_total_products as total_products,
        v_low_stock_products as low_stock_products,
        v_pending_orders as pending_orders,
        v_monthly_sales as monthly_sales,
        v_monthly_orders as monthly_orders;
END$$

DELIMITER ;
