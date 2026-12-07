<?php

namespace Controllers\Productos;

use Controllers\PrivateController;
use Dao\Products\Products as DaoProducts;
use Utilities\Site;
use Views\Renderer;

class Producto extends PrivateController
{
    private $mode = "INS";
    private $modeTitles = array(
        "INS" => "Nuevo producto",
        "UPD" => "Editar producto",
        "DSP" => "Detalle del producto",
        "DEL" => "Eliminar producto"
    );
    private $modeFeatures = array(
        "INS" => "PRD_CREAR",
        "UPD" => "PRD_EDITAR",
        "DEL" => "PRD_ELIMINAR"
    );
    private $data = array(
        "productId" => 0,
        "categoryId" => 0,
        "productName" => "",
        "productDescription" => "",
        "productPrice" => "",
        "productImgUrl" => "",
        "productStock" => "0",
        "productStatus" => "ACT"
    );
    private $errors = array();
    private $generalError = "";

    private function hasModePermission(string $mode): bool
    {
        if (!isset($this->modeFeatures[$mode])) {
            return true;
        }
        return $this->isFeatureAutorized($this->modeFeatures[$mode]);
    }

    public function run(): void
    {
        $this->mode = isset($_GET["mode"]) ? $_GET["mode"] : "INS";
        if (!isset($this->modeTitles[$this->mode])) {
            $this->mode = "INS";
        }

        if (!$this->hasModePermission($this->mode)) {
            Site::redirectToWithMsg(
                "index.php?page=Productos_Productos",
                "No tiene permiso para realizar esta acción en productos."
            );
            return;
        }

        if (empty($_SESSION["prd_xsrf"])) {
            $_SESSION["prd_xsrf"] = bin2hex(random_bytes(16));
        }

        if ($this->mode !== "INS") {
            $id = intval(isset($_GET["id"]) ? $_GET["id"] : (isset($_POST["productId"]) ? $_POST["productId"] : 0));
            $db = DaoProducts::getById($id);
            if (!$db) {
                Site::redirectToWithMsg("index.php?page=Productos_Productos", "Producto no encontrado");
                return;
            }
            $this->data = array_merge($this->data, $db);
        }

        if ($this->isPostBack()) {
            $this->handlePost();
        }
        $this->renderView();
    }

    private function handlePost(): void
    {
        $token = isset($_POST["xsrf"]) ? $_POST["xsrf"] : "";
        if (!hash_equals($_SESSION["prd_xsrf"], $token)) {
            $this->generalError = "Sesión del formulario inválida, recargue la página.";
            return;
        }

        if (!$this->hasModePermission($this->mode)) {
            $this->generalError = "No tiene permiso para ejecutar esta operación.";
            return;
        }

        if ($this->mode === "DEL") {
            try {
                DaoProducts::delete(intval($this->data["productId"]));
                Site::redirectToWithMsg("index.php?page=Productos_Productos", "Producto eliminado");
            } catch (\PDOException $ex) {
                error_log($ex->getMessage());
                $this->generalError = "No se puede eliminar: el producto está en una carretilla o transacción. "
                    . "Márquelo como Inactivo en su lugar.";
            }
            return;
        }
        if ($this->mode === "DSP") {
            return;
        }

        foreach (array(
            "categoryId",
            "productName",
            "productDescription",
            "productPrice",
            "productImgUrl",
            "productStock",
            "productStatus"
        ) as $field) {
            $this->data[$field] = isset($_POST[$field]) ? trim($_POST[$field]) : "";
        }
        if (!$this->validate()) {
            return;
        }

        try {
            if ($this->mode === "INS") {
                DaoProducts::insert(
                    $this->data["categoryId"],
                    $this->data["productName"],
                    $this->data["productDescription"],
                    floatval($this->data["productPrice"]),
                    $this->data["productImgUrl"],
                    $this->data["productStock"],
                    $this->data["productStatus"]
                );
                Site::redirectToWithMsg("index.php?page=Productos_Productos", "Producto creado");
            } else {
                DaoProducts::update(
                    $this->data["productId"],
                    $this->data["categoryId"],
                    $this->data["productName"],
                    $this->data["productDescription"],
                    floatval($this->data["productPrice"]),
                    $this->data["productImgUrl"],
                    $this->data["productStock"],
                    $this->data["productStatus"]
                );
                Site::redirectToWithMsg("index.php?page=Productos_Productos", "Producto actualizado");
            }
        } catch (\PDOException $ex) {
            error_log($ex->getMessage());
            $this->generalError = "Error al guardar en la base de datos.";
        }
    }

