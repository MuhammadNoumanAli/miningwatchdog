<?php

class CryptoWalletPayController extends MyAppController
{

    public function __construct($action)
    {
        parent::__construct($action);
        $this->set('exculdeMainHeaderDiv', true);
    }

    public function charge($orderId)
    {
        if (empty($orderId)) {
            Message::addErrorMessage(Labels::getLabel('MSG_Invalid_Request', $this->siteLangId));
            CommonHelper::redirectUserReferer();
        }

        $userId = UserAuthentication::getLoggedUserId(true);
        if ($userId < 1) {
            Message::addErrorMessage(Labels::getLabel('MSG_Your_Session_seems_to_be_expired', $this->siteLangId));
            CommonHelper::redirectUserReferer();
        }

        $srch = Orders::getSearchObject();
        $srch->addCondition('order_id', '=', $orderId);
        $srch->addCondition('order_user_id', '=', $userId);
        $srch->addCondition('order_is_paid', 'IN', Orders::getUnpaidStatus());
        $srch->addCondition('order_type', '=', Orders::ORDER_PRODUCT);
        $srch->addCondition('order_usdt_coins', '>', AppConstants::NO);
        $srch->addMultipleFields(['order_id', 'order_net_amount', 'order_usdt_coins']);
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        $orderInfo = FatApp::getDb()->fetch($srch->getResultSet());
        if (empty($orderInfo)) {
            Message::addErrorMessage(Labels::getLabel('MSG_Invalid_Request', $this->siteLangId));
            CommonHelper::redirectUserReferer();
        }

        $userWalletBalance = CryptoWallet::getUserBalance($userId);
        if ($userWalletBalance < $orderInfo['order_usdt_coins']) {
            Message::addErrorMessage(Labels::getLabel('MSG_Wallet_Balance_is_insufficient', $this->siteLangId));
            CommonHelper::redirectUserReferer();
        }

        $data = [
            'ucwallet_user_id' =>  $userId,
            'ucwallet_debit' => $orderInfo['order_usdt_coins'],
            'ucwallet_comments' => sprintf(Labels::getLabel('LBL_ORDER_PLACED_%s', $this->siteLangId), "#" . $orderId),
            'ucwallet_status' => CryptoWallet::STATUS_COMPLETED,
            'ucwallet_order_id' => $orderId,
            'ucwallet_type' => CryptoWallet::TYPE_ORDER_PAYMENT
        ];
        $cryptoWallet = new CryptoWallet();
        if (!$cryptoWallet->addTransaction($data)) {
            Message::addErrorMessage($cryptoWallet->getError());
            CommonHelper::redirectUserReferer();
        }

        $orderPayment = new OrderPayment($orderId);
        $orderPayment->addOrderPayment(Labels::getLabel('LBL_User_Crypto_Wallet', $this->siteLangId), 'CW-' . time(), $orderInfo['order_net_amount'], Labels::getLabel("LBL_Received_Payment", $this->siteLangId), Labels::getLabel('LBL_Payment_From_User_Crypto_Wallet', $this->siteLangId), true, 0, $orderInfo['order_usdt_coins']);
        if (!empty($_SESSION['shopping_cart']["order_id"]) && $orderId == $_SESSION['shopping_cart']["order_id"]) {
            $cart = new Cart($userId);
            $cart->clear();
            $cart->updateUserCart();
        }
        FatApp::redirectUser(CommonHelper::generateUrl('Custom', 'paymentSuccess', [$orderId]));
    }
}
