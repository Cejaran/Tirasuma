# Opciones de Orientación en manifest.json

## 📱 Valores Disponibles para "orientation"

### 1. `"any"` (RECOMENDADO) ✅
**Permite rotación libre en cualquier dirección**
```json
"orientation": "any"
```
- ✅ Usuario puede rotar como quiera
- ✅ Funciona en portrait y landscape
- ✅ Más flexible y natural
- 🎯 **MEJOR OPCIÓN para TiraSuma**

### 2. `"natural"`
**Usa la orientación natural del dispositivo**
```json
"orientation": "natural"
```
- Portrait en móviles
- Landscape en tablets
- Depende del dispositivo

### 3. `"portrait"` (ANTERIOR)
**Solo vertical - NO permite rotar**
```json
"orientation": "portrait"
```
- ❌ Bloqueado en vertical
- ❌ No rota aunque gires el dispositivo

### 4. `"portrait-primary"`
**Vertical principal (normal)**
```json
"orientation": "portrait-primary"
```
- Vertical derecho
- NO permite rotar 180°

### 5. `"portrait-secondary"`
**Vertical invertido (cabeza abajo)**
```json
"orientation": "portrait-secondary"
```
- Vertical al revés
- Poco común

### 6. `"landscape"`
**Solo horizontal - NO permite rotar a vertical**
```json
"orientation": "landscape"
```
- ❌ Bloqueado en horizontal
- ❌ No rota a vertical

### 7. `"landscape-primary"`
**Horizontal principal (derecha)**
```json
"orientation": "landscape-primary"
```
- Horizontal con botón derecho
- NO permite rotar 180°

### 8. `"landscape-secondary"`
**Horizontal invertido (izquierda)**
```json
"orientation": "landscape-secondary"
```
- Horizontal con botón izquierdo

## 🎯 Recomendaciones por Tipo de App

### Apps de Productividad (como TiraSuma)
```json
"orientation": "any"
```
**Razón:** Usuario debe poder usar como prefiera

### Apps de Lectura
```json
"orientation": "portrait"
```
**Razón:** Mejor experiencia de lectura

### Apps de Video/Juegos
```json
"orientation": "landscape"
```
**Razón:** Pantalla más amplia

### Apps de Cámara
```json
"orientation": "portrait"
```
**Razón:** Forma natural de sostener el móvil

## 💡 Ventajas de "any" para TiraSuma

### En Portrait (Vertical)
```
┌──────────┐
│  PAPEL   │  50%
│  ─────   │
│  TECLADO │  50%
└──────────┘
```
- Vista de papel en lado izquierdo
- Teclado en lado derecho
- Perfecto para usar con pulgares

### En Landscape (Horizontal)
```
┌─────────────────────┐
│  PAPEL  │  TECLADO  │
│  60%    │    40%    │
└─────────────────────┘
```
- Más espacio para el papel
- Ver más líneas del ticket
- Teclado más cómodo con dos manos
- Ideal para tablets

## 🔄 Cómo Funciona en la Práctica

**Con `"orientation": "any"`:**
1. Usuario abre la app
2. App se adapta a la orientación actual
3. Usuario rota el dispositivo
4. App rota automáticamente
5. Layout se adapta (gracias al CSS responsive)

**Con `"orientation": "portrait"`:**
1. Usuario abre la app
2. App siempre en vertical
3. Usuario rota el dispositivo
4. ❌ App NO rota, permanece vertical
5. Puede ser incómodo si el usuario prefiere horizontal

## 📐 CSS Responsive Automático

Tu TiraSuma ya tiene CSS que se adapta:

```css
@media (max-width: 768px) {
    /* Ajustes para móviles */
}

@media (orientation: landscape) {
    /* Puedes agregar estilos específicos para horizontal */
}
```

## 🎨 Opcional: Estilos Específicos por Orientación

Si quieres optimizar aún más, puedes agregar a `styles.css`:

```css
/* Cuando está horizontal (landscape) */
@media (orientation: landscape) {
    .papel-panel {
        width: 60%;  /* Más espacio al papel */
    }
    
    .teclado-panel {
        width: 40%;  /* Menos al teclado */
    }
    
    .btn {
        font-size: 16px;  /* Botones un poco más pequeños */
    }
}

/* Cuando está vertical (portrait) */
@media (orientation: portrait) {
    .papel-panel {
        width: 50%;  /* Igual distribución */
    }
    
    .teclado-panel {
        width: 50%;
    }
}
```

## ⚙️ Cambiar la Orientación

### Opción 1: Libre (Actual)
```json
"orientation": "any"
```

### Opción 2: Solo Vertical
```json
"orientation": "portrait"
```

### Opción 3: Solo Horizontal
```json
"orientation": "landscape"
```

## 🔄 Aplicar Cambios

Después de editar `manifest.json`:

1. **En navegador:**
   - Ctrl+Shift+R para recargar
   
2. **En app instalada:**
   - Desinstalar la app
   - Reinstalar desde el navegador
   - Los cambios se aplicarán

3. **En desarrollo:**
   - Chrome DevTools → Application → Manifest
   - Verifica que el cambio se vea

## 📱 Comportamiento por Plataforma

### Android
- ✅ Respeta `orientation` del manifest
- ✅ Funciona muy bien

### iOS (Safari)
- ⚠️ Limitaciones de PWA
- ⚠️ Puede ignorar algunas orientaciones
- ✅ `"any"` funciona mejor

### Desktop (Chrome/Edge)
- ✅ Funciona en modo ventana
- ↔️ Usuario puede redimensionar libremente

## 🎯 Recomendación Final

**Para TiraSuma, mantén:**
```json
"orientation": "any"
```

**Ventajas:**
- ✅ Máxima flexibilidad
- ✅ Usuario decide cómo usar
- ✅ Funciona en todos los escenarios
- ✅ Mejor experiencia de usuario

---

**TiraSuma v2.4** - Orientación Libre
