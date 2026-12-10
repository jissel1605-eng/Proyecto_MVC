<?php

namespace Controllers\Sec;

use Controllers\PrivateController;
use Dao\Security\Estados;
use Dao\Security\Security as DaoSecurity;
use Views\Renderer;

class RolFunciones extends PrivateController
{
    private $rolescod = "";
    private $rolesdsc = "";
    private $rolesest = "";
    private $hasRol = false;
    private $roles = [];
    private $funcionesAsignadas = [];
    private $funcionesDisponibles = [];
    private $hasFuncionesDisponibles = false;
    private $mensaje = "";
    private $error = "";

    public function run(): void
    {
        try {
            $this->roles = DaoSecurity::getAllRoles();

            if (isset($_REQUEST["rolescod"]) && trim($_REQUEST["rolescod"]) !== "") {
                $this->rolescod = trim($_REQUEST["rolescod"]);
            } elseif (!empty($this->roles)) {
                $this->rolescod = trim($this->roles[0]["rolescod"]);
            }

            $accion = isset($_REQUEST["accion"]) ? trim($_REQUEST["accion"]) : "";
            $fncod = isset($_REQUEST["fncod"]) ? trim($_REQUEST["fncod"]) : "";

            if ($accion !== "") {
                if ($this->rolescod === "") {
                    $this->error = "Debe seleccionar un rol válido.";
                } elseif ($fncod === "") {
                    $this->error = "Debe indicar una función válida.";
                } elseif ($accion === "asignar" || $accion === "activar") {
                    $res = DaoSecurity::assignFeatureToRol($this->rolescod, $fncod, Estados::ACTIVO);
                    if ($res !== false && $res >= 0) {
                        $this->mensaje = "Función asignada al rol.";
                    } else {
                        $this->error = "No se pudo asignar la función.";
                    }
                } elseif ($accion === "inactivar") {
                    $res = DaoSecurity::removeFeatureFromRol($fncod, $this->rolescod);
                    if ($res !== false && $res >= 0) {
                        $this->mensaje = "Función inactivada.";
                    } else {
                        $this->error = "No se pudo inactivar la función.";
                    }
                }
            }

            if ($this->rolescod !== "") {
                $rolData = DaoSecurity::getRolById($this->rolescod);
                if ($rolData) {
                    $this->hasRol = true;
                    $this->rolesdsc = $rolData["rolesdsc"];
                    $this->rolesest = $rolData["rolesest"];
                    $this->funcionesAsignadas = DaoSecurity::getFuncionesRolConEstado($this->rolescod);
                    $this->funcionesDisponibles = DaoSecurity::getUnAssignedFeatures($this->rolescod);

                    foreach ($this->funcionesAsignadas as $i => $fnAsig) {
                        $this->funcionesAsignadas[$i]["rolescod"] = $this->rolescod;
                    }

                    foreach ($this->funcionesDisponibles as $i => $fnDisp) {
                        $this->funcionesDisponibles[$i]["rolescod"] = $this->rolescod;
                    }

                    $this->hasFuncionesDisponibles = count($this->funcionesDisponibles) > 0;
                } else {
                    $this->error = "El rol '{$this->rolescod}' no existe.";
                }
            }
        } catch (\Exception $ex) {
            $this->error = "Algo no esta bien, intente nuevamente!";
        }

        Renderer::render("security/rolfunciones", get_object_vars($this));
    }
}