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

* **$fd_1$ (`persona`):** $\{\text{id\_persona}\} \to \{\text{nombre\_pila}, \text{ap\_paterno}, \text{ap\_materno}, \text{telefono}\}$
  * *Regla de negocio:* Cada persona registrada recibe un identificador único interno que determina sus datos personales y teléfono principal.
* **$fd_2$ (`paciente`):** $\{\text{id\_persona}\} \to \{\text{fecha\_nac}\}$
  * *Regla de negocio:* Un paciente tiene una única fecha de nacimiento asociada a su registro de persona.
* **$fd_3$ (`alergia_paciente`):** $\{\text{id\_persona}, \text{alergia}\} \to \emptyset$ (dependencia trivial sobre llave completa)
  * *Regla de negocio:* Un paciente puede padecer múltiples alergias y una misma alergia afecta a múltiples pacientes.
* **$fd_4$ (`doctor`):** $\{\text{id\_persona}\} \to \{\text{cedula\_prof}, \text{especialidad}\}$
  * *Regla de negocio:* Cada médico registrado en el sistema posee una cédula profesional y una especialidad principal.
* **$fd_5$ (`doctor`):** $\{\text{cedula\_prof}\} \to \{\text{id\_persona}, \text{especialidad}\}$
  * *Regla de negocio:* La cédula profesional es expedida de forma única e irrepetible a un solo médico (`UNIQUE`).
* **$fd_6$ (`sucursal`):** $\{\text{id\_sucursal}\} \to \{\text{nombre}, \text{calle}, \text{numero}, \text{colonia}\}$
  * *Regla de negocio:* Cada sucursal posee un código único que determina su denominación y ubicación física.
* **$fd_7$ (`empleado`):** $\{\text{id\_persona}\} \to \{\text{id\_sucursal}, \text{contrasena}, \text{puesto}, \text{fecha\_contratacion}\}$
  * *Regla de negocio:* Cada empleado está adscrito a una única sucursal activa, tiene una credencial de acceso, un puesto y una fecha de ingreso.
* **$fd_8$ (`venta`):** $\{\text{id\_venta}\} \to \{\text{fecha}, \text{id\_empleado}\}$
  * *Regla de negocio:* Cada ticket de venta tiene un folio único, ocurre en una marca de tiempo exacta y es cobrado por un único empleado.
* **$fd_9$ (`receta`):** $\{\text{folio}\} \to \{\text{id\_venta}, \text{id\_doctor}, \text{id\_paciente}, \text{fecha\_emision}\}$
  * *Regla de negocio:* Cada receta médica se identifica por su folio y corresponde a un médico emisor, un paciente y una venta única.
* **$fd_{10}$ (`receta`):** $\{\text{id\_venta}\} \to \{\text{folio}, \text{id\_doctor}, \text{id\_paciente}, \text{fecha\_emision}\}$
  * *Regla de negocio:* Por restricción `1:1` (`UNIQUE (id_venta)`), una venta controlada ampara como máximo una receta médica.
* **$fd_{11}$ (`medicamento`):** $\{\text{id\_medicamento}\} \to \{\text{nombre}, \text{marca}, \text{caducidad}, \text{tipo\_venta}, \text{costo}\}$
  * *Regla de negocio:* Cada código de medicamento determina su nombre comercial, laboratorio/marca, caducidad del lote catalogado, tipo de venta y precio vigente.
* **$fd_{12}$ (`sustancia_activa`):** $\{\text{id\_medicamento}, \text{sustancia}\} \to \emptyset$ (llave completa)
  * *Regla de negocio:* Un medicamento compuesto contiene varias sustancias activas y una sustancia está presente en varios fármacos.
* **$fd_{13}$ (`detalle_venta`):** $\{\text{id\_venta}, \text{no\_linea}\} \to \{\text{id\_medicamento}, \text{cantidad}, \text{precio\_unitario}\}$
  * *Regla de negocio:* Dentro de cada venta, el número de línea identifica qué medicamento se vendió, cuántas piezas y a qué precio histórico unitario.
