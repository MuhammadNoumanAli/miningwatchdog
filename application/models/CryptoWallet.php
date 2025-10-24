<?php

class CryptoWallet extends MyAppModel
{

    public const DB_TBL = 'tbl_user_crypto_wallet';
    public const DB_TBL_PREFIX = 'ucwallet_';
    public const STATUS_PENDING = 0;
    public const STATUS_COMPLETED = 1;
    public const STATUS_DECLINED = 2;
    public const TYPE_LOADED_MONEY_TO_WALLET = 1;
    public const TYPE_MONEY_WITHDRAWN = 2;
    public const TYPE_MONEY_WITHDRAWL_REFUND = 3;
    public const TYPE_ORDER_PAYMENT = 4;
    public const TYPE_ORDER_REFUND = 5;
    public const TYPE_ORDER_SHIPPING = 6;
    public const TYPE_PRODUCT_SALE = 7;
    public const TYPE_PRODUCT_SALE_ADMIN_COMMISSION = 8;
    public const CREDIT_TYPE = 1;
    public const DEBIT_TYPE = 2;

    /**
     * Initialize Crypto Wallet
     * 
     * @param int $ucwalletId
     */
    public function __construct($ucwalletId = 0)
    {
        parent::__construct(static::DB_TBL, static::DB_TBL_PREFIX . 'id', $ucwalletId);
    }

