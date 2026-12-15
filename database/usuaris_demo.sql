-- Joan Diaz - NF1
-- Datos de prueba: 3 usuarios con la contraseña predeterminada Passw0rd.
-- Ejecutar DESPUÉS de backendjoandiaz.sql, con la base de datos
-- backendjoandiaz seleccionada.
--
-- Los hashes se generaron con password_hash('Passw0rd', PASSWORD_DEFAULT)
-- y se comprueban con password_verify() en el login.
-- Los tres usuarios son normales (admin = 0). Para usar el catálogo
-- administrativo (/personatges), cambiar admin a 1 en phpMyAdmin.

USE `backendjoandiaz`;

INSERT INTO `usuaris`
  (`usermail`, `username`, `password`, `admin`, `oauth_provider`, `oauth_uid`, `remember_token`, `reset_token`, `reset_expiry`)
VALUES
  ('lyra27@example.com', 'lyra_27', '$2y$10$FshUNQZsB1MaybNx7pcfneSwAZFNHD.rF6Ek6r6tKcHw3XkPuKeni', 0, NULL, NULL, NULL, NULL, NULL),
  ('sol84@example.com',  'sol_84',  '$2y$10$wMRB9fPycLgvGaK0SRE8nOf.QF7/CJJtrUijtijiH2ek4SBVIO8q6', 0, NULL, NULL, NULL, NULL, NULL),
  ('nyx31@example.com',  'nyx_31',  '$2y$10$3tNknu.C0f3gsvVwrUn2UesPqOD9EMa/7/O6ORM25glKsHXMLdWE2', 0, NULL, NULL, NULL, NULL, NULL);
