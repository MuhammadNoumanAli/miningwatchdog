<?php

use Symfony\Component\Config\Definition\BooleanNode;
use Twilio\Rest\Api\V2010\Account\ApplicationContext;

class SellerProductSpecification extends MyAppModel
{
    public const DB_TBL = 'tbl_seller_product_specifications';
    public const DB_TBL_PREFIX = 'selprodspec_';

    public const DB_TBL_LANG = 'tbl_seller_product_specifications_lang';
    public const DB_TBL_LANG_PREFIX = 'selprodspeclang_';

    public function __construct($id = 0)
    {
        parent::__construct(static::DB_TBL, static::DB_TBL_PREFIX . 'id', $id);
    }

    public function addUpdateSpecification(int $selProdId, array $specNames, array $specValues, int $isAutoCompleteData = 0, int $prodSpecId = 0): bool
    {
        $db = FatApp::getDb();
        $db->startTransaction();
        if ($this->mainTableRecordId < 1) {
            $data = [
                'selprodspec_selprod_id' => $selProdId,
                'selprodspec_prod_specification_id' => $prodSpecId
            ];
            $this->assignValues($data);
            if (!$this->save()) {
                $db->rollbackTransaction();
                return false;
            }
        }

        $languages = Language::getAllNames();
        foreach ($languages as $langkey => $langName) {
            if (!empty($specNames[$langkey])) {
                $langData = [
                    'selprodspeclang_selprodspec_id' => $this->mainTableRecordId,
                    'selprodspeclang_lang_id' => $langkey,
                    'selprodspec_name' => $specNames[$langkey],
                    'selprodspec_value' => $specValues[$langkey]
                ];
                if (!$this->updateLangData($langkey, $langData)) {
                    $db->rollbackTransaction();
                    return false;
                }
            } else if ($isAutoCompleteData) {
                $translateLangobj = new TranslateLangData(static::DB_TBL_LANG);
                if (false === $translateLangobj->updateTranslatedData($this->mainTableRecordId, 0, $langkey)) {
                    $this->error = $translateLangobj->getError();
                    $db->rollbackTransaction();
                    return false;
                }
            }
        }
        $db->commitTransaction();
        return true;
    }

    public function getData(int $selProdId, int $langId = 0): array
    {
        $srch = new SearchBase(static::DB_TBL, 'ss');
        $srch->joinTable(static::DB_TBL_LANG, 'LEFT JOIN', 'selprodspeclang_selprodspec_id = selprodspec_id', 'sslang');
        $srch->addCondition('selprodspec_selprod_id', '=', $selProdId);
        $srch->doNotCalculateRecords();
        if ($langId > 0) {
            $srch->addCondition('selprodspeclang_lang_id', '=', $langId);
        }
        if ($this->mainTableRecordId > 0) {
            $srch->addCondition('selprodspec_id', '=', $this->mainTableRecordId);
            return FatApp::getDb()->fetchAll($srch->getResultSet(), 'selprodspeclang_lang_id');
        }
        return FatApp::getDb()->fetchAll($srch->getResultSet());
    }

    public static function getDataByProdSpecificationId(int $prodSpecId): array
    {
        $srch = new SearchBase(static::DB_TBL, 'ss');
        $srch->joinTable(SellerProduct::DB_TBL, 'INNER JOIN', 'selprodspec_selprod_id = selprod_id', 'sp');
        $srch->addCondition('selprodspec_prod_specification_id', '=', $prodSpecId);
        $srch->addCondition('selprod_specification_updated', '=', AppConstants::NO);
        $srch->addMultipleFields(['selprodspec_id', 'selprod_id']);
        $srch->doNotCalculateRecords();
        return FatApp::getDb()->fetchAll($srch->getResultSet());
    }
}
