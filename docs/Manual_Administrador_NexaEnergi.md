# Manual de Administrador — NexaEnergi

Guía completa de administración del sistema: catálogos, usuarios y flujo de cotización. Pensada para quien mantiene la información base con la que trabajan los usuarios operativos.

---

## 1. Acceso y navegación

1. Inicia sesión con un usuario autorizado.
2. El menú superior incluye:
   - **Inicio** — crear cotización
   - **Paneles / Inversores / Cotización** — aparecen cuando hay una cotización activa en sesión
   - **Catálogos** — tarifas, clientes, servicios, categorías, productos, productos iniciales, factores de producción solar y usuarios
   - Menú de usuario — **Asistencia IA** y **Cerrar sesión**

---

## 2. Clientes

Menú: **Catálogos → Clientes**

### 2.1 Ver clientes

1. Selecciona **Clientes**.
2. Verás filtros: Nombre, Teléfono, Correo, Servicio CFE.
3. La tabla muestra: Nombre, Teléfono, Correo, Servicio CFE, Fecha Expiración, Descuento y acciones.
4. Usa **Buscar** o **Limpiar** según necesites.

### 2.2 Crear cliente

1. Pulsa **Nuevo**.
2. Captura:
   - Nombre
   - Teléfono
   - Correo
   - Servicio CFE
   - Instalación prevista (imagen)
   - Descuento (Activo / Inactivo)
   - Fecha de expiración
3. Pulsa **Registrar**.

### 2.3 Actualizar cliente

1. En acciones, elige editar.
2. Ajusta los datos.
3. Pulsa **Actualizar**.

### 2.4 Eliminar cliente

1. En acciones, elige eliminar.
2. Confirma la operación.

**Nota:** El descuento del cliente impacta el cálculo de ahorro en la cotización.

---

## 3. Tarifas

Menú: **Catálogos → Tarifas**

### 3.1 Ver tarifas

1. Selecciona **Tarifas**.
2. Filtros disponibles: Tarifa y Tipo.
3. La tabla muestra: Tarifa, Costo, Pago Bimestral, Pago Anual, Tipo y acciones.
4. Usa **Buscar**, **Limpiar** o **Nuevo**.

### 3.2 Crear tarifa

1. Pulsa **Nuevo**.
2. Captura:
   - Tarifa
   - Costo
   - Pago bimestral
   - Pago anual
   - Tipo de tarifa
   - Aplica DAC (Sí / No)
3. Pulsa **Registrar**.

### 3.3 Actualizar / eliminar tarifa

1. Desde la tabla usa editar o eliminar según corresponda.
2. En edición puedes ajustar los mismos campos del alta.

### 3.4 Detalle de tarifas (configuración avanzada)

Desde las acciones de cada tarifa puedes administrar subcatálogos relacionados:

- **Tarifa fuera de verano** — períodos y valores fuera de temporada de verano
- **Tarifa verano** — períodos y valores de temporada de verano
- **Tarifa detalles** — desglose adicional de la tarifa
- **Información DAC** — datos DAC cuando la tarifa lo aplica
- **Detalles PDF residencial / empresarial** — textos o datos que se muestran en la propuesta PDF según el tipo de tarifa

Mantén estos datos actualizados: alimentan el cálculo de la cotización y el contenido del PDF.

---

## 4. Servicios

Menú: **Catálogos → Servicios**

### 4.1 Ver servicios

1. Selecciona **Servicios**.
2. Filtros: Servicio y Descripción.
3. La tabla muestra: Orden, Servicio, Descripción y acciones.
4. Usa **Buscar** o **Limpiar**.

### 4.2 Editar servicios

1. Desde acciones abre la edición del servicio.
2. Actualiza nombre, descripción, orden o imagen según el formulario.
3. Guarda los cambios.

Los servicios se pueden asociar a una cotización desde la pantalla de gestión de cotización (**Servicios**).

---

## 5. Categorías

Menú: **Catálogos → Categorías**

### 5.1 Ver categorías

1. Selecciona **Categorías**.
2. Filtros: Categoría y Tipo.
3. La tabla muestra: Categoría, Tipo y acciones.

### 5.2 Crear categoría

1. Pulsa **Nuevo**.
2. Captura el nombre de la categoría y el tipo de producto.
3. Pulsa **Registrar**.

### 5.3 Actualizar / eliminar categoría

1. Usa editar o eliminar en la columna de acciones.
2. Evita eliminar categorías que ya tengan productos asociados, a menos que hayas reasignado esos productos.

Las categorías organizan paneles, inversores y demás productos del catálogo.

---

## 6. Productos

Menú: **Catálogos → Productos**

### 6.1 Ver productos

1. Selecciona **Productos**.
2. Filtros: Producto, Características, Marca, Categoría (y moneda si aplica).
3. La tabla muestra: Producto, Características, Precio MXN, Precio USD, Moneda, Marca, Capacidad, Categoría y acciones.

### 6.2 Crear producto

1. Pulsa **Nuevo**.
2. Captura:
   - Producto
   - Características
   - Precio MXN
   - Precio USD
   - Moneda
   - Descuento %
   - Marca
   - Capacidad
   - Categoría
   - Consumo bimestral
   - Orden
   - Foto
