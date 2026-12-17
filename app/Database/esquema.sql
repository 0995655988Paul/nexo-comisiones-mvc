PRAGMA foreign_keys = ON;

CREATE TABLE vendedor (
    id INTEGER PRIMARY KEY,
    nombre TEXT NOT NULL CHECK (length(trim(nombre)) > 0)
);

CREATE TABLE ventas (
    id INTEGER PRIMARY KEY,
    vendedor_id INTEGER NOT NULL REFERENCES vendedor(id),
    fecha TEXT NOT NULL CHECK (date(fecha, '+0 days') IS fecha),
    monto_centavos INTEGER NOT NULL CHECK (monto_centavos > 0)
);
CREATE INDEX ventas_por_fecha ON ventas (fecha, vendedor_id);

-- La relación con reglas depende del total del período, no de una venta aislada.
CREATE TABLE reglas (
    id INTEGER PRIMARY KEY,
    minimo_centavos INTEGER NOT NULL UNIQUE CHECK (minimo_centavos >= 0),
    porcentaje INTEGER NOT NULL CHECK (porcentaje >= 0)
);
