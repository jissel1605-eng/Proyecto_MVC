<?php

namespace Controllers\Checkout;

use Controllers\PublicController;
use Dao\Cart\Cart;
use Utilities\Security;
use Utilities\Site;
use Views\Renderer;

const CARRETILLA_XSF_SEED = "ayala_natural_carretilla";

class Carretilla extends PublicController
{
    public function run(): void
    {
        $anon = !Security::isLogged();

        if ($anon) {
            if (empty($_SESSION["anoncod"])) {
                $_SESSION["anoncod"] = hash("sha256", time() . rand(1, 99999) . CARRETILLA_XSF_SEED);
            }
            $usercod = $_SESSION["anoncod"];
        } else {
            $usercod = Security::getUserId();
        }

        if ($this->isPostBack()) {
            $this->validateXsfToken($_POST["xsftoken"] ?? "");

            $accion = $_POST["accion"] ?? "";
            $productId = intval($_POST["productId"] ?? 0);
            $cantidad = intval($_POST["cantidad"] ?? 0);
            $resultado = false;

            if ($productId > 0) {
                switch ($accion) {
                    case "agregar":
                        $resultado = Cart::agregarProducto($usercod, $productId, $cantidad, $anon);
                        break;
                    case "actualizar":
                        $resultado = Cart::actualizarCantidad($usercod, $productId, $cantidad, $anon);
                        break;
                    case "eliminar":
                        $resultado = Cart::eliminarProducto($usercod, $productId, $anon);
                        break;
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

        $token = $this->generarXsfToken();

        $productos = array();
        foreach (Cart::getCarretilla($usercod, $anon) as $producto) {
            $producto["xsftoken"] = $token;
            $producto["productName"] = htmlspecialchars($producto["productName"], ENT_QUOTES, "UTF-8");
            $producto["crrprc"] = number_format($producto["crrprc"], 2);
            $producto["subtotal"] = number_format($producto["subtotal"], 2);
            $productos[] = $producto;
        }

        $disponibles = array();
        foreach (Cart::getProductosDisponibles() as $producto) {
            if ($producto["productStock"] > 0) {
                $producto["productName"] = htmlspecialchars($producto["productName"], ENT_QUOTES, "UTF-8");
                $disponibles[] = $producto;
            }
        }

        $viewData = array();
        $viewData["productos"] = $productos;
        $viewData["hayProductos"] = count($productos) > 0;
        $viewData["total"] = number_format(Cart::getTotalCarretilla($usercod, $anon), 2);
        $viewData["xsftoken"] = $token;
        $viewData["puedeComprar"] = !$anon && Security::isInRol($usercod, "CLIENTE");
        $viewData["productosDisponibles"] = $disponibles;

        Site::addLink("public/css/checkout.css?v=3");
        Renderer::render("checkout/carretilla", $viewData);
    }

    private function generarXsfToken()
    {
        $token = hash("sha256", time() . rand(1, 99999) . CARRETILLA_XSF_SEED);
        $_SESSION["CART_XSF_T"] = $token;
        return $token;
    }

    private function validateXsfToken($token)
    {
        if (isset($_SESSION["CART_XSF_T"])) {
            if ($token !== $_SESSION["CART_XSF_T"]) {
                Site::redirectToWithMsg(
                    "index.php?page=Checkout_Carretilla",
                    "Algo no esta bien, intente nuevamente!"
                );
            }
        } else {
            Site::redirectToWithMsg(
                "index.php?page=Checkout_Carretilla",
                "Algo no esta bien, intente nuevamente!"
            );
        }
    }
}
