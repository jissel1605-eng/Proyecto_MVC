<?php
/**
 * PHP Version 7.2
 *
 * @category Public
 * @package  Controllers
 * @author   Orlando J Betancourth <orlando.betancourth@gmail.com>
 * @license  MIT http://
 * @version  CVS:1.0.0
 * @link     http://
 */
namespace Controllers;

/**
 * Index Controller
 *
 * @category Public
 * @package  Controllers
 * @author   Orlando J Betancourth <orlando.betancourth@gmail.com>
 * @license  MIT http://
 * @link     http://
 */
class Index extends PublicController
{
    /**
     * Index run method
     *
     * @return void
     */
    public function run() :void
    {
        if (
            \Utilities\Security::isLogged()
            && \Utilities\Security::isInRol(
                \Utilities\Security::getUserId(),
                "ADMIN"
            )
        ) {
            \Utilities\Site::addLink("public/css/inicio-admin.css");
            \Views\Renderer::render("inicio-admin", array());
            return;
        }

        if (
            \Utilities\Security::isLogged()
            && \Utilities\Security::isInRol(
                \Utilities\Security::getUserId(),
                "OPERADOR"
            )
        ) {
            \Utilities\Site::addLink("public/css/inicio-operador.css");
            \Views\Renderer::render("inicio-operador", array());
            return;
        }

        if (
            \Utilities\Security::isLogged()
            && \Utilities\Security::isInRol(
                \Utilities\Security::getUserId(),
                "CLIENTE"
            )
        ) {
            \Utilities\Site::addLink("public/css/inicio-cliente.css");
            \Views\Renderer::render("inicio-cliente", array());
            return;
        }

        $viewData = array();
        \Views\Renderer::render("index", $viewData);
    }
}
?>
