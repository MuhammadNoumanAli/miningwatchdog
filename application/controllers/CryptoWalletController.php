<?php

class CryptoWalletController extends LoggedUserController
{

    public function __construct($action)
    {
        parent::__construct($action);
        if (!User::isBuyer() && !User::isSeller()) {
            FatUtility::exitWithErrorCode(404);
        }
    }

    public function index()
    {
        $this->set('userAvailableBalance', CryptoWallet::getUserBalance($this->user["user_id"]));
        $this->set('frmSrch', $this->getSearchForm());
        $this->set('frmRechargeWallet', $this->getRechargeWalletForm());
        $this->_template->render();
    }

    public function creditsInfo()
    {
        $this->set('userAvailableBalance', CryptoWallet::getUserBalance($this->user["user_id"]));
        $this->set('userTotalBalance', CryptoWallet::getUserBalance($this->user["user_id"], false));
        $this->set('pendingWithdrawlReqAmount', CryptoWithdrawalRequest::getUserPendingWithdrawlReqAmount($this->user["user_id"]));
        $this->_template->render(false, false);
    }

    public function search()
    {
        $page = FatApp::getPostedData('page', FatUtility::VAR_INT, 1);
        $pagesize = FatApp::getConfig('conf_page_size', FatUtility::VAR_INT, 10);
        $frm = $this->getSearchForm();
        $post = $frm->getFormDataFromArray(FatApp::getPostedData());
        $srch = CryptoWallet::getUserTransactionsObj($this->user["user_id"], $post);
        $srch->setPageNumber($page);
        $srch->setPageSize($pagesize);
        $records = FatApp::getDb()->fetchAll($srch->getResultSet(), 'ucwallet_id');
        $this->set('arrListing', $records);
        $this->set('page', $page);
        $this->set('pageCount', $srch->pages());
        $this->set('recordCount', $srch->recordCount());
        $this->set('postedData', $post);
        $this->set('statusArr', CryptoWallet::getStatusArr($this->siteLangId));
        $this->_template->render(false, false);
    }

    public function requestWithdrawal()
    {
        $frm = $this->getWithdrawalForm($this->siteLangId);
        $lastWithdrawal = CryptoWithdrawalRequest::getUserLastWithdrawalRequest($this->user["user_id"]);
        if (isset($lastWithdrawal['ucwr_request_date']) && (strtotime($lastWithdrawal["ucwr_request_date"] . "+" . FatApp::getConfig("CONF_MIN_INTERVAL_CRYPTO_WITHDRAW_REQUESTS", FatUtility::VAR_INT, 0) . " days") - time()) > 0) {
            $nextWithdrawalDate = date('d M,Y', strtotime($lastWithdrawal["ucwr_request_date"] . "+" . FatApp::getConfig("CONF_MIN_INTERVAL_CRYPTO_WITHDRAW_REQUESTS", FatUtility::VAR_INT, 0) . " days"));
            $msg = sprintf(Labels::getLabel('MSG_Withdrawal_Request_Date', $this->siteLangId), FatDate::format($lastWithdrawal["ucwr_request_date"]), FatDate::format($nextWithdrawalDate), FatApp::getConfig("CONF_MIN_INTERVAL_CRYPTO_WITHDRAW_REQUESTS"));
            FatUtility::dieJsonError($msg);
        }
        $userAvailableBalance = CryptoWallet::getUserBalance($this->user["user_id"]);
        $minimumWithdrawLimit = FatApp::getConfig("CONF_CRYPTO_MIN_WITHDRAW_LIMIT", FatUtility::VAR_INT, 0);
        if ($userAvailableBalance < $minimumWithdrawLimit) {
            $msg = sprintf(Labels::getLabel('MSG_Withdrawal_Request_Minimum_Balance_Less', $this->siteLangId), $minimumWithdrawLimit);
            FatUtility::dieJsonError($msg);
        }
        $this->set('frm', $frm);
        $json = [
            'html' => $this->_template->render(false, false, 'crypto-wallet/request-withdrawal.php', true)
        ];
        FatUtility::dieJsonSuccess($json);
    }

