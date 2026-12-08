<?php

namespace Dao\Cart;

class Cart extends \Dao\Table
{
    public static function getProductosDisponibles()
    {
        $sqlAllProductosActivos = "SELECT * from products where productStatus in ('ACT');";
        $productosDisponibles = self::obtenerRegistros($sqlAllProductosActivos, array());

        //Sacar el stock de productos con carretilla autorizada
        $deltaAutorizada = \Utilities\Cart\CartFns::getAuthTimeDelta();
        $sqlCarretillaAutorizada = "select productId, sum(crrctd) as reserved
            from carretilla where TIME_TO_SEC(TIMEDIFF(now(), crrfching)) <= :delta
            group by productId;";
        $prodsCarretillaAutorizada = self::obtenerRegistros(
            $sqlCarretillaAutorizada,
            array("delta" => $deltaAutorizada)
        );
        //Sacar el stock de productos con carretilla no autorizada
        $deltaNAutorizada = \Utilities\Cart\CartFns::getUnAuthTimeDelta();
        $sqlCarretillaNAutorizada = "select productId, sum(crrctd) as reserved
            from carretillaanon where TIME_TO_SEC(TIMEDIFF(now(), crrfching)) <= :delta
            group by productId;";
        $prodsCarretillaNAutorizada = self::obtenerRegistros(
            $sqlCarretillaNAutorizada,
            array("delta" => $deltaNAutorizada)
        );
        $productosCurados = array();
        foreach ($productosDisponibles as $producto) {
            if (!isset($productosCurados[$producto["productId"]])) {
                $productosCurados[$producto["productId"]] = $producto;
            }
        }
        foreach ($prodsCarretillaAutorizada as $producto) {
            if (isset($productosCurados[$producto["productId"]])) {
                $productosCurados[$producto["productId"]]["productStock"] -= $producto["reserved"];
            }
        }
        foreach ($prodsCarretillaNAutorizada as $producto) {
            if (isset($productosCurados[$producto["productId"]])) {
                $productosCurados[$producto["productId"]]["productStock"] -= $producto["reserved"];
            }
        }
        $productosDisponibles = null;
        $prodsCarretillaAutorizada = null;
        $prodsCarretillaNAutorizada = null;
        return $productosCurados;
    }

    public static function getProductoDisponible($productId)
    {
        $sqlAllProductosActivos = "SELECT * from products where productStatus in ('ACT') and productId=:productId;";
        $productosDisponibles = self::obtenerRegistros($sqlAllProductosActivos, array("productId" => $productId));

        //Sacar el stock de productos con carretilla autorizada
        $deltaAutorizada = \Utilities\Cart\CartFns::getAuthTimeDelta();
        $sqlCarretillaAutorizada = "select productId, sum(crrctd) as reserved
            from carretilla where productId=:productId and TIME_TO_SEC(TIMEDIFF(now(), crrfching)) <= :delta
            group by productId;";
        $prodsCarretillaAutorizada = self::obtenerRegistros(
            $sqlCarretillaAutorizada,
            array("productId" => $productId, "delta" => $deltaAutorizada)
        );
        //Sacar el stock de productos con carretilla no autorizada
        $deltaNAutorizada = \Utilities\Cart\CartFns::getUnAuthTimeDelta();
        $sqlCarretillaNAutorizada = "select productId, sum(crrctd) as reserved
            from carretillaanon where productId = :productId and TIME_TO_SEC(TIMEDIFF(now(), crrfching)) <= :delta
            group by productId;";
        $prodsCarretillaNAutorizada = self::obtenerRegistros(
            $sqlCarretillaNAutorizada,
            array("productId" => $productId, "delta" => $deltaNAutorizada)
        );
        $productosCurados = array();
        foreach ($productosDisponibles as $producto) {
            if (!isset($productosCurados[$producto["productId"]])) {
                $productosCurados[$producto["productId"]] = $producto;
            }
        }
        foreach ($prodsCarretillaAutorizada as $producto) {
            if (isset($productosCurados[$producto["productId"]])) {
                $productosCurados[$producto["productId"]]["productStock"] -= $producto["reserved"];
            }
        }
        foreach ($prodsCarretillaNAutorizada as $producto) {
            if (isset($productosCurados[$producto["productId"]])) {
                $productosCurados[$producto["productId"]]["productStock"] -= $producto["reserved"];
            }
        }
        $productosDisponibles = null;
        $prodsCarretillaAutorizada = null;
        $prodsCarretillaNAutorizada = null;
        return $productosCurados;
    }

