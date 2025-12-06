<?php $__env->startSection('title', $category->name . ' - EVANGELINE'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .category-header {
        text-align: center;
        padding: 4rem 0 3rem;
        border-bottom: 1px solid var(--pearl-gray);
    }
    
    .category-header h1 {
        font-size: 3rem;
        letter-spacing: 3px;
        margin-bottom: 1rem;
    }
    
    .category-header p {
        font-size: 1.1rem;
        color: #666;
        max-width: 700px;
        margin: 0 auto;
    }
    
    .catalog-container {
        display: grid;
        grid-template-columns: 250px 1fr;
        gap: 3rem;
        padding: 3rem 0;
    }
    
    .filters {
        position: sticky;
        top: 120px;
        height: fit-content;
    }
    
    .filter-group {
        margin-bottom: 2rem;
    }
    
    .filter-group h3 {
        font-size: 1rem;
        margin-bottom: 1rem;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    
    .filter-group select,
    .filter-group input {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid var(--pearl-gray);
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }
    
    .products-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
    }
    
    .product-card {
        background: var(--white);
        border: 1px solid var(--pearl-gray);
        transition: transform 0.3s;
        text-decoration: none;
        color: var(--black-soft);
    }
    
    .product-card:hover {
        transform: translateY(-5px);
    }
    
    .product-image {
        aspect-ratio: 3/4;
        overflow: hidden;
        background: var(--ivory);
    }
    
    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .product-info {
        padding: 1.5rem;
    }
    
    .product-info h4 {
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }
    
    .product-info .price {
        font-size: 1rem;
        color: var(--rose-gold);
        font-weight: 600;
    }
    
    .product-info .stock {
        font-size: 0.85rem;
        color: #666;
        margin-top: 0.5rem;
    }
    

</style>

<div class="category-header">
    <div class="container">
        <h1><?php echo e(strtoupper($category->name)); ?></h1>
        <p><?php echo e($category->description); ?></p>
    </div>
</div>

<div class="container">
    <div class="catalog-container">
        <!-- Filtros -->
        <aside class="filters">
            <form method="GET">
                <div class="filter-group">
                    <h3>Ordenar</h3>
                    <select name="sort" onchange="this.form.submit()">
                        <option value="latest" <?php echo e(request('sort') == 'latest' ? 'selected' : ''); ?>>Más recientes</option>
                        <option value="price_asc" <?php echo e(request('sort') == 'price_asc' ? 'selected' : ''); ?>>Precio: Menor a Mayor</option>
                        <option value="price_desc" <?php echo e(request('sort') == 'price_desc' ? 'selected' : ''); ?>>Precio: Mayor a Menor</option>
                        <option value="name" <?php echo e(request('sort') == 'name' ? 'selected' : ''); ?>>Nombre A-Z</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <h3>Precio</h3>
                    <input type="number" name="price_min" placeholder="Mínimo" value="<?php echo e(request('price_min')); ?>" step="0.01">
                    <input type="number" name="price_max" placeholder="Máximo" value="<?php echo e(request('price_max')); ?>" step="0.01">
                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;">Aplicar</button>
                </div>
            </form>
        </aside>
        
        <!-- Productos -->
        <div>
            <?php if($products->count() > 0): ?>
                <div class="products-grid">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('client.product', $product->id)); ?>" class="product-card">
                        <div class="product-image">
                            <img src="<?php echo e($product->image ? asset($product->image) : 'https://via.placeholder.com/600x800/F5F4EF/1C1B1F?text=' . urlencode($product->name)); ?>" alt="<?php echo e($product->name); ?>">
                        </div>
                        <div class="product-info">
                            <h4><?php echo e($product->name); ?></h4>
                            <p class="price">S/<?php echo e(number_format($product->price, 2)); ?></p>
                            <p class="stock"><?php echo e($product->stock > 0 ? 'Disponible' : 'Agotado'); ?></p>
                        </div>
                    </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                
                <!-- Paginación -->
                <?php echo e($products->links()); ?>

            <?php else: ?>
                <div style="text-align: center; padding: 4rem 0;">
                    <h3>No hay productos disponibles en esta categoría</h3>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.client', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vladb\Desktop\CICLO 3\base de datos avanzado\PROYECTO FINAL\evangeline-FINAL\resources\views/client/category.blade.php ENDPATH**/ ?>