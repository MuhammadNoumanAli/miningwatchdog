<?php

class CryptoWithdrawalRequest extends MyAppModel
{

    public const DB_TBL = 'tbl_user_crypto_withdrawal_requests';
    public const DB_TBL_PREFIX = 'ucwr_';
    public const STATUS_PENDING = 0;
    public const STATUS_APPROVED = 1;
    public const STATUS_DECLINED = 2;

    /**
     * Initialize Crypto Withdrawal Request
     * 
     * @param int $ucwrId
     */
    public function __construct($ucwrId = 0)
    {
        parent::__construct(static::DB_TBL, static::DB_TBL_PREFIX . 'id', $ucwrId);
    }

    /**
     * Get Search Object
     * 
     * @return SearchBase
     */
    public static function getSearchObject(): SearchBase
    {
        $srch = new SearchBase(static::DB_TBL, 'ucwr');
        return $srch;
    }

    /**
     * getStatusArr
     * 
     * @param int $langId
     * @return array
     */
    public static function getStatusArr(int $langId): array
    {
        return [
            static::STATUS_PENDING => Labels::getLabel('LBL_Pending', $langId),
            static::STATUS_APPROVED => Labels::getLabel('LBL_Approved', $langId),
            static::STATUS_DECLINED => Labels::getLabel('LBL_Declined', $langId)
        ];
    }

    /**
     * getUserPendingWithdrawlReqAmount
     * 
     * @param int $userId
     * @return float
     */
    public static function getUserPendingWithdrawlReqAmount(int $userId): float
    {
        $srch = static::getSearchObject();
        $srch->addCondition('ucwr_user_id', '=', $userId);
        $srch->addCondition('ucwr_status', '=', static::STATUS_PENDING);
        $srch->addMultipleFields(['SUM(ucwr_amount) as withdrawal_amount']);
        $srch->addGroupBy('ucwr_user_id');
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        if (!$row = FatApp::getDb()->fetch($srch->getResultSet())) {
            return 0;
        }
        return $row["withdrawal_amount"];
    }

    /**
     * Get User Last Withdrawal Request
     * 
     * @param int $userId
     * @return array
     */
    public static function getUserLastWithdrawalRequest(int $userId): array
    {
        $srch = static::getSearchObject();
        $srch->addCondition('ucwr_user_id', '=', $userId);
        $srch->addMultipleFields(['ucwr_request_date']);
        $srch->addOrder('ucwr_request_date', 'desc');
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        return (array) FatApp::getDb()->fetch($srch->getResultSet());
    }

    /**
     * Get User Last Withdrawal Request
     * 
     * @param array $data
     * @param int $langId
     * @return bool
     */
    public function addWithdrawalRequest(array $data, int $langId): bool
    {
        FatApp::getDb()->startTransaction();
        $data['ucwr_request_date'] = date('Y-m-d H:i:s');
        $this->assignValues($data);
        if (!$this->save()) {
            FatApp::getDb()->rollbackTransaction();
            return false;
        }

        $withdrawRequestId = $this->getMainTableRecordId();
        $formattedRequestValue = static::formatTransactionNumber($withdrawRequestId);
        $txnData = [
            'ucwallet_user_id' => $data['ucwr_user_id'],
            'ucwallet_debit' => $data['ucwr_amount'],
            'ucwallet_status' => CryptoWallet::STATUS_PENDING,
            'ucwallet_comments' => Labels::getLabel('LBL_Funds_Withdrawn', $langId) . '. ' . Labels::getLabel('LBL_Request_ID', $langId) . ' ' . $formattedRequestValue,
            'ucwallet_withdrawal_id' => $withdrawRequestId,
            'ucwallet_type' => CryptoWallet::TYPE_MONEY_WITHDRAWN
        ];
        $cryptoWallet = new CryptoWallet();
        if (!$cryptoWallet->addTransaction($txnData)) {
            FatApp::getDb()->rollbackTransaction();
            return false;
        }
        if (!FatApp::getDb()->commitTransaction()) {
            FatApp::getDb()->rollbackTransaction();
            $this->error = FatApp::getDb()->getError();
            return false;
        }
        return true;
    }

