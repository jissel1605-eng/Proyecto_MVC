<?php

namespace Controllers\Productos;

use Controllers\PrivateController;
use Dao\Products\Products as DaoProducts;
use Utilities\Paging;
use Views\Renderer;

class Productos extends PrivateController
{
    public function run(): void
    {
        $search = isset($_GET["search"]) ? trim($_GET["search"]) : "";
        $pageNum = max(1, intval(isset($_GET["pageNum"]) ? $_GET["pageNum"] : 1));
        $itemsPerPage = intval(isset($_GET["itemsPerPage"]) ? $_GET["itemsPerPage"] : 10);
        if (!in_array($itemsPerPage, array(1, 5, 10, 20, 50, 100))) {
            $itemsPerPage = 10;
        }

        $total = DaoProducts::countAll($search);
        $rows = DaoProducts::getAll($search, $pageNum - 1, $itemsPerPage);

        $productos = array();
        foreach ($rows as $row) {
            $productos[] = array(
                "productId" => $row["productId"],
                "productName" => htmlspecialchars($row["productName"], ENT_QUOTES, "UTF-8"),
                "categoryName" => htmlspecialchars($row["categoryName"], ENT_QUOTES, "UTF-8"),
                "productPrice" => number_format($row["productPrice"], 2),
                "productStock" => $row["productStock"],
                "statusText" => $row["productStatus"] === "ACT" ? "Activo" : "Inactivo"
            );
        }

        $url = "index.php?page=Productos_Productos";
        if ($search !== "") {
            $url .= "&search=" . urlencode($search);
        }
        $viewData = array(
            "productos" => $productos,
            "search" => htmlspecialchars($search, ENT_QUOTES, "UTF-8"),
            "total" => $total,
            "read" => $this->isFeatureAutorized("Controllers\\Productos\\Producto"),
            "create" => $this->isFeatureAutorized("PRD_CREAR"),
            "update" => $this->isFeatureAutorized("PRD_EDITAR"),
            "delete" => $this->isFeatureAutorized("PRD_ELIMINAR"),
            "pagination" => Paging::getPagination(
                $total,
                $itemsPerPage,
                $pageNum,
                $url,
                "Productos_Productos"
            )
        );
        Renderer::render("productos/productos", $viewData);
    }
}
