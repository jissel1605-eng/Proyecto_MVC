<?php

namespace Utilities;

class Nav
{
    public static function setPublicNavContext()
    {
        $tmpNAVIGATION = Context::getContextByKey("PUBLIC_NAVIGATION");
        if ($tmpNAVIGATION === "") {
            $navigationData = self::getNavFromJson()["public"];
            $saveToSession = intval(Context::getContextByKey("DEVELOPMENT")) !== 1;
            Context::setContext("PUBLIC_NAVIGATION", $navigationData, $saveToSession);
        }
    }
    public static function setNavContext()
    {
        $tmpNAVIGATION = [];
        $userID = Security::getUserId();
        $navigationData = self::getNavFromJson()["private"];
        foreach ($navigationData as $navEntry) {
            if (Security::isAuthorized($userID, $navEntry["id"], 'MNU')) {
                $tmpNAVIGATION[] = $navEntry;
            }
        }
        Context::setContext("NAVIGATION", $tmpNAVIGATION);
    }

    public static function invalidateNavData()
    {
        Context::removeContextByKey("NAVIGATION_DATA");
        Context::removeContextByKey("NAVIGATION");
        Context::removeContextByKey("PUBLIC_NAVIGATION");
    }

    private static function getNavFromJson()
    {
        $filePath = 'nav.config.json';
        if (!file_exists($filePath)) {
            throw new \Exception(sprintf('%s does not exist', $filePath));
        }
        if (!is_readable($filePath)) {
            throw new \Exception(sprintf('%s file is not readable', $filePath));
        }

        $jsonContent = file_get_contents($filePath);
        $jsonData = json_decode($jsonContent, true);
        return $jsonData;
    }

    private function __construct()
    {
    }
    private function __clone()
    {
    }
}
