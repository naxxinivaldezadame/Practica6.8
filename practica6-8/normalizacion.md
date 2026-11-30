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

### 1. Conjunto *F* de dependencias funcionales (derivadas de reglas del negocio)

* **fd<sub>1</sub> (`persona`):** `{id_persona}` → `{nombre_pila, ap_paterno, ap_materno, telefono}`
  * *Regla de negocio:* Cada persona registrada recibe un identificador único interno que determina sus datos personales y teléfono principal.
* **fd<sub>2</sub> (`paciente`):** `{id_persona}` → `{fecha_nac}`
  * *Regla de negocio:* Un paciente tiene una única fecha de nacimiento asociada a su registro de persona.
* **fd<sub>3</sub> (`alergia_paciente`):** `{id_persona, alergia}` → ∅ (dependencia trivial sobre llave completa)
  * *Regla de negocio:* Un paciente puede padecer múltiples alergias y una misma alergia afecta a múltiples pacientes.
* **fd<sub>4</sub> (`doctor`):** `{id_persona}` → `{cedula_prof, especialidad}`
  * *Regla de negocio:* Cada médico registrado en el sistema posee una cédula profesional y una especialidad principal.
* **fd<sub>5</sub> (`doctor`):** `{cedula_prof}` → `{id_persona, especialidad}`
  * *Regla de negocio:* La cédula profesional es expedida de forma única e irrepetible a un solo médico (`UNIQUE`).
* **fd<sub>6</sub> (`sucursal`):** `{id_sucursal}` → `{nombre, calle, numero, colonia}`
  * *Regla de negocio:* Cada sucursal posee un código único que determina su denominación y ubicación física.
* **fd<sub>7</sub> (`empleado`):** `{id_persona}` → `{id_sucursal, contrasena, puesto, fecha_contratacion}`
  * *Regla de negocio:* Cada empleado está adscrito a una única sucursal activa, tiene una credencial de acceso, un puesto y una fecha de ingreso.
* **fd<sub>8</sub> (`venta`):** `{id_venta}` → `{fecha, id_empleado}`
  * *Regla de negocio:* Cada ticket de venta tiene un folio único, ocurre en una marca de tiempo exacta y es cobrado por un único empleado.
* **fd<sub>9</sub> (`receta`):** `{folio}` → `{id_venta, id_doctor, id_paciente, fecha_emision}`
  * *Regla de negocio:* Cada receta médica se identifica por su folio y corresponde a un médico emisor, un paciente y una venta única.
* **fd<sub>10</sub> (`receta`):** `{id_venta}` → `{folio, id_doctor, id_paciente, fecha_emision}`
  * *Regla de negocio:* Por restricción `1:1` (`UNIQUE (id_venta)`), una venta controlada ampara como máximo una receta médica.
* **fd<sub>11</sub> (`medicamento`):** `{id_medicamento}` → `{nombre, marca, caducidad, tipo_venta, costo}`
  * *Regla de negocio:* Cada código de medicamento determina su nombre comercial, laboratorio/marca, caducidad del lote catalogado, tipo de venta y precio vigente.
* **fd<sub>12</sub> (`sustancia_activa`):** `{id_medicamento, sustancia}` → ∅ (llave completa)
  * *Regla de negocio:* Un medicamento compuesto contiene varias sustancias activas y una sustancia está presente en varios fármacos.
* **fd<sub>13</sub> (`detalle_venta`):** `{id_venta, no_linea}` → `{id_medicamento, cantidad, precio_unitario}`
  * *Regla de negocio:* Dentro de cada venta, el número de línea identifica qué medicamento se vendió, cuántas piezas y a qué precio histórico unitario.
* **fd<sub>14</sub> (`almacena`):** `{id_sucursal, id_medicamento}` → `{cantidad, stock_minimo}`
  * *Regla de negocio:* El par sucursal-medicamento determina de forma única las existencias disponibles y el mínimo requerido en dicha tienda.
* **fd<sub>15</sub> (`proveedor`):** `{id_proveedor}` → `{nombre}`
  * *Regla de negocio:* Cada proveedor tiene un identificador único que determina su razón social.
