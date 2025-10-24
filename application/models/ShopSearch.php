<?php

class ShopSearch extends SearchBase
{
    private $sellerOrderJoined = false;
    private $langId;
    public function __construct($langId = 0, $isActive = true, $shopSupplierDisplayStatus = true, $joinLangToAll = true)
    {
        parent::__construct(Shop::DB_TBL, 's');
        $langId = FatUtility::int($langId);
        if ($joinLangToAll) {
            $this->langId = $langId;
        }

        if ($langId > 0) {
            $this->joinTable(
                Shop::DB_TBL_LANG,
                'LEFT OUTER JOIN',
                's_l.' . Shop::DB_TBL_LANG_PREFIX . 'shop_id = s.shop_id
			AND s_l.' . Shop::DB_TBL_LANG_PREFIX . 'lang_id = ' . $langId,
                's_l'
            );
        }
        if ($isActive) {
            $this->addCondition('shop_active', '=', AppConstants::ACTIVE);
            $this->addCondition('shop_supplier_display_status', '=', AppConstants::ACTIVE);
        }
        if ($shopSupplierDisplayStatus) {
            $this->addCondition('shop_supplier_display_status', '=', AppConstants::ACTIVE);
        }
    }

    public function setDefinedCriteria($langId = 0, $isActive = true)
    {
        $this->joinShopOwner($isActive);
        $this->joinShopCountry($langId, $isActive);
        $this->joinShopState($langId, $isActive);
    }

    public function joinShopProfile()
    {
        $this->joinTable(ShopProfile::DB_TBL, 'LEFT OUTER JOIN', 'sprofile.sprofile_user_id = u.user_id', 'sprofile');
    }

    public function joinShopOwner($isActive = true)
    {
        $this->joinTable(User::DB_TBL, 'LEFT OUTER JOIN', 'shop_user_id = u.user_id', 'u');
        $this->joinTable(User::DB_TBL_CRED, 'LEFT OUTER JOIN', 'credential_user_id = u.user_id', 'u_cred');
        $this->addCondition('u.user_is_supplier', '=', AppConstants::YES);

        if ($isActive) {
            $this->addCondition('credential_active', '=', AppConstants::ACTIVE);
            $this->addCondition('credential_verified', '=', AppConstants::YES);
        }
    }

    public function joinShopCountry($langId = 0, $isActive = true)
    {
        $langId = FatUtility::int($langId);
        if ($this->langId) {
            $langId = $this->langId;
        }
        $this->joinTable(Countries::DB_TBL, 'LEFT OUTER JOIN', 's.shop_country_id = shop_country.country_id', 'shop_country');

        if ($langId) {
            $this->joinTable(Countries::DB_TBL_LANG, 'LEFT OUTER JOIN', 'shop_country.country_id = shop_country_l.countrylang_country_id AND shop_country_l.countrylang_lang_id = ' . $langId, 'shop_country_l');
        }
        if ($isActive) {
            $this->addCondition('shop_country.country_active', '=', AppConstants::ACTIVE);
        }
    }

    public function joinShopState($langId = 0, $isActive = true)
    {
        $langId = FatUtility::int($langId);
        if ($this->langId) {
            $langId = $this->langId;
        }
        $this->joinTable(States::DB_TBL, 'LEFT OUTER JOIN', 's.shop_state_id = shop_state.state_id', 'shop_state');

        if ($langId) {
            $this->joinTable(States::DB_TBL_LANG, 'LEFT OUTER JOIN', 'shop_state.state_id = shop_state_l.statelang_state_id AND shop_state_l.statelang_lang_id = ' . $langId, 'shop_state_l');
        }
        if ($isActive) {
            $this->addCondition('shop_state.state_active', '=', AppConstants::ACTIVE);
        }
    }

