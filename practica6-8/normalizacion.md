# Parte 1: Dependencias Funcionales y Normalización — Farmacia VitalMed

## Ejercicio 1.1. Pautas de diseño

A continuación se describe la semántica de cada una de las 16 tablas del esquema relacional de **Farmacia VitalMed** mediante la frase *"cada fila es..."* y se evalúa frente a las cuatro pautas informales de diseño:

1. **`persona`**: *Cada fila es* una persona física registrada en el sistema (paciente, doctor o empleado) con sus datos de identificación y contacto telefónico.
2. **`paciente`**: *Cada fila es* el rol clínico de una persona que acude a la farmacia, identificada por su `id_persona` y su fecha de nacimiento.
3. **`alergia_paciente`**: *Cada fila es* una alergia específica declarada por un paciente determinado.
4. **`doctor`**: *Cada fila es* el rol profesional de un médico habilitado para emitir recetas, identificado por su `id_persona`, su cédula profesional única y su especialidad.
5. **`sucursal`**: *Cada fila es* un establecimiento físico de la farmacia con su nombre comercial y dirección descompuesta (`calle`, `numero`, `colonia`).
6. **`empleado`**: *Cada fila es* el rol laboral de una persona contratada en una sucursal específica, con su credencial de acceso, puesto y fecha de contratación.
7. **`venta`**: *Cada fila es* una transacción comercial realizada en una fecha y hora determinadas por un empleado en caja.
8. **`receta`**: *Cada fila es* una prescripción médica única (`folio`) emitida por un doctor para un paciente y vinculada de forma exclusiva a una venta.
9. **`medicamento`**: *Cada fila es* un producto farmacéutico del catálogo con su nombre, marca comercial, fecha de caducidad, modalidad de venta (`Libre` o `Receta`) y precio de lista vigente.
10. **`sustancia_activa`**: *Cada fila es* un principio activo que compone a un medicamento específico.
11. **`detalle_venta`**: *Cada fila es* una línea individual de producto dentro de una venta, registrando el medicamento vendido, la cantidad y el precio histórico unitario aplicado al momento de cobrar.
12. **`almacena`**: *Cada fila es* el registro de inventario de un medicamento dentro de una sucursal específica, indicando su existencia actual y su umbral mínimo de stock.
13. **`proveedor`**: *Cada fila es* una empresa o distribuidor autorizado que abastece medicamentos a la farmacia.
14. **`telefono_proveedor`**: *Cada fila es* un número telefónico de contacto perteneciente a un proveedor específico.
15. **`suministra`**: *Cada fila es* el acuerdo comercial entre un proveedor y un medicamento, estableciendo el precio de compra negociado.
16. **`orden_reposicion`**: *Cada fila es* una solicitud formal de reabastecimiento de un medicamento para una sucursal específica, dirigida a un proveedor en una fecha y con un estado de seguimiento.

### Evaluación contra las 4 pautas informales

| Pauta informal | Evaluación en el esquema | Tabla(s) con observación y justificación |
| :--- | :--- | :--- |
| **1. Semántica clara** | **Cumple** | Ninguna tabla mezcla conceptos distintos: los subtipos (`paciente`, `doctor`, `empleado`) están separados del supertipo (`persona`) y los atributos multivaluados (`alergia_paciente`, `sustancia_activa`, `telefono_proveedor`) tienen relación propia. |
| **2. Sin anomalías** | **Cumple** (con observación de diseño en `detalle_venta`) | No existen anomalías de inserción, borrado ni actualización. **Nota:** `detalle_venta.precio_unitario` almacena el precio cobrado al momento de la venta, mientras que `medicamento.costo` guarda el precio de catálogo actual; no es redundancia ni anomalía porque responden a reglas de negocio distintas (precio histórico vs. precio vigente). |
| **3. Pocos nulos** | **Falla parcialmente en `persona`** | Todas las columnas del esquema son `NOT NULL` excepto `persona.ap_materno` (`NULL`). Esto ocurre porque en el dominio real existen personas extranjeras o registradas con un solo apellido; es un nulo controlado y justificado por el dominio. |
| **4. Sin tuplas espurias** | **Cumple** | Todas las descomposiciones se realizaron mediante llaves primarias y foráneas con integridad referencial (`PK` / `FK`), por lo que cualquier `JOIN` natural reconstruye exactamente los hechos originales sin generar filas falsas. |

---

## Ejercicio 1.2. Las dependencias funcionales

### 1. Conjunto $F$ de dependencias funcionales (derivadas de reglas del negocio)

