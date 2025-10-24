<?php

class CoingeckoSettingsController extends CoinConverterSettingsController
{

    public static function getConfigurationKeys()
    {
        return [
            'api_key' => [
                'type' => PluginSetting::TYPE_STRING,
                'required' => false,
                'label' => "Api Key",
            ]
        ];
    }

}
