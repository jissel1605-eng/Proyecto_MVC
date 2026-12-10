<?php

namespace Controllers\Checkout;

use Controllers\PrivateController;
use Controllers\PrivateNoAuthException;
use Dao\Cart\Cart;
use Dao\Products\Products as DaoProducts;
use Utilities\Security;
use Utilities\Site;
use Views\Renderer;

const CATALOGO_XSF_SEED = "ayala_natural_catalogo";

class Catalogo extends PrivateController
{
    public function run(): void
    {
        if (!Security::isInRol(Security::getUserId(), "CLIENTE")) {
            throw new PrivateNoAuthException();
        }

        $search = trim($_GET["search"] ?? "");
        $categoryId = intval($_GET["categoryId"] ?? 0);

        $disponibles = Cart::getProductosDisponibles();

        $products = array();
        foreach (DaoProducts::getCatalogo($search, $categoryId) as $product) {
            $productId = intval($product["productId"]);
            $stock = 0;
            if (isset($disponibles[$productId]) && $disponibles[$productId]["productStock"] > 0) {
                $stock = intval($disponibles[$productId]["productStock"]);
            }

            $products[] = array(
                "productId" => $productId,
                "productName" => htmlspecialchars($product["productName"], ENT_QUOTES, "UTF-8"),
                "productDescription" => htmlspecialchars($product["productDescription"], ENT_QUOTES, "UTF-8"),
                "categoryName" => htmlspecialchars($product["categoryName"], ENT_QUOTES, "UTF-8"),
                "productPrice" => number_format($product["productPrice"], 2),
                "productImgUrl" => htmlspecialchars($product["productImgUrl"] ?? "", ENT_QUOTES, "UTF-8"),
                "availableStock" => $stock,
                "inStock" => $stock > 0
            );
        }

        $categorias = array();
        foreach (DaoProducts::getCategorias() as $category) {
            $categorias[] = array(
                "categoryId" => $category["categoryId"],
                "categoryName" => htmlspecialchars($category["categoryName"], ENT_QUOTES, "UTF-8"),
                "selected" => intval($category["categoryId"]) === $categoryId ? "selected" : ""
            );
        }

        // Token del formulario "Agregar", lo valida la carretilla
        $token = hash("sha256", time() . rand(1, 99999) . CATALOGO_XSF_SEED);
        $_SESSION["CART_XSF_T"] = $token;

        Site::addLink("public/css/catalogo.css?v=5");
        Renderer::render("checkout/catalogo", array(
            "productos" => $products,
            "hayProductos" => count($products) > 0,
            "categorias" => $categorias,
            "search" => htmlspecialchars($search, ENT_QUOTES, "UTF-8"),
            "categoryId" => $categoryId,
            "xsftoken" => $token
        ));
    }
}