* **$fd_1$ (`persona`):** `{id_persona}` $\to$ `{nombre_pila, ap_paterno, ap_materno, telefono}`
  * *Regla de negocio:* Cada persona registrada recibe un identificador único interno que determina sus datos personales y teléfono principal.
* **$fd_2$ (`paciente`):** `{id_persona}` $\to$ `{fecha_nac}`
  * *Regla de negocio:* Un paciente tiene una única fecha de nacimiento asociada a su registro de persona.
* **$fd_3$ (`alergia_paciente`):** `{id_persona, alergia}` $\to \emptyset$ (dependencia trivial sobre llave completa)
  * *Regla de negocio:* Un paciente puede padecer múltiples alergias y una misma alergia afecta a múltiples pacientes.
* **$fd_4$ (`doctor`):** `{id_persona}` $\to$ `{cedula_prof, especialidad}`
  * *Regla de negocio:* Cada médico registrado en el sistema posee una cédula profesional y una especialidad principal.
* **$fd_5$ (`doctor`):** `{cedula_prof}` $\to$ `{id_persona, especialidad}`
  * *Regla de negocio:* La cédula profesional es expedida de forma única e irrepetible a un solo médico (`UNIQUE`).
* **$fd_6$ (`sucursal`):** `{id_sucursal}` $\to$ `{nombre, calle, numero, colonia}`
  * *Regla de negocio:* Cada sucursal posee un código único que determina su denominación y ubicación física.
* **$fd_7$ (`empleado`):** `{id_persona}` $\to$ `{id_sucursal, contrasena, puesto, fecha_contratacion}`
  * *Regla de negocio:* Cada empleado está adscrito a una única sucursal activa, tiene una credencial de acceso, un puesto y una fecha de ingreso.
* **$fd_8$ (`venta`):** `{id_venta}` $\to$ `{fecha, id_empleado}`
  * *Regla de negocio:* Cada ticket de venta tiene un folio único, ocurre en una marca de tiempo exacta y es cobrado por un único empleado.
* **$fd_9$ (`receta`):** `{folio}` $\to$ `{id_venta, id_doctor, id_paciente, fecha_emision}`
  * *Regla de negocio:* Cada receta médica se identifica por su folio y corresponde a un médico emisor, un paciente y una venta única.
* **$fd_{10}$ (`receta`):** `{id_venta}` $\to$ `{folio, id_doctor, id_paciente, fecha_emision}`
  * *Regla de negocio:* Por restricción `1:1` (`UNIQUE (id_venta)`), una venta controlada ampara como máximo una receta médica.
* **$fd_{11}$ (`medicamento`):** `{id_medicamento}` $\to$ `{nombre, marca, caducidad, tipo_venta, costo}`
  * *Regla de negocio:* Cada código de medicamento determina su nombre comercial, laboratorio/marca, caducidad del lote catalogado, tipo de venta y precio vigente.
* **$fd_{12}$ (`sustancia_activa`):** `{id_medicamento, sustancia}` $\to \emptyset$ (llave completa)
  * *Regla de negocio:* Un medicamento compuesto contiene varias sustancias activas y una sustancia está presente en varios fármacos.
* **$fd_{13}$ (`detalle_venta`):** `{id_venta, no_linea}` $\to$ `{id_medicamento, cantidad, precio_unitario}`
  * *Regla de negocio:* Dentro de cada venta, el número de línea identifica qué medicamento se vendió, cuántas piezas y a qué precio histórico unitario.
* **$fd_{14}$ (`almacena`):** `{id_sucursal, id_medicamento}` $\to$ `{cantidad, stock_minimo}`
  * *Regla de negocio:* El par sucursal-medicamento determina de forma única las existencias disponibles y el mínimo requerido en dicha tienda.
* **$fd_{15}$ (`proveedor`):** `{id_proveedor}` $\to$ `{nombre}`
  * *Regla de negocio:* Cada proveedor tiene un identificador único que determina su razón social.
* **$fd_{16}$ (`telefono_proveedor`):** `{id_proveedor, telefono}` $\to \emptyset$ (llave completa)
  * *Regla de negocio:* Un proveedor puede registrar múltiples líneas telefónicas de atención.
* **$fd_{17}$ (`suministra`):** `{id_proveedor, id_medicamento}` $\to$ `{precio_compra}`
  * *Regla de negocio:* Cada proveedor cotiza un precio de compra específico por medicamento suministrado.
* **$fd_{18}$ (`orden_reposicion`):** `{id_orden}` $\to$ `{id_sucursal, id_medicamento, id_proveedor, fecha, cantidad_solicitada, estado}`
  * *Regla de negocio:* Cada orden de compra tiene un folio único que determina qué medicamento se pide, para qué sucursal, a qué proveedor, en qué fecha, cantidad y estado actual.

