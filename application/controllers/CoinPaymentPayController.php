<?php

require_once CONF_INSTALLATION_PATH . 'vendor/autoload.php';

class CoinPaymentPayController extends PaymentController
{

    private $keyName = "CoinPayment";

    protected function allowedCurrenciesArr()
    {
        return ['USDT', 'LTCT'];
    }

    public function charge($orderId)
    {
        if (empty($orderId)) {
            Message::addErrorMessage(Labels::getLabel('MSG_Invalid_Access', $this->siteLangId));
            CommonHelper::redirectUserReferer();
        }

        $coinCurrency = FatApp::getConfig('CONF_COINPAYMENT_COIN_CURRENCY');
        if (!in_array($coinCurrency, $this->allowedCurrenciesArr())) {
            Message::addErrorMessage(Labels::getLabel('MSG_INVALID_COIN_CURRENCY_PASSED_TO_GATEWAY', $this->siteLangId) . ' : ' . $coinCurrency);
            CommonHelper::redirectUserReferer();
        }

        $paymentSettings = $this->getPaymentSettings();
        if (
            empty($paymentSettings['public_key']) || empty($paymentSettings['private_key']) ||
            empty($paymentSettings['merchant_id']) || empty($paymentSettings['ipn_screct'])
        ) {
            Message::addErrorMessage(Labels::getLabel('MSG_INVALID_PAYMENT_GATEWAY_SETUP_ERROR', $this->siteLangId));
            CommonHelper::redirectUserReferer();
        }

        $orderPayment = new OrderPayment($orderId, $this->siteLangId);
        $orderInfo = $orderPayment->getOrderPrimaryinfo();
        if (empty($orderInfo)) {
            Message::addErrorMessage(Labels::getLabel('MSG_Invalid_Access', $this->siteLangId));
            CommonHelper::redirectUserReferer();
        }

        if ($orderInfo["order_is_paid"] != Orders::ORDER_IS_PENDING) {
            Message::addErrorMessage(Labels::getLabel('MSG_INVALID_ORDER_PAID_CANCELLED', $this->siteLangId));
            CommonHelper::redirectUserReferer();
        }

        $fields = [
            'amount' => $orderInfo["order_usdt_coins"],
            'currency1' => $coinCurrency,
            'currency2' => $coinCurrency.'.'.$orderInfo['order_usdt_token_type'],
            'buyer_email' => $orderInfo['customer_email'],
            'buyer_name' => $orderInfo['customer_name'],
            'invoice' => $orderInfo['id'],
            'ipn_url' => CommonHelper::generateFullUrl('CoinPaymentPay', 'callback'),
            'success_url' => CommonHelper::generateFullUrl('custom', 'paymentSuccess', [$orderId]),
            'cancel_url' => CommonHelper::generateFullUrl('custom', 'paymentCancel')
        ];  
        $cpsApi = new CoinpaymentsAPI($paymentSettings['private_key'], $paymentSettings['public_key'], 'json');
        try {
            $transactionResponse = $cpsApi->CreateCustomTransaction($fields);
        } catch (Exception $e) {
            Message::addErrorMessage($e->getMessage());
            CommonHelper::redirectUserReferer();
        }

        if ($transactionResponse['error'] != 'ok') {
            Message::addErrorMessage($transactionResponse['error']);
            CommonHelper::redirectUserReferer();
        }

        $cart = new Cart($orderInfo['customer_id']);
        $cart->clear();
        $cart->updateUserCart();
        FatApp::redirectUser($transactionResponse['result']['checkout_url']);
    }

    public function callback()
    {
        $filePath = CONF_UPLOADS_PATH . '/coin-payment-response.txt';
        file_put_contents($filePath, json_encode($_POST));

        $paymentSettings = $this->getPaymentSettings();
        if (
            empty($paymentSettings['public_key']) || empty($paymentSettings['private_key']) ||
            empty($paymentSettings['merchant_id']) || empty($paymentSettings['ipn_screct'])
        ) {
            return false;
        }

        if (!isset($_POST['ipn_mode']) || $_POST['ipn_mode'] != 'hmac') {
            return false;
        }

        if (!isset($_SERVER['HTTP_HMAC']) || empty($_SERVER['HTTP_HMAC'])) {
            return false;
        }

        if (!isset($_POST['merchant']) || $_POST['merchant'] != trim($paymentSettings['merchant_id'])) {
            return false;
        }

        $request = file_get_contents('php://input');
        if ($request === FALSE || empty($request)) {
            return false;
        }

        $hmac = hash_hmac("sha512", $request, trim($paymentSettings['ipn_screct']));
        if (!hash_equals($hmac, $_SERVER['HTTP_HMAC'])) {
            return false;
        }

        $coinPaymentCurrency = strtolower(FatApp::getConfig('CONF_COINPAYMENT_COIN_CURRENCY'));
        $coinCurrencyWithTokens = [$coinPaymentCurrency.'.erc20', $coinPaymentCurrency.'.bep20', $coinPaymentCurrency.'.trc20', $coinPaymentCurrency.'.prc20', $coinPaymentCurrency.'.bep2', $coinPaymentCurrency.'.sol'];
        if(!in_array(strtolower($_POST['currency2']), $coinCurrencyWithTokens)){
            return false;
        }

        if (intval($_POST['status']) >= 100) {
            $fiatCurencyAmount = 0;
            $orders = new Orders();
            $orderDetails = $orders->getOrderById($_POST['invoice']);
            if ($orderDetails['order_type'] == Orders::ORDER_PRODUCT && round($orderDetails['order_usdt_coins'], 2) == round($_POST['received_amount'], 2)) {
                $fiatCurencyAmount = $orderDetails['order_net_amount'];
            }
            $orderPayment = new OrderPayment($_POST['invoice'], $this->siteLangId);
            $orderPayment->addOrderPayment($paymentSettings["pmethod_name"], $_POST['txn_id'], $fiatCurencyAmount, Labels::getLabel("MSG_Received_Payment", $this->siteLangId), json_encode($_POST), false, 0, $_POST['received_amount']);
        }
        return true;
    }

    private function getPaymentSettings()
    {
        $paymentSetting = new PaymentSettings($this->keyName);
        return $paymentSetting->getPaymentSettings();
    }
}