    /**
     * Send Withdrawal Request Notification
     * 
     * @param int $requestId
     * @param int $langId
     * @return bool
     */
    public function sendNotificationToAdmin(int $requestId, int $langId): bool
    {
        $srch = static::getTransactionsSrchObj(['request_id' => $requestId]);
        $srch->addMultipleFields(['ucwr_amount', 'ucwr_comments', 'ucwr_status', 'user_name']);
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        $withdrawalRequest = (array) FatApp::getDb()->fetch($srch->getResultSet());
        if (empty($withdrawalRequest)) {
            $this->error = Labels::getLabel('LBL_Invalid_Withdrawal_Request', $langId);
            return false;
        }

        $tpl = new FatTemplate('', '');
        $vars = [
            '{user_name}' => $withdrawalRequest['user_name'],
            '{request_id}' => static::formatTransactionNumber($requestId),
            '{request_amount}' => $withdrawalRequest['ucwr_amount'],
            '{request_Information}' => $withdrawalRequest['ucwr_comments'],
        ];
        EmailHandler::sendMailTpl(FatApp::getConfig('CONF_SITE_OWNER_EMAIL'), "crypto_withdrawal_request_admin", $langId, $vars);
        return true;
    }

    /**
     * getTransactionsSrchObj
     * 
     * @param array $post
     * @return SearchBase
     */
    public static function getTransactionsSrchObj(array $post): SearchBase
    {
        $srch = static::getSearchObject();
        $srch->joinTable(User::DB_TBL, 'LEFT OUTER JOIN', 'ucwr.ucwr_user_id = tu.user_id', 'tu');
        $srch->joinTable(User::DB_TBL_CRED, 'LEFT OUTER JOIN', 'tc.credential_user_id = tu.user_id', 'tc');
        $srch->addCondition('tc.credential_active', '=', AppConstants::ACTIVE);
        $srch->addCondition('tc.credential_verified', '=', AppConstants::YES);
        if (!empty($post['keyword'])) {
            $cond = $srch->addCondition('credential_username', 'like', '%' . $post['keyword'] . '%');
            $cond->attachCondition('user_name', 'like', '%' . $post['keyword'] . '%', 'OR');
            $cond->attachCondition('credential_email', 'like', '%' . $post['keyword'] . '%', 'OR');
        }
        if (isset($post['minprice']) && $post['minprice'] > 0) {
            $srch->addCondition('ucwr.ucwr_amount', '>=', $post['minprice']);
        }
        if (isset($post['maxprice']) && $post['maxprice'] > 0) {
            $srch->addCondition('ucwr.ucwr_amount', '<=', $post['maxprice']);
        }
        if (isset($post['status']) && $post['status'] >= 0) {
            $srch->addCondition('ucwr.ucwr_status', '=', $post['status']);
        }
        if (!empty($post['date_from'])) {
            $srch->addCondition('ucwr.ucwr_request_date', '>=', $post['date_from'] . ' 00:00:00');
        }
        if (!empty($post['date_to'])) {
            $srch->addCondition('ucwr.ucwr_request_date', '<=', $post['date_to'] . ' 23:59:59');
        }
        if (isset($post['request_id']) && $post['request_id'] > 0) {
            $srch->addCondition('ucwr.ucwr_id', '=', $post['request_id']);
        }
        return $srch;
    }