---

### 2. Cálculo de cierres de atributos ($X^+$) y claves candidatas

* **`persona`**: `{id_persona}`$^+ =$ `{id_persona, nombre_pila, ap_paterno, ap_materno, telefono}` (por $fd_1$). **Clave candidata:** `{id_persona}`.
* **`paciente`**: `{id_persona}`$^+ =$ `{id_persona, fecha_nac}` (por $fd_2$). **Clave candidata:** `{id_persona}`.
* **`alergia_paciente`**: `{id_persona, alergia}`$^+ =$ `{id_persona, alergia}`. **Clave candidata:** `{id_persona, alergia}`.
* **`doctor`**: `{id_persona}`$^+ =$ `{id_persona, cedula_prof, especialidad}` (por $fd_4$) y `{cedula_prof}`$^+ =$ `{cedula_prof, id_persona, especialidad}` (por $fd_5$). **Claves candidatas:** $CK_1 =$ `{id_persona}`, $CK_2 =$ `{cedula_prof}`.
* **`sucursal`**: `{id_sucursal}`$^+ =$ `{id_sucursal, nombre, calle, numero, colonia}` (por $fd_6$). **Clave candidata:** `{id_sucursal}`.
* **`empleado`**: `{id_persona}`$^+ =$ `{id_persona, id_sucursal, contrasena, puesto, fecha_contratacion}` (por $fd_7$). **Clave candidata:** `{id_persona}`.
* **`venta`**: `{id_venta}`$^+ =$ `{id_venta, fecha, id_empleado}` (por $fd_8$). **Clave candidata:** `{id_venta}`.
* **`receta`**: `{folio}`$^+ =$ `{folio, id_venta, id_doctor, id_paciente, fecha_emision}` (por $fd_9$) y `{id_venta}`$^+ =$ `{id_venta, folio, id_doctor, id_paciente, fecha_emision}` (por $fd_{10}$). **Claves candidatas:** $CK_1 =$ `{folio}`, $CK_2 =$ `{id_venta}`.
* **`medicamento`**: `{id_medicamento}`$^+ =$ `{id_medicamento, nombre, marca, caducidad, tipo_venta, costo}` (por $fd_{11}$). **Clave candidata:** `{id_medicamento}`.
* **`sustancia_activa`**: `{id_medicamento, sustancia}`$^+ =$ `{id_medicamento, sustancia}`. **Clave candidata:** `{id_medicamento, sustancia}`.
* **`detalle_venta`**: `{id_venta, no_linea}`$^+ =$ `{id_venta, no_linea, id_medicamento, cantidad, precio_unitario}` (por $fd_{13}$); `{id_venta}`$^+ =$ `{id_venta}` y `{no_linea}`$^+ =$ `{no_linea}`. **Clave candidata:** `{id_venta, no_linea}`.
* **`almacena`**: `{id_sucursal, id_medicamento}`$^+ =$ `{id_sucursal, id_medicamento, cantidad, stock_minimo}` (por $fd_{14}$). **Clave candidata:** `{id_sucursal, id_medicamento}`.
* **`proveedor`**: `{id_proveedor}`$^+ =$ `{id_proveedor, nombre}` (por $fd_{15}$). **Clave candidata:** `{id_proveedor}`.
* **`telefono_proveedor`**: `{id_proveedor, telefono}`$^+ =$ `{id_proveedor, telefono}`. **Clave candidata:** `{id_proveedor, telefono}`.
* **`suministra`**: `{id_proveedor, id_medicamento}`$^+ =$ `{id_proveedor, id_medicamento, precio_compra}` (por $fd_{17}$). **Clave candidata:** `{id_proveedor, id_medicamento}`.
* **`orden_reposicion`**: `{id_orden}`$^+ =$ `{id_orden, id_sucursal, id_medicamento, id_proveedor, fecha, cantidad_solicitada, estado}` (por $fd_{18}$). **Clave candidata:** `{id_orden}`.

---

### 3. Reducción de $F$ a un conjunto mínimo ($F_{\min}$)

