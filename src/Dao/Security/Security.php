<?php

namespace Dao\Security;

if (version_compare(phpversion(), '7.4.0', '<')) {
    define('PASSWORD_ALGORITHM', 1);  //BCRYPT
} else {
    define('PASSWORD_ALGORITHM', '2y');  //BCRYPT
}
/*
usercod     bigint(10) AI PK
useremail   varchar(80)
username    varchar(80)
userpswd    varchar(128)
userfching  datetime
userpswdest char(3)
userpswdexp datetime
userest     char(3)
useractcod  varchar(128)
userpswdchg varchar(128)
usertipo    char(3)
*/

use Exception;

class Security extends \Dao\Table
{
    static public function getUsuarios($filter = "", $page = -1, $items = 0)
    {
        $sqlstr = "";
        if ($filter == "" && $page == -1 && $items == 0) {
            $sqlstr = "SELECT * FROM usuario;";
        } else {
            if ($page = -1 and $items = 0) {
                $sqlstr = sprintf("SELECT * FROM usuarios %s;", $filter);
            } else {
                $offset = ($page - 1 * $items);
                $sqlstr = sprintf(
                    "SELECT * FROM usuarios %s limit %d, %d;",
                    $filter,
                    $offset,
                    $items
                );
            }
        }
        return self::obtenerRegistros($sqlstr, array());
    }

    static public function newUsuario($email, $password, $username = "Cliente", $defaultRole = "CLIENTE")
    {
        if (!\Utilities\Validators::IsValidEmail($email)) {
            throw new Exception("Correo no es válido");
        }
        if (!\Utilities\Validators::IsValidPassword($password)) {
            throw new Exception("Contraseña debe ser almenos 8 caracteres, 1 número, 1 mayúscula, 1 símbolo especial");
        }
        if (self::getUsuarioByEmail($email)) {
            throw new Exception("El correo electrónico ya está registrado.");
        }

        $newUser = self::_usuarioStruct();
        $hashedPassword = self::_hashPassword($password);

        unset($newUser["usercod"]);
        unset($newUser["userfching"]);
        unset($newUser["userpswdchg"]);

        $newUser["useremail"] = $email;
        $newUser["username"] = $username;
        $newUser["userpswd"] = $hashedPassword;
        $newUser["userpswdest"] = Estados::ACTIVO;
        $newUser["userpswdexp"] = date('Y-m-d', time() + 7776000);
        $newUser["userest"] = Estados::ACTIVO;
        $newUser["useractcod"] = hash("sha256", $email . time());
        $newUser["usertipo"] = UsuarioTipo::PUBLICO;

        $sqlIns = "INSERT INTO `usuario` (`useremail`, `username`, `userpswd`,
            `userfching`, `userpswdest`, `userpswdexp`, `userest`, `useractcod`,
            `userpswdchg`, `usertipo`)
            VALUES
            (:useremail, :username, :userpswd,
            now(), :userpswdest, :userpswdexp, :userest, :useractcod,
            now(), :usertipo);";