* **fd<sub>16</sub> (`telefono_proveedor`):** `{id_proveedor, telefono}` → ∅ (llave completa)
  * *Regla de negocio:* Un proveedor puede registrar múltiples líneas telefónicas de atención.
* **fd<sub>17</sub> (`suministra`):** `{id_proveedor, id_medicamento}` → `{precio_compra}`
  * *Regla de negocio:* Cada proveedor cotiza un precio de compra específico por medicamento suministrado.
* **fd<sub>18</sub> (`orden_reposicion`):** `{id_orden}` → `{id_sucursal, id_medicamento, id_proveedor, fecha, cantidad_solicitada, estado}`
  * *Regla de negocio:* Cada orden de compra tiene un folio único que determina qué medicamento se pide, para qué sucursal, a qué proveedor, en qué fecha, cantidad y estado actual.

---

### 2. Cálculo de cierres de atributos (*X*<sup>+</sup>) y claves candidatas

* **`persona`**: `{id_persona}`<sup>+</sup> = `{id_persona, nombre_pila, ap_paterno, ap_materno, telefono}` = U<sub>persona</sub> (por fd<sub>1</sub>). **Clave candidata:** `{id_persona}`.
* **`paciente`**: `{id_persona}`<sup>+</sup> = `{id_persona, fecha_nac}` = U<sub>paciente</sub> (por fd<sub>2</sub>). **Clave candidata:** `{id_persona}`.
* **`alergia_paciente`**: `{id_persona, alergia}`<sup>+</sup> = `{id_persona, alergia}` = U<sub>alergia_paciente</sub>. Ningún subconjunto propio determina al otro atributo. **Clave candidata:** `{id_persona, alergia}`.
* **`doctor`**: `{id_persona}`<sup>+</sup> = `{id_persona, cedula_prof, especialidad}` = U<sub>doctor</sub> (por fd<sub>4</sub>) y `{cedula_prof}`<sup>+</sup> = `{cedula_prof, id_persona, especialidad}` = U<sub>doctor</sub> (por fd<sub>5</sub>). **Claves candidatas:** CK<sub>1</sub> = `{id_persona}`, CK<sub>2</sub> = `{cedula_prof}`.
* **`sucursal`**: `{id_sucursal}`<sup>+</sup> = `{id_sucursal, nombre, calle, numero, colonia}` = U<sub>sucursal</sub> (por fd<sub>6</sub>). **Clave candidata:** `{id_sucursal}`.
* **`empleado`**: `{id_persona}`<sup>+</sup> = `{id_persona, id_sucursal, contrasena, puesto, fecha_contratacion}` = U<sub>empleado</sub> (por fd<sub>7</sub>). **Clave candidata:** `{id_persona}`.
* **`venta`**: `{id_venta}`<sup>+</sup> = `{id_venta, fecha, id_empleado}` = U<sub>venta</sub> (por fd<sub>8</sub>). **Clave candidata:** `{id_venta}`.
* **`receta`**: `{folio}`<sup>+</sup> = `{folio, id_venta, id_doctor, id_paciente, fecha_emision}` = U<sub>receta</sub> (por fd<sub>9</sub>) y `{id_venta}`<sup>+</sup> = `{id_venta, folio, id_doctor, id_paciente, fecha_emision}` = U<sub>receta</sub> (por fd<sub>10</sub>). **Claves candidatas:** CK<sub>1</sub> = `{folio}`, CK<sub>2</sub> = `{id_venta}`.
* **`medicamento`**: `{id_medicamento}`<sup>+</sup> = `{id_medicamento, nombre, marca, caducidad, tipo_venta, costo}` = U<sub>medicamento</sub> (por fd<sub>11</sub>). **Clave candidata:** `{id_medicamento}`.
* **`sustancia_activa`**: `{id_medicamento, sustancia}`<sup>+</sup> = `{id_medicamento, sustancia}` = U<sub>sustancia_activa</sub>. **Clave candidata:** `{id_medicamento, sustancia}`.
* **`detalle_venta`**: `{id_venta, no_linea}`<sup>+</sup> = `{id_venta, no_linea, id_medicamento, cantidad, precio_unitario}` = U<sub>detalle_venta</sub> (por fd<sub>13</sub>). Verificación de minimalidad: `{id_venta}`<sup>+</sup> = `{id_venta}` y `{no_linea}`<sup>+</sup> = `{no_linea}`. **Clave candidata:** `{id_venta, no_linea}`.
* **`almacena`**: `{id_sucursal, id_medicamento}`<sup>+</sup> = `{id_sucursal, id_medicamento, cantidad, stock_minimo}` = U<sub>almacena</sub> (por fd<sub>14</sub>). **Clave candidata:** `{id_sucursal, id_medicamento}`.
* **`proveedor`**: `{id_proveedor}`<sup>+</sup> = `{id_proveedor, nombre}` = U<sub>proveedor</sub> (por fd<sub>15</sub>). **Clave candidata:** `{id_proveedor}`.
* **`telefono_proveedor`**: `{id_proveedor, telefono}`<sup>+</sup> = `{id_proveedor, telefono}` = U<sub>telefono_proveedor</sub>. **Clave candidata:** `{id_proveedor, telefono}`.
* **`suministra`**: `{id_proveedor, id_medicamento}`<sup>+</sup> = `{id_proveedor, id_medicamento, precio_compra}` = U<sub>suministra</sub> (por fd<sub>17</sub>). **Clave candidata:** `{id_proveedor, id_medicamento}`.
* **`orden_reposicion`**: `{id_orden}`<sup>+</sup> = `{id_orden, id_sucursal, id_medicamento, id_proveedor, fecha, cantidad_solicitada, estado}` = U<sub>orden_reposicion</sub> (por fd<sub>18</sub>). **Clave candidata:** `{id_orden}`.