    public function joinSellerOrder()
    {
        $this->sellerOrderJoined = true;
        if (FatApp::getConfig('CONF_ENABLE_SELLER_SUBSCRIPTION_MODULE')) {
            $this->joinTable(Orders::DB_TBL, 'INNER JOIN', 'o.order_user_id=shop_user_id and o.order_type=' . ORDERS::ORDER_SUBSCRIPTION, 'o');
        }
    }

    public function joinSellerOrderSubscription($langId = 0)
    {
        $langId = FatUtility::int($langId);
        if ($this->langId) {
            $langId = $this->langId;
        }
        if (!$this->sellerOrderJoined) {
            trigger_error(Labels::getLabel('ERR_Seller_Subscription_Order_must_joined.', CommonHelper::getLangId()), E_USER_ERROR);
        }
        if (FatApp::getConfig('CONF_ENABLE_SELLER_SUBSCRIPTION_MODULE')) {
            $this->joinTable(OrderSubscription::DB_TBL, 'INNER JOIN', 'o.order_id = oss.ossubs_order_id ', 'oss');
            if ($langId > 0) {
                $this->joinTable(OrderSubscription::DB_TBL_LANG, 'LEFT OUTER JOIN', 'oss.ossubs_id = ossl.' . OrderSubscription::DB_TBL_LANG_PREFIX . 'ossubs_id AND ossl.' . OrderSubscription::DB_TBL_LANG_PREFIX . 'lang_id = ' . $langId, 'ossl');
                $this->joinTable(SellerPackagePlans::DB_TBL, 'INNER JOIN', 'oss.ossubs_plan_id = spack.spplan_id', 'spack');/* join to get plan package */
            }
        }
    }
    public function joinSellerSubscription($langId = 0)
    {
        $this->joinSellerOrder();
        $this->joinSellerOrderSubscription($langId);
        $this->addSubscriptionValidCondition();
    }

    public function addSubscriptionValidCondition($date = '')
    {
        if ($date == '') {
            $date = date("Y-m-d");
            $date = date("Y-m-d", strtotime($date. ' - ' . OrderSubscription::GRACE_PERIOD_DAYS . ' days'));
        }
        if (FatApp::getConfig('CONF_ENABLE_SELLER_SUBSCRIPTION_MODULE')) {
            $this->addCondition('oss.ossubs_till_date', '>=', $date);
            $this->addCondition('ossubs_status_id', 'IN ', Orders::getActiveSubscriptionStatusArr());
        }
    }



    public function applyShopFilters($data)
    {

        foreach ($data as $key => $value) {

            switch ($key) {
                case 'country':
                    if (isset($value)) {
                        if (is_numeric($value)) {
                            $country = FatUtility::int($value);
                            $this->addCondition('u.user_country_id', '=', $country);
                        } else {
                            $country = explode(",", $value);
                            $country = FatUtility::int($country);
                            $this->addCondition('u.user_country_id', 'IN', $country);
                        }
                    }
                    break;

                case 'subscription':
                    if (isset($value)) {
                        if (is_numeric($value)) {
                            $subscription = FatUtility::int($value);
                            $this->addCondition('oss.ossubs_plan_id', '=', $subscription);
                        } else {
                            $subscription = explode(",", $value);
                            $subscription = FatUtility::int($subscription);
                            $this->addCondition('oss.ossubs_plan_id', 'IN', $subscription);
                        }
                    }
                    break;
            }
        }
    }

    public function applyKeywordSearch($keyword)
    {
        $cnd = $this->addCondition("shop_name", "LIKE", '%' . $keyword . '%');
        $cnd->attachCondition("shop_identifier", "LIKE", '%' . $keyword . '%');
    }


