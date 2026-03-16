# Ajustar Espacios en el PDF de TiraSuma

## 📏 Configuración de Espacios

Todos los espacios se controlan en `generar_pdf.php`

### 1️⃣ Espacio desde Arriba de la Página

**Ubicación:** Línea 40 aprox.

```php
$this->SetMargins(5, 18, 5);
//                  ↑  ↑↑
//                  |  |└─ Margen superior (ACTUAL: 18mm)
//                  |  └── Margen derecho
//                  └───── Margen izquierdo
```

**Valores recomendados:**
- `15mm` - Espacio normal
- `18mm` - Espacio amplio (ACTUAL)
- `20mm` - Espacio muy amplio
- `12mm` - Espacio compacto

### 2️⃣ Espacio Después del Encabezado

**Ubicación:** Línea 63 aprox.

```php
$this->Ln(8);  // Espacio después de la línea separadora
//        ↑
//        └─ Milímetros de espacio (ACTUAL: 8mm)
```

**Valores recomendados:**
- `5mm` - Espacio normal
- `8mm` - Espacio amplio (ACTUAL)
- `10mm` - Espacio muy amplio
- `3mm` - Espacio compacto

### 3️⃣ Altura de Elementos del Encabezado

**Ubicación:** Líneas 52-58 aprox.

```php
// Nombre del negocio
$this->Cell(0, 5, $nombreNegocio, ...);
//              ↑
//              └─ Altura de línea (5mm)

// Fecha
$this->Cell(0, 4, $fecha, ...);
//              ↑
//              └─ Altura de línea (4mm)
```

## 📐 Esquema Visual del Espaciado

```
┌─────────────────────────────┐
│                             │
│ ← 18mm (margen superior)    │
│                             │
│      MI NEGOCIO             │ ← 5mm altura
│    16/02/26 10:30           │ ← 4mm altura
│    ─────────────            │ ← 2mm altura
│                             │
│ ← 8mm (espacio después)     │
│                             │
│  + $100.00                  │ ← Primera cantidad
│  + $200.00                  │
│  SUBTOTAL: $300.00          │
└─────────────────────────────┘
```

## 🎯 Ajustes Rápidos

### Más Espacio entre Encabezado y Cantidades

```php
// Opción 1: Aumentar margen superior
$this->SetMargins(5, 20, 5);  // De 18 a 20

// Opción 2: Aumentar espacio después
$this->Ln(10);  // De 8 a 10

// Opción 3: Combinar ambos
$this->SetMargins(5, 20, 5);
$this->Ln(10);
```

### Menos Espacio (Más Compacto)

```php
// Reducir margen superior
$this->SetMargins(5, 12, 5);  // De 18 a 12

// Reducir espacio después
$this->Ln(4);  // De 8 a 4
```

## 📊 Espacios entre Elementos del Ticket

### Espacio entre Items

**Ubicación:** Línea 99 aprox.

```php
$this->Cell(0, 5, $linea, 0, 1, 'R', ...);
//              ↑
//              └─ Altura de cada línea (5mm)
```

**Para más/menos espacio entre cantidades:**
- `3mm` - Muy compacto
- `4mm` - Compacto
- `5mm` - Normal (ACTUAL)
- `6mm` - Espaciado
- `7mm` - Muy espaciado

### Espacio después del Subtotal

**Ubicación:** Línea 105 aprox.

```php
$this->Ln(3);  // Espacio después del subtotal
//        ↑
//        └─ 3mm de separación entre grupos
```

### Espacio antes del Gran Total

**Ubicación:** Línea 135 aprox.

```php
$this->Ln(2);  // Espacio antes del gran total
```

## 🔧 Ejemplo de Configuración Compacta

Para ticket más corto (cabe más en una página):

```php
// Márgenes compactos
$this->SetMargins(5, 12, 5);

// Poco espacio después del header
$this->Ln(4);

// Items con menos altura
$this->Cell(0, 4, $linea, 0, 1, 'R', ...);

// Subtotal con poco espacio
$this->Ln(2);
```

## 🔧 Ejemplo de Configuración Espaciosa

Para ticket más legible y profesional:

```php
// Márgenes amplios
$this->SetMargins(5, 20, 5);

// Mucho espacio después del header
$this->Ln(10);

// Items con más altura
$this->Cell(0, 6, $linea, 0, 1, 'R', ...);

// Subtotal con mucho espacio
$this->Ln(5);
```

## 🎨 Tamaños de Fuente

Si quieres cambiar el tamaño de las letras:

```php
// Nombre del negocio
$this->SetFont('courier', 'B', 12);  // ← Cambia el 12
//                              ↑
//                              └─ Tamaño en puntos

// Fecha
$this->SetFont('courier', '', 8);   // ← Cambia el 8

// Items
$this->SetFont('courier', '', 10);  // ← Cambia el 10

// Gran Total
$this->SetFont('courier', 'B', 12); // ← Cambia el 12
```

## ⚙️ Configuración Actual (v2.8)

```php
// Margen superior: 18mm
$this->SetMargins(5, 18, 5);

// Espacio después del header: 8mm
$this->Ln(8);

// Altura de items: 5mm
$this->Cell(0, 5, $linea, ...);

// Espacio después de subtotal: 3mm
$this->Ln(3);
```

## 📝 Cómo Aplicar Cambios

1. Abre `generar_pdf.php`
2. Busca las líneas mencionadas arriba
3. Cambia los valores numéricos
4. Guarda el archivo
5. Genera un nuevo PDF para ver el resultado

## 💡 Recomendación

Los valores actuales (18mm + 8mm = 26mm totales) dan un buen balance entre:
- ✅ Espacio suficiente para que no se vea apretado
- ✅ No desperdiciar demasiado papel
- ✅ Apariencia profesional

Si quieres aún más espacio, prueba:
```php
$this->SetMargins(5, 20, 5);  // +2mm arriba
$this->Ln(10);                // +2mm después
// Total: 30mm de espacio superior
```

---

**TiraSuma v2.8** - Espaciado Optimizado
