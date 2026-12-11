# Farmacia VitalMed — Prácticas 6, 7 y 8

Proyecto integral de la unidad de aprendizaje **Bases de Datos** (**ESCOM — Instituto Politécnico Nacional**), enfocado en el modelado relacional, **Álgebra Relacional (RelaX)**, **Normalización hasta Tercera Forma Normal (3FN / BCNF)**, consultas SQL equivalentes e integración de una **aplicación web en PHP con PostgreSQL 16** desplegada mediante **Docker Compose**.

---

## Equipo de Trabajo

| Integrante | Boleta / Rol |
| :--- | :--- |
| **Malagón Granados René Alejandro** | Desarrollo de consultas, normalización y documentación |
| **Martínez Vázquez Alejandra** | Desarrollo de consultas, normalización y documentación |
| **Valdez Adame Naxxini Giovani** | Arquitectura de BD, contenedorización Docker e integración web |

---

## Estructura del Repositorio

```text
Practica6.8/
├── compose.yaml                         # Orquestación de PostgreSQL 16 + Apache/PHP 8.3
├── Dockerfile.web                       # Imagen PHP con extensión pdo_pgsql
├── README.md                            # Documentación principal del proyecto
├── evidencias/                          # Capturas de ejecución y validación
│   ├── 01_web_vitalmed.png              # Aplicación web conectada a la base de datos
│   ├── 02_relax_division.png            # Consulta de división en RelaX
│   └── 03_pgadmin_normalizacion_3fn.png # Tablas normalizadas en 3FN en pgAdmin 4
├── practica6-8/                         # Artefactos teóricos, scripts SQL y RelaX
│   ├── grupo.txt                        # Definición de relaciones e instancias para RelaX
│   ├── migraciones/
│   │   ├── 001_esquema_base.sql         # DDL de las 16 relaciones base e integridad referencial
│   │   ├── 002_normalizacion.sql        # Descomposición y carga de tablas en 3FN (norm_*)
│   │   ├── 003_algebra_relacional.sql   # Equivalencias en SQL de las expresiones algebraicas
│   │   ├── 004_datos_base.sql           # Poblado inicial de sucursales, medicamentos y ventas
│   │   └── 005_web_compatibilidad.sql   # Autenticación, secuencias IDENTITY y trigger de stock
│   └── ...                              # Documentación teórica y carpetas individuales por integrante
└── web/
    └── farmacia_vitalmed/               # Aplicación web operativa (PHP + PDO PostgreSQL)
        ├── index.php                    # Catálogo de medicamentos y sucursales en tiempo real
        ├── registro.html                # Formulario de alta de pacientes y alergias
        ├── procesar_registro.php        # Transacción ACID de registro (PERSONA + PACIENTE)
        ├── login.php                    # Inicio de sesión con detección de roles solapados
        ├── panel.php                    # Panel operativo para registro de ventas y descuento de stock
        ├── logout.php                   # Cierre de sesión
        ├── conexion.php                 # Conexión PDO a PostgreSQL
        └── estilos.css                  # Hoja de estilos de la interfaz
```

---

## Despliegue Rápido con Docker

1. Clona el repositorio y entra a la carpeta de la práctica:
   ```bash
   git clone [https://github.com/naxxinivaldezadame/Practica6.8.git](https://github.com/naxxinivaldezadame/Practica6.8.git)
   cd Practica6.8
   ```

2. Levanta los servicios de **PostgreSQL 16** y **PHP/Apache**:
   ```bash
   docker compose up -d --build
   ```

3. **Accesos y credenciales de prueba:**
   * **Aplicación Web:** `http://localhost:8080`
     * **Usuario empleado de prueba:** `sofia.herrera@vitalmed.mx`
     * **Contraseña:** `password`
   * **Base de Datos PostgreSQL (pgAdmin 4):**
     * **Host:** `localhost` | **Puerto:** `5432`
     * **Base de datos:** `vitalmed_db`
     * **Usuario:** `vitalmed` | **Contraseña:** `vitalmed`

---

## Ejecución de Álgebra Relacional en RelaX

1. Abre la calculadora en línea [RelaX](https://dbis-uibk.github.io/relax/calc/local/uibk/local/0).
2. Ve a la pestaña **Editor de Grupo**, pega el contenido de `practica6-8/grupo.txt`, haz clic en **Vista previa** y selecciona **Utilizar Grupo en editor**.
3. En la pestaña **Álgebra Relacional**, ejecuta cualquiera de las consultas del proyecto, por ejemplo la **Consulta 13 (División)** para obtener medicamentos disponibles en todas las sucursales:
   ```text
   π id_medicamento, id_sucursal (almacena) ÷ π id_sucursal (sucursal)
   ```

---

## Evidencias de Ejecución

### 1. Aplicación Web Conectada a la Base de Datos
![Aplicación Web Farmacias VitalMed](evidencias/01_web_vitalmed.png)

### 2. Álgebra Relacional (Operador División en RelaX)
![Consulta División en RelaX](evidencias/02_relax_division.png)

### 3. Normalización hasta 3FN en PostgreSQL (pgAdmin 4)
![Tablas Normalizadas 3FN en pgAdmin 4](evidencias/03_pgadmin_normalizacion_3fn.png)
