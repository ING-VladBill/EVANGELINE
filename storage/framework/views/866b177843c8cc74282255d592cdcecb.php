<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'EVANGELINE - Luxury E-Commerce'); ?></title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    
    <style>
        :root {
            --ivory: #F5F4EF;
            --black-soft: #1C1B1F;
            --pearl-gray: #E0E0E4;
            --rose-gold: #D8B4A0;
            --white: #FFFFFF;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--ivory);
            color: var(--black-soft);
            line-height: 1.6;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 500;
            letter-spacing: 0.5px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        /* Navbar */
        .navbar {
            background-color: var(--white);
            border-bottom: 1px solid var(--pearl-gray);
            padding: 1.5rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .navbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 600;
            letter-spacing: 3px;
            color: var(--black-soft);
            text-decoration: none;
        }
        
        .nav-links {
            display: flex;
            gap: 3rem;
            list-style: none;
        }
        
        .nav-links a {
            color: var(--black-soft);
            text-decoration: none;
            font-size: 0.9rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: var(--rose-gold);
        }
        
        .nav-icons {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }
        
        .nav-icons a {
            color: var(--black-soft);
            text-decoration: none;
            font-size: 1.1rem;
            transition: color 0.3s;
        }
        
        .nav-icons a:hover {
            color: var(--rose-gold);
        }
        
        /* Buttons */
        .btn {
            padding: 0.75rem 2rem;
            border: 1px solid var(--black-soft);
            background: transparent;
            color: var(--black-soft);
            font-size: 0.9rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn:hover {
            background: var(--black-soft);
            color: var(--white);
        }
        
        .btn-primary {
            background: var(--black-soft);
            color: var(--white);
        }
        
        .btn-primary:hover {
            background: var(--rose-gold);
            border-color: var(--rose-gold);
        }
        
        /* Footer */
        .footer {
            background-color: var(--black-soft);
            color: var(--white);
            padding: 4rem 0 2rem;
            margin-top: 6rem;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }
        
        .footer h4 {
            margin-bottom: 1rem;
            font-size: 1rem;
            letter-spacing: 2px;
        }
        
        .footer ul {
            list-style: none;
        }
        
        .footer ul li {
            margin-bottom: 0.5rem;
        }
        
        .footer a {
            color: var(--pearl-gray);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }
        
        .footer a:hover {
            color: var(--rose-gold);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            font-size: 0.85rem;
            color: var(--pearl-gray);
        }
        
        /* Alerts */
        .alert {
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 3px solid;
        }
        
        .alert-success {
            background-color: #d4edda;
            border-color: #28a745;
            color: #155724;
        }
        
        .alert-error {
            background-color: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }
        
        /* Chatbot Button */
        .chatbot-button {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--black-soft);
            color: var(--white);
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            transition: all 0.3s;
            z-index: 999;
        }
        
        .chatbot-button:hover {
            background: var(--rose-gold);
            transform: scale(1.1);
        }
    </style>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container navbar-content">
            <a href="<?php echo e(route('client.home')); ?>" class="logo">EVANGELINE</a>
            
            <ul class="nav-links">
                <li><a href="<?php echo e(route('client.category', 'moda-y-accesorios')); ?>">Moda</a></li>
                <li><a href="<?php echo e(route('client.category', 'perfume-y-belleza')); ?>">Perfume</a></li>
                <li><a href="<?php echo e(route('client.category', 'joyeria')); ?>">Joyería</a></li>
                <li><a href="<?php echo e(route('client.category', 'tecnologia')); ?>">Tecnología</a></li>
                <li><a href="<?php echo e(route('client.category', 'maison')); ?>">Maison</a></li>
            </ul>
            
            <div class="nav-icons">
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isAdmin()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" title="Admin" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Admin</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('client.orders.index')); ?>" title="Mis Pedidos" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Pedidos</a>
                    <?php endif; ?>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" style="display: inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" style="background: none; border: none; color: var(--black-soft); cursor: pointer; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; font-family: 'Inter', sans-serif;" title="Cerrar Sesión">Salir</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" title="Iniciar Sesión" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Ingresar</a>
                    <a href="<?php echo e(route('register')); ?>" title="Registrarse" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Registro</a>
                <?php endif; ?>
                <a href="<?php echo e(route('cart.index')); ?>" title="Carrito" style="position: relative; display: inline-block;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--black-soft);">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->cart && auth()->user()->cart->items->count() > 0): ?>
                        <span style="position: absolute; top: -8px; right: -8px; background: var(--rose-gold); color: white; border-radius: 50%; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: 600;"><?php echo e(auth()->user()->cart->items->count()); ?></span>
                        <?php endif; ?>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <?php if(session('success')): ?>
            <div class="container" style="margin-top: 2rem;">
                <div class="alert alert-success"><?php echo e(session('success')); ?></div>
            </div>
        <?php endif; ?>
        
        <?php if(session('error')): ?>
            <div class="container" style="margin-top: 2rem;">
                <div class="alert alert-error"><?php echo e(session('error')); ?></div>
            </div>
        <?php endif; ?>
        
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div>
                    <h4>EVANGELINE</h4>
                    <p style="color: var(--pearl-gray); font-size: 0.9rem;">
                        Lujo contemporáneo para quienes aprecian la excelencia.
                    </p>
                </div>
                <div>
                    <h4>COMPRAR</h4>
                    <ul>
                        <li><a href="<?php echo e(route('client.category', 'moda-y-accesorios')); ?>">Moda y Accesorios</a></li>
                        <li><a href="<?php echo e(route('client.category', 'perfume-y-belleza')); ?>">Perfume y Belleza</a></li>
                        <li><a href="<?php echo e(route('client.category', 'joyeria')); ?>">Joyería</a></li>
                        <li><a href="<?php echo e(route('client.category', 'tecnologia')); ?>">Tecnología</a></li>
                        <li><a href="<?php echo e(route('client.category', 'maison')); ?>">Maison</a></li>
                    </ul>
                </div>
                <div>
                    <h4>AYUDA</h4>
                    <ul>
                        <li><a href="#">Envíos</a></li>
                        <li><a href="#">Devoluciones</a></li>
                        <li><a href="#">Preguntas Frecuentes</a></li>
                        <li><a href="#">Contacto</a></li>
                    </ul>
                </div>
                <div>
                    <h4>SÍGUENOS</h4>
                    <ul>
                        <li><a href="#">Instagram</a></li>
                        <li><a href="#">Facebook</a></li>
                        <li><a href="#">Pinterest</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo e(date('Y')); ?> EVANGELINE. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Chatbot Button -->
    <button class="chatbot-button" onclick="toggleChatbot()">💬</button>
    
    <?php echo $__env->make('components.chatbot', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\vladb\Desktop\CICLO 3\base de datos avanzado\PROYECTO FINAL\EVANGELINE\EVANGELINE\resources\views/layouts/client.blade.php ENDPATH**/ ?>