    /**
     * Get Search Object
     * 
     * @return SearchBase
     */
    public static function getSearchObject(): SearchBase
    {
        $srch = new SearchBase(static::DB_TBL, 'ucwallet');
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
            static::STATUS_PENDING => Labels::getLabel('LBL_TRANSACTION_PENDING', $langId),
            static::STATUS_COMPLETED => Labels::getLabel('LBL_TRANSACTION_COMPLETED', $langId),
            static::STATUS_DECLINED => Labels::getLabel('LBL_TRANSACTION_DECLINED', $langId)
        ];
    }

    /**
     * getCreditDebitTypeArr
     * 
     * @param int $langId
     * @return array
     */
    public static function getCreditDebitTypeArr(int $langId): array
    {
        return [
            static::CREDIT_TYPE => Labels::getLabel('LBL_Credit', $langId),
            static::DEBIT_TYPE => Labels::getLabel('LBL_Debit', $langId)
        ];
    }

    /**
     * getUserBalance
     * 
     * @param int $userId
     * @param bool $excludePendingWidrawReq
     * @return float
     */
    public static function getUserBalance(int $userId, bool $excludePendingWidrawReq = true): float
    {
        $srch = new SearchBase(static::DB_TBL, 'ucwallet');
        $srch->addCondition('ucwallet_user_id', '=', $userId);
        $srch->addCondition('ucwallet_status', '=', static::STATUS_COMPLETED);
        $srch->addMultipleFields(['SUM(ucwallet_credit - ucwallet_debit) as userBalance']);
        $srch->addGroupBy('ucwallet_user_id');
        $srch->doNotCalculateRecords();
        $srch->doNotLimitRecords();
        if (!$row = FatApp::getDb()->fetch($srch->getResultSet())) {
            return 0;
        }
        if ($excludePendingWidrawReq == false) {
            return $row["userBalance"];
        }

        $pendingWithdrawlReqAmount = CryptoWithdrawalRequest::getUserPendingWithdrawlReqAmount($userId);
        return $row["userBalance"] - $pendingWithdrawlReqAmount;
    }

    /**
     * Add Transaction
     * 
     * @param array $data     
     * @return bool
     */
    public function addTransaction(array $data): bool
    {
        $userId = FatUtility::int($data['ucwallet_user_id']);
        if ($userId < 1) {
            $this->error = Labels::getLabel('MSG_INVALID_REQUEST', $this->commonLangId);
            return false;
        }

        $data['ucwallet_date'] = date('Y-m-d H:i:s');
        $this->assignValues($data);
        if (!$this->save()) {
            return false;
        }
        return true;
    }

    /**
     * Get User Transactions Object
     * 
     * @param int $userId
     * @param array $post
     * @return SearchBase
     */
    public static function getUserTransactionsObj(int $userId, array $post): SearchBase
    {
        $srch = static::getSearchObject();
        $srch->addCondition('ucwallet.ucwallet_user_id', '=', $userId);
        if (!empty($post['keyword'])) {
            $cond = $srch->addCondition('ucwallet.ucwallet_order_id', 'like', '%' . $post['keyword'] . '%');
            $cond->attachCondition('ucwallet.ucwallet_op_id', 'like', '%' . $post['keyword'] . '%', 'OR');
            $cond->attachCondition('ucwallet.ucwallet_comments', 'like', '%' . $post['keyword'] . '%', 'OR');
            $cond->attachCondition('concat("TN-" ,lpad(ucwallet.`ucwallet_id`,7,0))', 'like', '%' . $post['keyword'] . '%', 'OR', true);
        }
        if (!empty($post['date_from'])) {
            $cond = $srch->addCondition('ucwallet.ucwallet_date', '>=', $post['date_from']);
        }
        if (!empty($post['date_to'])) {
            $cond = $srch->addCondition('ucwallet.ucwallet_date', '<=', $post['date_to'], 'and', true);
        }
        if (isset($post['debit_credit_type']) && $post['debit_credit_type'] == static::CREDIT_TYPE) {
            $srch->addCondition('ucwallet.ucwallet_credit', '>', '0');
            $srch->addCondition('ucwallet.ucwallet_debit', '=', '0');
        }
        if (isset($post['debit_credit_type']) && $post['debit_credit_type'] == static::DEBIT_TYPE) {
            $srch->addCondition('ucwallet.ucwallet_debit', '>', '0');
            $srch->addCondition('ucwallet.ucwallet_credit', '=', '0');
        }
        $srch->addMultipleFields(['ucwallet_id', 'ucwallet_date', 'ucwallet_credit', 'ucwallet_debit', 'ucwallet_comments', 'ucwallet_status']);
        $srch->addOrder('ucwallet_id', 'DESC');
        return $srch;
    }

    /**
     * getDataBywithdrawlId
     * 
     * @param int $withdrawalId
     * @return array
     */
    public static function getDataBywithdrawlId(int $withdrawalId): array
    {
        $srch = static::getSearchObject();
        $srch->addCondition('ucwallet_withdrawal_id', '=', $withdrawalId);
        $srch->addMultipleFields(['ucwallet_user_id', 'ucwallet_debit', 'ucwallet_withdrawal_id']);
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        return (array) FatApp::getDb()->fetch($srch->getResultSet());
    }

    /**
     * Send Txn Notification To User
     * 
     * @param int $txnId
     * @param int $langId
     * @return bool
     */
    public static function sendTxnNotification(int $txnId, int $langId): bool
    {
        $srch = static::getSearchObject();
        $srch->joinTable(User::DB_TBL, 'LEFT OUTER JOIN', 'ucwallet_user_id = tu.user_id', 'tu');
        $srch->joinTable(User::DB_TBL_CRED, 'LEFT OUTER JOIN', 'tc.credential_user_id = tu.user_id', 'tc');
        $srch->addCondition('ucwallet_id', '=', $txnId);
        $srch->addMultipleFields(['ucwallet_id', 'ucwallet_credit', 'ucwallet_debit', 'ucwallet_comments', 'user_name', 'credential_email']);
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        $data = (array) FatApp::getDb()->fetch($srch->getResultSet());
        if (empty($data)) {
            return false;
        }

        $vars = [
            '{user_name}' => $data["user_name"],
            '{txn_id}' => static::formatTransactionNumber($data["ucwallet_id"]),
            '{txn_type}' => ($data["ucwallet_credit"] > 0) ? Labels::getLabel('LBL_credited', $langId) : Labels::getLabel('LBL_debited', $langId),
            '{txn_amount}' => ($data["ucwallet_credit"] > 0) ? $data["ucwallet_credit"] : $data["ucwallet_debit"],
            '{txn_comments}' => static::formatTransactionComments($data["ucwallet_comments"])
        ];
        EmailHandler::sendMailTpl($data["credential_email"], "crypto_wallet_credited_debited", $langId, $vars);
        return true;
    }

    /**
     * getUsersBalance
     * 
     * @param array $userIds
     * @param bool $excludePendingWidrawReq
     * @return array
     */
    public static function getUsersBalance(array $userIds): array
    {
        $srch = new SearchBase(static::DB_TBL, 'ucwallet');
        $srch->addDirectCondition('ucwallet_user_id IN (' . implode(',', array_unique($userIds)) . ')');
        $srch->addCondition('ucwallet_status', '=', static::STATUS_COMPLETED);
        $srch->addMultipleFields(['ucwallet_user_id', 'SUM(ucwallet_credit - ucwallet_debit) as userBalance']);
        $srch->addGroupBy('ucwallet_user_id');
        $srch->doNotCalculateRecords();
        $srch->doNotLimitRecords();
        return FatApp::getDb()->fetchAll($srch->getResultSet(), 'ucwallet_user_id');
    }

    /**
     * formatTransactionNumber
     * 
     * @param int $txnId
     * @return string
     */
    public static function formatTransactionNumber(int $txnId): string
    {
        $newValue = str_pad($txnId, 7, '0', STR_PAD_LEFT);
        $newValue = "TN" . "-" . $newValue;
        return $newValue;
    }

    /**
     * formatTransactionComments
     * 
     * @param string $txnComments
     * @return string
     */
    public static function formatTransactionComments(string $txnComments): string
    {
        $strComments = $txnComments;
        $strComments = preg_replace('/<\/?a[^>]*>/', '', $strComments);
        return $strComments;
    }
}
