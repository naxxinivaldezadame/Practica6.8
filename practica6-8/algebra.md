# Parte 2: Álgebra Relacional en RelaX y SQL — Farmacia VitalMed

Consultas diseñadas sobre el esquema normalizado de **Farmacia VitalMed** (`relax/grupo.txt`), ejecutables en **RelaX** (`relax/consultas.txt`) y en **SQL** (`migraciones/003_algebra_consultas.sql`).

> **Evidencias de ejecución:** debajo de cada consulta queda el espacio reservado para pegar la captura de pantalla de **RelaX** (árbol de operadores y tabla resultante) y la salida obtenida en el gestor **SQL**.

---

## Consulta 1 — Selección (`σ`) y Proyección (`π`)
* **Pregunta:** ¿Cuáles son el identificador, nombre, marca y costo de los medicamentos que requieren receta médica?
* **Álgebra relacional:**
  $$\pi_{\text{id\_medicamento, nombre, marca, costo}}\left(\sigma_{\text{tipo\_venta} = \text{'Receta'}}(\text{medicamento})\right)$$
* **RelaX:**
  ```text
  pi id_medicamento, nombre, marca, costo (sigma tipo_venta = 'Receta' (medicamento))
  ```
* **SQL:**
  ```sql
  SELECT id_medicamento, nombre, marca, costo
  FROM medicamento
  WHERE tipo_venta = 'Receta';
  ```
* **Explicación:** `sigma` filtra únicamente las tuplas donde `tipo_venta = 'Receta'` y `pi` proyecta los cuatro atributos solicitados.
* **Resultado RelaX / SQL:** *(pegar captura o tabla de salida aquí)*

---

## Consulta 2 — Selección compuesta (`σ`) y Proyección (`π`)
* **Pregunta:** ¿Qué sucursales están ubicadas en `'Centro'` o `'San Angel'` y cuál es su nombre y colonia?
* **Álgebra relacional:**
  $$\pi_{\text{nombre, colonia}}\left(\sigma_{\text{colonia} = \text{'Centro'} \lor \text{colonia} = \text{'San Angel'}}(\text{sucursal})\right)$$
* **RelaX:**
  ```text
  pi nombre, colonia (sigma colonia = 'Centro' or colonia = 'San Angel' (sucursal))
  ```
* **SQL:**
  ```sql
  SELECT nombre, colonia
  FROM sucursal
  WHERE colonia IN ('Centro', 'San Angel');
  ```
* **Explicación:** Evalúa una condición disyuntiva (`or` / `IN`) antes de recortar las columnas a `nombre` y `colonia`.
* **Resultado RelaX / SQL:** *(pegar captura o tabla de salida aquí)*

---

## Consulta 3 — Selección numérica (`σ`) y Proyección (`π`)
* **Pregunta:** ¿Qué registros de `almacena` tienen cantidad menor a `15` unidades y qué `id_sucursal`, `id_medicamento` y `cantidad` tienen?
* **Álgebra relacional:**
  $$\pi_{\text{id\_sucursal, id\_medicamento, cantidad}}\left(\sigma_{\text{cantidad} < 15}(\text{almacena})\right)$$
* **RelaX:**
  ```text
  pi id_sucursal, id_medicamento, cantidad (sigma cantidad < 15 (almacena))
  ```
* **SQL:**
  ```sql
  SELECT id_sucursal, id_medicamento, cantidad
  FROM almacena
  WHERE cantidad < 15;
  ```
* **Explicación:** Filtra existencias por debajo del umbral numérico (`< 15`) y conserva solo las llaves y la cantidad.
* **Resultado RelaX / SQL:** *(pegar captura o tabla de salida aquí)*

---

## Consulta 4 — Unión (`∪`)
* **Pregunta:** ¿Cuáles son los `id_persona` de todas las personas que figuran como `paciente` o como `doctor`?
* **Álgebra relacional:**
  $$\pi_{\text{id\_persona}}(\text{paciente}) \cup \pi_{\text{id\_persona}}(\text{doctor})$$
* **RelaX:**
  ```text
  pi id_persona (paciente) union pi id_persona (doctor)
  ```
* **SQL:**
  ```sql
  SELECT id_persona FROM paciente
  UNION
  SELECT id_persona FROM doctor;
  ```
* **Compatibilidad de unión:** Ambas subconsultas proyectan un único atributo del mismo dominio (`id_persona`) y eliminan duplicados automáticamente.
* **Resultado RelaX / SQL:** *(pegar captura o tabla de salida aquí)*

---

## Consulta 5 — Diferencia (`−`)
* **Pregunta:** ¿Qué `id_persona` corresponden a pacientes que no son empleados?
* **Álgebra relacional:**
  $$\pi_{\text{id\_persona}}(\text{paciente}) - \pi_{\text{id\_persona}}(\text{empleado})$$
* **RelaX:**
  ```text
  pi id_persona (paciente) - pi id_persona (empleado)
  ```
* **SQL:**
  ```sql
  SELECT id_persona FROM paciente
  EXCEPT
  SELECT id_persona FROM empleado;
  ```