---

### 3. Reducción de *F* a un conjunto mínimo (*F*<sub>min</sub>)

1. **Paso 1 (Lados derechos simples):** Se descomponen todas las dependencias con múltiples atributos a la derecha mediante la regla de descomposición de Armstrong (ej. `id_persona` → `nombre_pila`, `id_persona` → `ap_paterno`, `id_persona` → `ap_materno`, `id_persona` → `telefono`, etc.).
2. **Paso 2 (Sin atributos sobrantes a la izquierda):** En las tres dependencias con determinante compuesto (`detalle_venta`, `almacena`, `suministra`), ningún subconjunto propio de tamaño 1 determina los atributos dependientes:
   * En `detalle_venta`: `{id_venta}`<sup>+</sup> = `{id_venta}` y `{no_linea}`<sup>+</sup> = `{no_linea}`.
   * En `almacena`: `{id_sucursal}`<sup>+</sup> = U<sub>sucursal</sub> y `{id_medicamento}`<sup>+</sup> = U<sub>medicamento</sub> (ninguno contiene `cantidad` ni `stock_minimo`).
   * En `suministra`: `{id_proveedor}`<sup>+</sup> = U<sub>proveedor</sub> y `{id_medicamento}`<sup>+</sup> = U<sub>medicamento</sub> (ninguno contiene `precio_compra`).
3. **Paso 3 (Eliminación de dependencias redundantes por cierre):**
   * `cedula_prof` → `especialidad` (en `doctor`) se elimina porque `{cedula_prof}`<sup>+</sup><sub>F'</sub> = `{cedula_prof, id_persona, especialidad}` vía `cedula_prof` → `id_persona` e `id_persona` → `especialidad`.
   * `id_venta` → `id_doctor`, `id_venta` → `id_paciente` e `id_venta` → `fecha_emision` (en `receta`) se eliminan porque se deducen transitivamente mediante `id_venta` → `folio` y `folio` → `{id_doctor, id_paciente, fecha_emision}`.

---

### 4. Intercambio y demostración de equivalencia con otro equipo

* **Equipo revisor:** *(Completar con el nombre del equipo par en clase)*
* **Método de demostración:** Dos conjuntos de dependencias funcionales *F*<sub>VitalMed</sub> y *F*<sub>Otro</sub> son equivalentes (*F*<sub>VitalMed</sub> ≡ *F*<sub>Otro</sub>) si y solo si cada conjunto cubre al otro:
  1. *F*<sub>VitalMed</sub> cubre a *F*<sub>Otro</sub>: para toda *X* → *Y* ∈ *F*<sub>Otro</sub>, se cumple *Y* ⊆ *X*<sup>+</sup><sub>F_VitalMed</sub>.
  2. *F*<sub>Otro</sub> cubre a *F*<sub>VitalMed</sub>: para toda *W* → *Z* ∈ *F*<sub>VitalMed</sub>, se cumple *Z* ⊆ *W*<sup>+</sup><sub>F_Otro</sub>.

