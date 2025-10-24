<?php

require_once CONF_INSTALLATION_PATH . 'vendor/autoload.php';

use PayPalCheckoutSdk\Core\PayPalHttpClient;
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use PayPalCheckoutSdk\Core\ProductionEnvironment;
use PayPalCheckoutSdk\Orders\OrdersCreateRequest;
use PayPalCheckoutSdk\Orders\OrdersCaptureRequest;
use PayPalCheckoutSdk\Orders\OrdersGetRequest;

class PaypalPayController extends PaymentController
{

    private $keyName = "Paypal";
    private $error;
    private $resp;

    protected function allowedCurrenciesArr()
    {
        return [
            "AUD", "BRL", "CAD", "CZK", "DKK", "EUR", "HKD", "HUF", "INR", "ILS", "JPY", "MYR", "MXN", "TWD", "NZD", "NOK", "PHP", "PLN", "GBP", "RUB", "SGD", "SEK", "CHF", "THB", "USD"
        ];
    }

    public function charge($orderId)
    {
        if ($orderId == '') {
            Message::addErrorMessage(Labels::getLabel('MSG_Invalid_Access', $this->siteLangId));
            CommonHelper::redirectUserReferer();
        }

        $pmObj = new PaymentSettings($this->keyName);
        if (!$paymentSettings = $pmObj->getPaymentSettings()) {
            Message::addErrorMessage($pmObj->getError());
            CommonHelper::redirectUserReferer();
        }

        $orderPaymentObj = new OrderPayment($orderId, $this->siteLangId);
        $paymentAmount = $orderPaymentObj->getOrderPaymentGatewayAmount();
        $orderInfo = $orderPaymentObj->getOrderPrimaryinfo();
        if (empty($orderInfo)) {
            Message::addErrorMessage(Labels::getLabel('MSG_Invalid_Access', $this->siteLangId));
            CommonHelper::redirectUserReferer();
        }
        if (!in_array($orderInfo["order_is_paid"], Orders::getUnpaidStatus())) {
            Message::addErrorMessage(Labels::getLabel('MSG_INVALID_ORDER_PAID_CANCELLED', $this->siteLangId));
            CommonHelper::redirectUserReferer();
        }

        $externalLibUrl = 'https://www.paypal.com/sdk/js?client-id=' . $paymentSettings['client_id'] . '&currency=' . $this->systemCurrencyCode;
        $this->set('externalLibUrl', $externalLibUrl);
        $this->set('orderInfo', $orderInfo);
        $this->set('paymentAmount', $paymentAmount);
        $this->set('exculdeMainHeaderDiv', true);
        $this->_template->render(true, false);
    }

    public function createOrder($orderId)
    {
        $request = new OrdersCreateRequest();
        $request->prefer("return=representation");
        $request->body = $this->buildRequestBody($orderId);
        if (false == $this->executeRequest($request)) {
            $errMsg = is_array($this->error) && isset($this->error['error']) ? $this->error['error'] . ' : ' . $this->error['error_description'] : $this->error;
            $errMsg = is_array($errMsg) && isset($errMsg['message']) ? $errMsg['message'] : $errMsg;
            FatUtility::dieJsonError($errMsg);
        }
        $response = $this->getResponse();
        echo json_encode($response->result, JSON_PRETTY_PRINT);
    }

    public function captureOrder($paypalOrderId)
    {
        $request = new OrdersCaptureRequest($paypalOrderId);
        if (false == $this->executeRequest($request)) {
            $errMsg = is_array($this->error) && isset($this->error['error']) ? $this->error['error'] . ' : ' . $this->error['error_description'] : $this->error;
            FatUtility::dieJsonError($errMsg);
        }
        $response = $this->getResponse();
        echo json_encode($response->result, JSON_PRETTY_PRINT);
    }

