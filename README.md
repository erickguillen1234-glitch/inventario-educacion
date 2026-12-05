# Sistema Web de Gestión de Inventario Educativo

Aplicación web modular para el registro, consulta, edición y eliminación de **propietarios** y **bienes educativos**, con validaciones tanto en el cliente (Frontend) como en el servidor (Backend).

---

## Stack Tecnológico

- **Backend:** PHP 8+ (PDO con consultas preparadas)
- **Frontend:** HTML5 + JavaScript puro (Vanilla JS)
- **Base de Datos:** MySQL 8.4 (`inventario_educacion`)
- **Despliegue:**
  - **Repositorio:** GitHub
  - **Hosting Web:** Vercel (runtime `vercel-php`)
  - **Base de Datos en la Nube:** Aiven.io (MySQL)
  - **Entorno Local:** XAMPP (Apache + MySQL/MariaDB)

---

## Estructura del Proyecto

```text
inventario_educacion/
├── api/
│   └── index.php              # Enrutador de entrada para Vercel
├── assets/
│   └── js/
│       └── validaciones.js    # Validación de cédula ecuatoriana y mayúsculas en tiempo real
├── bienes/
│   ├── index.php              # Listado de bienes
│   ├── crear.php              # Registro de bienes
│   ├── editar.php             # Edición de bienes
│   └── eliminar.php           # Eliminación de bienes
├── config/
│   └── db.php                 # Conexión PDO a MySQL (variables de entorno + respaldo local)
├── includes/
│   ├── header.php             # Encabezado y navegación común
│   ├── footer.php             # Pie de página y carga de JS
│   └── validaciones.php       # Validación de cédula en PHP, generador de códigos y helpers
├── propietarios/
│   ├── index.php              # Listado de propietarios
│   ├── crear.php              # Registro de propietarios
│   ├── editar.php             # Edición de propietarios
│   └── eliminar.php           # Eliminación de propietarios
├── database.sql               # Script de creación de la BD y tablas
├── index.php                  # Página principal
└── vercel.json                # Configuración de despliegue en Vercel
```

---

## Base de Datos (`inventario_educacion`)

El esquema relacional definido en `database.sql` consta de dos tablas:

1. **`tbl_propietario_educacion`**
   - `id_propietario` (INT, PK, AUTO_INCREMENT)
   - `ced_propietario` (VARCHAR(10), NOT NULL, UNIQUE)
   - `ape_propietario` (VARCHAR(100), NOT NULL)
   - `nom_propietario` (VARCHAR(100), NOT NULL)
   - `cor_propietario` (VARCHAR(150))
   - `tel_propietario` (VARCHAR(15))

2. **`tbl_bienes`**
   - `id_bien` (INT, PK, AUTO_INCREMENT)
   - `cod_bien` (VARCHAR(15), NOT NULL, UNIQUE)
   - `nom_bien` (VARCHAR(240), NOT NULL)
   - `ubi_bien` (VARCHAR(100), NOT NULL)
   - `est_bien` (VARCHAR(50), NOT NULL)
   - `usu_bien` (VARCHAR(15), NOT NULL)
   - `pro_bien` (INT, NOT NULL, FK → `tbl_propietario_educacion(id_propietario)`)

---

## Reglas de Negocio Implementadas

1. **Cédula ecuatoriana validada (`ced_propietario`):** Verifica 10 dígitos numéricos, código de provincia (`01`–`24`), tercer dígito menor a `6` y dígito verificador mediante algoritmo módulo 10 en JS y PHP.
2. **Código autogenerado (`cod_bien`):** Se genera automáticamente con el formato `BIEN-0001` en campo de solo lectura (`readonly`).
3. **Solo MAYÚSCULAS (`nom_bien`):** Conversión visual en tiempo real con CSS/JS y conversión en servidor con `mb_strtoupper()` antes de `INSERT`/`UPDATE`.
4. **Lista cerrada de estados (`est_bien`):** `<select>` limitado a `BUENO`, `MALO`, `REGULAR`, `EXCELENTE`, validado también en el servidor.
5. **Usuario que registra (`usu_bien`):** Capturado automáticamente desde la variable de sesión `$_SESSION['usu_cedula']`.
6. **Asignación dinámica (`pro_bien`):** `<select>` cargado desde `tbl_propietario_educacion` mostrando `"Cédula - Apellidos Nombres"` y enviando `id_propietario`.

---

## Enlace en Producción

- **Aplicación web:** `https://inventario-educacion-hazel.vercel.app`