* **$fd_{14}$ (`almacena`):** $\{\text{id\_sucursal}, \text{id\_medicamento}\} \to \{\text{cantidad}, \text{stock\_minimo}\}$
  * *Regla de negocio:* El par sucursal-medicamento determina de forma única las existencias disponibles y el mínimo requerido en dicha tienda.
* **$fd_{15}$ (`proveedor`):** $\{\text{id\_proveedor}\} \to \{\text{nombre}\}$
  * *Regla de negocio:* Cada proveedor tiene un identificador único que determina su razón social.
* **$fd_{16}$ (`telefono_proveedor`):** $\{\text{id\_proveedor}, \text{telefono}\} \to \emptyset$ (llave completa)
  * *Regla de negocio:* Un proveedor puede registrar múltiples líneas telefónicas de atención.
* **$fd_{17}$ (`suministra`):** $\{\text{id\_proveedor}, \text{id\_medicamento}\} \to \{\text{precio\_compra}\}$
  * *Regla de negocio:* Cada proveedor cotiza un precio de compra específico por medicamento suministrado.
* **$fd_{18}$ (`orden_reposicion`):** $\{\text{id\_orden}\} \to \{\text{id\_sucursal}, \text{id\_medicamento}, \text{id\_proveedor}, \text{fecha}, \text{cantidad\_solicitada}, \text{estado}\}$
  * *Regla de negocio:* Cada orden de compra tiene un folio único que determina qué medicamento se pide, para qué sucursal, a qué proveedor, en qué fecha, cantidad y estado actual.

---

### 2. Cálculo de cierres de atributos ($X^+$) y claves candidatas

* **`persona`**: $\{\text{id\_persona}\}^+ = U_{\text{persona}}$ (por $fd_1$). **Clave candidata:** $\{\text{id\_persona}\}$.
* **`paciente`**: $\{\text{id\_persona}\}^+ = U_{\text{paciente}}$ (por $fd_2$). **Clave candidata:** $\{\text{id\_persona}\}$.
* **`alergia_paciente`**: $\{\text{id\_persona}, \text{alergia}\}^+ = U_{\text{alergia\_paciente}}$. **Clave candidata:** $\{\text{id\_persona}, \text{alergia}\}$.
* **`doctor`**: $\{\text{id\_persona}\}^+ = U_{\text{doctor}}$ (por $fd_4$) y $\{\text{cedula\_prof}\}^+ = U_{\text{doctor}}$ (por $fd_5$). **Claves candidatas:** $CK_1 = \{\text{id\_persona}\}$, $CK_2 = \{\text{cedula\_prof}\}$.
* **`sucursal`**: $\{\text{id\_sucursal}\}^+ = U_{\text{sucursal}}$ (por $fd_6$). **Clave candidata:** $\{\text{id\_sucursal}\}$.
* **`empleado`**: $\{\text{id\_persona}\}^+ = U_{\text{empleado}}$ (por $fd_7$). **Clave candidata:** $\{\text{id\_persona}\}$.
* **`venta`**: $\{\text{id\_venta}\}^+ = U_{\text{venta}}$ (por $fd_8$). **Clave candidata:** $\{\text{id\_venta}\}$.
* **`receta`**: $\{\text{folio}\}^+ = U_{\text{receta}}$ (por $fd_9$) y $\{\text{id\_venta}\}^+ = U_{\text{receta}}$ (por $fd_{10}$). **Claves candidatas:** $CK_1 = \{\text{folio}\}$, $CK_2 = \{\text{id\_venta}\}$.
* **`medicamento`**: $\{\text{id\_medicamento}\}^+ = U_{\text{medicamento}}$ (por $fd_{11}$). **Clave candidata:** $\{\text{id\_medicamento}\}$.
* **`sustancia_activa`**: $\{\text{id\_medicamento}, \text{sustancia}\}^+ = U_{\text{sustancia\_activa}}$. **Clave candidata:** $\{\text{id\_medicamento}, \text{sustancia}\}$.
* **`detalle_venta`**: $\{\text{id\_venta}, \text{no\_linea}\}^+ = U_{\text{detalle\_venta}}$ (por $fd_{13}$); $\{\text{id\_venta}\}^+ = \{\text{id\_venta}\}$ y $\{\text{no\_linea}\}^+ = \{\text{no\_linea}\}$. **Clave candidata:** $\{\text{id\_venta}, \text{no\_linea}\}$.
* **`almacena`**: $\{\text{id\_sucursal}, \text{id\_medicamento}\}^+ = U_{\text{almacena}}$ (por $fd_{14}$). **Clave candidata:** $\{\text{id\_sucursal}, \text{id\_medicamento}\}$.
* **`proveedor`**: $\{\text{id\_proveedor}\}^+ = U_{\text{proveedor}}$ (por $fd_{15}$). **Clave candidata:** $\{\text{id\_proveedor}\}$.
* **`telefono_proveedor`**: $\{\text{id\_proveedor}, \text{telefono}\}^+ = U_{\text{telefono\_proveedor}}$. **Clave candidata:** $\{\text{id\_proveedor}, \text{telefono}\}$.
* **`suministra`**: $\{\text{id\_proveedor}, \text{id\_medicamento}\}^+ = U_{\text{suministra}}$ (por $fd_{17}$). **Clave candidata:** $\{\text{id\_proveedor}, \text{id\_medicamento}\}$.
* **`orden_reposicion`**: $\{\text{id\_orden}\}^+ = U_{\text{orden\_reposicion}}$ (por $fd_{18}$). **Clave candidata:** $\{\text{id\_orden}\}$.