    public function callback($orderId)
    {
        $post = FatApp::getPostedData();
        $orderPaymentObj = new OrderPayment($orderId, $this->siteLangId);
        if ('COMPLETED' != $post['status']) {
            $msg = Labels::getLabel("MSG_PAYMENT_FAILED_:_{STATUS}", $this->siteLangId);
            $msg = CommonHelper::replaceStringData($msg, ['{STATUS}' => $post['status']]);
            $orderPaymentObj->addOrderPaymentComments($msg);
            FatUtility::dieJsonError($msg);
        }

        $orderInfo = $orderPaymentObj->getOrderPrimaryinfo();
        $paypalOrderId = $post['id'];
        $currencyCode = $orderInfo["order_currency_code"];
        $paymentAmount = $orderPaymentObj->getOrderPaymentGatewayAmount();
        if (false === $this->validatePaymentRequest($paypalOrderId, $orderId, $currencyCode, $paymentAmount)) {
            FatUtility::dieJsonError($this->error);
        }

        $orderPaymentObj->addOrderPayment($this->keyName, $paypalOrderId, $paymentAmount, Labels::getLabel("MSG_RECEIVED_PAYMENT", $this->siteLangId), json_encode($post));
        $json['redirecUrl'] = UrlHelper::generateUrl('custom', 'paymentSuccess', [$orderId]);
        FatUtility::dieJsonSuccess($json);
    }

    private function buildRequestBody($orderId)
    {
        $orderPaymentObj = new OrderPayment($orderId, $this->siteLangId);
        $paymentAmount = $orderPaymentObj->getOrderPaymentGatewayAmount();
        $orderInfo = $orderPaymentObj->getOrderPrimaryinfo();
        if ($orderInfo['order_type'] == Orders::ORDER_PRODUCT) {
            $orderObj = new Orders();
            $orderAddresses = $orderObj->getOrderAddresses($orderId);
            $shippingAddress = isset($orderAddresses[Orders::SHIPPING_ADDRESS_TYPE]) ? $orderAddresses[Orders::SHIPPING_ADDRESS_TYPE] : [];
            $billingAddress = isset($orderAddresses[Orders::BILLING_ADDRESS_TYPE]) ? $orderAddresses[Orders::BILLING_ADDRESS_TYPE] : [];
        }

        $request_body = $purchase_units = $pu_amount = [];
        $pu_amount["currency_code"] = $this->systemCurrencyCode;
        $pu_amount["value"] =  number_format((float)$paymentAmount, 2, '.', '');
        $purchase_units["reference_id"] = $orderId;
        $purchase_units["amount"] = $pu_amount;

        if ($orderInfo['order_type'] == Orders::ORDER_PRODUCT && !empty($shippingAddress)) {
            $purchase_units["shipping"] = [
                "address_line_1" => $shippingAddress['oua_address1'],
                "address_line_2" => $shippingAddress['oua_address2'],
                "admin_area_1" => $shippingAddress['oua_state'],
                "admin_area_2" => $shippingAddress['oua_city'],
                "postal_code" => $shippingAddress['oua_zip'],
                "country_code" => $shippingAddress['oua_country_code']
            ];
        }

        $request_body["intent"] = "CAPTURE";
        $request_body["payer"] = [
            "name" => [
                "given_name" => $orderInfo['customer_name'],
            ],
            "email_address" => $orderInfo['customer_email']
        ];

        if ($orderInfo['order_type'] == Orders::ORDER_PRODUCT && !empty($billingAddress)) {
            $request_body["payer"]['address'] = [
                "address_line_1" => $billingAddress['oua_address1'],
                "address_line_2" => $billingAddress['oua_address2'],
                "admin_area_1" => $billingAddress['oua_state'],
                "admin_area_2" => $billingAddress['oua_city'],
                "postal_code" => $billingAddress['oua_zip'],
                "country_code" => $billingAddress['oua_country_code']
            ];
        }

        $request_body["purchase_units"][] = $purchase_units;
        $request_body["application_context"] = [
            "cancel_url" => CommonHelper::getPaymentCancelPageUrl($orderId),
            "return_url" => UrlHelper::generateFullUrl($this->keyName, "callback", [$orderId])
        ];
        return $request_body;
    }