    /* public function joinShopOwnerCountry( $langId = 0, $isActive = true ){
    $langId = FatUtility::int($langId);
    $this->joinTable( Countries::DB_TBL, 'LEFT OUTER JOIN', 'u.user_country_id = user_c.country_id', 'user_c' );

    if( $langId ){
    $this->joinTable( Countries::DB_TBL_LANG, 'LEFT OUTER JOIN', 'user_c.country_id = c_l.countrylang_country_id AND c_l.countrylang_lang_id = '.$langId, 'c_l' );
    }
    if( $isActive ){
    $this->addCondition( 'user_c.country_active', '=', AppConstants::ACTIVE );
    }
    }

    public function joinShopOwnerState( $langId = 0, $isActive = true ){
    $langId = FatUtility::int($langId);
    $this->joinTable( States::DB_TBL, 'LEFT OUTER JOIN', 'u.user_state_id = user_state.state_id', 'user_state' );

    if( $langId ){
    $this->joinTable( States::DB_TBL_LANG, 'LEFT OUTER JOIN', 'user_state.state_id = state_l.statelang_state_id AND state_l.statelang_lang_id = '.$langId, 'state_l' );
    }

    if( $isActive ){
    $this->addCondition( 'user_state.state_active', '=', AppConstants::ACTIVE );
    }
    } */

    public function joinSellerActiveSubscription($langId)
    {
        $this->joinTable(SellerPackages::DB_TBL, "INNER JOIN", 'sp.spackage_id=oss.ossubs_plan_id', 'sp');
        $this->joinTable(SellerPackagePlans::DB_TBL, "INNER JOIN", 'spp.spplan_id=oss.ossubs_plan_id', 'spp');
        $this->joinTable(SellerPackages::DB_TBL_LANG, "INNER JOIN", 'spl.spackagelang_spackage_id=spp.spplan_spackage_id AND spl.spackagelang_lang_id=' . $langId, 'spl');
        $this->addCondition("ossubslang_lang_id", "=", $langId);
        $this->addMultipleFields(array('oss.ossubs_plan_id', 'spl.spackage_name', 'sp.spackage_identifier'));
        $this->addGroupBy("oss.ossubs_plan_id");
    }

	public function addShopIdCondition($shop_id)
    {
        $shop_id = FatUtility::int($shop_id);
        if (!$shop_id) {
            trigger_error(Labels::getLabel('ERR_Shop_Id_not_Passed', $this->commonLangId), E_USER_ERROR);
        }
        $this->addCondition('shop_id', '=', $shop_id);
    }
	
    public function joinShopCountryLang($langId)
    {
        $langId = FatUtility::int($langId);
        $this->joinTable(Countries::DB_TBL_LANG, 'LEFT OUTER JOIN', 'shop_country.country_id = shop_country_l.countrylang_country_id AND shop_country_l.countrylang_lang_id = ' . $langId, 'shop_country_l');
    }	

    public function addKeywordSearch($keyword, $obj = false, $useRelevancy = true)
    {
        if (empty($keyword) || $keyword == '') {
            return;
        }

        if (false === $obj) {
            $obj = $this;
        }
        
        $keywordLength = mb_strlen($keyword);
		$cnd = $obj->addCondition('shop_name', 'like', '%' . $keyword . '%');
		$cnd->attachCondition('shop_identifier', 'like', '%' . $keyword . '%');
	

        $arr = explode(' ', $keyword);
        $arr_keywords = array();
        foreach ($arr as $value) {
            $value = trim($value);
            if (strlen($value) < 3) {
                continue;
            }
            $arr_keywords[] = $value;
        }
       
        if (count($arr_keywords) > 0) {
            if ($keywordLength <= 80) {
                foreach ($arr_keywords as $value) {
					$cnd->attachCondition('shop_identifier', 'like', '%' . $keyword . '%');
					$cnd->attachCondition('shop_name', 'like', '%' . $keyword . '%');
                }
            }
            $strKeyword = FatApp::getDb()->quoteVariable('%' . $keyword . '%');
         
        } else {
            // $cnd->attachCondition('product_tags_string', 'LIKE', '%' . $value . '%');
            $obj->addFld('0 AS keyword_relevancy');
        }
    }

}
