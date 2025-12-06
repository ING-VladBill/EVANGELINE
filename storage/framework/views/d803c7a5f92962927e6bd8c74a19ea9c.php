<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'EVANGELINE')); ?></title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
        
        <style>
            :root {
                --ivory: #F5F4EF;
                --black-soft: #1C1B1F;
                --pearl-gray: #E0E0E4;
                --rose-gold: #D8B4A0;
                --white: #FFFFFF;
            }
            
            body {
                font-family: 'Inter', sans-serif;
                background-color: var(--ivory);
            }
            
            .auth-logo {
                font-family: 'Playfair Display', serif;
                font-size: 3rem;
                font-weight: 400;
                letter-spacing: 0.3em;
                color: var(--black-soft);
                text-transform: uppercase;
                text-decoration: none;
                display: inline-block;
                margin-bottom: 2rem;
                transition: color 0.3s ease;
            }
            
            .auth-logo:hover {
                color: var(--rose-gold);
            }
            
            .back-button {
                position: absolute;
                top: 2rem;
                left: 2rem;
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.75rem 1.5rem;
                background: white;
                border: 1px solid var(--pearl-gray);
                color: var(--black-soft);
                text-decoration: none;
                font-family: 'Inter', sans-serif;
                font-size: 0.9rem;
                letter-spacing: 1px;
                text-transform: uppercase;
                border-radius: 4px;
                transition: all 0.3s ease;
            }
            
            .back-button:hover {
                background: var(--black-soft);
                color: white;
                border-color: var(--black-soft);
                transform: translateX(-4px);
            }
            
            .back-button svg {
                width: 20px;
                height: 20px;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <!-- Botón de volver -->
        <a href="<?php echo e(url()->previous() !== url()->current() ? url()->previous() : route('client.home')); ?>" class="back-button">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Volver
        </a>
        
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div>
                <a href="<?php echo e(route('client.home')); ?>" class="auth-logo">
                    EVANGELINE
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                <?php echo e($slot); ?>

            </div>
        </div>
    </body>
</html>
<?php /**PATH C:\Users\vladb\Desktop\CICLO 3\base de datos avanzado\PROYECTO FINAL\EVANGELINE\EVANGELINE\resources\views/layouts/guest.blade.php ENDPATH**/ ?>