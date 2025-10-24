<?php

class CryptoPriceConverter extends FatModel
{

    /**
     * getUsdtCoinPrice
     *      
     * @param bool $fromSession
     * @return float
     */
    public static function getUsdtCoinPrice(bool $fromSession = true): float
    {
        $defaultPlugin = FatApp::getConfig('CONF_DEFAULT_PLUGIN_' . Plugin::TYPE_CRYPTO_PRICE_CONVERTER, FatUtility::VAR_INT, 0);
        $pluginKey = Plugin::getAttributesById($defaultPlugin, 'plugin_code');
        if (1 > Plugin::isActive($pluginKey)) {
            return 0;
        }

        $usdtSessionTimeSecond = FatApp::getConfig('CONF_USDT_SESSION_TIME_SECOND', FatUtility::VAR_INT, 300);
        if ($fromSession == true && isset($_SESSION['usdt_coin_price_created']) && (time() - $_SESSION['usdt_coin_price_created'] <= $usdtSessionTimeSecond)) {
            return $_SESSION['usdt_coin_price'];
        }

        require_once CONF_PLUGIN_DIR . '/crypto-coin-converter/' . $pluginKey . '.php';
        $cryptoConverter = new $pluginKey();
        $usdtCoinPrice = $cryptoConverter->getUsdtCoinPrice();
        $_SESSION['usdt_coin_price'] = $usdtCoinPrice;
        $_SESSION['usdt_coin_price_created'] = time();
        return $usdtCoinPrice;
    }

    /**
     * convertToUsdtCoin
     * 
     * @param float $usdtCoinPrice
     * @param float $amount
     * @param bool $includeTransactionFee
     * @return float
     */
    public static function convertToUsdtCoin(float $usdtCoinPrice, float $amount, bool $includeTransactionFee = false): float
    {
        if ($usdtCoinPrice == 0) {
            return $usdtCoinPrice;
        }
        $totalAmount = $amount / $usdtCoinPrice;

        if ($includeTransactionFee == true) {
            $pmObj = new PaymentSettings('CoinPayment');
            $paymentSettings = $pmObj->getPaymentSettings();
            if (isset($paymentSettings['transaction_fee']) && $paymentSettings['transaction_fee'] > 0) {
                $totalAmount =  $totalAmount + ($totalAmount * $paymentSettings['transaction_fee']) / 100;
            }
        }
        return number_format($totalAmount, 8, '.', '');
    }
}
