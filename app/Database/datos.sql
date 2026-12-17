-- Ejemplo del docente. Zoila B y Zoila Baca corresponden al vendedor 2.
INSERT INTO vendedor (id, nombre) VALUES
    (1, 'Perico P'), (2, 'Zoila Baca'), (3, 'Aquiles C'), (4, 'Johny M');

INSERT INTO ventas (id, vendedor_id, fecha, monto_centavos) VALUES
    (1, 1, '2025-05-21', 40000),
    (2, 2, '2025-05-29', 60000),
    (3, 2, '2025-06-03', 20000),
    (4, 1, '2025-06-09', 30000),
    (5, 3, '2025-06-11', 90000),
    (6, 1, '2025-06-24', 50000),
    (7, 4, '2025-06-26', 30000),
    (8, 4, '2025-06-30', 60000);

-- Transcripción literal de la hoja del Loom. El factor 1,15 equivale al 115 %.
INSERT INTO reglas (id, minimo_centavos, porcentaje) VALUES
    (1, 60000, 6),
    (2, 50000, 8),
    (3, 80000, 10),
    (4, 100000, 115);
