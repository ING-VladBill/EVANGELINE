<?php $__env->startSection('title', 'Carrito de Compras - EVANGELINE'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .cart-container {
        padding: 4rem 0;
        min-height: 60vh;
    }
    
    .cart-header {
        text-align: center;
        margin-bottom: 3rem;
    }
    
    .cart-header h1 {
        font-size: 2.5rem;
        letter-spacing: 2px;
        margin-bottom: 0.5rem;
    }
    
    .cart-content {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 3rem;
    }
    
    .cart-items {
        background: var(--white);
        border: 1px solid var(--pearl-gray);
        padding: 2rem;
    }
    
    .cart-item {
        display: grid;
        grid-template-columns: 120px 1fr auto;
        gap: 1.5rem;
        padding: 1.5rem 0;
        border-bottom: 1px solid var(--pearl-gray);
    }
    
    .cart-item:last-child {
        border-bottom: none;
    }
    
    .cart-item-image {
        width: 120px;
        height: 160px;
        background: var(--ivory);
        overflow: hidden;
    }
    
    .cart-item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .cart-item-details h3 {
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
    }
    
    .cart-item-details .price {
        color: var(--rose-gold);
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }
    
    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .quantity-controls input {
        width: 60px;
        padding: 0.5rem;
        border: 1px solid var(--pearl-gray);
        text-align: center;
    }
    
    .cart-item-actions {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: flex-end;
    }
    
    .cart-item-actions .subtotal {
        font-size: 1.2rem;
        font-weight: 600;
    }
    
    .cart-summary {
        background: var(--white);
        border: 1px solid var(--pearl-gray);
        padding: 2rem;
        height: fit-content;
        position: sticky;
        top: 120px;
    }
    
    .cart-summary h2 {
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
        letter-spacing: 1px;
    }
    
    .summary-line {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--pearl-gray);
    }
    
    .summary-line.total {
        font-size: 1.3rem;
        font-weight: 600;
        border-top: 2px solid var(--black-soft);
        border-bottom: none;
        margin-top: 1rem;
        padding-top: 1rem;
    }
    
    .empty-cart {
        text-align: center;
        padding: 4rem 0;
    }
    
    .empty-cart h2 {
        font-size: 2rem;
        margin-bottom: 1rem;
    }
    
    /* Indicador de actualización */
    .updating {
        opacity: 0.6;
        pointer-events: none;
    }
</style>

