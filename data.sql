CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50),
    password VARCHAR(50)
);

-- Insertamos un usuario: admin / clave: 123
INSERT INTO usuarios (usuario, password) VALUES ('admin', '123');