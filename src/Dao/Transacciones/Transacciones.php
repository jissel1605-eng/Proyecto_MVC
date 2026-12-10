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
}
