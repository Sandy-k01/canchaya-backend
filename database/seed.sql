-- =====================================================================
-- CanchaYa - Datos de prueba (seed). Ejecutar DESPUES de schema.sql.
-- Complejo con 6 canchas: 2 de futbol, 2 de basquet y 2 de tenis.
-- Contrasenas de practica (hash bcrypt): admin12345 / cliente12345.
-- =====================================================================

INSERT INTO roles (id, nombre, descripcion) VALUES
    (1, 'administrador', 'Gestiona canchas, horarios y supervisa reservas'),
    (2, 'cliente',       'Consulta disponibilidad y administra sus reservas');

INSERT INTO deportes (id, nombre, descripcion) VALUES
    (1, 'Fútbol', 'Fútbol 7 en cancha de césped sintético'),
    (2, 'Básquet', 'Básquetbol en cancha de cemento pulido'),
    (3, 'Tenis',  'Tenis en cancha de arcilla');

INSERT INTO users (id, nombre, email, telefono, password, rol_id) VALUES
    (1, 'Administrador CanchaYa', 'admin@canchaya.com',        '22000000', '$2y$12$pFNFpRozCXq7arPRvqOVk.0stnhHikM7pfYH8fdHldSBL96zUE9Gi', 1),
    (2, 'Ana Quispe',      'ana.quispe@correo.com',      '70123456', '$2y$12$RlGsuViDz16Jpkn62UtnXuzqBrhUsJsORNCZ2DPOCTge0DfmDPtQK', 2),
    (3, 'Luis Mamani',     'luis.mamani@correo.com',     '71234567', '$2y$12$RlGsuViDz16Jpkn62UtnXuzqBrhUsJsORNCZ2DPOCTge0DfmDPtQK', 2),
    (4, 'Carla Flores',    'carla.flores@correo.com',    '72345678', '$2y$12$RlGsuViDz16Jpkn62UtnXuzqBrhUsJsORNCZ2DPOCTge0DfmDPtQK', 2),
    (5, 'Diego Choque',    'diego.choque@correo.com',    '73456789', '$2y$12$RlGsuViDz16Jpkn62UtnXuzqBrhUsJsORNCZ2DPOCTge0DfmDPtQK', 2),
    (6, 'Marcela Condori', 'marcela.condori@correo.com', '74567890', '$2y$12$RlGsuViDz16Jpkn62UtnXuzqBrhUsJsORNCZ2DPOCTge0DfmDPtQK', 2),
    (7, 'Jorge Villca',    'jorge.villca@correo.com',    '75678901', '$2y$12$RlGsuViDz16Jpkn62UtnXuzqBrhUsJsORNCZ2DPOCTge0DfmDPtQK', 2);

INSERT INTO canchas (id, nombre, deporte_id, superficie, capacidad_jugadores, precio_hora, created_by, updated_by) VALUES
    (1, 'Fútbol 1', 1, 'Césped sintético', 14, 120.00, 1, 1),
    (2, 'Fútbol 2', 1, 'Césped sintético', 14, 120.00, 1, 1),
    (3, 'Básquet 1', 2, 'Cemento pulido',  10,  90.00, 1, 1),
    (4, 'Básquet 2', 2, 'Cemento pulido',  10,  90.00, 1, 1),
    (5, 'Tenis 1',  3, 'Arcilla',           4,  70.00, 1, 1),
    (6, 'Tenis 2',  3, 'Arcilla',           4,  70.00, 1, 1);

