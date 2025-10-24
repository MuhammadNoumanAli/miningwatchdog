<?php

class InnovaController extends LoggedUserController
{
    public function assetmanager()
    {
        $str = implode('/', func_get_args());
        if (substr(strtolower($str), -4) == '_php') {
            $str = substr($str, 0, -4) . '.php';
        }

        include_once CONF_THEME_PATH . 'assetmanager/' . $str;
    }
}
