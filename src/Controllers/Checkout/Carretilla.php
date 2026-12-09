<?php

namespace Controllers\Checkout;

use Controllers\PublicController;
use Dao\Cart\Cart;
use Utilities\Security;
use Utilities\Site;
use Views\Renderer;

class Carretilla extends PublicController
{
    public function run(): void
    {
        $anon = !Security::isLogged();

        if ($anon) {
            if (empty($_SESSION["anoncod"])) {
                $_SESSION["anoncod"] = bin2hex(random_bytes(16));
            }
            $usercod = $_SESSION["anoncod"];
        } else {
            $usercod = Security::getUserId();
        }

        if (empty($_SESSION["cart_xsrf"])) {
            $_SESSION["cart_xsrf"] = bin2hex(random_bytes(16));
        }

        if ($this->isPostBack()) {
            $token = isset($_POST["xsrf"]) ? $_POST["xsrf"] : "";

            if (!is_string($token) || !hash_equals($_SESSION["cart_xsrf"], $token)) {
                Site::redirectToWithMsg(
                    "index.php?page=Checkout_Carretilla",
                    "Formulario invalido."
                );
            }

            $accion = isset($_POST["accion"]) ? $_POST["accion"] : "";
            $productId = filter_input(INPUT_POST, "productId", FILTER_VALIDATE_INT);
            $cantidad = filter_input(INPUT_POST, "cantidad", FILTER_VALIDATE_INT);
            $resultado = false;

            if ($productId > 0) {
                try {
                    switch ($accion) {
                        case "agregar":
                            $resultado = Cart::agregarProducto(
                                $usercod, $productId, $cantidad, $anon
                            );
                            break;

                        case "actualizar":
                            $resultado = Cart::actualizarCantidad(
                                $usercod, $productId, $cantidad, $anon
                            );
                            break;

                        case "eliminar":
                            $resultado = Cart::eliminarProducto(
                                $usercod, $productId, $anon
                            );
                            break;
                    }
                } catch (\PDOException $ex) {
                    error_log($ex->getMessage());
                }
            }

            if ($resultado) {
                Site::redirectTo("index.php?page=Checkout_Carretilla");
            }

            Site::redirectToWithMsg(
                "index.php?page=Checkout_Carretilla",
                "No se pudo realizar la operacion. Revise la cantidad y las existencias."
            );
        }

        $viewData = array();
        $viewData["productos"] = Cart::getCarretilla($usercod, $anon);
        $viewData["total"] = number_format(
            Cart::getTotalCarretilla($usercod, $anon), 2
        );
        $viewData["hayProductos"] = count($viewData["productos"]) > 0;
        $viewData["xsrf"] = $_SESSION["cart_xsrf"];
        $viewData["puedeComprar"] = !$anon
            && Security::isInRol($usercod, "CLIENTE");

        foreach ($viewData["productos"] as &$producto) {
            $producto["xsrf"] = $_SESSION["cart_xsrf"];
            $producto["productName"] = htmlspecialchars(
                $producto["productName"], ENT_QUOTES, "UTF-8"
            );
            $producto["crrprc"] = number_format($producto["crrprc"], 2);
            $producto["subtotal"] = number_format($producto["subtotal"], 2);
        }

        unset($producto);

        // Obtener los productos disponibles
        $viewData["productosDisponibles"] = array();

        foreach (Cart::getProductosDisponibles() as $producto) {
            if ($producto["productStock"] > 0) {
                $producto["productName"] = htmlspecialchars(
                    $producto["productName"], ENT_QUOTES, "UTF-8"
                );
                $viewData["productosDisponibles"][] = $producto;
            }
        }

        Site::addLink("public/css/checkout.css?v=3");
        Renderer::render("checkout/carretilla", $viewData);
    }
}
