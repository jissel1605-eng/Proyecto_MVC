<?php

namespace Controllers\Checkout;

use Controllers\PrivateController;
use Controllers\PrivateNoAuthException;
use Dao\Cart\Cart;
use Utilities\Context;
use Utilities\Security;
use Utilities\Site;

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

        $this->validateXsfToken($_POST["xsftoken"] ?? "");

        $productos = Cart::getCarretilla($usercod, false);
        if (count($productos) === 0) {
            Site::redirectToWithMsg(
                "index.php?page=Checkout_Carretilla",
                "La carretilla está vacía."
            );
        }

        // Las direcciones de regreso usan el BASE_DIR de parameters.env
        $urlSitio = "http://localhost" . Context::getContextByKey("BASE_DIR");

        try {
            $PayPalOrder = new \Utilities\Paypal\PayPalOrder(
                "test" . (time() - 10000000),
                $urlSitio . "index.php?page=Checkout_Error",
                $urlSitio . "index.php?page=Checkout_Accept"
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
                Context::getContextByKey("PAYPAL_CLIENT_ID"),
                Context::getContextByKey("PAYPAL_CLIENT_SECRET")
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
        } catch (\Exception $ex) {
            Site::redirectToWithMsg(
                "index.php?page=Checkout_Carretilla",
                "No se pudo conectar con PayPal. Intente nuevamente."
            );
        }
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
