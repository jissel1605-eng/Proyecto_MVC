USE ayala_natural;

CREATE TABLE IF NOT EXISTS transacciones (
    transactionId BIGINT NOT NULL AUTO_INCREMENT,
    usercod BIGINT(10) NOT NULL,
    transactionReference VARCHAR(100) NOT NULL,
    paypalCaptureId VARCHAR(100) NOT NULL,
    transactionDate DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    transactionTotal DECIMAL(12,2) NOT NULL,
    transactionCurrency VARCHAR(10) NOT NULL,
    transactionStatus VARCHAR(30) NOT NULL,
    paymentMethod VARCHAR(50) NOT NULL DEFAULT 'PayPal',

    PRIMARY KEY (transactionId),

    UNIQUE KEY transaction_reference_unique
        (transactionReference),

    UNIQUE KEY paypal_capture_unique
        (paypalCaptureId),

    INDEX transaction_user_idx (usercod),

    CONSTRAINT transacciones_usuario_key
        FOREIGN KEY (usercod)
        REFERENCES usuario(usercod)
        ON DELETE NO ACTION
        ON UPDATE NO ACTION

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT IGNORE INTO funciones
    (fncod, fndsc, fnest, fntyp)
VALUES
    (
        'Controllers\\Historial',
        'Consultar historial de transacciones',
        'ACT',
        'CTR'
    ),
    (
        'Menu_Transacciones_Historial',
        'Menú Historial de Transacciones',
        'ACT',
        'MNU'
    );

-- Conservar los permisos existentes al mover el controlador a Controllers.
INSERT IGNORE INTO funciones_roles
    (rolescod, fncod, fnrolest, fnexp)
SELECT
    rolescod,
    'Controllers\\Historial',
    fnrolest,
    fnexp
FROM funciones_roles
WHERE fncod = 'Controllers\\Transacciones\\Historial';


-- Dar acceso al administrador

INSERT IGNORE INTO funciones_roles
    (rolescod, fncod, fnrolest, fnexp)
VALUES
    (
        'ADMIN',
        'Controllers\\Historial',
        'ACT',
        NULL
    ),
    (
        'ADMIN',
        'Menu_Transacciones_Historial',
        'ACT',
        NULL
    );


-- Dar acceso al cliente

INSERT IGNORE INTO funciones_roles
    (rolescod, fncod, fnrolest, fnexp)
VALUES
    (
        'CLIENTE',
        'Controllers\\Historial',
        'ACT',
        NULL
    ),
    (
        'CLIENTE',
        'Menu_Transacciones_Historial',
        'ACT',
        NULL
    );