---

## Ejercicio 1.3. Las formas normales

### 1. Diagnóstico del esquema actual (16 tablas)

Todas las tablas de **Farmacia VitalMed** cumplen simultáneamente **1FN, 2FN, 3FN y BCNF**:

| Tabla | Clave(s) Candidata(s) | Dependencias no triviales | Forma Normal | Justificación |
| :--- | :--- | :--- | :---: | :--- |
| `persona` | `id_persona` | `id_persona` → `nombre_pila, ap_paterno, ap_materno, telefono` | **BCNF** | Atributos atómicos (1FN) y único determinante es superclave. |
| `paciente` | `id_persona` | `id_persona` → `fecha_nac` | **BCNF** | Único determinante es superclave. |
| `alergia_paciente` | `(id_persona, alergia)` | Ninguna no trivial | **BCNF** | Relación todo-clave (*all-key*). |
| `doctor` | `id_persona`, `cedula_prof` | `id_persona` → `cedula_prof, especialidad`; `cedula_prof` → `id_persona, especialidad` | **BCNF** | Tanto `id_persona` como `cedula_prof` son superclaves. |
| `sucursal` | `id_sucursal` | `id_sucursal` → `nombre, calle, numero, colonia` | **BCNF** | Dirección atómica y único determinante es superclave. |
| `empleado` | `id_persona` | `id_persona` → `id_sucursal, contrasena, puesto, fecha_contratacion` | **BCNF** | Único determinante es superclave. |
| `venta` | `id_venta` | `id_venta` → `fecha, id_empleado` | **BCNF** | Único determinante es superclave. |
| `receta` | `folio`, `id_venta` | `folio` → `id_venta, id_doctor, id_paciente, fecha_emision`; `id_venta` → `folio, ...` | **BCNF** | Ambos determinantes (`folio` y `id_venta`) son superclaves. |
| `medicamento` | `id_medicamento` | `id_medicamento` → `nombre, marca, caducidad, tipo_venta, costo` | **BCNF** | Único determinante es superclave. |
| `sustancia_activa` | `(id_medicamento, sustancia)` | Ninguna no trivial | **BCNF** | Relación todo-clave (*all-key*). |
| `detalle_venta` | `(id_venta, no_linea)` | `(id_venta, no_linea)` → `id_medicamento, cantidad, precio_unitario` | **BCNF** | Sin dependencias parciales ni transitivas; determinante es superclave. |
| `almacena` | `(id_sucursal, id_medicamento)` | `(id_sucursal, id_medicamento)` → `cantidad, stock_minimo` | **BCNF** | Determinante compuesto es superclave. |
| `proveedor` | `id_proveedor` | `id_proveedor` → `nombre` | **BCNF** | Único determinante es superclave. |
| `telefono_proveedor` | `(id_proveedor, telefono)` | Ninguna no trivial | **BCNF** | Relación todo-clave (*all-key*). |
| `suministra` | `(id_proveedor, id_medicamento)` | `(id_proveedor, id_medicamento)` → `precio_compra` | **BCNF** | Determinante compuesto es superclave. |
| `orden_reposicion` | `id_orden` | `id_orden` → `id_sucursal, id_medicamento, id_proveedor, fecha, cantidad_solicitada, estado` | **BCNF** | Único determinante es superclave. |

---

### 2. Normalización de tabla desnormalizada del dominio (`legacy_dispensacion_sucursal`)

Dado que el esquema base ya se encuentra en BCNF, construimos la tabla histórica desnormalizada **`legacy_dispensacion_sucursal`** con datos reales del dominio de Farmacia VitalMed:

> **R(** `id_venta`, `no_linea`, `fecha_venta`, `id_empleado`, `nombre_empleado`, `puesto_empleado`, `id_sucursal`, `nombre_sucursal`, `colonia_sucursal`, `id_medicamento`, `nombre_medicamento`, `marca_medicamento`, `cantidad`, `precio_unitario` **)**
> **Clave primaria:** `{id_venta, no_linea}`

