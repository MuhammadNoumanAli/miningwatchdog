<?php

class Service extends MyAppModel
{
    public const DB_TBL = 'tbl_seller_products';
    public const DB_TBL_PREFIX = 'selprod_';
    
    private $userId = 0;
    private $id = 0;

    public function __construct($userId, $id = 0)
    {
        $this->userId = Fatutility::int($userId);
        $this->id = Fatutility::int($id);
    }

    public function validateSubscriptionInventoryCount($langId)
    {
        $sellerProductObj = new SellerProduct();

        if (!$sellerProductObj->validateSubscriptionInventoryCount($this->userId, $langId)) {
            $this->error = $sellerProductObj->getError();
            return false;
        }
        return true;
    }
}