        $inserted = self::executeNonQuery($sqlIns, $newUser);
        if ($inserted && !empty($defaultRole) && self::getRol($defaultRole)) {
            $createdUser = self::getUsuarioByEmail($email);
            if (!empty($createdUser["usercod"])) {
                self::assignRolToUser($createdUser["usercod"], $defaultRole, 'ACT');
            }
        }
        return $inserted;
    }

    static public function newOperador($email, $username, $password)
    {
        if (!\Utilities\Validators::IsValidEmail($email)) {
            throw new Exception("Correo no es válido");
        }
        if (trim($username) === "") {
            throw new Exception("El nombre de usuario es obligatorio.");
        }
        if (!\Utilities\Validators::IsValidPassword($password)) {
            throw new Exception("Contraseña debe ser almenos 8 caracteres, 1 número, 1 mayúscula, 1 símbolo especial");
        }
        if (self::getUsuarioByEmail($email)) {
            throw new Exception("El correo electrónico ya está registrado.");
        }

        $newUser = self::_usuarioStruct();
        $hashedPassword = self::_hashPassword($password);

        unset($newUser["usercod"]);
        unset($newUser["userfching"]);
        unset($newUser["userpswdchg"]);

        $newUser["useremail"] = $email;
        $newUser["username"] = trim($username);
        $newUser["userpswd"] = $hashedPassword;
        $newUser["userpswdest"] = Estados::ACTIVO;
        $newUser["userpswdexp"] = date('Y-m-d', time() + 7776000);
        $newUser["userest"] = Estados::ACTIVO;
        $newUser["useractcod"] = hash("sha256", $email . time());
        $newUser["usertipo"] = UsuarioTipo::PUBLICO;

        $sqlIns = "INSERT INTO `usuario` (`useremail`, `username`, `userpswd`,
            `userfching`, `userpswdest`, `userpswdexp`, `userest`, `useractcod`,
            `userpswdchg`, `usertipo`)
            VALUES
            (:useremail, :username, :userpswd,
            now(), :userpswdest, :userpswdexp, :userest, :useractcod,
            now(), :usertipo);";

        $inserted = self::executeNonQuery($sqlIns, $newUser);
        if (!$inserted) {
            return false;
        }

        $createdUser = self::getUsuarioByEmail($email);
        if (empty($createdUser["usercod"])) {
            throw new Exception("No se pudo recuperar el usuario operador creado.");
        }

        self::assignRolToUser($createdUser["usercod"], 'OPERADOR', 'ACT');
        return true;
    }

    static public function getUsuarioByEmail($email)
    {
        $sqlstr = "SELECT * from `usuario` where `useremail` = :useremail ;";
        $params = array("useremail" => $email);

        return self::obtenerUnRegistro($sqlstr, $params);
    }

    static private function _saltPassword($password)
    {
        return hash_hmac(
            "sha256",
            $password,
            \Utilities\Context::getContextByKey("PWD_HASH")
        );
    }

    static private function _hashPassword($password)
    {
        return password_hash(self::_saltPassword($password), PASSWORD_ALGORITHM);
    }

    static public function verifyPassword($raw_password, $hash_password)
    {
        return password_verify(
            self::_saltPassword($raw_password),
            $hash_password
        );
    }

    static private function _usuarioStruct()
    {
        return array(
            "usercod" => "",
            "useremail" => "",
            "username" => "",
            "userpswd" => "",
            "userfching" => "",
            "userpswdest" => "",
            "userpswdexp" => "",
            "userest" => "",
            "useractcod" => "",
            "userpswdchg" => "",
            "usertipo" => "",
        );
    }

    static public function getFeature($fncod)
    {
        $sqlstr = "SELECT * from funciones where fncod=:fncod;";
        $featuresList = self::obtenerRegistros($sqlstr, array("fncod" => $fncod));
        return count($featuresList) > 0;
    }

    static public function addNewFeature($fncod, $fndsc, $fnest, $fntyp)
    {
        $sqlins = "INSERT INTO `funciones` (`fncod`, `fndsc`, `fnest`, `fntyp`)
            VALUES (:fncod , :fndsc , :fnest , :fntyp );";

        return self::executeNonQuery(
            $sqlins,
            array(
                "fncod" => $fncod,
                "fndsc" => $fndsc,
                "fnest" => $fnest,
                "fntyp" => $fntyp
            )
        );
    }

    static public function getFeatureByUsuario($userCod, $fncod)
    {
        $sqlstr = "select * from
        funciones_roles a inner join roles_usuarios b on a.rolescod = b.rolescod
        where a.fnrolest = 'ACT' and b.roleuserest='ACT' and b.usercod=:usercod
        and a.fncod=:fncod limit 1;";
        $resultados = self::obtenerRegistros(
            $sqlstr,
            array(
                "usercod" => intval($userCod),
                "fncod" => $fncod
            )
        );
        return count($resultados) > 0;
    }

    static public function getRol($rolescod)
    {
        $sqlstr = "SELECT * from roles where rolescod=:rolescod;";
        $featuresList = self::obtenerRegistros($sqlstr, array("rolescod" => $rolescod));
        return count($featuresList) > 0;
    }

    static public function addNewRol($rolescod, $rolesdsc, $rolesest)
    {
        $sqlins = "INSERT INTO `roles` (`rolescod`, `rolesdsc`, `rolesest`)
        VALUES (:rolescod, :rolesdsc, :rolesest);";

        return self::executeNonQuery(
            $sqlins,
            array(
                "rolescod" => $rolescod,
                "rolesdsc" => $rolesdsc,
                "rolesest" => $rolesest
            )
        );
    }

    static public function isUsuarioInRol($userCod, $rolescod)
    {
        $sqlstr = "select * from roles a inner join
        roles_usuarios b on a.rolescod = b.rolescod where a.rolesest = 'ACT'
        and b.roleuserest = 'ACT'
        and (b.roleuserexp is null or b.roleuserexp >= now())
        and b.usercod=:usercod and a.rolescod=:rolescod limit 1;";
        $resultados = self::obtenerRegistros(
            $sqlstr,
            array(
                "usercod" => intval($userCod),
                "rolescod" => $rolescod
            )
        );
        return count($resultados) > 0;
    }

    static public function getRolesByUsuario($userCod)
    {
        $sqlstr = "select * from roles a inner join
        roles_usuarios b on a.rolescod = b.rolescod where a.rolesest = 'ACT'
        and b.usercod=:usercod;";
        $resultados = self::obtenerRegistros(
            $sqlstr,
            array(
                "usercod" => intval($userCod)
            )
        );
        return $resultados;
    }

    static public function removeRolFromUser($userCod, $rolescod)
    {
        $sqldel = "UPDATE roles_usuarios set roleuserest='INA'
        where rolescod=:rolescod and usercod=:usercod;";
        return self::executeNonQuery(
            $sqldel,
            array("rolescod" => $rolescod, "usercod" => intval($userCod))
        );
    }

    static public function removeFeatureFromRol($fncod, $rolescod)
    {
        $sqldel = "UPDATE funciones_roles SET fnrolest = 'INA'
               WHERE fncod = :fncod AND rolescod = :rolescod;";
        return self::executeNonQuery($sqldel, array(
            "fncod" => $fncod,
            "rolescod" => $rolescod
        ));
    }

    static public function getUsuarioById($userCod)
    {
        $sqlstr = "SELECT `usercod`, `useremail`, `username`, `userfching`, `userpswdest`, `userpswdexp`, `userest`, `usertipo`
               FROM `usuario`
               WHERE `usercod` = :usercod;";
        return self::obtenerUnRegistro($sqlstr, array("usercod" => intval($userCod)));
    }

    static public function getAllRoles()
    {
        $sqlstr = "SELECT `rolescod`, `rolesdsc`, `rolesest`
               FROM `roles`
               ORDER BY `rolescod` ASC;";
        return self::obtenerRegistros($sqlstr, array());
    }

    static public function getRolById($rolescod)
    {
        $sqlstr = "SELECT `rolescod`, `rolesdsc`, `rolesest`
               FROM `roles`
               WHERE `rolescod` = :rolescod;";
        return self::obtenerUnRegistro($sqlstr, array("rolescod" => $rolescod));
    }

    static public function getRolesUsuarioConEstado($userCod)
    {
        $sqlstr = "SELECT r.rolescod, r.rolesdsc, r.rolesest,
                      ru.roleuserest, ru.roleuserfch, ru.roleuserexp
               FROM roles r
               INNER JOIN roles_usuarios ru ON r.rolescod = ru.rolescod
               WHERE ru.usercod = :usercod
               ORDER BY r.rolescod ASC;";
        return self::obtenerRegistros($sqlstr, array("usercod" => intval($userCod)));
    }

    static public function assignRolToUser($userCod, $rolescod, $roleuserest = 'ACT', $roleuserexp = '2099-12-31 23:59:59')
    {
        $sqlstr = "INSERT INTO `roles_usuarios` (`usercod`, `rolescod`, `roleuserest`, `roleuserfch`, `roleuserexp`)
               VALUES (:usercod, :rolescod, :roleuserest, NOW(), :roleuserexp)
               ON DUPLICATE KEY UPDATE
                   `roleuserest` = VALUES(`roleuserest`),
                   `roleuserfch` = NOW(),
                   `roleuserexp` = VALUES(`roleuserexp`);";

        return self::executeNonQuery($sqlstr, array(
            "usercod" => intval($userCod),
            "rolescod" => $rolescod,
            "roleuserest" => $roleuserest,
            "roleuserexp" => $roleuserexp
        ));
    }

    static public function getFuncionesRolConEstado($rolescod)
    {
        $sqlstr = "SELECT f.fncod, f.fndsc, f.fnest, f.fntyp,
                      fr.fnrolest, fr.fnexp
               FROM funciones f
               INNER JOIN funciones_roles fr ON f.fncod = fr.fncod
               WHERE fr.rolescod = :rolescod
               ORDER BY f.fntyp ASC, f.fncod ASC;";
        return self::obtenerRegistros($sqlstr, array("rolescod" => $rolescod));
    }

    static public function assignFeatureToRol($rolescod, $fncod, $fnrolest = 'ACT', $fnexp = '2099-12-31 23:59:59')
    {
        $sqlstr = "INSERT INTO `funciones_roles` (`rolescod`, `fncod`, `fnrolest`, `fnexp`)
               VALUES (:rolescod, :fncod, :fnrolest, :fnexp)
               ON DUPLICATE KEY UPDATE
                   `fnrolest` = VALUES(`fnrolest`),
                   `fnexp` = VALUES(`fnexp`);";
        return self::executeNonQuery($sqlstr, array(
            "rolescod" => $rolescod,
            "fncod" => $fncod,
            "fnrolest" => $fnrolest,
            "fnexp" => $fnexp
        ));
    }

    static public function getUnAssignedFeatures($rolescod)
    {
        $sqlstr = "SELECT f.*
               FROM funciones f
               WHERE f.fnest = 'ACT'
                 AND f.fncod NOT IN (
                     SELECT fr.fncod
                     FROM funciones_roles fr
                     WHERE fr.rolescod = :rolescod
                 )
               ORDER BY f.fntyp ASC, f.fncod ASC;";
        return self::obtenerRegistros($sqlstr, array("rolescod" => $rolescod));
    }

    static public function getUnAssignedRoles($userCod)
    {
        $sqlstr = "SELECT r.*
               FROM roles r
               WHERE r.rolesest = 'ACT'
                 AND r.rolescod NOT IN (
                     SELECT ru.rolescod
                     FROM roles_usuarios ru
                     WHERE ru.usercod = :usercod
                 )
               ORDER BY r.rolescod ASC;";
        return self::obtenerRegistros($sqlstr, array("usercod" => intval($userCod)));
    }

    private function __construct()
    {
    }

    private function __clone()
    {
    }
}