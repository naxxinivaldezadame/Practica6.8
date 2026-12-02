import os
import psycopg

DB_URL = os.getenv(
    "DATABASE_URL",
    "postgresql://vitalmed:vitalmed@localhost:5432/vitalmed_db"
)

TABLAS = [
    "persona",
    "paciente",
    "alergia_paciente",
    "doctor",
    "sucursal",
    "empleado",
    "medicamento",
    "sustancia_activa",
    "proveedor",
    "telefono_proveedor",
    "suministra",
    "almacena",
    "venta",
    "receta",
    "detalle_venta",
    "orden_reposicion",
]


def tipo_relax(pg_type: str) -> str:
    pg_type = pg_type.lower()
    if any(k in pg_type for k in ("int", "numeric", "decimal", "real", "double")):
        return "number"
    return "string"


def formatear_valor(val) -> str:
    if val is None:
        return "null"
    if isinstance(val, (int, float)):
        return str(val)
    texto = str(val).replace("'", "\\'")
    return f"'{texto}'"


def main():
    lineas = [
        "group: FarmaciaVitalMed",
        "description: Exportacion automatica desde PostgreSQL para RelaX (Practica 6-8).",
        "",
    ]
    with psycopg.connect(DB_URL) as conn:
        with conn.cursor() as cur:
            for tabla in TABLAS:
                cur.execute(
                    """
                    SELECT column_name, data_type
                    FROM information_schema.columns
                    WHERE table_schema = 'public' AND table_name = %s
                    ORDER BY ordinal_position;
                    """,
                    (tabla,),
                )
                cols = cur.fetchall()
                if not cols:
                    continue

                encabezado = ", ".join(
                    f"{col}:{tipo_relax(dtype)}" for col, dtype in cols
                )
                lineas.append(f"{tabla} = {{")
                lineas.append(f"  {encabezado}")

                col_names = ", ".join(col for col, _ in cols)
                cur.execute(f"SELECT {col_names} FROM {tabla};")
                for fila in cur.fetchall():
                    valores = ", ".join(formatear_valor(v) for v in fila)
                    lineas.append(f"  {valores}")
                lineas.append("}")
                lineas.append("")

    salida = os.path.join(os.path.dirname(__file__), "grupo.txt")
    with open(salida, "w", encoding="utf-8") as f:
        f.write("\n".join(lineas))
    print(f"Exportacion completada en {salida}")


if __name__ == "__main__":
    main()