    public function setupRequestWithdrawal()
    {
        $this->validateWithdrawalReq();
        $data = [
            'ucwr_amount' => FatApp::getPostedData('ucwr_amount'),
            'ucwr_wallet_address' => FatApp::getPostedData('ucwr_wallet_address'),
            'ucwr_comments' => FatApp::getPostedData('ucwr_comments', FatUtility::VAR_STRING, ''),
            'ucwr_user_id' => $this->user["user_id"]
        ];
        $cryptoWithdrawalReq = new CryptoWithdrawalRequest();
        if (!$cryptoWithdrawalReq->addWithdrawalRequest($data, $this->siteLangId)) {
            FatUtility::dieJsonError($cryptoWithdrawalReq->getError());
        }
        $withdrawRequestId = $cryptoWithdrawalReq->getMainTableRecordId();

        if (!$cryptoWithdrawalReq->sendNotificationToAdmin($withdrawRequestId, $this->siteLangId)) {
            FatUtility::dieJsonError($cryptoWithdrawalReq->getError());
        }

        $notificationData = [
            'notification_record_type' => Notification::TYPE_CRYPTO_WITHDRAWAL_REQUEST,
            'notification_record_id' => $withdrawRequestId,
            'notification_user_id' => $this->user["user_id"],
            'notification_label_key' => Notification::CRYPTO_WITHDRAWL_REQUEST_NOTIFICATION,
            'notification_added_on' => date('Y-m-d H:i:s'),
        ];
        if (!Notification::saveNotifications($notificationData)) {
            FatUtility::dieJsonError(Labels::getLabel("MSG_NOTIFICATION_COULD_NOT_BE_SENT", $this->siteLangId));
        }
        FatUtility::dieJsonSuccess(Labels::getLabel('MSG_Withdraw_request_placed_successfully', $this->siteLangId));
    }

    public function setUpWalletRecharge()
    {
        $frm = $this->getRechargeWalletForm($this->siteLangId);
        $post = $frm->getFormDataFromArray(FatApp::getPostedData());
        if (false === $post) {
            FatUtility::dieJsonError(current($frm->getValidationErrors()));
        }
        if ($post['amount'] <= 0) {
            FatUtility::dieJsonError(Labels::getLabel("LBL_Recharge_amount_must_be_greater_than_Zero", $this->siteLangId));
        }

        $orderId = isset($_SESSION['crypto_wallet_recharge_cart']["order_id"]) ? $_SESSION['crypto_wallet_recharge_cart']["order_id"] : '';
        $languageRow = Language::getAttributesById($this->siteLangId);
        $orderData = [
            'order_type' => Orders::ORDER_CRYPTO_WALLET_RECHARGE,
            'order_id' => $orderId,
            'order_user_id' => $this->user["user_id"],
            'order_is_paid' => Orders::ORDER_IS_PENDING,
            'order_date_added' => date('Y-m-d H:i:s'),
            'order_language_id' => $languageRow['language_id'],
            'order_language_code' => $languageRow['language_code'],
            'order_usdt_coins' => $post['amount']
        ];
        $orderData['extra'] = [
            'oextra_order_id' => $orderId,
            'order_ip_address' => $_SERVER['REMOTE_ADDR']
        ];

        $orderData['extra']['order_forwarded_ip'] = '';
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $orderData['extra']['order_forwarded_ip'] = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $orderData['extra']['order_forwarded_ip'] = $_SERVER['HTTP_CLIENT_IP'];
        }

        $orderData['extra']['order_user_agent'] = '';
        if (isset($_SERVER['HTTP_USER_AGENT'])) {
            $orderData['extra']['order_user_agent'] = $_SERVER['HTTP_USER_AGENT'];
        }

        $orderData['extra']['order_accept_language'] = '';
        if (isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
            $orderData['extra']['order_accept_language'] = $_SERVER['HTTP_ACCEPT_LANGUAGE'];
        }