1. **Paso 1 (Lados derechos simples):** Se descomponen todas las dependencias con múltiples atributos a la derecha mediante la regla de descomposición de Armstrong (ej. `id_persona` $\to$ `nombre_pila`, `id_persona` $\to$ `ap_paterno`, etc.).
2. **Paso 2 (Sin atributos sobrantes a la izquierda):** En las tres dependencias con determinante compuesto (`detalle_venta`, `almacena`, `suministra`), ningún subconjunto propio de tamaño 1 determina los atributos dependientes (ej. `{id_venta}`$^+ =$ `{id_venta}` y `{no_linea}`$^+ =$ `{no_linea}`).
3. **Paso 3 (Eliminación de dependencias redundantes por cierre):**
   * `cedula_prof` $\to$ `especialidad` se elimina porque `{cedula_prof}`$^+_{F'} =$ `{cedula_prof, id_persona, especialidad}` vía `cedula_prof` $\to$ `id_persona` e `id_persona` $\to$ `especialidad`.
   * `id_venta` $\to$ `id_doctor`, `id_venta` $\to$ `id_paciente` e `id_venta` $\to$ `fecha_emision` en `receta` se eliminan porque se deducen transitivamente mediante `id_venta` $\to$ `folio` y `folio` $\to$ `{id_doctor, id_paciente, fecha_emision}`.

### 4. Intercambio y demostración de equivalencia con otro equipo

* **Equipo revisor:** *(Completar con el nombre del equipo par en clase)*
* **Demostración:** $F_{\text{VitalMed}} \equiv F_{\text{Otro}}$ si y solo si para toda $X \to Y \in F_{\text{Otro}}$ se cumple $Y \subseteq X^+_{F_{\text{VitalMed}}}$ y para toda $W \to Z \in F_{\text{VitalMed}}$ se cumple $Z \subseteq W^+_{F_{\text{Otro}}}$.

---

## Ejercicio 1.3. Las formas normales

### 1. Diagnóstico del esquema actual (16 tablas)

Todas las tablas del esquema base cumplen **1FN, 2FN, 3FN y BCNF**, ya que todos sus atributos son atómicos y el determinante de cada dependencia funcional no trivial es una superclave (`id_persona`, `cedula_prof`, `id_sucursal`, `id_venta`, `folio`, `id_medicamento`, `(id_venta, no_linea)`, `(id_sucursal, id_medicamento)`, `id_proveedor`, `(id_proveedor, id_medicamento)`, `id_orden`, o relaciones todo-clave).

### 2. Normalización de tabla desnormalizada del dominio (`legacy_dispensacion_sucursal`)

Construimos la relación desnormalizada $R$ con datos reales de ventas por sucursal:

> **$R($**`id_venta`, `no_linea`, `fecha_venta`, `id_empleado`, `nombre_empleado`, `puesto_empleado`, `id_sucursal`, `nombre_sucursal`, `colonia_sucursal`, `id_medicamento`, `nombre_medicamento`, `marca_medicamento`, `cantidad`, `precio_unitario`**$)$** — *Clave primaria:* `{id_venta, no_linea}`

* $d_1$: `{id_venta, no_linea}` $\to$ `{id_medicamento, cantidad, precio_unitario}` (completa)
* $d_2$: `{id_venta}` $\to$ `{fecha_venta, id_empleado}` (**dependencia parcial — viola 2FN**)
* $d_3$: `{id_medicamento}` $\to$ `{nombre_medicamento, marca_medicamento}` (**transitiva — viola 3FN**)
* $d_4$: `{id_empleado}` $\to$ `{nombre_empleado, puesto_empleado, id_sucursal}` (**transitiva — viola 3FN**)
* $d_5$: `{id_sucursal}` $\to$ `{nombre_sucursal, colonia_sucursal}` (**transitiva — viola 3FN**)

**Descomposición a 2FN y 3FN/BCNF:**
1. **`norm_sucursal`**`(`**`id_sucursal`**`, nombre_sucursal, colonia_sucursal)`
2. **`norm_empleado`**`(`**`id_empleado`**`, nombre_empleado, puesto_empleado, id_sucursal)`
3. **`norm_venta`**`(`**`id_venta`**`, fecha_venta, id_empleado)`
4. **`norm_medicamento`**`(`**`id_medicamento`**`, nombre_medicamento, marca_medicamento)`
5. **`norm_detalle_venta`**`(`**`id_venta, no_linea`**`, id_medicamento, cantidad, precio_unitario)`

### 3. Prueba de reunión sin pérdida y preservación de dependencias

* **Reunión sin pérdida:** En cada paso binario, la intersección de atributos es superclave de una de las dos relaciones resultantes (`{id_venta}` $\to R_1$, `{id_medicamento}` $\to$ `norm_medicamento`, `{id_sucursal}` $\to$ `norm_sucursal`, `{id_empleado}` $\to$ `norm_empleado`).
* **Preservación de dependencias:** $\bigcup_{i=1}^5 \pi(T_i, F) = \{d_1, d_2, d_3, d_4, d_5\} = F$, por lo que ninguna dependencia se pierde.