<div class="container cart-container">
    <div class="cart-header">
        <h1>CARRITO DE COMPRAS</h1>
    </div>
    
    <?php if($cart && $cart->items->count() > 0): ?>
    <div class="cart-content">
        <!-- Items del Carrito -->
        <div class="cart-items">
            <?php $__currentLoopData = $cart->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="cart-item" data-item-id="<?php echo e($item->id); ?>">
                <div class="cart-item-image">
                    <img src="<?php echo e($item->product->image ? asset($item->product->image) : 'https://via.placeholder.com/120x160/F5F4EF/1C1B1F'); ?>" alt="<?php echo e($item->product->name); ?>">
                </div>
                
                <div class="cart-item-details">
                    <h3><?php echo e($item->product->name); ?></h3>
                    <p class="price">S/<?php echo e(number_format($item->price, 2)); ?></p>
                    
                    <form action="<?php echo e(route('cart.update', $item->id)); ?>" method="POST" class="quantity-controls quantity-form">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        <label>Cantidad:</label>
                        <input type="number" 
                               name="quantity" 
                               value="<?php echo e($item->quantity); ?>" 
                               min="1" 
                               max="<?php echo e($item->product->stock); ?>" 
                               class="quantity-input"
                               data-item-id="<?php echo e($item->id); ?>"
                               data-price="<?php echo e($item->price); ?>">
                    </form>
                </div>
                
                <div class="cart-item-actions">
                    <p class="subtotal" data-subtotal-id="<?php echo e($item->id); ?>">S/<?php echo e(number_format($item->subtotal(), 2)); ?></p>
                    
                    <form action="<?php echo e(route('cart.remove', $item->id)); ?>" method="POST" class="delete-form">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" 
                                class="delete-btn"
                                style="background: none; border: none; color: #dc3545; cursor: pointer; text-decoration: underline; font-size: 0.9rem;">
                            Eliminar
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <!-- Resumen del Carrito -->
        <div class="cart-summary">
            <h2>RESUMEN</h2>
            
            <div class="summary-line">
                <span>Subtotal</span>
                <span id="cart-subtotal">S/<?php echo e(number_format($cart->total(), 2)); ?></span>
            </div>
            
            <div class="summary-line">
                <span>Envío</span>
                <span>Gratis</span>
            </div>
            
            <div class="summary-line total">
                <span>TOTAL</span>
                <span id="cart-total">S/<?php echo e(number_format($cart->total(), 2)); ?></span>
            </div>
            
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('checkout.index')); ?>" class="btn btn-primary" style="width: 100%; margin-top: 2rem; text-align: center; padding: 1rem;">
                    PROCEDER AL PAGO
                </a>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="btn btn-primary" style="width: 100%; margin-top: 2rem; text-align: center; padding: 1rem;">
                    INICIAR SESIÓN PARA COMPRAR
                </a>
            <?php endif; ?>
            
            <a href="<?php echo e(route('client.home')); ?>" class="btn" style="width: 100%; margin-top: 1rem; text-align: center; padding: 1rem;">
                SEGUIR COMPRANDO
            </a>
        </div>
    </div>
    <?php else: ?>
    <div class="empty-cart">
        <h2>Tu carrito está vacío</h2>
        <p style="margin-bottom: 2rem; color: #666;">Descubre nuestra colección de productos de lujo</p>
        <a href="<?php echo e(route('client.home')); ?>" class="btn btn-primary">EXPLORAR PRODUCTOS</a>
    </div>
    <?php endif; ?>
</div>

<script>
// ============================================
// CORRECCIÓN ERROR #3: Actualización automática del carrito
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    // Actualización automática al cambiar cantidad
    const quantityInputs = document.querySelectorAll('.quantity-input');
    
    quantityInputs.forEach(input => {
        let timeoutId;
        
        input.addEventListener('change', function() {
            const form = this.closest('.quantity-form');
            const itemId = this.dataset.itemId;
            const price = parseFloat(this.dataset.price);
            const quantity = parseInt(this.value);
            
            // Mostrar indicador de actualización
            const cartItem = document.querySelector(`[data-item-id="${itemId}"]`);
            cartItem.classList.add('updating');
            
            // Actualizar subtotal inmediatamente (feedback visual)
            const subtotal = price * quantity;
            const subtotalElement = document.querySelector(`[data-subtotal-id="${itemId}"]`);
            subtotalElement.textContent = `S/${subtotal.toFixed(2)}`;
            
            // Enviar formulario después de un pequeño delay (para evitar múltiples envíos)
            clearTimeout(timeoutId);
            timeoutId = setTimeout(() => {
                form.submit();
            }, 500);
        });
    });
});

// ============================================
// CORRECCIÓN ERROR #4: Confirmación mejorada al eliminar
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const deleteForms = document.querySelectorAll('.delete-form');
    
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Obtener nombre del producto
            const cartItem = this.closest('.cart-item');
            const productName = cartItem.querySelector('h3').textContent;
            
            // Mostrar confirmación personalizada
            const confirmed = confirm(
                `¿Está seguro de que desea eliminar "${productName}" del carrito?\n\n` +
                `Esta acción no se puede deshacer.`
            );
            
            if (confirmed) {
                // Mostrar indicador de eliminación
                cartItem.style.opacity = '0.5';
                cartItem.style.pointerEvents = 'none';
                
                // Enviar formulario
                this.submit();
            }
        });
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.client', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vladb\Desktop\CICLO 3\base de datos avanzado\PROYECTO FINAL\evangeline-FINAL\resources\views/client/cart.blade.php ENDPATH**/ ?>