        $order = new Orders();
        if (!$order->addUpdateOrder($orderData)) {
            FatUtility::dieJsonError($order->getError());
        }
        FatUtility::dieJsonSuccess([
            'redirectUrl' => CommonHelper::generateUrl('CryptoWallet', 'recharge', [$order->getOrderId()]),
            'msg' => Labels::getLabel('MSG_Redirecting', $this->siteLangId)
        ]);
    }

    public function recharge($orderId)
    {
        if (empty($orderId) || (!empty($_SESSION['crypto_wallet_recharge_cart']["order_id"]) && $orderId != $_SESSION['crypto_wallet_recharge_cart']["order_id"])) {
            Message::addErrorMessage(Labels::getLabel('MSG_Invalid_Access', $this->siteLangId));
            CommonHelper::redirectUserReferer();
        }
        $orderInfo = $this->getOrderDetails($orderId);
        if (empty($orderInfo)) {
            Message::addErrorMessage(Labels::getLabel('MSG_Invalid_Access', $this->siteLangId));
            CommonHelper::redirectUserReferer();
        }

        $pmSrch = PaymentMethods::getSearchObject($this->siteLangId);
        $pmSrch->addCondition('pmethod_code', '=', 'CoinPayment');
        $pmSrch->addMultipleFields(['pmethod_id', 'IFNULL(pmethod_name, pmethod_identifier) as pmethod_name', 'pmethod_code', 'pmethod_description']);
        $pmSrch->doNotCalculateRecords();
        $pmSrch->setPageSize(1);
        $paymentMethod = (array) FatApp::getDb()->fetch($pmSrch->getResultSet());
        $this->set('orderInfo', $orderInfo);
        $this->set('paymentMethod', $paymentMethod);
        $this->set('isUserDashboard', false);
        $this->set('exculdeMainHeaderDiv', true);
        $this->_template->render(true, true);
    }

    public function PaymentTab($orderId, $pmethodId)
    {
        $orderInfo = $this->getOrderDetails($orderId);
        if (empty($orderInfo)) {
            FatUtility::dieJsonError(Labels::getLabel('MSG_INVALID_ORDER_PAID_CANCELLED', $this->siteLangId));
        }
        $pmSrch = PaymentMethods::getSearchObject($this->siteLangId);
        $pmSrch->addCondition('pmethod_id', '=', $pmethodId);
        $pmSrch->addMultipleFields(['pmethod_id', 'IFNULL(pmethod_name, pmethod_identifier) as pmethod_name', 'pmethod_code', 'pmethod_description']);
        $pmSrch->doNotCalculateRecords();
        $pmSrch->setPageSize(1);
        $paymentMethod = (array) FatApp::getDb()->fetch($pmSrch->getResultSet());
        if (!$paymentMethod) {
            FatUtility::dieJsonError(Labels::getLabel("MSG_Selected_Payment_method_not_found!", $this->siteLangId));
        }

        $frm = $this->getPaymentTabForm();
        $frm->fill([
            'order_id' => $orderId,
            'pmethod_id' => $pmethodId
        ]);
        $this->set('orderInfo', $orderInfo);
        $this->set('paymentMethod', $paymentMethod);
        $this->set('frm', $frm);
        FatUtility::dieJsonSuccess([
            'html' => $this->_template->render(false, false, 'crypto-wallet/payment-tab.php', true)
        ]);
    }

    public function ConfirmOrder()
    {
        $orderId = FatApp::getPostedData("order_id", FatUtility::VAR_STRING, '');
        $orderInfo = $this->getOrderDetails($orderId);
        if (empty($orderInfo)) {
            FatUtility::dieJsonError(Labels::getLabel('MSG_INVALID_ORDER_PAID_CANCELLED', $this->siteLangId));
        }

        $pmethodId = FatApp::getPostedData('pmethod_id', FatUtility::VAR_INT, 0);
        $paymentMethod = PaymentMethods::getAttributesById($pmethodId);
        if ($paymentMethod['pmethod_active'] != AppConstants::ACTIVE) {
            FatUtility::dieJsonError(Labels::getLabel('LBL_Invalid_Payment_method,_Please_contact_Webadmin.', $this->siteLangId));
        }

        $order = new Orders();
        $order->updateOrderInfo($orderId, ['order_pmethod_id' => $pmethodId]);
        FatUtility::dieJsonSuccess(Labels::getLabel('MSG_Request_Processing', $this->siteLangId));
    }

    private function validateWithdrawalReq()
    {
        $lastWithdrawal = CryptoWithdrawalRequest::getUserLastWithdrawalRequest($this->user["user_id"]);
        if (isset($lastWithdrawal['ucwr_request_date']) && (strtotime($lastWithdrawal["ucwr_request_date"] . "+" . FatApp::getConfig("CONF_MIN_INTERVAL_CRYPTO_WITHDRAW_REQUESTS", FatUtility::VAR_INT, 0) . " days") - time()) > 0) {
            $nextWithdrawalDate = date('d M,Y', strtotime($lastWithdrawal["ucwr_request_date"] . "+" . FatApp::getConfig("CONF_MIN_INTERVAL_CRYPTO_WITHDRAW_REQUESTS", FatUtility::VAR_INT, 0) . " days"));
            $msg = sprintf(Labels::getLabel('MSG_Withdrawal_Request_Date', $this->siteLangId), FatDate::format($lastWithdrawal["ucwr_request_date"]), FatDate::format($nextWithdrawalDate), FatApp::getConfig("CONF_MIN_INTERVAL_CRYPTO_WITHDRAW_REQUESTS"));
            FatUtility::dieJsonError($msg);
        }

        $userAvailableBalance = CryptoWallet::getUserBalance($this->user["user_id"]);
        $minimumWithdrawLimit = FatApp::getConfig("CONF_CRYPTO_MIN_WITHDRAW_LIMIT", FatUtility::VAR_INT, 0);
        if ($userAvailableBalance < $minimumWithdrawLimit) {
            $msg = sprintf(Labels::getLabel('MSG_Withdrawal_Request_Minimum_Balance_Less', $this->siteLangId), $minimumWithdrawLimit);
            FatUtility::dieJsonError($msg);
        }

        $frm = $this->getWithdrawalForm($this->siteLangId);
        $post = $frm->getFormDataFromArray(FatApp::getPostedData());
        if (false === $post) {
            FatUtility::dieJsonError(current($frm->getValidationErrors()));
        }

        if (($minimumWithdrawLimit > $post["ucwr_amount"])) {
            $msg = sprintf(Labels::getLabel('MSG_Your_withdrawal_request_coin_is_less_than_the_minimum_allowed_amount_of_%s', $this->siteLangId), $minimumWithdrawLimit);
            FatUtility::dieJsonError($msg);
        }

        if (($post["ucwr_amount"] > $userAvailableBalance)) {
            FatUtility::dieJsonError(Labels::getLabel('MSG_Withdrawal_Request_Greater_Than_Available_Balance', $this->siteLangId));
        }

        $maximumWithdrawLimit = FatApp::getConfig("CONF_CRYPTO_MAX_WITHDRAW_LIMIT", FatUtility::VAR_INT, 0);
        if ($maximumWithdrawLimit < $post["ucwr_amount"]) {
            $msg = sprintf(Labels::getLabel('MSG_Your_withdrawal_request_coin_is_greater_than_the_maximum_allowed_coin_of_%s', $this->siteLangId), $maximumWithdrawLimit);
            FatUtility::dieJsonError($msg);
        }
    }

    private function getOrderDetails($orderId)
    {
        $srch = Orders::getSearchObject();
        $srch->addCondition('order_id', '=', $orderId);
        $srch->addCondition('order_user_id', '=', $this->user["user_id"]);
        $srch->addCondition('order_is_paid', '=', Orders::ORDER_IS_PENDING);
        $srch->addCondition('order_type', '=', Orders::ORDER_CRYPTO_WALLET_RECHARGE);
        $srch->addMultipleFields(['order_id', 'order_usdt_coins']);
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        return (array) FatApp::getDb()->fetch($srch->getResultSet());
    }

    private function getSearchForm()
    {
        $frm = new Form('frmSearch');
        $frm->addTextBox('', 'keyword');
        $creditDebitArr = [-1 => Labels::getLabel('LBL_Both-Debit/Credit', $this->siteLangId)] + Transactions::getCreditDebitTypeArr($this->siteLangId);
        $frm->addSelectBox('', 'debit_credit_type', $creditDebitArr, -1, [], '');
        $frm->addDateField('', 'date_from', '', ['readonly' => 'readonly', 'class' => 'field--calender']);
        $frm->addDateField('', 'date_to', '', ['readonly' => 'readonly', 'class' => 'field--calender']);
        $frm->addSubmitButton('', 'btn_submit', Labels::getLabel('LBL_Search', $this->siteLangId));
        $frm->addButton('', 'btn_clear', Labels::getLabel("LBL_Clear", $this->siteLangId));
        $frm->addHiddenField('', 'page', 1);
        return $frm;
    }

    private function getWithdrawalForm()
    {
        $frm = new Form('frmWithdrawal');
        $fld = $frm->addRequiredField(Labels::getLabel('LBL_Coin_to_be_Withdrawn', $this->siteLangId), 'ucwr_amount');
        $fld->requirement->setFloat(true);
        $frm->addRequiredField(Labels::getLabel('LBL_Wallet_Address', $this->siteLangId), 'ucwr_wallet_address');
        $frm->addTextArea(Labels::getLabel('LBL_Other_Info_Instructions', $this->siteLangId), 'ucwr_comments');
        $frm->addSubmitButton('', 'btn_submit', Labels::getLabel('LBL_Request', $this->siteLangId));
        $frm->addButton('', "btn_cancel", Labels::getLabel("LBL_Cancel", $this->siteLangId));
        return $frm;
    }

    private function getRechargeWalletForm()
    {
        $frm = new Form('frmRechargeWallet');
        $frm->addFloatField('', 'amount');
        $frm->addSubmitButton('', 'btn_submit', Labels::getLabel('LBL_Add', $this->siteLangId));
        return $frm;
    }

    private function getPaymentTabForm()
    {
        $frm = new Form('frmPaymentTabForm');
        $frm->addHiddenField('', 'order_id');
        $frm->addHiddenField('', 'pmethod_id');
        $frm->addSubmitButton('', 'btn_submit', Labels::getLabel('LBL_Confirm_Payment', $this->siteLangId));
        return $frm;
    }
}