    /**
     * Update Status  Withdrawal Request
     * 
     * @param array $post
     * @param int $langId
     * @return bool
     */
    public function updateStatus(array $post, int $langId): bool
    {
        $existingStatus = static::getAttributesById($this->mainTableRecordId, 'ucwr_status');
        if ($existingStatus != static::STATUS_PENDING) {
            $this->error = Labels::getLabel('LBL_Status_is_already_Approved_or_Declined!', $langId);
            return false;
        }
        if (!in_array($post['ucwr_status'], [static::STATUS_APPROVED, static::STATUS_DECLINED])) {
            $this->error = Labels::getLabel('LBL_Invalid_Status_Request', $langId);
            return false;
        }

        FatApp::getDb()->startTransaction();
        $assignFields = [
            'ucwr_status' => $post['ucwr_status'],
            'ucwr_admin_comment' => $post['ucwr_admin_comment']
        ];
        if (!FatApp::getDb()->updateFromArray(static::DB_TBL, $assignFields, ['smt' => 'ucwr_id=?', 'vals' => [$this->mainTableRecordId]])) {
            $this->error = FatApp::getDb()->getError();
            FatApp::getDb()->rollbackTransaction();
            return false;
        }

        $where = ['smt' => 'ucwallet_withdrawal_id=?', 'vals' => [$this->mainTableRecordId]];
        if (!FatApp::getDb()->updateFromArray(CryptoWallet::DB_TBL, ['ucwallet_status' => CryptoWallet::STATUS_COMPLETED], $where)) {
            $this->error = FatApp::getDb()->getError();
            FatApp::getDb()->rollbackTransaction();
            return false;
        }

        if ($post['ucwr_status'] == static::STATUS_DECLINED) {
            $data = CryptoWallet::getDataBywithdrawlId($this->mainTableRecordId);
            $formattedRequestValue = static::formatTransactionNumber($this->mainTableRecordId);
            $txnArr = [
                'ucwallet_user_id' => $data["ucwallet_user_id"],
                'ucwallet_credit' => $data["ucwallet_debit"],
                'ucwallet_status' => CryptoWallet::STATUS_COMPLETED,
                'ucwallet_withdrawal_id' => $data["ucwallet_withdrawal_id"],
                'ucwallet_type' => CryptoWallet::TYPE_MONEY_WITHDRAWL_REFUND,
                'ucwallet_comments' => sprintf(Labels::getLabel('MSG_Withdrawal_Request_Declined_Amount_Refunded', $langId), $formattedRequestValue)
            ];
            $cryptoWallet = new CryptoWallet();
            if (!$cryptoWallet->addTransaction($txnArr)) {
                $this->error = $cryptoWallet->getError();
                FatApp::getDb()->rollbackTransaction();
                return false;
            }
        }

        if (!FatApp::getDb()->commitTransaction()) {
            $this->error = FatApp::getDb()->getError();
            FatApp::getDb()->rollbackTransaction();
            return false;
        }
        $this->sendStatusUpdateNotification($langId);
        return true;
    }

    /**
     * Send Withdrawal Request Status Update Notification
     * 
     * @param int $langId
     * @return bool
     */
    public function sendStatusUpdateNotification(int $langId): bool
    {
        $srch = static::getTransactionsSrchObj(['request_id' => $this->mainTableRecordId]);
        $srch->addMultipleFields(['ucwr_id', 'ucwr_amount', 'ucwr_status', 'user_name', 'credential_email as user_email']);
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        $withdrawalRequest = (array) FatApp::getDb()->fetch($srch->getResultSet());
        if (empty($withdrawalRequest)) {
            $this->error = Labels::getLabel('LBL_Invalid_Withdrawal_Request', $langId);
            return false;
        }

        $statusArr = static::getStatusArr($langId);
        $tpl = new FatTemplate('', '');
        $vars = [
            '{user_name}' => $withdrawalRequest['user_name'],
            '{request_id}' => static::formatTransactionNumber($withdrawalRequest['ucwr_id']),
            '{request_amount}' => $withdrawalRequest['ucwr_amount'],
            '{request_status}' => $statusArr[$withdrawalRequest['ucwr_status']],
        ];
        EmailHandler::sendMailTpl($withdrawalRequest['user_email'], "crypto_withdrawal_request_approved_declined", $langId, $vars);
        return true;
    }

    /**
     * formatTransactionNumber
     * 
     * @param int $withdrawRequestId
     * @return string
     */
    public static function formatTransactionNumber(int $withdrawRequestId): string
    {
        return '#' . str_pad($withdrawRequestId, 6, '0', STR_PAD_LEFT);
    }

}