* **Compatibilidad de diferencia:** Ambas relaciones tienen esquema compatible (`id_persona`) y conservan los identificadores presentes en `paciente` que no existen en `empleado`.
* **Resultado RelaX / SQL:** *(pegar captura o tabla de salida aquí)*

---

## Consulta 6 — Intersección (`∩`)
* **Pregunta:** ¿Qué `id_persona` pertenecen tanto a `paciente` como a `empleado`?
* **Álgebra relacional:**
  $$\pi_{\text{id\_persona}}(\text{paciente}) \cap \pi_{\text{id\_persona}}(\text{empleado})$$
* **RelaX:**
  ```text
  pi id_persona (paciente) intersect pi id_persona (empleado)
  ```
* **SQL:**
  ```sql
  SELECT id_persona FROM paciente
  INTERSECT
  SELECT id_persona FROM empleado;
  ```
* **Compatibilidad de intersección:** Devuelve únicamente los identificadores comunes a ambas subclases (`id_persona = 8`).
* **Resultado RelaX / SQL:** *(pegar captura o tabla de salida aquí)*

---

## Consulta 7 — Producto Cartesiano (`×`)
* **Pregunta:** ¿Cómo se ven las combinaciones entre `sucursal` y `proveedor` que cumplen `id_sucursal < id_proveedor`?
* **Álgebra relacional:**
  $$\pi_{\text{sucursal.nombre, proveedor.nombre}}\left(\sigma_{\text{sucursal.id\_sucursal} < \text{proveedor.id\_proveedor}}(\text{sucursal} \times \text{proveedor})\right)$$
* **RelaX:**
  ```text
  pi sucursal.nombre, proveedor.nombre (sigma sucursal.id_sucursal < proveedor.id_proveedor (sucursal cross join proveedor))
  ```
* **SQL:**
  ```sql
  SELECT s.nombre AS sucursal, pr.nombre AS proveedor
  FROM sucursal s
  CROSS JOIN proveedor pr
  WHERE s.id_sucursal < pr.id_proveedor;
  ```
* **Por qué casi nunca se usa solo:** Genera todas las parejas posibles ($m \times n$) sin una condición de igualdad de negocio, produciendo combinaciones irrelevantes si no se filtra después.
* **Resultado RelaX / SQL:** *(pegar captura o tabla de salida aquí)*

---

## Consulta 8 — Reunión Natural (`⋈`)
* **Pregunta:** ¿Qué ventas (`id_venta`, `fecha`) incluyen líneas de `detalle_venta` y qué `id_medicamento` y `cantidad` se vendieron?
* **Álgebra relacional:**
  $$\pi_{\text{id\_venta, fecha, id\_medicamento, cantidad}}(\text{venta} \bowtie \text{detalle\_venta})$$
* **RelaX:**
  ```text
  pi id_venta, fecha, id_medicamento, cantidad (venta join detalle_venta)
  ```
* **SQL:**
  ```sql
  SELECT id_venta, fecha, id_medicamento, cantidad
  FROM venta
  NATURAL JOIN detalle_venta;
  ```
* **Filas conservadas y perdidas:** Empareja automáticamente por el atributo común `id_venta`; cualquier venta sin renglones registrados en `detalle_venta` queda excluida.
* **Resultado RelaX / SQL:** *(pegar captura o tabla de salida aquí)*

---

## Consulta 9 — Reunión Theta (`⋈θ`)
* **Pregunta:** ¿Qué medicamentos en `almacena` tienen existencia actual (`cantidad`) menor que su `stock_minimo`?
* **Álgebra relacional:**
  $$\pi_{\text{almacena.id\_sucursal, medicamento.nombre, almacena.cantidad, almacena.stock\_minimo}}\left(\text{almacena} \bowtie_{\text{almacena.id\_medicamento} = \text{medicamento.id\_medicamento} \land \text{almacena.cantidad} < \text{almacena.stock\_minimo}} \text{medicamento}\right)$$
* **RelaX:**
  ```text
  pi almacena.id_sucursal, medicamento.nombre, almacena.cantidad, almacena.stock_minimo (
    almacena join almacena.id_medicamento = medicamento.id_medicamento and almacena.cantidad < almacena.stock_minimo medicamento
  )
  ```
* **SQL:**
  ```sql
  SELECT a.id_sucursal, m.nombre, a.cantidad, a.stock_minimo
  FROM almacena a
  JOIN medicamento m
    ON a.id_medicamento = m.id_medicamento
   AND a.cantidad < a.stock_minimo;
  ```
* **Condición theta (`<`):** Combina la llave foránea `id_medicamento` con una desigualdad (`cantidad < stock_minimo`) para detectar alertas de reabastecimiento.
* **Resultado RelaX / SQL:** *(pegar captura o tabla de salida aquí)*

---

