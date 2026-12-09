<?php

namespace Controllers\Checkout;

use Controllers\PrivateController;
use Controllers\PrivateNoAuthException;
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
            $purchase = Transacciones::completarCompraSimulada($usercod);
        } catch (\RuntimeException $ex) {
            Site::redirectToWithMsg(
                "index.php?page=Checkout_Carretilla",
                $ex->getMessage()
            );
        }

        Site::addLink("public/css/checkout.css");
        Renderer::render("checkout/resultado", array(
            "total" => number_format($purchase["total"], 2),
            "reference" => htmlspecialchars($purchase["reference"], ENT_QUOTES, "UTF-8")
        ));
    }
}
