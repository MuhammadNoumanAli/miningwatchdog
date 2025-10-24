<?php

abstract class PaymentController extends MyAppController
{

    abstract protected function allowedCurrenciesArr();

    abstract public function charge($orderId);

    protected $systemCurrencyCode;
    protected $systemCurrencyId;

    public function __construct($action)
    {
        parent::__construct($action);

        $currency = Currency::getDefault();
        if (empty($currency)) {
            throw new Exception("Default Currency not set");
        }

        $this->systemCurrencyId = $currency['currency_id'];
        $this->systemCurrencyCode = strtoupper($currency['currency_code']);

        if (!is_array($this->allowedCurrenciesArr())) {
            trigger_error('Invalid currency format', E_USER_ERROR);
        }

        $controllerName = get_class($this);
        $arr = explode('-', FatUtility::camel2dashed($controllerName));
        array_pop($arr);
        $urlController = implode('-', $arr);
        $controllerName = ucfirst(FatUtility::dashed2Camel($urlController));
        if (strtolower($controllerName) != 'coinpaymentpay' && !in_array($this->systemCurrencyCode, $this->allowedCurrenciesArr())) {
            Message::addErrorMessage(Labels::getLabel('MSG_INVALID_ORDER_CURRENCY_PASSED_TO_GATEWAY', $this->siteLangId));
            CommonHelper::redirectUserReferer();
        }
    }

}
