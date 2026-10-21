-- ============================================================
-- Huellas — migración v1 -> v2 (SQLite)
-- Agrega: rol 'usuario', cuentas activas/desactivadas, adopciones
-- (historial permanente), mis mascotas, tienda, clínica y citas.
-- Es seguro correrla UNA vez sobre la base original.
-- ============================================================
PRAGMA foreign_keys = OFF;
BEGIN;

-- 1) usuarios: nuevo rol 'usuario' + columna activo (se reconstruye la tabla por el CHECK)
CREATE TABLE usuarios_nueva (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre        TEXT NOT NULL,
    email         TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    rol           TEXT NOT NULL DEFAULT 'usuario' CHECK(rol IN ('admin','editor','usuario')),
    activo        INTEGER NOT NULL DEFAULT 1 CHECK(activo IN (0,1)),
    creado_en     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Las contraseñas que no sean hash bcrypt (ej. texto plano) se invalidan: el admin debe restablecerlas.
INSERT INTO usuarios_nueva (id, nombre, email, password_hash, rol, activo, creado_en)
SELECT id, nombre, email,
       CASE WHEN password_hash LIKE '$2%' THEN password_hash ELSE '!invalidada' END,
       rol, 1, creado_en
FROM usuarios;
DROP TABLE usuarios;
ALTER TABLE usuarios_nueva RENAME TO usuarios;

-- 2) solicitudes: quién la hizo (si tenía sesión)
ALTER TABLE solicitudes ADD COLUMN usuario_id INTEGER REFERENCES usuarios(id);

-- 3) adopciones: historial que NUNCA se borra
CREATE TABLE adopciones (
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    mascota_id       INTEGER NOT NULL UNIQUE REFERENCES mascotas(id),
    adoptante_id     INTEGER REFERENCES usuarios(id),
    adoptante_nombre TEXT,
    solicitud_id     INTEGER REFERENCES solicitudes(id),
    fecha_adopcion   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Lo que ya estaba marcado como adoptado pasa al historial
INSERT INTO adopciones (mascota_id, adoptante_nombre, fecha_adopcion)
SELECT id, NULL, fecha_publicacion FROM mascotas WHERE estado = 'adoptada';

-- 4) mis_mascotas: las adoptadas por el usuario + las que ya tenía
CREATE TABLE mis_mascotas (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    usuario_id   INTEGER NOT NULL REFERENCES usuarios(id),
    categoria_id INTEGER NOT NULL REFERENCES categorias(id),
    nombre       TEXT NOT NULL,
    raza         TEXT,
    edad         TEXT,
    origen       TEXT NOT NULL DEFAULT 'propia' CHECK(origen IN ('adoptada','propia')),
    mascota_id   INTEGER REFERENCES mascotas(id),
    creado_en    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5) clínica (imaginaria) y sus servicios / recomendaciones
CREATE TABLE clinicas (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre      TEXT NOT NULL,
    descripcion TEXT,
    direccion   TEXT,
    telefono    TEXT,
    horario     TEXT
);
CREATE TABLE servicios_clinica (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    clinica_id   INTEGER NOT NULL REFERENCES clinicas(id),
    categoria_id INTEGER REFERENCES categorias(id),          -- NULL = para todas las especies
    tipo         TEXT NOT NULL CHECK(tipo IN ('chequeo','vacuna','medicamento')),
    nombre       TEXT NOT NULL,
    descripcion  TEXT,
    frecuencia   TEXT,
    precio_ref   REAL
);

