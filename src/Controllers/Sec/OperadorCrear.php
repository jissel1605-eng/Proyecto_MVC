<?php
namespace Controllers\Sec;

use Controllers\PrivateController;
use Dao\Security\Security;
use Utilities\Site;
use Utilities\Validators;
use Views\Renderer;
use Exception;

class OperadorCrear extends PrivateController
{
    private $txtUsername = "";
    private $txtEmail = "";
    private $txtPswd = "";
    private $errorUsername = "";
    private $errorEmail = "";
    private $errorPswd = "";
    private $generalError = "";
    private $hasErrors = false;

    public function run(): void
    {
        if ($this->isPostBack()) {
            $this->txtUsername = trim($_POST["txtUsername"] ?? "");
            $this->txtEmail = trim($_POST["txtEmail"] ?? "");
            $this->txtPswd = $_POST["txtPswd"] ?? "";

            if ($this->txtUsername === "") {
                $this->errorUsername = "El nombre del operador es obligatorio.";
                $this->hasErrors = true;
            }
            if (!Validators::IsValidEmail($this->txtEmail)) {
                $this->errorEmail = "El correo no tiene el formato adecuado.";
                $this->hasErrors = true;
            }
            if (!Validators::IsValidPassword($this->txtPswd)) {
                $this->errorPswd = "La contraseña debe tener al menos 8 caracteres, una mayúscula, un número y un caracter especial.";
                $this->hasErrors = true;
            }

            if (!$this->hasErrors) {
                try {
                    if (Security::newOperador($this->txtEmail, $this->txtUsername, $this->txtPswd)) {
                        Site::redirectToWithMsg(
                            "index.php?page=Sec_UsuarioRoles",
                            "Operador creado y asignado al rol OPERADOR correctamente."
                        );
                        return;
                    }
                    $this->generalError = "No se pudo crear el usuario operador.";
                } catch (Exception $ex) {
                    $this->generalError = $ex->getMessage();
                }
            }
        }

        $viewData = array(
            "txtUsername" => htmlspecialchars($this->txtUsername, ENT_QUOTES, "UTF-8"),
            "txtEmail" => htmlspecialchars($this->txtEmail, ENT_QUOTES, "UTF-8"),
            "errorUsername" => $this->errorUsername,
            "errorEmail" => $this->errorEmail,
            "errorPswd" => $this->errorPswd,
            "generalError" => $this->generalError
        );
        Renderer::render("security/operador_crear", $viewData);
    }
}