-- ============================================================================
-- TRABAJO INDIVIDUAL POR INTEGRANTE (PRÁCTICAS 6, 7 Y 8) — FARMACIA VITALMED
-- Integrantes:
--   1. Valdez Adame Naxxini Giovani
--   2. Martinez Vazquez Alejandra
--   3. Malagon Granados Rene Alejandro
-- ============================================================================


-- ============================================================================
-- INTEGRANTE 1: VALDEZ ADAME NAXXINI GIOVANI
-- ============================================================================

-- [Valdez Adame Naxxini Giovani - Consulta 1] Reunión Externa Izquierda (LEFT JOIN)
-- Pregunta: ¿Qué pacientes registrados (id, nombre y apellido) tienen recetas emitidas y cuál es su folio, mostrando NULL si aún no tienen receta?
-- RelaX: pi persona.id_persona, persona.nombre_pila, persona.ap_paterno, receta.folio ((persona join paciente) left join paciente.id_persona = receta.id_paciente receta)
SELECT p.id_persona, p.nombre_pila, p.ap_paterno, r.folio
FROM persona p
JOIN paciente pa ON p.id_persona = pa.id_persona
LEFT JOIN receta r ON pa.id_persona = r.id_paciente;

-- [Valdez Adame Naxxini Giovani - Consulta 2] División Relacional
-- Pregunta: ¿Qué sucursales (id_sucursal, nombre) almacenan en su inventario TODOS los medicamentos de las marcas 'Tempra' o 'Advil'?
-- RelaX: pi sucursal.id_sucursal, sucursal.nombre (sucursal join (pi id_sucursal (almacena) - pi id_sucursal ((pi id_sucursal (almacena) cross join pi id_medicamento (sigma marca = 'Tempra' or marca = 'Advil' (medicamento))) - pi id_sucursal, id_medicamento (almacena))))
SELECT s.id_sucursal, s.nombre
FROM sucursal s
WHERE NOT EXISTS (
    SELECT m.id_medicamento
    FROM medicamento m
    WHERE m.marca IN ('Tempra', 'Advil')
      AND NOT EXISTS (
          SELECT 1
          FROM almacena a
          WHERE a.id_sucursal = s.id_sucursal
            AND a.id_medicamento = m.id_medicamento
      )
);

-- [Valdez Adame Naxxini Giovani - Consulta 3] Reunión Theta y Selección Compuesta
-- Pregunta: ¿Qué órdenes de reposición están en estado 'Pendiente' con cantidad solicitada mayor a 20 unidades, mostrando sucursal, medicamento y cantidad?
-- RelaX: pi sucursal.nombre, medicamento.nombre, orden_reposicion.cantidad_solicitada ((sigma estado = 'Pendiente' and cantidad_solicitada > 20 (orden_reposicion) join sucursal) join medicamento)
SELECT s.nombre AS sucursal, m.nombre AS medicamento, o.cantidad_solicitada
FROM orden_reposicion o
JOIN sucursal s ON o.id_sucursal = s.id_sucursal
JOIN medicamento m ON o.id_medicamento = m.id_medicamento
WHERE o.estado = 'Pendiente'
  AND o.cantidad_solicitada > 20;


-- ============================================================================
-- INTEGRANTE 2: MARTINEZ VAZQUEZ ALEJANDRA
-- ============================================================================

-- [Martinez Vazquez Alejandra - Consulta 1] Reunión Externa Izquierda (LEFT JOIN)
-- Pregunta: ¿Qué medicamentos existen en el catálogo y qué órdenes de reposición (id_orden, estado) tienen asociadas (mostrando NULL si nunca se han pedido)?
-- RelaX: pi medicamento.id_medicamento, medicamento.nombre, medicamento.marca, orden_reposicion.id_orden, orden_reposicion.estado (medicamento left join medicamento.id_medicamento = orden_reposicion.id_medicamento orden_reposicion)
SELECT m.id_medicamento, m.nombre, m.marca, o.id_orden, o.estado
FROM medicamento m
LEFT JOIN orden_reposicion o ON m.id_medicamento = o.id_medicamento;

