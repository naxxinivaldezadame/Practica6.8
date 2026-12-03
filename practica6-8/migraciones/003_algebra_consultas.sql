-- ============================================================================
-- PARTE 2: CONSULTAS SQL EQUIVALENTES AL ALGEBRA RELACIONAL - FARMACIA VITALMED
-- Archivo: migraciones/003_algebra_consultas.sql
-- ============================================================================

-- Consulta 1: Seleccion y Proyeccion - Medicamentos que requieren receta
SELECT id_medicamento, nombre, marca, costo
FROM medicamento
WHERE tipo_venta = 'Receta';

-- Consulta 2: Seleccion compuesta y Proyeccion - Sucursales en Centro o San Angel
SELECT nombre, colonia
FROM sucursal
WHERE colonia IN ('Centro', 'San Angel');

-- Consulta 3: Seleccion numerica y Proyeccion - Registros de almacena con cantidad < 15
SELECT id_sucursal, id_medicamento, cantidad
FROM almacena
WHERE cantidad < 15;

-- Consulta 4: Union - Personas que son paciente o doctor
SELECT id_persona FROM paciente
UNION
SELECT id_persona FROM doctor;

-- Consulta 5: Diferencia - Pacientes que no son empleados
SELECT id_persona FROM paciente
EXCEPT
SELECT id_persona FROM empleado;

-- Consulta 6: Interseccion - Personas que son paciente y empleado a la vez
SELECT id_persona FROM paciente
INTERSECT
SELECT id_persona FROM empleado;

-- Consulta 7: Producto Cartesiano - Combinaciones sucursal x proveedor con id_sucursal < id_proveedor
SELECT s.nombre AS sucursal, pr.nombre AS proveedor
FROM sucursal s
CROSS JOIN proveedor pr
WHERE s.id_sucursal < pr.id_proveedor;

-- Consulta 8: Reunion Natural - Ventas con su detalle de medicamentos
SELECT id_venta, fecha, id_medicamento, cantidad
FROM venta
NATURAL JOIN detalle_venta;

-- Consulta 9: Reunion Theta - Medicamentos cuyo stock actual es menor al stock minimo
SELECT a.id_sucursal, m.nombre, a.cantidad, a.stock_minimo
FROM almacena a
JOIN medicamento m
  ON a.id_medicamento = m.id_medicamento
 AND a.cantidad < a.stock_minimo;

-- Consulta 10: Reunion Externa Izquierda - Todas las ventas con su folio de receta (o NULL)
SELECT v.id_venta, v.fecha, r.folio
FROM venta v
LEFT JOIN receta r
  ON v.id_venta = r.id_venta;

-- Consulta 11: Agregacion y Agrupamiento - Total de lineas y piezas por venta
SELECT
    id_venta,
    COUNT(no_linea) AS total_lineas,
    SUM(cantidad) AS total_piezas
FROM detalle_venta
GROUP BY id_venta;

-- Consulta 12: Agregacion y Agrupamiento - Existencia total por sucursal
SELECT
    id_sucursal,
    SUM(cantidad) AS stock_total
FROM almacena
GROUP BY id_sucursal;

-- Consulta 13: Division - Proveedores que suministran TODOS los medicamentos de receta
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