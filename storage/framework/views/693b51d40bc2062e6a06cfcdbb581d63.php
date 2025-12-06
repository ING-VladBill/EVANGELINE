<?php $__env->startSection('title', 'Checkout - EVANGELINE'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .checkout-container {
        padding: 4rem 0;
    }
    
    .checkout-header {
        text-align: center;
        margin-bottom: 3rem;
    }
    
    .checkout-header h1 {
        font-size: 2.5rem;
        letter-spacing: 2px;
    }
    
    .checkout-content {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 3rem;
    }
    
    .checkout-form {
        background: var(--white);
        border: 1px solid var(--pearl-gray);
        padding: 2rem;
    }
    
    .form-section {
        margin-bottom: 2rem;
    }
    
    .form-section h3 {
        font-size: 1.2rem;
        margin-bottom: 1rem;
        letter-spacing: 1px;
    }
    
    .form-group {
        margin-bottom: 1rem;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
        font-weight: 500;
    }
    
    .form-group input,
    .form-group select {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid var(--pearl-gray);
        font-size: 0.9rem;
    }
    
    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: var(--rose-gold);
    }
    
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    
    .order-summary {
        background: var(--white);
        border: 1px solid var(--pearl-gray);
        padding: 2rem;
        height: fit-content;
        position: sticky;
        top: 120px;
    }
    
    .order-summary h3 {
        font-size: 1.3rem;
        margin-bottom: 1.5rem;
        letter-spacing: 1px;
    }
    
    .order-item {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--pearl-gray);
        font-size: 0.9rem;
    }
    
    .order-total {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0;
        font-size: 1.2rem;
        font-weight: 600;
        border-top: 2px solid var(--black-soft);
        margin-top: 1rem;
    }
</style>

<div class="container checkout-container">
    <div class="checkout-header">
        <h1>FINALIZAR COMPRA</h1>
    </div>
    
    <form action="<?php echo e(route('checkout.process')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="checkout-content">
            <!-- Formulario de Checkout -->
            <div class="checkout-form">
                <!-- Dirección de Envío -->
                <div class="form-section">
                    <h3>DIRECCIÓN DE ENVÍO</h3>
                    
                    <div class="form-group">
                        <label for="street">Dirección *</label>
                        <input type="text" id="street" name="shipping_address[street]" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">Ciudad *</label>
                            <input type="text" id="city" name="shipping_address[city]" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="state">Estado/Provincia *</label>
                            <input type="text" id="state" name="shipping_address[state]" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="zip">Código Postal *</label>
                            <input type="text" id="zip" name="shipping_address[zip]" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="country">País *</label>
                            <input type="text" id="country" name="shipping_address[country]" required>
                        </div>
                    </div>
                </div>
                
                <!-- Método de Pago -->
                <div class="form-section">
                    <h3>MÉTODO DE PAGO</h3>
                    
                    <div class="form-group">
                        <label for="payment_method">Selecciona un método *</label>
                        <select id="payment_method" name="payment_method" required>
                            <option value="">-- Seleccionar --</option>
                            <option value="tarjeta_credito">Tarjeta de Crédito</option>
                            <option value="tarjeta_debito">Tarjeta de Débito</option>
                            <option value="paypal">PayPal</option>
                            <option value="transferencia">Transferencia Bancaria</option>
                        </select>
                    </div>
                    
                    <p style="font-size: 0.85rem; color: #666; margin-top: 1rem;">
                        * Este es un sistema de demostración. No se procesarán pagos reales.
                    </p>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1rem;">
                    CONFIRMAR PEDIDO
                </button>
            </div>
            
            <!-- Resumen del Pedido -->
            <div class="order-summary">
                <h3>RESUMEN DEL PEDIDO</h3>
                
                <?php $__currentLoopData = $cart->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="order-item">
                    <span><?php echo e($item->product->name); ?> (x<?php echo e($item->quantity); ?>)</span>
                    <span>S/<?php echo e(number_format($item->subtotal(), 2)); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                
                <div class="order-item" style="border-bottom: none;">
                    <span>Envío</span>
                    <span>Gratis</span>
                </div>
                
                <div class="order-total">
                    <span>TOTAL</span>
                    <span>S/<?php echo e(number_format($cart->total(), 2)); ?></span>
                </div>
                
                <div style="margin-top: 2rem; padding: 1rem; background: var(--ivory); font-size: 0.85rem;">
                    <p><strong>✓ Envío gratis</strong></p>
                    <p><strong>✓ Devoluciones en 30 días</strong></p>
                    <p><strong>✓ Garantía de autenticidad</strong></p>
                </div>
            </div>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.client', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vladb\Desktop\CICLO 3\base de datos avanzado\PROYECTO FINAL\evangeline-FINAL\resources\views/client/checkout.blade.php ENDPATH**/ ?>