3. Pulsa **Registrar**.

### 6.3 Actualizar / eliminar producto

1. Edita o elimina desde la columna de acciones.
2. Mantén precios, capacidad y categoría correctos: afectan selección de paneles/inversores y totales de cotización.

---

## 7. Productos iniciales

Menú: **Catálogos → Productos Iniciales**

Productos base que se agregan o sincronizan con la cotización (por ejemplo elementos asociados a paneles).

### 7.1 Ver productos iniciales

1. Selecciona **Productos Iniciales**.
2. La tabla muestra: Producto, Precio MXN, Categoría, Sincronizado con Paneles y acciones.

### 7.2 Crear producto inicial

1. Pulsa **Nuevo**.
2. Selecciona el producto y define si se sincroniza con paneles.
3. Guarda el registro.

### 7.3 Actualizar / eliminar

Usa las acciones de la tabla para mantener el catálogo de productos iniciales al día.

---

## 8. Factores de producción solar

Menú: **Catálogos → Factores Producción Solar**

### 8.1 Ver factores

1. Selecciona **Factores Producción Solar**.
2. La tabla muestra: Factor, Valor y acciones.

### 8.2 Actualizar factor

1. En acciones, elige editar.
2. El nombre del factor es de solo lectura.
3. Modifica únicamente el **Valor**.
4. Pulsa **Actualizar**.

Estos factores intervienen en los cálculos de producción/consumo de la propuesta solar. Cámbialos solo con criterio técnico.

---

## 9. Usuarios del sistema

Menú: **Catálogos → Usuarios**

### 9.1 Ver usuarios

1. Selecciona **Usuarios**.
2. Filtros: Nombre y Usuario (correo).
3. La tabla muestra: Nombre, Usuario y acciones.

### 9.2 Crear usuario

1. Pulsa **Nuevo**.
2. Captura:
   - Nombre
   - Usuario (correo)
   - Contraseña
3. Pulsa **Registrar**.

### 9.3 Actualizar / eliminar usuario

1. Edita datos o elimina cuentas que ya no deban acceder.
2. Comunica al usuario su acceso y contraseña de forma segura.

---

## 10. Flujo completo de cotización (visión admin)

Además de mantener catálogos, el administrador puede ejecutar el mismo flujo operativo:

### 10.1 Inicio

1. **Inicio** → selecciona cliente, tarifa, recibo, número de servicio y consumos.
2. Pulsa **Iniciar cotización**.

### 10.2 Paneles e inversores

1. **Paneles** → elige el panel.
2. **Inversores** → elige manualmente o usa **Calcular en automático**.

### 10.3 Gestión de la cotización

1. Entra a **Cotización**.
2. Revisa detalle y totales.
3. Opciones:
   - **Editar Productos** — alta/ajuste/recalculo de productos
   - **Servicios** — servicios de la propuesta
   - **Finalizar Cotización**
   - **Descargar Pdf**
   - **Enviar Al Correo** (requiere correo en el cliente/cotización)

### 10.4 Buenas prácticas admin

- Primero configura catálogos (tarifas, categorías, productos, factores).
- Después registra clientes.
- Por último genera y envía cotizaciones.
- Si los totales o el PDF salen incorrectos, revisa tarifas (incluidos subdetalles), precios de productos y factores solares antes de tocar la cotización.

---

## 11. Asistencia IA

Menú de usuario → **Asistencia IA**

Herramienta de apoyo para consultas sobre catálogos, cotizaciones o el flujo del sistema. No sustituye la validación de datos maestros (precios, tarifas y factores).

---

## 12. Resumen de módulos

| Módulo | Menú | Operaciones principales |
|--------|------|-------------------------|
| Clientes | Catálogos → Clientes | Ver, crear, actualizar, eliminar |
| Tarifas | Catálogos → Tarifas | CRUD + subdetalles (verano, DAC, PDF, etc.) |
| Servicios | Catálogos → Servicios | Consultar y editar |
| Categorías | Catálogos → Categorías | Ver, crear, actualizar, eliminar |
| Productos | Catálogos → Productos | Ver, crear, actualizar, eliminar |
| Productos iniciales | Catálogos → Productos Iniciales | Ver, crear, actualizar, eliminar |
| Factores producción solar | Catálogos → Factores Producción Solar | Consultar y actualizar valores |
| Usuarios | Catálogos → Usuarios | Ver, crear, actualizar, eliminar |
| Cotización | Inicio / Paneles / Inversores / Cotización | Crear, armar, finalizar, PDF y envío |

---

## 13. Checklist de puesta a punto

1. Crear o validar **usuarios**.
2. Revisar **tarifas** y sus detalles (verano, fuera de verano, DAC, PDF).
3. Revisar **categorías** y **productos** (precios, capacidad, fotos).
4. Revisar **productos iniciales**.
5. Validar **factores de producción solar**.
6. Validar **servicios**.
7. Cargar o actualizar **clientes**.
8. Generar una cotización de prueba, descargar PDF y (si aplica) enviar correo.
