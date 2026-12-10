USE ayala_natural;

INSERT IGNORE INTO funciones (fncod, fndsc, fnest, fntyp)
VALUES
    (
        'Controllers\\Checkout\\Catalogo',
        'Consultar catálogo de productos',
        'ACT',
        'CTR'
    ),
    (
        'Controllers\\Checkout\\Checkout',
        'Pagar la compra con PayPal',
        'ACT',
        'CTR'
    ),
    (
        'Menu_PaymentCheckout',
        'Menú Carretilla de Compra',
        'ACT',
        'MNU'
    ),
    (
        'Menu_Catalogo',
        'Menú Catálogo de Productos',
        'ACT',
        'MNU'
    );

INSERT IGNORE INTO funciones_roles (rolescod, fncod, fnrolest, fnexp)
VALUES
    (
        'CLIENTE',
        'Controllers\\Checkout\\Catalogo',
        'ACT',
        '2099-12-31 23:59:59'
    ),
    (
        'CLIENTE',
        'Controllers\\Checkout\\Checkout',
        'ACT',
        '2099-12-31 23:59:59'
    ),
    (
        'CLIENTE',
        'Menu_PaymentCheckout',
        'ACT',
        '2099-12-31 23:59:59'
    ),
    (
        'CLIENTE',
        'Menu_Catalogo',
        'ACT',
        '2099-12-31 23:59:59'
    );