---

### 3. Reducción de $F$ a un conjunto mínimo ($F_{\min}$)

1. **Paso 1 (Lados derechos simples):** Se descomponen todas las dependencias con múltiples atributos a la derecha mediante la regla de descomposición de Armstrong (ej. $\text{id\_persona} \to \text{nombre\_pila}$, $\text{id\_persona} \to \text{ap\_paterno}$, etc.).
2. **Paso 2 (Sin atributos sobrantes a la izquierda):** En las tres dependencias con determinante compuesto (`detalle_venta`, `almacena`, `suministra`), ningún subconjunto propio de tamaño 1 determina los atributos dependientes (ej. $\{\text{id\_venta}\}^+ = \{\text{id\_venta}\}$ y $\{\text{no\_linea}\}^+ = \{\text{no\_linea}\}$).
3. **Paso 3 (Eliminación de dependencias redundantes por cierre):**
   * $\text{cedula\_prof} \to \text{especialidad}$ se elimina porque $\{\text{cedula\_prof}\}^+_{F'} = \{\text{cedula\_prof}, \text{id\_persona}, \text{especialidad}\}$ vía $\text{cedula\_prof} \to \text{id\_persona}$ y $\text{id\_persona} \to \text{especialidad}$.
   * $\text{id\_venta} \to \text{id\_doctor}$, $\text{id\_venta} \to \text{id\_paciente}$ y $\text{id\_venta} \to \text{fecha\_emision}$ en `receta` se eliminan porque se deducen transitivamente mediante $\text{id\_venta} \to \text{folio}$ y $\text{folio} \to \{\text{id\_doctor}, \text{id\_paciente}, \text{fecha\_emision}\}$.

### 4. Intercambio y demostración de equivalencia con otro equipo

* **Equipo revisor:** *(Completar con el nombre del equipo par en clase)*
* **Demostración:** $F_{\text{VitalMed}} \equiv F_{\text{Otro}}$ si y solo si para toda $X \to Y \in F_{\text{Otro}}$ se cumple $Y \subseteq X^+_{F_{\text{VitalMed}}}$ y para toda $W \to Z \in F_{\text{VitalMed}}$ se cumple $Z \subseteq W^+_{F_{\text{Otro}}}$.

---

## Ejercicio 1.3. Las formas normales

### 1. Diagnóstico del esquema actual (16 tablas)

Todas las tablas del esquema base cumplen **1FN, 2FN, 3FN y BCNF**, ya que todos sus atributos son atómicos y el determinante de cada dependencia funcional no trivial es una superclave (`id_persona`, `cedula_prof`, `id_sucursal`, `id_venta`, `folio`, `id_medicamento`, `(id_venta, no_linea)`, `(id_sucursal, id_medicamento)`, `id_proveedor`, `(id_proveedor, id_medicamento)`, `id_orden`, o relaciones todo-clave).

### 2. Normalización de tabla desnormalizada del dominio (`legacy_dispensacion_sucursal`)

Construimos la relación desnormalizada $R$ con datos reales de ventas por sucursal:

$$R(\underline{\text{id\_venta}}, \underline{\text{no\_linea}}, \text{fecha\_venta}, \text{id\_empleado}, \text{nombre\_empleado}, \text{puesto\_empleado}, \text{id\_sucursal}, \text{nombre\_sucursal}, \text{colonia\_sucursal}, \text{id\_medicamento}, \text{nombre\_medicamento}, \text{marca\_medicamento}, \text{cantidad}, \text{precio\_unitario})$$

* $d_1: \{\text{id\_venta}, \text{no\_linea}\} \to \{\text{id\_medicamento}, \text{cantidad}, \text{precio\_unitario}\}$ (completa)
* $d_2: \{\text{id\_venta}\} \to \{\text{fecha\_venta}, \text{id\_empleado}\}$ (**dependencia parcial — viola 2FN**)
* $d_3: \{\text{id\_medicamento}\} \to \{\text{nombre\_medicamento}, \text{marca\_medicamento}\}$ (**transitiva — viola 3FN**)
* $d_4: \{\text{id\_empleado}\} \to \{\text{nombre\_empleado}, \text{puesto\_empleado}, \text{id\_sucursal}\}$ (**transitiva — viola 3FN**)
* $d_5: \{\text{id\_sucursal}\} \to \{\text{nombre\_sucursal}, \text{colonia\_sucursal}\}$ (**transitiva — viola 3FN**)

**Descomposición a 2FN y 3FN/BCNF:**
1. **`norm_sucursal`**$(\underline{\text{id\_sucursal}}, \text{nombre\_sucursal}, \text{colonia\_sucursal})$
2. **`norm_empleado`**$(\underline{\text{id\_empleado}}, \text{nombre\_empleado}, \text{puesto\_empleado}, \text{id\_sucursal})$
3. **`norm_venta`**$(\underline{\text{id\_venta}}, \text{fecha\_venta}, \text{id\_empleado})$
4. **`norm_medicamento`**$(\underline{\text{id\_medicamento}}, \text{nombre\_medicamento}, \text{marca\_medicamento})$
5. **`norm_detalle_venta`**$(\underline{\text{id\_venta}, \text{no\_linea}}, \text{id\_medicamento}, \text{cantidad}, \text{precio\_unitario})$

### 3. Prueba de reunión sin pérdida y preservación de dependencias

* **Reunión sin pérdida:** En cada paso binario, la intersección de atributos es superclave de una de las dos relaciones resultantes ($\{\text{id\_venta}\} \to R_1$, $\{\text{id\_medicamento}\} \to \text{norm\_medicamento}$, $\{\text{id\_sucursal}\} \to \text{norm\_sucursal}$, $\{\text{id\_empleado}\} \to \text{norm\_empleado}$).
* **Preservación de dependencias:** $\bigcup_{i=1}^5 \pi_{T_i}(F) = \{d_1, d_2, d_3, d_4, d_5\} = F$, por lo que ninguna dependencia se pierde.