* **d<sub>1</sub>:** `{id_venta, no_linea}` → `{id_medicamento, cantidad, precio_unitario}` (dependencia completa)
* **d<sub>2</sub>:** `{id_venta}` → `{fecha_venta, id_empleado}` (**dependencia parcial — viola 2FN**)
* **d<sub>3</sub>:** `{id_medicamento}` → `{nombre_medicamento, marca_medicamento}` (**dependencia transitiva — viola 3FN**)
* **d<sub>4</sub>:** `{id_empleado}` → `{nombre_empleado, puesto_empleado, id_sucursal}` (**dependencia transitiva — viola 3FN**)
* **d<sub>5</sub>:** `{id_sucursal}` → `{nombre_sucursal, colonia_sucursal}` (**dependencia transitiva — viola 3FN**)

#### Paso A: Paso de 1FN a 2FN (eliminación de la dependencia parcial d<sub>2</sub>)
* **R<sub>1</sub>(** `id_venta`, `fecha_venta`, `id_empleado`, `nombre_empleado`, `puesto_empleado`, `id_sucursal`, `nombre_sucursal`, `colonia_sucursal` **)** — *PK:* `{id_venta}`
* **R<sub>2</sub>(** `id_venta`, `no_linea`, `id_medicamento`, `nombre_medicamento`, `marca_medicamento`, `cantidad`, `precio_unitario` **)** — *PK:* `{id_venta, no_linea}`

#### Paso B: Paso de 2FN a 3FN y BCNF (eliminación de dependencias transitivas d<sub>3</sub>, d<sub>4</sub>, d<sub>5</sub>)
1. **`norm_sucursal`**`(` **`id_sucursal`**, `nombre_sucursal`, `colonia_sucursal` `)`
2. **`norm_empleado`**`(` **`id_empleado`**, `nombre_empleado`, `puesto_empleado`, `id_sucursal` `)`
3. **`norm_venta`**`(` **`id_venta`**, `fecha_venta`, `id_empleado` `)`
4. **`norm_medicamento`**`(` **`id_medicamento`**, `nombre_medicamento`, `marca_medicamento` `)`
5. **`norm_detalle_venta`**`(` **`id_venta`, `no_linea`**, `id_medicamento`, `cantidad`, `precio_unitario` `)`

En las 5 relaciones resultantes, el lado izquierdo de toda dependencia funcional no trivial es clave primaria (superclave), por lo que todas alcanzan **3FN y BCNF**.

---

### 3. Prueba de reunión sin pérdida y preservación de dependencias

* **Reunión sin pérdida (Teorema de los atributos comunes para descomposiciones binarias):**
  1. R<sub>1</sub> ∩ R<sub>2</sub> = `{id_venta}`, y `{id_venta}` → R<sub>1</sub> está en *F*<sup>+</sup>. **(Sin pérdida)**
  2. `norm_medicamento` ∩ `norm_detalle_venta` = `{id_medicamento}`, y `{id_medicamento}` → `norm_medicamento` está en *F*<sup>+</sup>. **(Sin pérdida)**
  3. `norm_sucursal` ∩ `norm_empleado` = `{id_sucursal}`, y `{id_sucursal}` → `norm_sucursal` está en *F*<sup>+</sup>. **(Sin pérdida)**
  4. `norm_empleado` ∩ `norm_venta` = `{id_empleado}`, y `{id_empleado}` → `norm_empleado` está en *F*<sup>+</sup>. **(Sin pérdida)**
* **Preservación de dependencias:**
  * π(`norm_detalle_venta`, *F*) = `{d1}`, π(`norm_venta`, *F*) = `{d2}`, π(`norm_medicamento`, *F*) = `{d3}`, π(`norm_empleado`, *F*) = `{d4}`, π(`norm_sucursal`, *F*) = `{d5}`.
  * La unión de las proyecciones ∪ π(T<sub>i</sub>, *F*) = `{d1, d2, d3, d4, d5}` = *F*, por lo que **todas las dependencias funcionales se preservan** sin necesidad de joins inter-tabla para validar restricciones.