    private function validate(): bool
    {
        $d = $this->data;
        if ($d["productName"] === "" || strlen($d["productName"]) > 255) {
            $this->errors["errorName"] = "El nombre es obligatorio (máx. 255 caracteres).";
        }
        if ($d["productDescription"] === "") {
            $this->errors["errorDescription"] = "La descripción es obligatoria.";
        }
        if (filter_var($d["productPrice"], FILTER_VALIDATE_FLOAT) === false || floatval($d["productPrice"]) <= 0) {
            $this->errors["errorPrice"] = "El precio debe ser un número mayor que 0.";
        }
        if (filter_var($d["productStock"], FILTER_VALIDATE_INT) === false || intval($d["productStock"]) < 0) {
            $this->errors["errorStock"] = "El stock debe ser un entero mayor o igual a 0.";
        }
        if (!in_array($d["productStatus"], array("ACT", "INA"))) {
            $this->errors["errorStatus"] = "Estado inválido.";
        }
        if ($d["productImgUrl"] !== "" && filter_var($d["productImgUrl"], FILTER_VALIDATE_URL) === false) {
            $this->errors["errorImg"] = "La URL de la imagen no es válida.";
        }
        $validCat = false;
        foreach (DaoProducts::getCategorias() as $cat) {
            if (intval($cat["categoryId"]) === intval($d["categoryId"])) {
                $validCat = true;
            }
        }
        if (!$validCat) {
            $this->errors["errorCategory"] = "Seleccione una categoría.";
        }
        return count($this->errors) === 0;
    }

    private function renderView(): void
    {
        $esc = function ($v) {
            return htmlspecialchars((string) $v, ENT_QUOTES, "UTF-8");
        };
        $categorias = array();
        foreach (DaoProducts::getCategorias() as $cat) {
            $categorias[] = array(
                "categoryId" => $cat["categoryId"],
                "categoryName" => $esc($cat["categoryName"]),
                "selected" => intval($cat["categoryId"]) === intval($this->data["categoryId"]) ? "selected" : ""
            );
        }
        $readonly = ($this->mode === "DSP" || $this->mode === "DEL") ? "readonly disabled" : "";
        $viewData = array(
            "modeTitle" => $this->modeTitles[$this->mode],
            "mode" => $this->mode,
            "xsrf" => $_SESSION["prd_xsrf"],
            "readonly" => $readonly,
            "showAction" => $this->mode !== "DSP",
            "actionLabel" => $this->mode === "DEL" ? "Eliminar" : "Guardar",
            "productId" => intval($this->data["productId"]),
            "productName" => $esc($this->data["productName"]),
            "productDescription" => $esc($this->data["productDescription"]),
            "productPrice" => $esc($this->data["productPrice"]),
            "productImgUrl" => $esc($this->data["productImgUrl"]),
            "productStock" => $esc($this->data["productStock"]),
            "selACT" => $this->data["productStatus"] === "ACT" ? "selected" : "",
            "selINA" => $this->data["productStatus"] === "INA" ? "selected" : "",
            "categorias" => $categorias,
            "generalError" => $this->generalError
        );
        Renderer::render("productos/producto", array_merge($viewData, $this->errors));
    }
}