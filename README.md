# TiraSuma - Sistema de Caja Registradora

Sistema minimalista de caja registradora (tirasuma) con PHP, MySQL, HTML, CSS y JavaScript.

## Características

✅ Interfaz tipo calculadora con display y teclado numérico
✅ Vista en tiempo real tipo papel de tirasuma
✅ Suma y resta de valores
✅ Subtotales intermedios
✅ Guardar tickets en base de datos
✅ Cargar tickets guardados
✅ Generar PDF de tickets
✅ Diseño minimalista optimizado para móviles
✅ Soporte para teclado físico
✅ Padding y margin mínimos

## Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor Apache con mod_rewrite
- TCPDF (librería ya instalada en tu sistema)

## Instalación

### 1. Configurar TCPDF

Edita la ruta de TCPDF en `generar_pdf.php`:

```php
require_once $_SERVER['DOCUMENT_ROOT'] . '/lib/tcpdf/tcpdf.php';
```

Ajusta la ruta según donde tengas instalado TCPDF en tu servidor.

### 2. Configurar Base de Datos

```bash
# Importar la base de datos
mysql -u root -p < tirasuma_db.sql
```

O ejecuta el contenido de `tirasuma_db.sql` en phpMyAdmin.

### 3. Configurar Conexión

Edita `config.php` con tus datos de conexión:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'tirasuma_db');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');
```

### 4. Permisos

```bash
# Asegurar permisos de escritura
chmod 755 .
chmod 644 *.php *.css *.js
```

### 5. Acceder

Abre en tu navegador:
```
http://localhost/tirasuma/
```

O en tu servidor:
```
http://tudominio.com/tirasuma/
```

## Estructura de Archivos

```
tirasuma/
├── index.php           # Interfaz principal
├── config.php          # Configuración de BD
├── api.php             # API REST para AJAX
├── generar_pdf.php     # Generador de PDFs con TCPDF
├── styles.css          # Estilos minimalistas
├── app.js              # Lógica JavaScript
├── tirasuma_db.sql     # Script de base de datos
├── .htaccess           # Configuración Apache
└── README.md           # Este archivo
```

## Uso

### Teclado en Pantalla

1. **Números (0-9)**: Ingresar cantidades
2. **Punto (.)**: Decimal
3. **+ (Más)**: Agregar suma al ticket
4. **− (Menos)**: Agregar resta al ticket
5. **SUBTOTAL**: Mostrar subtotal parcial
6. **C**: Limpiar display
7. **⌫**: Borrar último dígito
8. **GUARDAR**: Guardar ticket en BD
9. **PDF**: Generar e imprimir PDF
10. **CARGAR**: Ver tickets guardados
11. **NUEVO**: Iniciar nuevo ticket

### Atajos de Teclado

- **0-9**: Números
- **.**: Punto decimal
- **+** o **Enter**: Agregar suma
- **-**: Agregar resta
- **Backspace**: Borrar dígito
- **Escape**: Limpiar
- **Ctrl+S**: Guardar
- **Ctrl+P**: PDF

### Workflow Típico

1. Ingresar cantidad y presionar **+** para sumar
2. Ingresar otra cantidad y presionar **-** para restar
3. Presionar **SUBTOTAL** si deseas un subtotal intermedio
4. Continuar agregando items
5. Presionar **GUARDAR** para guardar el ticket
6. Presionar **PDF** para generar el documento
7. Presionar **NUEVO** para empezar otro ticket

## Configuración Avanzada

### Personalizar Nombre del Negocio

Edita directamente en la base de datos:

```sql
UPDATE configuracion SET valor = 'Mi Negocio' WHERE clave = 'nombre_negocio';
```

### Cambiar Símbolo de Moneda

```sql
UPDATE configuracion SET valor = '€' WHERE clave = 'moneda_simbolo';
```

### Ajustar Decimales

```sql
UPDATE configuracion SET valor = '2' WHERE clave = 'decimales';
```

## Características Técnicas

### Frontend
- Vanilla JavaScript (sin frameworks)
- CSS Grid y Flexbox
- Responsive design mobile-first
- Animaciones CSS suaves

### Backend
- PHP 7.4+ con PDO
- Prepared statements (seguridad)
- Transacciones SQL
- API RESTful JSON

### Base de Datos
- InnoDB con Foreign Keys
- Índices optimizados
- UTF-8 MB4 (emojis)
- Cascade delete

## Compatibilidad

✅ Chrome/Edge 90+
✅ Firefox 88+
✅ Safari 14+
✅ Navegadores móviles iOS/Android
✅ Tablets y smartphones

## Solución de Problemas

### Error de conexión a BD

Verifica que MySQL esté corriendo:
```bash
sudo systemctl status mysql
```

Verifica credenciales en `config.php`

### PDF no se genera

1. Verifica que TCPDF esté instalado en tu servidor
2. Ajusta la ruta en `generar_pdf.php` línea 3
3. Verifica permisos de archivos
4. Revisa los logs de PHP

### Items no se guardan

1. Abre la consola del navegador (F12)
2. Revisa errores JavaScript
3. Verifica que `api.php` sea accesible
4. Revisa los logs de PHP

## Personalización

### Cambiar Colores

Edita las variables CSS en `styles.css`:

```css
:root {
    --bg-primary: #ffffff;
    --btn-primary: #4CAF50;
    --text-primary: #000000;
}
```

### Agregar Campos Personalizados

1. Agrega columnas a la tabla `tickets` en SQL
2. Agrega inputs en el modal de guardar en `index.php`
3. Modifica la función `guardarTicket()` en `app.js`
4. Actualiza la API en `api.php`

## Respaldo

### Respaldo de Base de Datos

```bash
mysqldump -u root -p tirasuma_db > backup_$(date +%Y%m%d).sql
```

### Restaurar Respaldo

```bash
mysql -u root -p tirasuma_db < backup_20250101.sql
```

## Licencia

Este proyecto es código libre para uso personal y comercial.

## Soporte

Para problemas o sugerencias, contacta al desarrollador.

---

**TiraSuma v1.0** - Sistema de Caja Registradora Minimalista