-- dia_semana ISO: 1=lunes ... 7=domingo
-- Futbol 1 y 2: lun-vie 14:00-23:00, sab-dom 08:00-23:00
-- Basquet 1: lun-vie 15:00-22:00, sab-dom 09:00-21:00
-- Basquet 2: igual que Basquet 1 pero CERRADA los lunes (sin fila)
-- Tenis 1 y 2: todos los dias 07:00-19:00 (luz natural)
INSERT INTO horarios_cancha (cancha_id, dia_semana, hora_apertura, hora_cierre, created_by, updated_by) VALUES
    (1, 1, '14:00', '23:00', 1, 1),
    (1, 2, '14:00', '23:00', 1, 1),
    (1, 3, '14:00', '23:00', 1, 1),
    (1, 4, '14:00', '23:00', 1, 1),
    (1, 5, '14:00', '23:00', 1, 1),
    (1, 6, '08:00', '23:00', 1, 1),
    (1, 7, '08:00', '23:00', 1, 1),
    (2, 1, '14:00', '23:00', 1, 1),
    (2, 2, '14:00', '23:00', 1, 1),
    (2, 3, '14:00', '23:00', 1, 1),
    (2, 4, '14:00', '23:00', 1, 1),
    (2, 5, '14:00', '23:00', 1, 1),
    (2, 6, '08:00', '23:00', 1, 1),
    (2, 7, '08:00', '23:00', 1, 1),
    (3, 1, '15:00', '22:00', 1, 1),
    (3, 2, '15:00', '22:00', 1, 1),
    (3, 3, '15:00', '22:00', 1, 1),
    (3, 4, '15:00', '22:00', 1, 1),
    (3, 5, '15:00', '22:00', 1, 1),
    (3, 6, '09:00', '21:00', 1, 1),
    (3, 7, '09:00', '21:00', 1, 1),
    (4, 2, '15:00', '22:00', 1, 1),
    (4, 3, '15:00', '22:00', 1, 1),
    (4, 4, '15:00', '22:00', 1, 1),
    (4, 5, '15:00', '22:00', 1, 1),
    (4, 6, '09:00', '21:00', 1, 1),
    (4, 7, '09:00', '21:00', 1, 1),
    (5, 1, '07:00', '19:00', 1, 1),
    (5, 2, '07:00', '19:00', 1, 1),
    (5, 3, '07:00', '19:00', 1, 1),
    (5, 4, '07:00', '19:00', 1, 1),
    (5, 5, '07:00', '19:00', 1, 1),
    (5, 6, '07:00', '19:00', 1, 1),
    (5, 7, '07:00', '19:00', 1, 1),
    (6, 1, '07:00', '19:00', 1, 1),
    (6, 2, '07:00', '19:00', 1, 1),
    (6, 3, '07:00', '19:00', 1, 1),
    (6, 4, '07:00', '19:00', 1, 1),
    (6, 5, '07:00', '19:00', 1, 1),
    (6, 6, '07:00', '19:00', 1, 1),
    (6, 7, '07:00', '19:00', 1, 1);

-- Reservas (jueves 2026-12-03 ... domingo 2026-12-06 y dos historicas)
INSERT INTO reservas (user_id, cancha_id, fecha, hora_inicio, hora_fin, monto, estado, cancelada_at, motivo_cancelacion, cancelada_por) VALUES
    (2, 1, '2026-12-03', '18:00', '20:00', 240.00, 'confirmada', NULL, NULL, NULL),
    (3, 1, '2026-12-03', '20:00', '21:00', 120.00, 'confirmada', NULL, NULL, NULL),
    (4, 2, '2026-12-03', '19:00', '20:00', 120.00, 'confirmada', NULL, NULL, NULL),
    (2, 3, '2026-12-04', '16:00', '17:00',  90.00, 'confirmada', NULL, NULL, NULL),
    (5, 5, '2026-12-04', '09:00', '11:00', 140.00, 'confirmada', NULL, NULL, NULL),
    (6, 1, '2026-12-05', '10:00', '12:00', 240.00, 'confirmada', NULL, NULL, NULL),
    (3, 4, '2026-12-05', '10:00', '11:00',  90.00, 'confirmada', NULL, NULL, NULL),
    (7, 6, '2026-12-05', '07:00', '08:00',  70.00, 'confirmada', NULL, NULL, NULL),
    (4, 2, '2026-12-06', '15:00', '16:00', 120.00, 'confirmada', NULL, NULL, NULL),
    (2, 5, '2026-12-06', '15:00', '16:00',  70.00, 'confirmada', NULL, NULL, NULL),
    (5, 1, '2026-12-02', '19:00', '20:00', 120.00, 'cancelada', '2026-11-30 10:15:00', 'Cambio de planes', 5),
    (6, 2, '2026-12-04', '21:00', '22:00', 120.00, 'cancelada', '2026-12-03 09:00:00', 'Mantenimiento urgente de la cancha', 1),
    (3, 1, '2026-11-20', '20:00', '21:00', 120.00, 'confirmada', NULL, NULL, NULL),
    (4, 3, '2026-11-21', '10:00', '11:00',  90.00, 'confirmada', NULL, NULL, NULL);

-- Reajustar las secuencias de identidad tras insertar ids explicitos
SELECT setval(pg_get_serial_sequence('roles', 'id'),           (SELECT MAX(id) FROM roles));
SELECT setval(pg_get_serial_sequence('deportes', 'id'),        (SELECT MAX(id) FROM deportes));
SELECT setval(pg_get_serial_sequence('users', 'id'),           (SELECT MAX(id) FROM users));
SELECT setval(pg_get_serial_sequence('canchas', 'id'),         (SELECT MAX(id) FROM canchas));
SELECT setval(pg_get_serial_sequence('horarios_cancha', 'id'), (SELECT MAX(id) FROM horarios_cancha));
SELECT setval(pg_get_serial_sequence('reservas', 'id'),        (SELECT MAX(id) FROM reservas));
