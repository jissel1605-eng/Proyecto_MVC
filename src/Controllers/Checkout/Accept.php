<?php

namespace Controllers\Checkout;

use Controllers\PublicController;
use Dao\Transacciones\Transacciones as TransaccionesDao;

class Accept extends PublicController
{
    public function run(): void
    {
        $dataview = array();

        $token = $_GET["token"] ?? "";
        $session_token = $_SESSION["orderid"] ?? "";

        $dataview["paymentCompleted"] = false;
        $dataview["transactionSaved"] = false;

        if ($token !== "" && $token === $session_token) {

            $PayPalRestApi = new \Utilities\PayPal\PayPalRestApi(
                \Utilities\Context::getContextByKey("PAYPAL_CLIENT_ID"),
                \Utilities\Context::getContextByKey("PAYPAL_CLIENT_SECRET")
            );

            // Capturar el pago de PayPal.
            $result = $PayPalRestApi->captureOrder($session_token);

            $dataview["orderjson"] = json_encode(
                $result,
                JSON_PRETTY_PRINT
            );

            // Verificar que la orden esté completada.
            if (
                isset($result->status) &&
                $result->status === "COMPLETED" &&
                isset($result->purchase_units[0]->payments->captures[0])
            ) {

                $capture = $result->purchase_units[0]
                    ->payments->captures[0];

                // Verificar que la captura del pago esté completada.
                if (
                    isset($capture->status) &&
                    $capture->status === "COMPLETED" &&
                    isset($capture->id) &&
                    isset($capture->amount->value) &&
                    isset($capture->amount->currency_code) &&
                    !empty($_SESSION["checkout_usercod"])
                ) {

                    $usercod = intval(
                        $_SESSION["checkout_usercod"]
                    );

                    // Registrar los datos de la compra.
                    $guardado = TransaccionesDao::registrar(
                        $usercod,
                        $session_token,
                        $capture->id,
                        $capture->amount->value,
                        $capture->amount->currency_code,
                        $capture->status
                    );

                    $dataview["paymentCompleted"] = true;
                    $dataview["transactionSaved"] = $guardado;
                }
            }

            // Limpiar los datos de la compra.
            unset($_SESSION["orderid"]);
            unset($_SESSION["checkout_usercod"]);

        } else {

            $dataview["orderjson"] = "No Order Available!!!";
        }

        \Utilities\Site::addLink("public/css/paypal.css");
        \Views\Renderer::render(
            "paypal/accept",
            $dataview
        );
    }
}