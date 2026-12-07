<?php

namespace Dao\Products;

class Products extends \Dao\Table
{
    public static function countAll(string $search = ""): int
    {
        $sql = "SELECT COUNT(*) AS total FROM products p
                WHERE (p.productName LIKE :search OR p.productDescription LIKE :search2);";
        $like = "%" . $search . "%";
        $row = self::obtenerUnRegistro($sql, array("search" => $like, "search2" => $like));
        return intval($row["total"]);
    }

    public static function getAll(string $search = "", int $page = 0, int $itemsPerPage = 10): array
    {
        $sql = "SELECT p.*, IFNULL(c.categoryName, 'Sin categoría') AS categoryName
                FROM products p
                LEFT JOIN categorias c ON c.categoryId = p.categoryId
                WHERE (p.productName LIKE :search OR p.productDescription LIKE :search2)
                ORDER BY p.productId DESC
                LIMIT :offset, :limit;";
        $like = "%" . $search . "%";
        $offset = $page * $itemsPerPage;
        return self::obtenerRegistros(
            $sql,
            array("search" => $like, "search2" => $like, "offset" => $offset, "limit" => $itemsPerPage)
        );
    }

    public static function getById(int $productId)
    {
        $sql = "SELECT * FROM products WHERE productId = :productId;";
        return self::obtenerUnRegistro($sql, array("productId" => $productId));
    }

    public static function getCategorias(): array
    {
        $sql = "SELECT categoryId, categoryName FROM categorias WHERE categoryStatus = 'ACT' ORDER BY categoryName;";
        return self::obtenerRegistros($sql, array());
    }

    public static function insert(
        $categoryId,
        $name,
        $description,
        $price,
        $imgUrl,
        $stock,
        $status
    ) {
        $sql = "INSERT INTO products
                (categoryId, productName, productDescription, productPrice, productImgUrl, productStock, productStatus)
                VALUES (:categoryId, :name, :description, :price, :imgUrl, :stock, :status);";
        return self::executeNonQuery($sql, array(
            "categoryId" => intval($categoryId),
            "name" => $name,
            "description" => $description,
            "price" => $price,
            "imgUrl" => $imgUrl,
            "stock" => intval($stock),
            "status" => $status
        ));
    }

    public static function update(
        $productId,
        $categoryId,
        $name,
        $description,
        $price,
        $imgUrl,
        $stock,
        $status
    ) {
        $sql = "UPDATE products SET categoryId = :categoryId, productName = :name,
                productDescription = :description, productPrice = :price,
                productImgUrl = :imgUrl, productStock = :stock, productStatus = :status
                WHERE productId = :productId;";
        return self::executeNonQuery($sql, array(
            "categoryId" => intval($categoryId),
            "name" => $name,
            "description" => $description,
            "price" => $price,
            "imgUrl" => $imgUrl,
            "stock" => intval($stock),
            "status" => $status,
            "productId" => intval($productId)
        ));
    }

    public static function delete(int $productId)
    {
        $sql = "DELETE FROM products WHERE productId = :productId;";
        return self::executeNonQuery($sql, array("productId" => $productId));
    }
}
