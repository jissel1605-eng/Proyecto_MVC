<?php

namespace Controllers\Sec;

use Controllers\PrivateController;
use Dao\Security\Estados;
use Dao\Security\Security as DaoSecurity;
use Views\Renderer;

class UsuarioRoles extends PrivateController
{
    private $usercod = 0;
    private $username = "";
    private $useremail = "";
    private $userest = "";
    private $hasUsuario = false;
    private $usuarios = [];
    private $rolesAsignados = [];
    private $rolesDisponibles = [];
    private $hasRolesDisponibles = false;
    private $mensaje = "";
    private $error = "";

    public function run(): void
    {
        try {
            $this->usuarios = DaoSecurity::getUsuarios();

            if (isset($_REQUEST["usercod"]) && intval($_REQUEST["usercod"]) > 0) {
                $this->usercod = intval($_REQUEST["usercod"]);
            } elseif (!empty($this->usuarios)) {
                $this->usercod = intval($this->usuarios[0]["usercod"]);
            }

            
            $accion = isset($_REQUEST["accion"]) ? trim($_REQUEST["accion"]) : "";
            $rolescod = isset($_REQUEST["rolescod"]) ? trim($_REQUEST["rolescod"]) : "";

            if ($accion !== "") {
                if ($this->usercod <= 0) {
                    $this->error = "Debe seleccionar un usuario válido.";
                } elseif ($rolescod === "") {
                    $this->error = "Falta el código del rol (rolescod).";
                } elseif ($accion === "asignar" || $accion === "activar") {
                    $res = DaoSecurity::assignRolToUser($this->usercod, $rolescod, Estados::ACTIVO);
                    if ($res !== false && $res >= 0) {
                        $this->mensaje = "Rol '{$rolescod}' asignado/activado correctamente al usuario #{$this->usercod}.";
                    } else {
                        $this->error = "La base de datos rechazó la asignación del rol '{$rolescod}' (resultado: " . var_export($res, true) . ").";
                    }
                } elseif ($accion === "inactivar") {
                    $res = DaoSecurity::removeRolFromUser($this->usercod, $rolescod);
                    if ($res !== false && $res >= 0) {
                        $this->mensaje = "Rol '{$rolescod}' inactivado correctamente al usuario #{$this->usercod}.";
                    } else {
                        $this->error = "La base de datos rechazó la inactivación del rol '{$rolescod}'.";
                    }
                }
            }

            if ($this->usercod > 0) {
                $usuarioData = DaoSecurity::getUsuarioById($this->usercod);
                if ($usuarioData) {
                    $this->hasUsuario = true;
                    $this->username = $usuarioData["username"];
                    $this->useremail = $usuarioData["useremail"];
                    $this->userest = $usuarioData["userest"];
                    $this->rolesAsignados = DaoSecurity::getRolesUsuarioConEstado($this->usercod);
                    $this->rolesDisponibles = DaoSecurity::getUnAssignedRoles($this->usercod);

                    foreach ($this->rolesAsignados as &$rolAsig) {
                        $rolAsig["usercod"] = $this->usercod;
                    }
                    unset($rolAsig);

                    foreach ($this->rolesDisponibles as &$rolDisp) {
                        $rolDisp["usercod"] = $this->usercod;
                    }
                    unset($rolDisp);

                    $this->hasRolesDisponibles = count($this->rolesDisponibles) > 0;
                } else {
                    $this->error = "El usuario #{$this->usercod} no existe.";
                }
            }
        } catch (\Throwable $ex) {
            $this->error = "Error técnico: " . $ex->getMessage();
        }

        Renderer::render("security/usuarioroles", get_object_vars($this));
    }
}