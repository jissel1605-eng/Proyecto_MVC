<?php

namespace Controllers\Checkout;

use Controllers\PrivateController;
use Controllers\PrivateNoAuthException;
use Dao\Cart\Cart;
use Dao\Transacciones\Transacciones;
use Utilities\Security;
use Utilities\Site;
use Views\Renderer;

class Checkout extends PrivateController
{
    public function run(): void
    {
        $usercod = Security::getUserId();
        if (!Security::isInRol($usercod, "CLIENTE")) {
            throw new PrivateNoAuthException();
        }

        if (!$this->isPostBack()) {
            Site::redirectTo("index.php?page=Checkout_Carretilla");
        }

        $token = isset($_POST["xsrf"]) && is_string($_POST["xsrf"])
            ? $_POST["xsrf"]
            : "";
        if (
            empty($_SESSION["cart_xsrf"])
            || !hash_equals($_SESSION["cart_xsrf"], $token)
        ) {
            Site::redirectToWithMsg(
                "index.php?page=Checkout_Carretilla",
                "La sesión del formulario venció. Intenta de nuevo."
            );
        }

        try {
           // $purchase = Transacciones::completarCompraSimulada($usercod);
           $productos = Cart::getCarretilla($usercod, false);
           $PayPalOrder = new \Utilities\Paypal\PayPalOrder(
                "test" . (time() - 10000000),
                "http://localhost:80/Proyecto_MVC/index.php?page=Checkout_Error",
                "http://localhost:80/Proyecto_MVC/index.php?page=Checkout_Accept"
            );
            foreach ($productos as $producto) {
                    $PayPalOrder->addItem(
                        $producto["productName"],
                        $producto["productName"],
                        $producto["productId"],
                        $producto["crrprc"],
                        0,
                        $producto["crrctd"],
                        "PHYSICAL_GOODS"
                    );
                }
                $PayPalRestApi = new \Utilities\PayPal\PayPalRestApi(
                    \Utilities\Context::getContextByKey("PAYPAL_CLIENT_ID"),
                    \Utilities\Context::getContextByKey("PAYPAL_CLIENT_SECRET")
                );

                $PayPalRestApi->getAccessToken();

                $response = $PayPalRestApi->createOrder($PayPalOrder);
                $_SESSION["orderid"] = $response->id;
                $_SESSION["checkout_usercod"] = $usercod;

                foreach ($response->links as $link) {
                    if ($link->rel == "approve") {
                        Site::redirectTo($link->href);
                    }
                }
        } catch (\RuntimeException $ex) {
            Site::redirectToWithMsg(
                "index.php?page=Checkout_Carretilla",
                $ex->getMessage()
            );
        }

        Site::addLink("public/css/checkout.css");
       /* Renderer::render("checkout/resultado", array(
            "total" => number_format($purchase["total"], 2),
            "reference" => htmlspecialchars($purchase["reference"], ENT_QUOTES, "UTF-8")
        ));*/
    }
}