## Consulta 10 — Reunión Externa Izquierda (`⟕`)
* **Pregunta:** ¿Qué ventas (`id_venta`, `fecha`) existen y qué `folio` de `receta` tienen asociado (mostrando `null` si no tienen receta)?
* **Álgebra relacional:**
  $$\pi_{\text{venta.id\_venta, venta.fecha, receta.folio}}\left(\text{venta} \⟕_{\text{venta.id\_venta} = \text{receta.id\_venta}} \text{receta}\right)$$
* **RelaX:**
  ```text
  pi venta.id_venta, venta.fecha, receta.folio (venta left join venta.id_venta = receta.id_venta receta)
  ```
* **SQL:**
  ```sql
  SELECT v.id_venta, v.fecha, r.folio
  FROM venta v
  LEFT JOIN receta r
    ON v.id_venta = r.id_venta;
  ```
* **Filas conservadas y perdidas:** Conserva todas las filas de `venta` (ventas libres y con receta) y rellena con `null` el campo `folio` cuando no hay receta vinculada.
* **Resultado RelaX / SQL:** *(pegar captura o tabla de salida aquí)*

---

## Consulta 11 — Agregación y Agrupamiento (`γ`) sobre ventas
* **Pregunta:** ¿Cuántas líneas de venta y cuántas piezas totales se registran por cada `id_venta`?
* **Álgebra relacional:**
  $$\gamma_{\text{id\_venta};\, \text{COUNT(no\_linea)} \rightarrow \text{total\_lineas},\, \text{SUM(cantidad)} \rightarrow \text{total\_piezas}}(\text{detalle\_venta})$$
* **RelaX:**
  ```text
  gamma id_venta; count(no_linea)->total_lineas, sum(cantidad)->total_piezas (detalle_venta)
  ```
* **SQL:**
  ```sql
  SELECT
      id_venta,
      COUNT(no_linea) AS total_lineas,
      SUM(cantidad) AS total_piezas
  FROM detalle_venta
  GROUP BY id_venta;
  ```
* **Resumen por grupo:** Agrupa las tuplas por `id_venta` y calcula el conteo de líneas y la suma de unidades por ticket.
* **Resultado RelaX / SQL:** *(pegar captura o tabla de salida aquí)*

---

## Consulta 12 — Agregación y Agrupamiento (`γ`) sobre inventario
* **Pregunta:** ¿Cuántas unidades totales en existencia (`SUM(cantidad)`) tiene cada `id_sucursal`?
* **Álgebra relacional:**
  $$\gamma_{\text{id\_sucursal};\, \text{SUM(cantidad)} \rightarrow \text{stock\_total}}(\text{almacena})$$
* **RelaX:**
  ```text
  gamma id_sucursal; sum(cantidad)->stock_total (almacena)
  ```
* **SQL:**
  ```sql
  SELECT
      id_sucursal,
      SUM(cantidad) AS stock_total
  FROM almacena
  GROUP BY id_sucursal;
  ```
* **Resumen por grupo:** Consolida el inventario total almacenado en cada sucursal.
* **Resultado RelaX / SQL:** *(pegar captura o tabla de salida aquí)*

---

## Consulta 13 — División (`÷`)
* **Pregunta:** ¿Qué proveedores (`id_proveedor`, `nombre`) suministran **todos** los medicamentos con `tipo_venta = 'Receta'`?
* **Álgebra relacional (por pasos):**
  1. $\text{Recetas} = \pi_{\text{id\_medicamento}}(\sigma_{\text{tipo\_venta} = \text{'Receta'}}(\text{medicamento}))$
  2. $\text{ProvMed} = \pi_{\text{id\_proveedor, id\_medicamento}}(\text{suministra})$
  3. $\text{ProvTodos} = \text{ProvMed} \div \text{Recetas}$
  4. $\pi_{\text{proveedor.id\_proveedor, proveedor.nombre}}(\text{proveedor} \bowtie \text{ProvTodos})$
* **RelaX (expresión equivalente con operadores básicos):**
  ```text
  pi proveedor.id_proveedor, proveedor.nombre (
    proveedor join (
      pi id_proveedor (suministra)
      -
      pi id_proveedor (
        (pi id_proveedor (suministra) cross join pi id_medicamento (sigma tipo_venta = 'Receta' (medicamento)))
        -
        pi id_proveedor, id_medicamento (suministra)
      )
    )
  )
  ```
* **SQL:**
  ```sql
  SELECT pr.id_proveedor, pr.nombre
  FROM proveedor pr
  WHERE NOT EXISTS (
      SELECT m.id_medicamento
      FROM medicamento m
      WHERE m.tipo_venta = 'Receta'
        AND NOT EXISTS (
            SELECT 1
            FROM suministra s
            WHERE s.id_proveedor = pr.id_proveedor
              AND s.id_medicamento = m.id_medicamento
        )
  );
  ```
* **Cuantificación universal ("todos"):** Identifica al proveedor que cubre el conjunto completo de medicamentos controlados (`id_proveedor = 1`, *Distribuidora Farmaceutica del Centro*), descartando a quienes solo surten alguno.
* **Resultado RelaX / SQL:** *(pegar captura o tabla de salida aquí)*
