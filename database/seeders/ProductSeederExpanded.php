<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeederExpanded extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        
        // Moda y Accesorios - 20 productos
        $modaCategory = $categories->where('slug', 'moda-y-accesorios')->first();
        $modaProducts = [
            ['name' => 'Bolso de Cuero Premium', 'price' => 4299.99, 'image' => 'images/products/bolso-cuero-premium.jpg'],
            ['name' => 'Bufanda de Seda Estampada', 'price' => 1149.99, 'image' => 'images/products/bufanda-seda.jpg'],
            ['name' => 'Gafas de Sol Diseñador', 'price' => 1899.99, 'image' => 'images/products/gafas-sol.jpg'],
            ['name' => 'Cinturón de Cuero Italiano', 'price' => 899.99, 'image' => 'images/products/cinturon-cuero.jpg'],
            ['name' => 'Cartera de Mano Elegante', 'price' => 2499.99, 'image' => null],
            ['name' => 'Pañuelo de Seda Pura', 'price' => 799.99, 'image' => null],
            ['name' => 'Guantes de Cuero', 'price' => 649.99, 'image' => null],
            ['name' => 'Sombrero de Fieltro', 'price' => 1299.99, 'image' => null],
            ['name' => 'Billetera de Cuero Premium', 'price' => 699.99, 'image' => null],
            ['name' => 'Mochila de Cuero', 'price' => 3499.99, 'image' => null],
            ['name' => 'Portafolio Ejecutivo', 'price' => 2899.99, 'image' => null],
            ['name' => 'Corbata de Seda', 'price' => 449.99, 'image' => null],
            ['name' => 'Pañuelo de Bolsillo', 'price' => 299.99, 'image' => null],
            ['name' => 'Llavero de Cuero', 'price' => 199.99, 'image' => null],
            ['name' => 'Estuche para Gafas', 'price' => 349.99, 'image' => null],
            ['name' => 'Paraguas de Lujo', 'price' => 899.99, 'image' => null],
            ['name' => 'Pashmina de Cachemira', 'price' => 1599.99, 'image' => null],
            ['name' => 'Gemelos de Plata', 'price' => 799.99, 'image' => null],
            ['name' => 'Broche Decorativo', 'price' => 549.99, 'image' => null],
            ['name' => 'Fular de Lana Merino', 'price' => 999.99, 'image' => null],
        ];
        
        foreach ($modaProducts as $product) {
            Product::create([
                'category_id' => $modaCategory->id,
                'name' => $product['name'],
                'description' => 'Producto de alta calidad elaborado con los mejores materiales. Diseño atemporal que combina elegancia y funcionalidad.',
                'price' => $product['price'],
                'stock' => rand(5, 50),
                'image' => $product['image'],
                'specifications' => json_encode(['Material' => 'Premium', 'Origen' => 'Italia']),
                'status' => 'active',
            ]);
        }
        
        // Perfume y Belleza - 20 productos
        $perfumeCategory = $categories->where('slug', 'perfume-y-belleza')->first();
        $perfumeProducts = [
            ['name' => 'Eau de Parfum Signature', 'price' => 629.99, 'image' => 'images/products/perfume-signature.jpg'],
            ['name' => 'Sérum Facial Rejuvenecedor', 'price' => 429.99, 'image' => null],
            ['name' => 'Crema Hidratante Luxury', 'price' => 549.99, 'image' => null],
            ['name' => 'Perfume Floral Intenso', 'price' => 699.99, 'image' => null],
            ['name' => 'Colonia Fresca Cítrica', 'price' => 499.99, 'image' => null],
            ['name' => 'Loción Corporal Sedosa', 'price' => 349.99, 'image' => null],
            ['name' => 'Mascarilla Facial Premium', 'price' => 299.99, 'image' => null],
            ['name' => 'Contorno de Ojos', 'price' => 399.99, 'image' => null],
            ['name' => 'Bálsamo Labial Nutritivo', 'price' => 149.99, 'image' => null],
            ['name' => 'Exfoliante Facial Suave', 'price' => 279.99, 'image' => null],
            ['name' => 'Tónico Facial Refrescante', 'price' => 329.99, 'image' => null],
            ['name' => 'Aceite Facial Regenerador', 'price' => 479.99, 'image' => null],
            ['name' => 'Bruma Facial Hidratante', 'price' => 249.99, 'image' => null],
            ['name' => 'Gel Limpiador Facial', 'price' => 229.99, 'image' => null],
            ['name' => 'Crema de Noche Reparadora', 'price' => 599.99, 'image' => null],
            ['name' => 'Protector Solar Facial', 'price' => 379.99, 'image' => null],
            ['name' => 'Set de Fragancias Miniatura', 'price' => 899.99, 'image' => null],
            ['name' => 'Agua Micelar Delicada', 'price' => 199.99, 'image' => null],
            ['name' => 'Crema para Manos Luxury', 'price' => 179.99, 'image' => null],
            ['name' => 'Tratamiento Capilar Premium', 'price' => 449.99, 'image' => null],
        ];
        
        foreach ($perfumeProducts as $product) {
            Product::create([
                'category_id' => $perfumeCategory->id,
                'name' => $product['name'],
                'description' => 'Fórmula exclusiva con ingredientes de la más alta calidad. Resultados visibles desde la primera aplicación.',
                'price' => $product['price'],
                'stock' => rand(10, 80),
                'image' => $product['image'],
                'specifications' => json_encode(['Volumen' => '50ml', 'Tipo' => 'Premium']),
                'status' => 'active',
            ]);
        }
        
        // Joyería - 20 productos
        $joyeriaCategory = $categories->where('slug', 'joyeria')->first();
        $joyeriaProducts = [
            ['name' => 'Collar de Perlas Cultivadas', 'price' => 8299.99, 'image' => 'images/products/collar-perlas.jpg'],
            ['name' => 'Anillo de Diamantes Solitario', 'price' => 16599.99, 'image' => null],
            ['name' => 'Pulsera de Oro Blanco', 'price' => 5499.99, 'image' => null],
            ['name' => 'Aretes de Perlas', 'price' => 3299.99, 'image' => null],
            ['name' => 'Cadena de Plata Sterling', 'price' => 1899.99, 'image' => null],
            ['name' => 'Anillo de Esmeraldas', 'price' => 12999.99, 'image' => null],
            ['name' => 'Pulsera de Diamantes', 'price' => 18999.99, 'image' => null],
            ['name' => 'Collar de Oro Rosa', 'price' => 6799.99, 'image' => null],
            ['name' => 'Aretes de Diamantes', 'price' => 9499.99, 'image' => null],
            ['name' => 'Anillo de Rubíes', 'price' => 11299.99, 'image' => null],
            ['name' => 'Broche de Oro', 'price' => 4599.99, 'image' => null],
            ['name' => 'Tobillera de Plata', 'price' => 1499.99, 'image' => null],
            ['name' => 'Colgante de Zafiro', 'price' => 7899.99, 'image' => null],
            ['name' => 'Alianza de Matrimonio Oro', 'price' => 3999.99, 'image' => null],
            ['name' => 'Pulsera Charm de Plata', 'price' => 2799.99, 'image' => null],
            ['name' => 'Aretes de Oro Amarillo', 'price' => 2499.99, 'image' => null],
            ['name' => 'Anillo de Aguamarina', 'price' => 8799.99, 'image' => null],
            ['name' => 'Collar de Cadena Gruesa', 'price' => 5299.99, 'image' => null],
            ['name' => 'Brazalete de Oro', 'price' => 7499.99, 'image' => null],
            ['name' => 'Set de Joyas Completo', 'price' => 24999.99, 'image' => null],
        ];
        
        foreach ($joyeriaProducts as $product) {
            Product::create([
                'category_id' => $joyeriaCategory->id,
                'name' => $product['name'],
                'description' => 'Joya elaborada con metales preciosos y piedras de la más alta calidad. Certificado de autenticidad incluido.',
                'price' => $product['price'],
                'stock' => rand(2, 15),
                'image' => $product['image'],
                'specifications' => json_encode(['Material' => 'Oro/Plata', 'Garantía' => 'Lifetime']),
                'status' => 'active',
            ]);
        }
        
        // Tecnología - 20 productos
        $tecnologiaCategory = $categories->where('slug', 'tecnologia')->first();
        $tecnologiaProducts = [
            ['name' => 'Auriculares Inalámbricos Premium', 'price' => 1329.99, 'image' => 'images/products/auriculares-premium.jpg'],
            ['name' => 'Smartwatch Elegance', 'price' => 1999.99, 'image' => null],
            ['name' => 'Altavoz Bluetooth Portátil', 'price' => 899.99, 'image' => null],
            ['name' => 'Cargador Inalámbrico Rápido', 'price' => 299.99, 'image' => null],
            ['name' => 'Power Bank Premium 20000mAh', 'price' => 449.99, 'image' => null],
            ['name' => 'Funda de Cuero para Laptop', 'price' => 799.99, 'image' => null],
            ['name' => 'Mouse Inalámbrico Ergonómico', 'price' => 349.99, 'image' => null],
            ['name' => 'Teclado Mecánico Premium', 'price' => 1199.99, 'image' => null],
            ['name' => 'Webcam 4K Ultra HD', 'price' => 899.99, 'image' => null],
            ['name' => 'Micrófono de Condensador', 'price' => 1499.99, 'image' => null],
            ['name' => 'Hub USB-C Multifunción', 'price' => 599.99, 'image' => null],
            ['name' => 'Lámpara LED Escritorio', 'price' => 399.99, 'image' => null],
            ['name' => 'Soporte para Laptop', 'price' => 249.99, 'image' => null],
            ['name' => 'Cable USB-C Premium', 'price' => 149.99, 'image' => null],
            ['name' => 'Adaptador de Viaje Universal', 'price' => 199.99, 'image' => null],
            ['name' => 'Auriculares Gaming RGB', 'price' => 1099.99, 'image' => null],
            ['name' => 'Tablet Stylus de Precisión', 'price' => 549.99, 'image' => null],
            ['name' => 'Disco Duro Externo 2TB', 'price' => 799.99, 'image' => null],
            ['name' => 'Memoria USB 256GB', 'price' => 299.99, 'image' => null],
            ['name' => 'Lector de Tarjetas SD', 'price' => 179.99, 'image' => null],
        ];
        
        foreach ($tecnologiaProducts as $product) {
            Product::create([
                'category_id' => $tecnologiaCategory->id,
                'name' => $product['name'],
                'description' => 'Tecnología de vanguardia con diseño premium. Calidad y rendimiento excepcionales.',
                'price' => $product['price'],
                'stock' => rand(10, 40),
                'image' => $product['image'],
                'specifications' => json_encode(['Garantía' => '2 años', 'Conectividad' => 'Wireless']),
                'status' => 'active',
            ]);
        }
        
        // Maison - 20 productos
        $maisonCategory = $categories->where('slug', 'maison')->first();
        $maisonProducts = [
            ['name' => 'Vela Aromática Luxury', 'price' => 299.99, 'image' => null],
            ['name' => 'Juego de Copas de Cristal', 'price' => 829.99, 'image' => null],
            ['name' => 'Difusor de Aromas Premium', 'price' => 399.99, 'image' => null],
            ['name' => 'Juego de Sábanas de Seda', 'price' => 1899.99, 'image' => null],
            ['name' => 'Almohadas de Plumas', 'price' => 649.99, 'image' => null],
            ['name' => 'Manta de Cachemira', 'price' => 1499.99, 'image' => null],
            ['name' => 'Vajilla de Porcelana 24 Piezas', 'price' => 2499.99, 'image' => null],
            ['name' => 'Cubiertos de Acero Inoxidable', 'price' => 899.99, 'image' => null],
            ['name' => 'Jarrones de Cristal', 'price' => 549.99, 'image' => null],
            ['name' => 'Bandeja Decorativa', 'price' => 399.99, 'image' => null],
            ['name' => 'Cojines de Terciopelo', 'price' => 349.99, 'image' => null],
            ['name' => 'Espejo de Pared Decorativo', 'price' => 1299.99, 'image' => null],
            ['name' => 'Marco de Fotos de Plata', 'price' => 449.99, 'image' => null],
            ['name' => 'Reloj de Mesa Elegante', 'price' => 799.99, 'image' => null],
            ['name' => 'Portavelas de Cristal', 'price' => 249.99, 'image' => null],
            ['name' => 'Alfombra de Lana', 'price' => 3499.99, 'image' => null],
            ['name' => 'Cortinas de Lino', 'price' => 1199.99, 'image' => null],
            ['name' => 'Toallas de Algodón Egipcio', 'price' => 599.99, 'image' => null],
            ['name' => 'Bata de Baño de Seda', 'price' => 899.99, 'image' => null],
            ['name' => 'Set de Baño Luxury', 'price' => 1799.99, 'image' => null],
        ];
        
        foreach ($maisonProducts as $product) {
            Product::create([
                'category_id' => $maisonCategory->id,
                'name' => $product['name'],
                'description' => 'Artículo de decoración y confort para el hogar. Calidad excepcional y diseño sofisticado.',
                'price' => $product['price'],
                'stock' => rand(5, 30),
                'image' => $product['image'],
                'specifications' => json_encode(['Material' => 'Premium', 'Cuidado' => 'Delicado']),
                'status' => 'active',
            ]);
        }
    }
}