-- [Martinez Vazquez Alejandra - Consulta 2] División Relacional
-- Pregunta: ¿Qué pacientes (id_persona, nombre_pila, ap_paterno) tienen registradas TODAS las alergias que padece el paciente con id_persona = 1?
-- RelaX: pi persona.id_persona, persona.nombre_pila, persona.ap_paterno ((persona join paciente) join (pi id_persona (alergia_paciente) - pi id_persona ((pi id_persona (alergia_paciente) cross join pi alergia (sigma id_persona = 1 (alergia_paciente))) - pi id_persona, alergia (alergia_paciente))))
SELECT p.id_persona, p.nombre_pila, p.ap_paterno
FROM persona p
JOIN paciente pa ON p.id_persona = pa.id_persona
WHERE NOT EXISTS (
    SELECT ap1.alergia
    FROM alergia_paciente ap1
    WHERE ap1.id_persona = 1
      AND NOT EXISTS (
          SELECT 1
          FROM alergia_paciente ap2
          WHERE ap2.id_persona = pa.id_persona
            AND ap2.alergia = ap1.alergia
      )
);

-- [Martinez Vazquez Alejandra - Consulta 3] Agregación y Agrupamiento (GROUP BY)
-- Pregunta: ¿Cuántas recetas ha emitido cada doctor registrado según su especialidad?
-- RelaX: gamma doctor.id_persona, doctor.especialidad; count(receta.folio)->total_recetas (doctor left join doctor.id_persona = receta.id_doctor receta)
SELECT d.id_persona AS id_doctor, d.especialidad, COUNT(r.folio) AS total_recetas
FROM doctor d
LEFT JOIN receta r ON d.id_persona = r.id_doctor
GROUP BY d.id_persona, d.especialidad;


-- ============================================================================
-- INTEGRANTE 3: MALAGON GRANADOS RENE ALEJANDRO
-- ============================================================================

-- [Malagon Granados Rene Alejandro - Consulta 1] Reunión Externa Izquierda (LEFT JOIN)
-- Pregunta: ¿Qué proveedores están registrados y qué medicamentos suministran con su precio de compra (conservando proveedores sin suministros con NULL)?
-- RelaX: pi proveedor.id_proveedor, proveedor.nombre, suministra.id_medicamento, suministra.precio_compra (proveedor left join proveedor.id_proveedor = suministra.id_proveedor suministra)
SELECT pr.id_proveedor, pr.nombre, s.id_medicamento, s.precio_compra
FROM proveedor pr
LEFT JOIN suministra s ON pr.id_proveedor = s.id_proveedor;

-- [Malagon Granados Rene Alejandro - Consulta 2] División Relacional
-- Pregunta: ¿Qué ventas (id_venta, fecha) incluyen TODOS los medicamentos que fueron vendidos en el ticket con id_venta = 501?
-- RelaX: pi venta.id_venta, venta.fecha (venta join (pi id_venta (detalle_venta) - pi id_venta ((pi id_venta (detalle_venta) cross join pi id_medicamento (sigma id_venta = 501 (detalle_venta))) - pi id_venta, id_medicamento (detalle_venta))))
SELECT v.id_venta, v.fecha
FROM venta v
WHERE NOT EXISTS (
    SELECT dv1.id_medicamento
    FROM detalle_venta dv1
    WHERE dv1.id_venta = 501
      AND NOT EXISTS (
          SELECT 1
          FROM detalle_venta dv2
          WHERE dv2.id_venta = v.id_venta
            AND dv2.id_medicamento = dv1.id_medicamento
      )
);

-- [Malagon Granados Rene Alejandro - Consulta 3] Diferencia de Conjuntos (EXCEPT)
-- Pregunta: ¿Qué identificadores de medicamentos del catálogo nunca han aparecido en ninguna venta registrada?
-- RelaX: pi id_medicamento (medicamento) - pi id_medicamento (detalle_venta)
SELECT id_medicamento FROM medicamento
EXCEPT
SELECT id_medicamento FROM detalle_venta;