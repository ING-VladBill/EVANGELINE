-- ============================================
-- STORED PROCEDURES PARA EVANGELINE
-- ============================================

DELIMITER $$

-- ============================================
-- 1. sp_create_order
-- Crea un pedido completo y descuenta el stock automáticamente
-- ============================================
DROP PROCEDURE IF EXISTS sp_create_order$$

CREATE PROCEDURE sp_create_order(
    IN p_user_id BIGINT UNSIGNED,
    IN p_cart_id BIGINT UNSIGNED,
    IN p_payment_method VARCHAR(255),
    IN p_shipping_address JSON
)
BEGIN
    DECLARE v_order_id BIGINT UNSIGNED;
    DECLARE v_total DECIMAL(10,2);
    DECLARE done INT DEFAULT FALSE;
    DECLARE v_product_id BIGINT UNSIGNED;
    DECLARE v_quantity INT;
    DECLARE v_price DECIMAL(10,2);
    DECLARE v_stock INT;
    
    -- Cursor para recorrer los items del carrito
    DECLARE cart_cursor CURSOR FOR 
        SELECT product_id, quantity, price 
        FROM cart_items 
        WHERE cart_id = p_cart_id;
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    -- Iniciar transacción
    START TRANSACTION;
    
    -- Calcular total del carrito
    SELECT SUM(quantity * price) INTO v_total
    FROM cart_items
    WHERE cart_id = p_cart_id;
    
    -- Crear el pedido
    INSERT INTO orders (user_id, total, status, payment_method, shipping_address, created_at, updated_at)
    VALUES (p_user_id, v_total, 'pendiente', p_payment_method, p_shipping_address, NOW(), NOW());
    
    SET v_order_id = LAST_INSERT_ID();
    
    -- Abrir cursor
    OPEN cart_cursor;
    
    read_loop: LOOP
        FETCH cart_cursor INTO v_product_id, v_quantity, v_price;
        
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        -- Verificar stock disponible
        SELECT stock INTO v_stock FROM products WHERE id = v_product_id;
        
        IF v_stock < v_quantity THEN
            -- Si no hay stock suficiente, revertir transacción
            ROLLBACK;
            SIGNAL SQLSTATE '45000' 
            SET MESSAGE_TEXT = 'Stock insuficiente para completar el pedido';
        END IF;
        
        -- Crear item del pedido
        INSERT INTO order_items (order_id, product_id, quantity, price, created_at, updated_at)
        VALUES (v_order_id, v_product_id, v_quantity, v_price, NOW(), NOW());
        
        -- Descontar stock
        UPDATE products 
        SET stock = stock - v_quantity, updated_at = NOW()
        WHERE id = v_product_id;
        
    END LOOP;
    
    CLOSE cart_cursor;
    
    -- Vaciar el carrito
    DELETE FROM cart_items WHERE cart_id = p_cart_id;
    
    -- Confirmar transacción
    COMMIT;
    
    -- Retornar el ID del pedido creado
    SELECT v_order_id as order_id, v_total as total;
    
END$$

-- ============================================
-- 2. sp_top_products
-- Obtiene los productos más vendidos
-- ============================================
DROP PROCEDURE IF EXISTS sp_top_products$$

CREATE PROCEDURE sp_top_products(
    IN p_limit INT
)
BEGIN
    SELECT 
        p.id,
        p.name,
        p.image,
        p.price,
        c.name as category_name,
        SUM(oi.quantity) as total_sold,
        COUNT(DISTINCT oi.order_id) as times_ordered
    FROM products p
    INNER JOIN order_items oi ON p.id = oi.product_id
    INNER JOIN categories c ON p.category_id = c.id
    GROUP BY p.id, p.name, p.image, p.price, c.name
    ORDER BY total_sold DESC
    LIMIT p_limit;
END$$

-- ============================================
-- 3. sp_sales_by_month
-- Estadísticas de ventas mensuales del año actual
-- ============================================
DROP PROCEDURE IF EXISTS sp_sales_by_month$$

CREATE PROCEDURE sp_sales_by_month()
BEGIN
    SELECT 
        MONTH(created_at) as month,
        MONTHNAME(created_at) as month_name,
        COUNT(*) as total_orders,
        SUM(total) as total_sales,
        AVG(total) as average_order_value
    FROM orders
    WHERE YEAR(created_at) = YEAR(CURDATE())
        AND status != 'cancelado'
    GROUP BY MONTH(created_at), MONTHNAME(created_at)
    ORDER BY MONTH(created_at);
END$$

-- ============================================
-- 4. sp_orders_by_user
-- Historial de pedidos de un usuario específico
-- ============================================
DROP PROCEDURE IF EXISTS sp_orders_by_user$$

CREATE PROCEDURE sp_orders_by_user(
    IN p_user_id BIGINT UNSIGNED
)
BEGIN
    SELECT 
        o.id,
        o.total,
        o.status,
        o.payment_method,
        o.created_at,
        COUNT(oi.id) as total_items,
        SUM(oi.quantity) as total_products
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    WHERE o.user_id = p_user_id
    GROUP BY o.id, o.total, o.status, o.payment_method, o.created_at
    ORDER BY o.created_at DESC;
END$$

-- ============================================
-- 5. sp_dashboard_stats
-- Estadísticas generales para el dashboard del admin
-- ============================================
DROP PROCEDURE IF EXISTS sp_dashboard_stats$$

CREATE PROCEDURE sp_dashboard_stats()
BEGIN
    DECLARE v_total_sales DECIMAL(10,2);
    DECLARE v_total_orders INT;
    DECLARE v_total_clients INT;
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
    SELECT COUNT(*) INTO v_total_clients
    FROM users
    WHERE role = 'cliente' AND status = 'active';
    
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
    
    -- Retornar todas las estadísticas
    SELECT 
        v_total_sales as total_sales,
        v_total_orders as total_orders,
        v_total_clients as total_clients,
        v_low_stock_products as low_stock_products,
        v_pending_orders as pending_orders,
        v_monthly_sales as monthly_sales,
        v_monthly_orders as monthly_orders;
END$$

DELIMITER ;

-- ============================================
-- FIN DE STORED PROCEDURES
-- ============================================