-- 6) tienda
CREATE TABLE productos (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    clinica_id   INTEGER REFERENCES clinicas(id),            -- si no es NULL: "avalado por la clínica"
    categoria_id INTEGER REFERENCES categorias(id),          -- NULL = para todas las especies
    tipo         TEXT NOT NULL CHECK(tipo IN ('comida','accesorios','juguetes','higiene','salud')),
    nombre       TEXT NOT NULL,
    descripcion  TEXT,
    precio       REAL NOT NULL CHECK(precio >= 0),
    stock        INTEGER NOT NULL DEFAULT 0 CHECK(stock >= 0),
    imagen       TEXT,
    activo       INTEGER NOT NULL DEFAULT 1 CHECK(activo IN (0,1))
);
CREATE TABLE pedidos (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    usuario_id INTEGER NOT NULL REFERENCES usuarios(id),
    total      REAL NOT NULL,
    estado     TEXT NOT NULL DEFAULT 'confirmado' CHECK(estado IN ('confirmado','entregado','cancelado')),
    creado_en  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE pedido_items (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    pedido_id   INTEGER NOT NULL REFERENCES pedidos(id),
    producto_id INTEGER NOT NULL REFERENCES productos(id),
    cantidad    INTEGER NOT NULL CHECK(cantidad > 0),
    precio_unit REAL NOT NULL
);

-- 7) citas (chequeos) para mis mascotas
CREATE TABLE citas (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    usuario_id     INTEGER NOT NULL REFERENCES usuarios(id),
    mi_mascota_id  INTEGER NOT NULL REFERENCES mis_mascotas(id),
    servicio_id    INTEGER NOT NULL REFERENCES servicios_clinica(id),
    fecha_cita     TEXT NOT NULL,
    nota           TEXT,
    estado         TEXT NOT NULL DEFAULT 'pendiente' CHECK(estado IN ('pendiente','confirmada','completada','cancelada')),
    creado_en      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ------------------------------------------------------------
-- Datos de ejemplo (clínica ficticia)
-- ------------------------------------------------------------
INSERT INTO clinicas (nombre, descripcion, direccion, telefono, horario) VALUES
('Huellas Vet (clínica ficticia)',
 'Clínica veterinaria aliada de Huellas. Esta clínica es imaginaria y se usa solo con fines académicos.',
 'Calle Ejemplo #123, Ciudad Ejemplo', '809-000-0000', 'Lun–Sáb 8:00 a.m. – 6:00 p.m.');

INSERT INTO servicios_clinica (clinica_id, categoria_id, tipo, nombre, descripcion, frecuencia, precio_ref) VALUES
(1, NULL, 'chequeo', 'Chequeo general', 'Revisión completa: peso, piel, oídos, dientes, corazón y pulmones.', 'Una vez al año', 25.00),
(1, NULL, 'chequeo', 'Control de cachorros y gatitos', 'Seguimiento de crecimiento, desparasitación y plan de vacunas.', 'Cada 3–4 semanas hasta el año', 20.00),
(1, NULL, 'chequeo', 'Chequeo senior (7+ años)', 'Revisión ampliada con énfasis en articulaciones, peso y salud dental.', 'Cada 6 meses', 35.00),
(1, 1, 'vacuna', 'Esquema de vacunación canina', 'Vacunas básicas y refuerzos para perros según edad.', 'Refuerzo anual', 30.00),
(1, 2, 'vacuna', 'Esquema de vacunación felina', 'Vacunas básicas y refuerzos para gatos según edad.', 'Refuerzo anual', 30.00),
(1, NULL, 'medicamento', 'Antiparasitario externo', 'Prevención de pulgas y garrapatas. Producto y frecuencia los define el veterinario según peso y edad.', 'Según indicación veterinaria', NULL),
(1, NULL, 'medicamento', 'Desparasitante interno', 'Control de parásitos intestinales. Se recomienda tras la consulta.', 'Según indicación veterinaria', NULL),
(1, NULL, 'medicamento', 'Suplemento articular', 'Apoyo para mascotas mayores o muy activas. Requiere evaluación previa.', 'Según indicación veterinaria', NULL);

INSERT INTO productos (clinica_id, categoria_id, tipo, nombre, descripcion, precio, stock) VALUES
(NULL, 1, 'comida', 'Alimento para perro adulto 2 kg', 'Croquetas con pollo y arroz para perros adultos.', 18.50, 25),
(NULL, 2, 'comida', 'Alimento para gato adulto 1.5 kg', 'Croquetas con salmón para gatos adultos.', 16.00, 30),
(NULL, 1, 'accesorios', 'Collar ajustable', 'Collar de nylon con hebilla de seguridad.', 6.50, 40),
(NULL, 1, 'accesorios', 'Correa reforzada 1.5 m', 'Correa de nylon con asa acolchada.', 9.00, 35),
(NULL, 2, 'accesorios', 'Rascador de sisal', 'Poste rascador estable para gatos.', 22.00, 12),
(NULL, NULL, 'juguetes', 'Pelota mordedora de goma', 'Juguete resistente, apto para perros y gatos.', 4.50, 60),
(NULL, 2, 'higiene', 'Arena sanitaria 5 kg', 'Arena aglomerante con control de olor.', 11.00, 20),
(NULL, NULL, 'higiene', 'Cepillo suave', 'Cepillo para pelo corto y mediano.', 5.50, 45),
(1, NULL, 'salud', 'Shampoo hipoalergénico', 'Para pieles sensibles. Recomendado por Huellas Vet.', 12.00, 18),
(1, NULL, 'salud', 'Multivitamínico para mascotas', 'Apoyo nutricional. Consulta a Huellas Vet antes de dar suplementos.', 14.00, 15);

COMMIT;
PRAGMA foreign_keys = ON;
