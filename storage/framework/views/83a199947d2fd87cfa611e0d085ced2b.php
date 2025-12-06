<?php $__env->startSection('content'); ?>
<style>
    body {
        margin: 0;
        padding: 0;
        overflow-x: hidden;
    }
    
    /* Contenedor del grid con logo */
    .home-container {
        position: relative;
        width: 100%;
    }
    
    /* Logo estático centrado - NO FIXED */
    .home-logo-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 10;
        pointer-events: none;
        text-align: center;
    }
    
    .home-logo-text {
        font-family: 'Playfair Display', serif;
        font-size: 3rem;
        font-weight: 400;
        letter-spacing: 0.3em;
        color: #F5F5F0;
        text-transform: uppercase;
        margin: 0;
        text-shadow: 
            0 0 30px rgba(0,0,0,0.9),
            0 0 50px rgba(0,0,0,0.8),
            0 3px 6px rgba(0,0,0,1),
            3px 3px 10px rgba(0,0,0,0.9),
            -1px -1px 0 rgba(0,0,0,0.8),
            1px -1px 0 rgba(0,0,0,0.8),
            -1px 1px 0 rgba(0,0,0,0.8),
            1px 1px 0 rgba(0,0,0,0.8);
    }
    
    /* Grid principal: 2 cuadrados grandes arriba */
    .hero-grid-top {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0;
        height: calc((100vh - 80px) * 0.5);
        width: 100%;
        position: relative;
    }
    
    /* Grid inferior: 3 rectángulos */
    .hero-grid-bottom {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0;
        height: calc((100vh - 80px) * 0.5);
        width: 100%;
    }
    
    .category-panel {
        position: relative;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        display: block;
        text-decoration: none;
    }
    
    .category-panel:hover {
        transform: scale(1.02);
        z-index: 5;
    }
    
    .category-panel img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.8s ease;
    }
    
    .category-panel:hover img {
        transform: scale(1.05);
    }
    
    .category-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
        padding: 3rem;
        color: white;
    }
    
    .category-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 400;
        letter-spacing: 0.1em;
        margin-bottom: 0;
        text-transform: uppercase;
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
        transition: all 0.3s ease;
    }
    
    .category-panel:hover .category-title {
        letter-spacing: 0.15em;
        color: #D8B4A0;
    }
    
    @media (max-width: 768px) {
        .home-logo-text {
            font-size: 2rem;
            letter-spacing: 0.2em;
            padding: 0.75rem 1.5rem;
        }
        
        .hero-grid-top {
            grid-template-columns: 1fr;
            height: auto;
        }
        
        .hero-grid-bottom {
            grid-template-columns: 1fr;
            height: auto;
        }
        
        .category-panel {
            height: 40vh;
        }
        
        .category-title {
            font-size: 1.8rem;
        }
    }
</style>

<div class="home-container">
    <!-- Logo estático centrado sobre el grid -->
    <div class="home-logo-overlay">
        <h1 class="home-logo-text">EVANGELINE</h1>
    </div>
    
    <!-- Grid superior: 2 cuadrados grandes -->
    <div class="hero-grid-top">
        <!-- Panel 1: Moda Y Accesorios -->
        <a href="<?php echo e(route('client.category', 'moda-y-accesorios')); ?>" class="category-panel">
            <img src="<?php echo e(asset('images/categories/moda-y-accesorios.jpg')); ?>" alt="Moda Y Accesorios">
            <div class="category-overlay">
                <h2 class="category-title">Moda Y Accesorios</h2>
            </div>
        </a>
        
        <!-- Panel 2: Perfume Y Belleza -->
        <a href="<?php echo e(route('client.category', 'perfume-y-belleza')); ?>" class="category-panel">
            <img src="<?php echo e(asset('images/categories/perfume-y-belleza.jpg')); ?>" alt="Perfume Y Belleza">
            <div class="category-overlay">
                <h2 class="category-title">Perfume Y Belleza</h2>
            </div>
        </a>
    </div>
    
    <!-- Grid inferior: 3 rectángulos -->
    <div class="hero-grid-bottom">
        <!-- Panel 3: Tecnología -->
        <a href="<?php echo e(route('client.category', 'tecnologia')); ?>" class="category-panel">
            <img src="<?php echo e(asset('images/categories/tecnologia.jpg')); ?>" alt="Tecnología">
            <div class="category-overlay">
                <h2 class="category-title">Tecnología</h2>
            </div>
        </a>
        
        <!-- Panel 4: Joyería -->
        <a href="<?php echo e(route('client.category', 'joyeria')); ?>" class="category-panel">
            <img src="<?php echo e(asset('images/categories/joyeria.jpg')); ?>" alt="Joyería">
            <div class="category-overlay">
                <h2 class="category-title">Joyería</h2>
            </div>
        </a>
        
        <!-- Panel 5: Maison -->
        <a href="<?php echo e(route('client.category', 'maison')); ?>" class="category-panel">
            <img src="<?php echo e(asset('images/categories/maison.jpg')); ?>" alt="Maison">
            <div class="category-overlay">
                <h2 class="category-title">Maison</h2>
            </div>
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.client', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vladb\Desktop\CICLO 3\base de datos avanzado\PROYECTO FINAL\EVANGELINE\EVANGELINE\resources\views/client/home.blade.php ENDPATH**/ ?>