    private function executeRequest($request)
    {
        try {
            $client = $this->client();
            $this->resp = $client->execute($request);
        } catch (Exception $e) {
            $this->error = static::isJson($e->getMessage()) ? json_decode($e->getMessage(), true) : $e->getMessage();
            return false;
        } catch (\Error $e) {
            $this->error = static::isJson($e->getMessage()) ? json_decode($e->getMessage(), true) : $e->getMessage();
            return false;
        } catch (HttpException $e) {
            $this->error = static::isJson($e->getMessage()) ? json_decode($e->getMessage(), true) : $e->getMessage();
            return false;
        }
        return true;
    }

    private function client()
    {
        $pmObj = new PaymentSettings($this->keyName);
        $paymentSettings = $pmObj->getPaymentSettings();

        $transactionMode = FatApp::getConfig('CONF_TRANSACTION_MODE', FatUtility::VAR_BOOLEAN, false);
        $envoirment = (0 < $transactionMode) ? new ProductionEnvironment($paymentSettings['client_id'], $paymentSettings['secret_key']) : new SandboxEnvironment($paymentSettings['client_id'], $paymentSettings['secret_key']);
        return new PayPalHttpClient($envoirment);
    }

    private function getResponse()
    {
        return $this->resp;
    }

    private static function isJson($string): bool
    {
        json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE);
    }

    public function validatePaymentRequest($paypalOrderId, $orderId, $currencyCode, $totalAmount)
    {
        if (!empty(Orders::isExistTransactionId($paypalOrderId))) {
            $this->error = Labels::getLabel('MSG_INVALID_TXN_REQUEST._THIS_TRANSACTION_ALREADY_PROCESSED', $this->siteLangId);
            return false;
        }

        $request = new OrdersGetRequest($paypalOrderId);
        if (false === $this->executeRequest($request)) {
            return false;
        }
        $response = $this->getResponse();

        if (200 != $response->statusCode) {
            $this->error = Labels::getLabel('MSG_SOMETHING_WENT_WRONG._INVALID_RESPONSE.', $this->siteLangId);
            return false;
        }

        $result = $response->result;
        if ('COMPLETED' != $result->status || 'CAPTURE' != $result->intent) {
            $this->error = Labels::getLabel('MSG_THIS_TXN_NOT_YET_CAPTURED/_COMPLETED', $this->siteLangId);
            return false;
        }

        $purchaseUnit = isset($result->purchase_units) ? current($result->purchase_units) : [];
        $capturePayment = isset($purchaseUnit->payments->captures) ? current($purchaseUnit->payments->captures) : [];
        if (empty($capturePayment)) {
            $this->error = Labels::getLabel('MSG_SOMETHING_WENT_WRONG._INVALID_CAPTURE_RESPONSE.', $this->siteLangId);
            return false;
        }

        if ($purchaseUnit->reference_id != $orderId) {
            $this->error = Labels::getLabel('MSG_INVALID_ORDER.', $this->siteLangId);
            return false;
        }

        $paidCurrency = isset($capturePayment->amount->currency_code) ? $capturePayment->amount->currency_code : '';
        $paidAmount = isset($capturePayment->amount->value) ? $capturePayment->amount->value : [];
        $payeeEmail = $purchaseUnit->payee->email_address;

        if ($currencyCode != $paidCurrency) {
            $this->error = Labels::getLabel('MSG_INVALID_CURRENCY.', $this->siteLangId);
            return false;
        }

        if ($totalAmount != $paidAmount) {
            $this->error = Labels::getLabel('MSG_INVALID_PAID_AMOUNT.', $this->siteLangId);
            return false;
        }

        $pmObj = new PaymentSettings($this->keyName);
        $paymentSettings = $pmObj->getPaymentSettings();
        if ($paymentSettings['merchant_email'] != $payeeEmail) {
            $this->error = Labels::getLabel('MSG_INVALID_MERCHANT.', $this->siteLangId);
            return false;
        }

        return true;
    }
}