    public static function getProducto($productId)
    {
        $sqlAllProductosActivos = "SELECT * from products where productId=:productId;";
        $productosDisponibles = self::obtenerRegistros($sqlAllProductosActivos, array("productId" => $productId));
        return $productosDisponibles;
    }

    public static function getCarretilla($usercod, $anon = false)
    {
        $tabla = $anon ? "carretillaanon" : "carretilla";
        $campo = $anon ? "anoncod" : "usercod";
        $delta = $anon ? \Utilities\Cart\CartFns::getUnAuthTimeDelta() : \Utilities\Cart\CartFns::getAuthTimeDelta();
        $sqlstr = "SELECT c.productId, p.productName,
            p.productImgUrl, p.productStock,
            c.crrctd, c.crrprc,
            (c.crrctd * c.crrprc) as subtotal
            FROM $tabla c INNER JOIN products p
            ON c.productId = p.productId
            WHERE c.$campo = :usercod
            AND TIME_TO_SEC(TIMEDIFF(now(), c.crrfching)) <= :delta;";
        return self::obtenerRegistros($sqlstr, array("usercod" => $usercod, "delta" => $delta));
    }

    public static function agregarProducto($usercod, $productId, $cantidad = 1, $anon = false)
    {
        return self::guardarCantidad($usercod, $productId, $cantidad, true, $anon);
    }

    public static function actualizarCantidad($usercod, $productId, $cantidad, $anon = false)
    {
        return self::guardarCantidad($usercod, $productId, $cantidad, false, $anon);
    }

    private static function guardarCantidad($usercod, $productId, $cantidad, $agregar, $anon)
    {
        $cantidad = filter_var($cantidad, FILTER_VALIDATE_INT);
        if ($cantidad === false || $cantidad <= 0 || !$usercod) {
            return false;
        }
        $tabla = $anon ? "carretillaanon" : "carretilla";
        $campo = $anon ? "anoncod" : "usercod";
        $cantidadActual = 0;
        $carretilla = self::getCarretilla($usercod, $anon);
        foreach ($carretilla as $producto) {
            if ($producto["productId"] == $productId) {
                $cantidadActual = (int) $producto["crrctd"];
                break;
            }
        }
        if (!$agregar && $cantidadActual == 0) {
            return false;
        }
        $productos = self::getProductoDisponible($productId);
        if (!isset($productos[$productId])) {
            return false;
        }
        $producto = $productos[$productId];
        $cantidadNueva = $agregar ? $cantidadActual + $cantidad : $cantidad;
        $stockDisponible = (int) $producto["productStock"] + $cantidadActual;
        if ($cantidadNueva > $stockDisponible) {
            return false;
        }
        $sqlstr = "INSERT INTO $tabla ($campo, productId, crrctd, crrprc, crrfching)
            VALUES (:usercod, :productId, :cantidad, :precio, now())
            ON DUPLICATE KEY UPDATE crrctd = VALUES(crrctd),
            crrprc = VALUES(crrprc), crrfching = now();";
        return self::executeNonQuery($sqlstr, array(
            "usercod" => $usercod,
            "productId" => $productId,
            "cantidad" => $cantidadNueva,
            "precio" => $producto["productPrice"]
        ));
    }

    public static function eliminarProducto($usercod, $productId, $anon = false)
    {
        $tabla = $anon ? "carretillaanon" : "carretilla";
        $campo = $anon ? "anoncod" : "usercod";
        $sqlstr = "DELETE FROM $tabla WHERE $campo = :usercod AND productId = :productId;";
        return self::executeNonQuery($sqlstr, array("usercod" => $usercod, "productId" => $productId));
    }

    public static function getTotalCarretilla($usercod, $anon = false)
    {
        $total = 0;
        $carretilla = self::getCarretilla($usercod, $anon);
        foreach ($carretilla as $producto) {
            $total += $producto["subtotal"];
        }
        return round($total, 2);
    }
}
