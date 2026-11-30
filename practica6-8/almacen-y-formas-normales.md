# Ejercicio 1.4. El almacén asignado, frente a las formas normales

El proyecto asignado (**Obras Públicas Municipales — `PublicMunicipalWorks_IJCOPI`**) implementa un almacén dimensional en PostgreSQL bajo el esquema `warehouse.*`, alimentado desde el esquema operativo normalizado `public.*` (1,247 obras públicas federales en México, ejercicios 2020–2025).

## 1. Forma normal y dependencias transitivas en `warehouse.*`

Las tablas dimensionales del almacén siguen un **esquema en estrella** desnormalizado de manera deliberada, encontrándose en **Segunda Forma Normal (2FN)** y violando **3FN**:

| Dimensión del almacén (`warehouse.*`) | Forma Normal | Dependencia transitiva conservada | Explicación |
| :--- | :---: | :--- | :--- |
| **Dimensión Geográfica / Territorial** | **2FN** | $\text{id\_dim\_geo} \to \text{cve\_mun} \to \text{cve\_ent} \to \text{nombre\_entidad}$ y $\text{cve\_mun} \to \text{grado\_rezago\_social}$ | Almacena en una misma fila el municipio, su entidad federativa y el índice de rezago social de CONEVAL sin separar `entidad` y `municipio`. |
| **Dimensión Programática / Presupuestaria** | **2FN** | $\text{id\_dim\_prog} \to \text{cve\_programa} \to \text{cve\_ramo} \to \text{descripcion\_ramo}$ | El ramo presupuestario y su descripción dependen transitivamente de la clave del programa presupuestario. |
| **Dimensión Temporal** | **2FN** | $\text{fecha} \to \text{mes} \to \text{trimestre} \to \text{anio\_fiscal}$ | El trimestre y el año fiscal están determinados transitivamente por el mes y la fecha exacta. |
| **Dimensión Institucional / Ejecutor** | **2FN** | $\text{id\_ejecutor} \to \text{cve\_dependencia} \to \text{tipo\_orden\_gobierno}$ | La clasificación del orden de gobierno depende de la dependencia ejecutora y no directamente de la llave subrogada. |

## 2. ¿Qué gana el almacén al conservar estas dependencias transitivas?

1. **Eliminación de reuniones (`JOIN`) costosas en consultas analíticas (OLAP):** Evita encadenar múltiples tablas estilo copo de nieve (`fact_obra_mensual` $\bowtie$ `municipio` $\bowtie$ `entidad` $\bowtie$ `programa` $\bowtie$ `ramo`).
2. **Menor latencia de lectura y agregación:** Las consultas con `GROUP BY` por entidad, ramo o trimestre requieren una sola reunión directa con la tabla de hechos.
3. **Simplicidad para herramientas de BI y mapas:** Los tableros geoespaciales leen atributos descriptivos directos sin navegar jerarquías normalizadas.

## 3. ¿Cuándo conviene desnormalizar y qué vigilar en Farmacia VitalMed?

Conviene desnormalizar **solo cuando la carga de trabajo es predominantemente de lectura analítica sobre datos históricos inmutables** (como reportes gerenciales mensuales por sucursal) y el costo de los `JOIN` penaliza el tiempo de respuesta. Si en **Farmacia VitalMed** desnormalizáramos (por ejemplo, duplicando `nombre_sucursal` o el total monetario de `venta`), habría que vigilar:
1. **Anomalías de actualización y datos obsoletos:** Cualquier cambio en el catálogo o corrección en `detalle_venta` dejaría datos desincronizados si no se protege con **triggers transaccionales** (`AFTER INSERT/UPDATE/DELETE`) o vistas materializadas.
2. **Inconsistencias financieras y de stock:** En un sistema OLTP de farmacia, duplicar existencias (`almacena.cantidad`) sin atomicidad ACID provocaría ventas de medicamentos sin inventario o descuadres en caja.
