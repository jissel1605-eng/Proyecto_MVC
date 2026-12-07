USE ayala_natural;
CREATE TABLE IF NOT EXISTS `categorias` (
    `categoryId`     int(11)      NOT NULL AUTO_INCREMENT,
    `categoryName`   varchar(80)  NOT NULL,
    `categoryStatus` char(3)      NOT NULL DEFAULT 'ACT',
    PRIMARY KEY (`categoryId`),
    UNIQUE KEY `categoryName_UNIQUE` (`categoryName`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

ALTER TABLE `products`
    ADD COLUMN `categoryId` int(11) NULL AFTER `productId`,
    ADD COLUMN `productCreated` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ADD INDEX `products_category_idx` (`categoryId`),
    ADD CONSTRAINT `products_category_key`
        FOREIGN KEY (`categoryId`) REFERENCES `categorias` (`categoryId`)
        ON DELETE NO ACTION ON UPDATE NO ACTION;

INSERT INTO `categorias` (`categoryId`, `categoryName`, `categoryStatus`) VALUES
    (1, 'Vitaminas y suplementos', 'ACT'),
    (2, 'Matcha y tés',            'ACT'),
    (3, 'Hierbas y raíces',        'ACT'),
    (4, 'Cuidado del cuerpo',      'ACT');

INSERT INTO `products`
    (`categoryId`, `productName`, `productDescription`, `productPrice`, `productImgUrl`, `productStock`, `productStatus`) VALUES
    (1, 'Magnesio glicinato',  'Cápsulas, 400 mg.',                  350.00, 'https://www.comerciosayala.com/storage/sites/1/media/0cb4ad071b70401e/original.jpg', 25, 'ACT'),
    (2, 'Matcha en polvo',     'Té verde japonés en bolsa.',         280.00, 'https://www.comerciosayala.com/storage/sites/1/media/ceb55b1d6a09774c/original.jpg', 30, 'ACT'),
    (1, 'Creatina en cápsulas','Marca Life Extension.',              650.00, 'https://www.comerciosayala.com/storage/sites/1/media/8940d12c70bbd55e/original.jpg', 15, 'ACT'),
    (1, 'Cardo mariano',       'Milk thistle en cápsulas.',          320.00, 'https://www.comerciosayala.com/storage/sites/1/media/463defd05349291d/original.jpg', 20, 'ACT'),
    (1, 'Myo-inositol 2000 mg','Marca Vitamatic.',                   450.00, 'https://www.comerciosayala.com/storage/sites/1/media/f5141c81d60055d3/original.jpg', 18, 'ACT'),
    (3, 'Jarabes de eucalipto y cebolla', 'Jarabes naturales.',      180.00, 'https://www.comerciosayala.com/storage/sites/1/media/34614aa6e00781f4/original.jpg', 40, 'ACT'),
    (4, 'Sal de Epsom Dr Teal''s', 'Sin fragancia.',                 290.00, 'https://www.comerciosayala.com/storage/sites/1/media/b94d51a6efc6ce1f/original.jpg', 22, 'ACT'),
    (3, 'Raíz en trozos',      'Raíz seca en trozos, para preparar en té o cocimiento.', 120.00, 'https://www.comerciosayala.com/storage/sites/1/media/ab49e31f12e38eab/original.jpg', 35, 'ACT');


-- 1. Roles base del sistema
INSERT IGNORE INTO `roles` (`rolescod`, `rolesdsc`, `rolesest`) VALUES
    ('ADMIN', 'Administrador', 'ACT'),
    ('OPERADOR', 'Rol Operador de Productos', 'ACT'),
    ('CLIENTE', 'Cliente de la tienda', 'ACT');

-- 2. Funciones
INSERT IGNORE INTO `funciones` (`fncod`, `fndsc`, `fnest`, `fntyp`) VALUES
    ('Controllers\\Productos\\Productos',      'Listado de productos',                   'ACT', 'CTR'),
    ('Controllers\\Productos\\Producto',       'Formulario de producto',                 'ACT', 'CTR'),
    ('Menu_Productos',                         'Menú Gestión de Productos',              'ACT', 'MNU'),
    ('Controllers\\Sec\\Usuarios',             'Listado y gestión de usuarios',          'ACT', 'CTR'),
    ('Controllers\\Sec\\UsuarioRoles',         'Asignar o inactivar roles a un usuario', 'ACT', 'CTR'),
    ('Controllers\\Sec\\Roles',                'Listado y gestión de roles',             'ACT', 'CTR'),
    ('Controllers\\Sec\\RolFunciones',         'Asignar o inactivar funciones a un rol', 'ACT', 'CTR'),
    ('Controllers\\Sec\\OperadorCrear',        'Crear usuario operador',                 'ACT', 'CTR'),
    ('Menu_Sec_UsuarioRoles',                  'Menú Roles por Usuario',                 'ACT', 'MNU'),
    ('Menu_Sec_RolFunciones',                  'Menú Funciones por Rol',                 'ACT', 'MNU'),
    ('Menu_Sec_OperadorCrear',                 'Menú Nuevo Operador',                    'ACT', 'MNU'),
    ('Menu_Seguridad',                         'Menú Administración de Seguridad',       'ACT', 'MNU'),
    ('PRD_CREAR',                              'Crear producto',                         'ACT', 'ACT'),
    ('PRD_EDITAR',                             'Editar producto',                        'ACT', 'ACT'),
    ('PRD_ELIMINAR',                           'Eliminar producto',                      'ACT', 'ACT');

-- Asegurar descripción
INSERT INTO `funciones` (`fncod`, `fndsc`, `fnest`, `fntyp`) VALUES
    ('Menu_Sec_UsuarioRoles',                  'Menú Roles por Usuario',                 'ACT', 'MNU'),
    ('Menu_Sec_RolFunciones',                  'Menú Funciones por Rol',                 'ACT', 'MNU'),
    ('Menu_Sec_OperadorCrear',                 'Menú Nuevo Operador',                    'ACT', 'MNU'),
    ('Controllers\\Sec\\OperadorCrear',        'Crear usuario operador',                 'ACT', 'CTR'),
    ('PRD_CREAR',                              'Crear producto',                         'ACT', 'ACT'),
    ('PRD_EDITAR',                             'Editar producto',                        'ACT', 'ACT'),
    ('PRD_ELIMINAR',                           'Eliminar producto',                      'ACT', 'ACT')
ON DUPLICATE KEY UPDATE
    `fndsc` = VALUES(`fndsc`),
    `fnest` = VALUES(`fnest`),
    `fntyp` = VALUES(`fntyp`);

-- 3. Asignaciones base para ADMIN
INSERT IGNORE INTO `funciones_roles` (`rolescod`, `fncod`, `fnrolest`, `fnexp`) VALUES
    ('ADMIN', 'Controllers\\Productos\\Productos', 'ACT', NULL),
    ('ADMIN', 'Controllers\\Productos\\Producto',  'ACT', NULL),
    ('ADMIN', 'Menu_Productos',                    'ACT', NULL),
    ('ADMIN', 'Controllers\\Sec\\Usuarios',        'ACT', NULL),
    ('ADMIN', 'Controllers\\Sec\\UsuarioRoles',    'ACT', NULL),
    ('ADMIN', 'Controllers\\Sec\\Roles',           'ACT', NULL),
    ('ADMIN', 'Controllers\\Sec\\RolFunciones',    'ACT', NULL),
    ('ADMIN', 'Controllers\\Sec\\OperadorCrear',   'ACT', NULL),
    ('ADMIN', 'Menu_Sec_UsuarioRoles',             'ACT', NULL),
    ('ADMIN', 'Menu_Sec_RolFunciones',             'ACT', NULL),
    ('ADMIN', 'Menu_Sec_OperadorCrear',            'ACT', NULL),
    ('ADMIN', 'Menu_Seguridad',                    'ACT', NULL),
    ('ADMIN', 'PRD_CREAR',                         'ACT', NULL),
    ('ADMIN', 'PRD_EDITAR',                        'ACT', NULL),
    ('ADMIN', 'PRD_ELIMINAR',                      'ACT', NULL);

INSERT INTO `funciones_roles` (`rolescod`, `fncod`, `fnrolest`, `fnexp`) VALUES
    ('ADMIN', 'Controllers\\Productos\\Productos', 'ACT', '2099-12-31 23:59:59'),
    ('ADMIN', 'Controllers\\Productos\\Producto',  'ACT', '2099-12-31 23:59:59'),
    ('ADMIN', 'Controllers\\Sec\\OperadorCrear',   'ACT', '2099-12-31 23:59:59'),
    ('ADMIN', 'Menu_Sec_UsuarioRoles',             'ACT', '2099-12-31 23:59:59'),
    ('ADMIN', 'Menu_Sec_RolFunciones',             'ACT', '2099-12-31 23:59:59'),
    ('ADMIN', 'Menu_Sec_OperadorCrear',            'ACT', '2099-12-31 23:59:59'),
    ('ADMIN', 'PRD_CREAR',                         'ACT', '2099-12-31 23:59:59'),
    ('ADMIN', 'PRD_EDITAR',                        'ACT', '2099-12-31 23:59:59'),
    ('ADMIN', 'PRD_ELIMINAR',                      'ACT', '2099-12-31 23:59:59')
ON DUPLICATE KEY UPDATE
    `fnrolest` = VALUES(`fnrolest`),
    `fnexp`    = VALUES(`fnexp`);

-- 4. Asignaciones base para OPERADOR
INSERT INTO `funciones_roles` (`rolescod`, `fncod`, `fnrolest`, `fnexp`) VALUES
    ('OPERADOR', 'Menu_Productos',                    'ACT', '2099-12-31 23:59:59'),
    ('OPERADOR', 'Controllers\\Productos\\Productos', 'ACT', '2099-12-31 23:59:59')
ON DUPLICATE KEY UPDATE
    `fnrolest` = VALUES(`fnrolest`),
    `fnexp`    = VALUES(`fnexp`);