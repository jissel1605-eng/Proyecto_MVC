<?php

namespace Dao\Transacciones;

class Transacciones extends \Dao\Table
{
    // Consultar las transacciones de un usuario

    public static function getByUser($usercod): array
    {
        $sql = "SELECT
                    transactionId,
                    transactionReference,
                    paypalCaptureId,
                    transactionDate,
                    transactionTotal,
                    transactionCurrency,
                    transactionStatus,
                    paymentMethod
                FROM transacciones
                WHERE usercod = :usercod
                ORDER BY transactionDate DESC;";

        return self::obtenerRegistros(
            $sql,
            array(
                "usercod" => intval($usercod)
            )
        );
    }

    // Consultar todas las transacciones para el administrador

    public static function getAll(): array
    {
        $sql = "SELECT
                    t.transactionId,
                    t.usercod,
                    u.username,
                    u.useremail,
                    t.transactionReference,
                    t.paypalCaptureId,
                    t.transactionDate,
                    t.transactionTotal,
                    t.transactionCurrency,
                    t.transactionStatus,
                    t.paymentMethod
                FROM transacciones t
                INNER JOIN usuario u
                    ON t.usercod = u.usercod
                ORDER BY t.transactionDate DESC;";

        return self::obtenerRegistros($sql, array());
    }

    // Resumen de compras por cliente

    public static function getResumenUsuarios(): array
    {
        $sql = "SELECT
                    u.usercod,
                    u.username,
                    u.useremail,
                    COUNT(t.transactionId) AS totalTransacciones,
                    COALESCE(SUM(t.transactionTotal), 0) AS totalComprado
                FROM usuario u
                INNER JOIN roles_usuarios ru
                    ON u.usercod = ru.usercod
                LEFT JOIN transacciones t
                    ON u.usercod = t.usercod
                WHERE ru.rolescod = 'CLIENTE'
                    AND ru.roleuserest = 'ACT'
                    AND u.userest = 'ACT'
                GROUP BY
                    u.usercod,
                    u.username,
                    u.useremail
                ORDER BY totalTransacciones DESC;";

        return self::obtenerRegistros($sql, array());
    }

    // Guarda una transacción completada.

    public static function registrar(
        $usercod,
        $reference,
        $captureId,
        $total,
        $currency,
        $status,
        $paymentMethod = 'PayPal'
    ): bool {
        $sql = "INSERT IGNORE INTO transacciones (
                    usercod,
                    transactionReference,
                    paypalCaptureId,
                    transactionDate,
                    transactionTotal,
                    transactionCurrency,
                    transactionStatus,
                    paymentMethod
                ) VALUES (
                    :usercod,
                    :reference,
                    :captureId,
                    NOW(),
                    :total,
                    :currency,
                    :status,
                    :paymentMethod
                );";

        return self::executeNonQuery(
            $sql,
            array(
                "usercod" => intval($usercod),
                "reference" => $reference,
                "captureId" => $captureId,
                "total" => $total,
                "currency" => $currency,
                "status" => $status,
                "paymentMethod" => $paymentMethod
            )
        );
    }

    public static function completarCompraSimulada(int $usercod): array
    {
        if ($usercod <= 0) {
            throw new \InvalidArgumentException("La sesión de usuario no es válida.");
        }

        $conn = self::getConn();
        $conn->beginTransaction();

        try {
            $lockCart = $conn->prepare(
                "SELECT productId
                 FROM carretilla
                 WHERE usercod = :usercod
                 FOR UPDATE;"
            );
            $lockCart->execute(array("usercod" => $usercod));
            $lockCart->fetchAll(\PDO::FETCH_ASSOC);

            $productos = \Dao\Cart\Cart::getCarretilla($usercod);
            if (count($productos) === 0) {
                throw new \RuntimeException("La carretilla está vacía.");
            }

            usort($productos, function ($left, $right) {
                return (int) $left["productId"] <=> (int) $right["productId"];
            });

            $lockProduct = $conn->prepare(
                "SELECT productStock, productStatus
                 FROM products
                 WHERE productId = :productId
                 FOR UPDATE;"
            );
            foreach ($productos as $producto) {
                $quantity = (int) $producto["crrctd"];
                $lockProduct->execute(array(
                    "productId" => (int) $producto["productId"]
                ));
                $stock = $lockProduct->fetch(\PDO::FETCH_ASSOC);
                if (
                    $quantity <= 0
                    || !$stock
                    || $stock["productStatus"] !== "ACT"
                    || (int) $stock["productStock"] < $quantity
                ) {
                    throw new \RuntimeException(
                        "No hay existencias suficientes. Revisa la carretilla e inténtalo de nuevo."
                    );
                }
            }

            $disponibles = \Dao\Cart\Cart::getProductosDisponibles();
            $updateStock = $conn->prepare(
                "UPDATE products
                 SET productStock = productStock - :quantity
                 WHERE productId = :productId
                   AND productStatus = 'ACT'
                   AND productStock >= :requiredQuantity;"
            );
            $totalCentavos = 0;

            foreach ($productos as $producto) {
                $productId = (int) $producto["productId"];
                $quantity = (int) $producto["crrctd"];
                if (
                    !isset($disponibles[$productId])
                    || (int) $disponibles[$productId]["productStock"] < 0
                ) {
                    throw new \RuntimeException(
                        "No hay existencias suficientes. Revisa la carretilla e inténtalo de nuevo."
                    );
                }

                $updateStock->execute(array(
                    "quantity" => $quantity,
                    "productId" => $productId,
                    "requiredQuantity" => $quantity
                ));
                if ($updateStock->rowCount() !== 1) {
                    throw new \RuntimeException(
                        "No se pudo reservar el inventario. Inténtalo de nuevo."
                    );
                }

                $totalCentavos += (int) round((float) $producto["crrprc"] * 100)
                    * $quantity;
            }

            $reference = "SIM-" . strtoupper(bin2hex(random_bytes(10)));
            $captureId = "SIM-CAP-" . strtoupper(bin2hex(random_bytes(10)));
            $total = number_format($totalCentavos / 100, 2, ".", "");

            if (!self::registrar(
                $usercod,
                $reference,
                $captureId,
                $total,
                "HNL",
                "COMPLETED",
                "Simulado"
            )) {
                throw new \RuntimeException("No se pudo guardar la transacción.");
            }

            $deleteCart = $conn->prepare(
                "DELETE FROM carretilla WHERE usercod = :usercod;"
            );
            $deleteCart->execute(array("usercod" => $usercod));

            $conn->commit();
            return array("reference" => $reference, "total" => $total);
        } catch (\Throwable $ex) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            throw $ex;
        }
    }
}
