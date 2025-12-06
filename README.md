# EVANGELINE - E-Commerce de Lujo con IA

![EVANGELINE Dashboard](docs/images/dashboard.png)  
*Panel de administración de EVANGELINE*

**EVANGELINE** es una plataforma de comercio electrónico sofisticada y completamente funcional, diseñada para una boutique de moda de lujo. Este proyecto fue desarrollado como parte del curso de Base de Datos Avanzado en TECSUP, integrando tecnologías modernas como Laravel, MySQL y una IA conversacional con OpenAI.

El sistema cuenta con dos perfiles principales: un panel de **Administrador** para la gestión integral del negocio y una interfaz de **Cliente** para una experiencia de compra elegante e intuitiva.

---

## ✨ Características Principales

### 👤 Perfil de Cliente
- **Catálogo de Productos:** Navegación fluida por categorías con filtros y ordenamiento.
- **Carrito de Compras:** Funcionalidad completa para agregar, modificar y eliminar productos.
- **Proceso de Pago Seguro:** Formulario de checkout para finalizar la compra.
- **Historial de Pedidos:** Seguimiento del estado de los pedidos para usuarios registrados.
- **Asistente de IA:** Chatbot integrado con OpenAI para recomendaciones y soporte en tiempo real.

### ⚙️ Perfil de Administrador
- **Dashboard de Estadísticas:** Métricas clave del negocio en tiempo real (ventas, usuarios, productos más vendidos).
- **Gestión de Productos (CRUD):** Control total sobre el catálogo, incluyendo stock, precios e imágenes.
- **Gestión de Pedidos (CRUD):** Visualización, filtrado y actualización del estado de los pedidos.
- **Gestión de Usuarios (CRUD):** Administración de los roles y estados de los usuarios registrados.

### 🛠️ Características Técnicas
- **Arquitectura MVC:** Código organizado y escalable gracias a Laravel.
- **Base de Datos Relacional:** Esquema normalizado en MySQL para garantizar la integridad de los datos.
- **Procedimientos Almacenados:** 8 Stored Procedures para optimizar consultas complejas y centralizar la lógica de negocio.
- **Seguridad:** Autenticación, autorización y validación de datos para proteger la plataforma.

---

## 🚀 Guía de Inicio Rápido

Sigue estos pasos para instalar y ejecutar el proyecto en tu entorno local.

### Prerrequisitos
- PHP >= 8.2
- Composer
- Node.js & npm
- MySQL (o un servidor de base de datos compatible)

### 1. Clonar el Repositorio
```bash
git clone https://github.com/tu-usuario/evangeline.git
cd evangeline
```

### 2. Instalar Dependencias
```bash
composer install
npm install && npm run build
```

### 3. Configurar el Entorno

Copia el archivo de entorno y genera la clave de la aplicación:
```bash
cp .env.example .env
php artisan key:generate
```

Ahora, abre el archivo `.env` y configura tu base de datos y la API de OpenAI:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=evangeline
DB_USERNAME=root
DB_PASSWORD=

OPENAI_API_KEY=sk-proj-tu-api-key-aqui
```

### 4. Base de Datos

Crea una base de datos llamada `evangeline` en tu gestor de MySQL. Luego, ejecuta las migraciones y los seeders para poblar la base de datos con datos de prueba:

```bash
php artisan migrate --seed
```

**Importante:** Ejecuta el contenido del archivo `database/stored_procedures.sql` directamente en tu cliente de base de datos (phpMyAdmin, DBeaver, etc.) para crear los procedimientos almacenados.

### 5. Iniciar el Servidor

¡Listo! Inicia el servidor de desarrollo de Laravel:
```bash
php artisan serve
```

Ahora puedes acceder a la aplicación en **http://127.0.0.1:8000**.

### Cuentas de Acceso
- **Admin:** `admin@evangeline.com` / `password`
- **Cliente:** `cliente@evangeline.com` / `password`

---

## 🛠️ Stack Tecnológico

| Componente | Tecnología |
| :--- | :--- |
| **Backend** | Laravel 12 |
| **Frontend** | Blade, Tailwind CSS, JavaScript |
| **Base de Datos** | MySQL |
| **IA** | OpenAI (gpt-4o-mini) |

---

## 👨‍💻 Autores

- **William Julon Mejia**
- **Leonnardo Rodriguez Lermo**
- **Harold Eduardo Santivañez Garcia**

Proyecto para el curso de **Base de Datos Avanzado** en **TECSUP**.
