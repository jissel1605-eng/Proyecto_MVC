<?php

namespace Controllers\Transacciones;

use Controllers\PrivateController;
use Dao\Transacciones\Transacciones as TransaccionesDao;
use Utilities\Security;
use Views\Renderer;

class Historial extends PrivateController
{
    public function run(): void
    {
        $usercod = intval(Security::getUserId());

        // Identificar si el usuario es administrador

        $esAdministrador = Security::isInRol(
            $usercod,
            "ADMIN"
        );

        $transacciones = array();
        $resumenUsuarios = array();

        // El administrador consulta todas las compras

        if ($esAdministrador) {

            $rows = TransaccionesDao::getAll();

            $resumen = TransaccionesDao::getResumenUsuarios();

            foreach ($resumen as $row) {

                $resumenUsuarios[] = array(
                    "username" => htmlspecialchars(
                        $row["username"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    ),

                    "useremail" => htmlspecialchars(
                        $row["useremail"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    ),

                    "totalTransacciones" => intval(
                        $row["totalTransacciones"]
                    ),

                    "totalComprado" => number_format(
                        $row["totalComprado"],
                        2
                    )
                );
            }

        } else {

            // El cliente consulta solamente sus compras

            $rows = TransaccionesDao::getByUser($usercod);
        }

        // Preparar los datos para la vista

        foreach ($rows as $row) {

            $transacciones[] = array(

                "transactionId" => intval(
                    $row["transactionId"]
                ),

                "username" => $esAdministrador
                    ? htmlspecialchars(
                        $row["username"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    )
                    : "",

                "useremail" => $esAdministrador
                    ? htmlspecialchars(
                        $row["useremail"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    )
                    : "",

                "transactionReference" => htmlspecialchars(
                    $row["transactionReference"],
                    ENT_QUOTES,
                    "UTF-8"
                ),

                "transactionDate" => htmlspecialchars(
                    $row["transactionDate"],
                    ENT_QUOTES,
                    "UTF-8"
                ),

                "transactionTotal" => number_format(
                    $row["transactionTotal"],
                    2
                ),

                "transactionCurrency" => "L",

                "transactionStatus" => htmlspecialchars(
                    $row["transactionStatus"],
                    ENT_QUOTES,
                    "UTF-8"
                ),

                "paymentMethod" => htmlspecialchars(
                    $row["paymentMethod"],
                    ENT_QUOTES,
                    "UTF-8"
                )
            );
        }

        $viewData = array(
            "esAdministrador" => $esAdministrador,
            "transacciones" => $transacciones,
            "hayTransacciones" => count($transacciones) > 0,
            "resumenUsuarios" => $resumenUsuarios,
            "hayUsuarios" => count($resumenUsuarios) > 0
        );

        Renderer::render("historial", $viewData);
    }
}
