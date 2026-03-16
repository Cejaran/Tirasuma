# Guía de Instalación - TiraSuma como App

## 🔒 Protección Implementada

Tu app TiraSuma ahora está protegida contra:
- ✅ Indexación de buscadores (Google, Bing, etc.)
- ✅ Rastreadores y bots
- ✅ Caché de Archive.org
- ✅ Captura de snippets
- ✅ Indexación de imágenes

## 📱 Instalar como App en Móvil

### Android (Chrome/Edge/Samsung Internet)

1. Abre la app en el navegador
2. Toca el menú (⋮) en la esquina superior derecha
3. Selecciona **"Agregar a pantalla de inicio"** o **"Instalar app"**
4. Confirma el nombre y toca **"Agregar"**
5. El icono aparecerá en tu pantalla de inicio

### iOS (Safari)

1. Abre la app en Safari
2. Toca el botón **Compartir** (□↑) en la barra inferior
3. Desplázate y selecciona **"Agregar a la pantalla de inicio"**
4. Edita el nombre si quieres
5. Toca **"Agregar"**

**Nota iOS:** Safari tiene limitaciones de PWA, pero funciona como acceso directo.

## 💻 Instalar como App en PC

### Windows/Mac/Linux (Chrome/Edge)

1. Abre la app en Chrome o Edge
2. Busca el icono **⊕** o **🖥️** en la barra de direcciones
3. Haz clic en **"Instalar TiraSuma"**
4. La app se abrirá en ventana independiente
5. Se agregará al menú de inicio/aplicaciones

**Atajo de teclado:** `Ctrl+Shift+A` (Windows) o `Cmd+Shift+A` (Mac)

## 🎯 Ventajas de Instalar como App

✅ **Acceso instantáneo** - Ícono en pantalla de inicio
✅ **Sin barra de navegación** - Pantalla completa
✅ **Funciona offline** - Después de la primera carga
✅ **Más rápida** - Caché local
✅ **Parece app nativa** - Experiencia optimizada

## 🔐 Niveles de Protección

### 1. robots.txt
Bloquea todos los buscadores y rastreadores conocidos.

### 2. Meta Tags HTML
```html
<meta name="robots" content="noindex, nofollow, noarchive">
```

### 3. .htaccess
Bloquea user-agents de bots y agrega headers de seguridad.

### 4. Headers HTTP
- `X-Robots-Tag: noindex`
- `Referrer-Policy: no-referrer`
- `X-Frame-Options: SAMEORIGIN`

## 🚨 Importante

**La app NO tiene login**, pero está protegida contra:
- Indexación de buscadores
- Rastreo de bots
- Archivo en caché públicos

**NO está protegida contra:**
- Alguien que conozca la URL directa
- Acceso si alguien tiene el enlace

### Recomendaciones Adicionales:

1. **URL difícil de adivinar:**
   ```
   https://tudominio.com/app-caja-2024-privada/
   ```

2. **Usar subdirectorio privado:**
   ```
   /personal/herramientas/tirasuma/
   ```

3. **Acceso por IP privada:**
   Si está en servidor local:
   ```
   http://192.168.1.100/tirasuma/
   ```

4. **Cloudflare Tunnel:**
   Ya lo usas - mantiene el acceso privado sin exponer IP.

## 📝 Archivos de Protección

- `robots.txt` - Raíz del dominio
- `.htaccess` - Directorio de la app
- Meta tags - En `index.php`
- Headers - Configurados en Apache

## 🎨 Personalizar Iconos (Opcional)

Si quieres iconos personalizados:

1. Usa el archivo `icon.svg` como base
2. Convierte a PNG con estas medidas:
   - `icon-192.png` (192×192px)
   - `icon-512.png` (512×512px)
3. Herramientas online:
   - https://realfavicongenerator.net/
   - https://www.favicon-generator.org/

O usa iconos simples:
```bash
# Con ImageMagick
convert icon.svg -resize 192x192 icon-192.png
convert icon.svg -resize 512x512 icon-512.png
```

## ✅ Verificar Protección

### Test de Indexación:
```
site:tudominio.com/tirasuma
```
Busca en Google - NO debería aparecer.

### Test de Headers:
```bash
curl -I https://tudominio.com/tirasuma/
```
Verifica que incluya `X-Robots-Tag: noindex`

### Test de Bots:
```bash
curl -A "Googlebot" https://tudominio.com/tirasuma/
```
Debería retornar error 403 Forbidden.

## 🔄 Actualizar la App

Cuando hagas cambios:

1. **Incrementa versión en manifest.json:**
   ```json
   "version": "1.1"
   ```

2. **Actualiza CACHE_NAME en service-worker.js:**
   ```javascript
   const CACHE_NAME = 'tirasuma-v2';
   ```

3. **Usuarios verán actualización automáticamente**
   (o al refrescar con Ctrl+Shift+R)

---

**TiraSuma v1.0** - Sistema Privado de Caja Registradora
