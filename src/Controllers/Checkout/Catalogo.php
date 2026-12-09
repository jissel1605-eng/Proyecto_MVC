<?php

namespace Controllers\Checkout;

use Controllers\PrivateController;
use Controllers\PrivateNoAuthException;
use Dao\Cart\Cart;
use Dao\Products\Products as DaoProducts;
use Utilities\Security;
use Utilities\Site;
use Views\Renderer;

class Catalogo extends PrivateController
{
    public function run(): void
    {
        if (!Security::isInRol(Security::getUserId(), "CLIENTE")) {
            throw new PrivateNoAuthException();
        }

        if (empty($_SESSION["cart_xsrf"])) {
            $_SESSION["cart_xsrf"] = bin2hex(random_bytes(16));
        }

        $search = isset($_GET["search"]) && is_string($_GET["search"])
            ? trim($_GET["search"])
            : "";
        $rawCategoryId = isset($_GET["categoryId"]) ? $_GET["categoryId"] : 0;
        $categoryId = is_scalar($rawCategoryId)
            ? filter_var($rawCategoryId, FILTER_VALIDATE_INT)
            : false;
        $categoryId = $categoryId !== false && $categoryId > 0 ? $categoryId : 0;
        $categories = DaoProducts::getCategorias();

        $validCategoryIds = array();
        foreach ($categories as $category) {
            $validCategoryIds[] = (int) $category["categoryId"];
        }
        if ($categoryId > 0 && !in_array($categoryId, $validCategoryIds, true)) {
            $categoryId = 0;
        }

        $availableProducts = Cart::getProductosDisponibles();
        $products = array();
        foreach (DaoProducts::getCatalogo($search, $categoryId) as $product) {
            $productId = (int) $product["productId"];
            $availableStock = isset($availableProducts[$productId])
                ? max(0, (int) $availableProducts[$productId]["productStock"])
                : 0;
            $imageUrl = $product["productImgUrl"];
            $scheme = is_string($imageUrl) ? parse_url($imageUrl, PHP_URL_SCHEME) : "";

            if (
                !is_string($imageUrl)
                || !filter_var($imageUrl, FILTER_VALIDATE_URL)
                || !in_array(strtolower((string) $scheme), array("http", "https"), true)
            ) {
                $imageUrl = "";
            }

            $products[] = array(
                "productId" => $productId,
                "productName" => htmlspecialchars($product["productName"], ENT_QUOTES, "UTF-8"),
                "productDescription" => htmlspecialchars($product["productDescription"], ENT_QUOTES, "UTF-8"),
                "categoryName" => htmlspecialchars($product["categoryName"], ENT_QUOTES, "UTF-8"),
                "productPrice" => number_format((float) $product["productPrice"], 2),
                "productImgUrl" => htmlspecialchars($imageUrl, ENT_QUOTES, "UTF-8"),
                "availableStock" => $availableStock,
                "inStock" => $availableStock > 0
            );
        }

        $viewCategories = array();
        foreach ($categories as $category) {
            $viewCategories[] = array(
                "categoryId" => (int) $category["categoryId"],
                "categoryName" => htmlspecialchars($category["categoryName"], ENT_QUOTES, "UTF-8"),
                "selected" => (int) $category["categoryId"] === $categoryId ? "selected" : ""
            );
        }

        Site::addLink("public/css/catalogo.css?v=4");
        Renderer::render("checkout/catalogo", array(
            "productos" => $products,
            "hayProductos" => count($products) > 0,
            "categorias" => $viewCategories,
            "search" => htmlspecialchars($search, ENT_QUOTES, "UTF-8"),
            "categoryId" => $categoryId,
            "xsrf" => $_SESSION["cart_xsrf"]
        ));
    }
}
