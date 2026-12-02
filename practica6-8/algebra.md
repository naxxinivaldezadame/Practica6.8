#  Álgebra Relacional en RelaX y SQL — Farmacia VitalMed

Consultas diseñadas sobre el esquema normalizado de **Farmacia VitalMed** (`relax/grupo.txt`), cubriendo todos los operadores solicitados junto con su sintaxis de **RelaX** y su equivalencia en **SQL**.

> Nota para la entrega: agrega en cada consulta la captura de pantalla de **RelaX** (mostrando el árbol de operadores y el resultado) y la salida obtenida en tu gestor SQL[cite: 8, 11].

---

## Consulta 1 — Selección (`σ`) y Proyección (`π`)
* **Pregunta:** ¿Cuáles son el identificador, nombre, marca y costo de los medicamentos que requieren receta médica?
* **Álgebra relacional:**
  `π id_medicamento, nombre, marca, costo (σ tipo_venta = 'Receta' (medicamento))`
* **RelaX:**
  ```text
  pi id_medicamento, nombre, marca, costo (sigma tipo_venta = 'Receta' (medicamento))
