<?php
namespace Controllers\Sec;

use Controllers\PublicController;
use \Utilities\Validators;
use Exception;

class Register extends PublicController
{
    private $txtUsername = "";
    private $txtEmail = "";
    private $txtPswd = "";
    private $errorUsername = "";
    private $errorEmail = "";
    private $errorPswd = "";
    private $hasErrors = false;

    public function run(): void
    {
        if ($this->isPostBack()) {
            $this->txtUsername = trim($_POST["txtUsername"] ?? "Cliente");
            $this->txtEmail = trim($_POST["txtEmail"] ?? "");
            $this->txtPswd = $_POST["txtPswd"] ?? "";

            if ($this->txtUsername === "") {
                $this->errorUsername = "El nombre es obligatorio.";
                $this->hasErrors = true;
            }
            if (!Validators::IsValidEmail($this->txtEmail)) {
                $this->errorEmail = "El correo no tiene el formato adecuado";
                $this->hasErrors = true;
            }
            if (!Validators::IsValidPassword($this->txtPswd)) {
                $this->errorPswd = "La contraseña debe tener al menos 8 caracteres, una mayúscula, un número y un caracter especial.";
                $this->hasErrors = true;
            }

            if (!$this->hasErrors) {
                try {
                    if (\Dao\Security\Security::newUsuario($this->txtEmail, $this->txtPswd, $this->txtUsername)) {
                        \Utilities\Site::redirectToWithMsg("index.php?page=Sec_Login", "¡Cuenta de cliente creada! Ya puedes iniciar sesión.");
                    }
                } catch (Exception $ex) {
                    $this->errorEmail = $ex->getMessage();
                    $this->hasErrors = true;
                } catch (\Error $err) {
                    die("Error del sistema: " . $err->getMessage());
                }
            }
        }

        $viewData = get_object_vars($this);
        \Views\Renderer::render("security/sigin", $viewData);
    }
}
?>