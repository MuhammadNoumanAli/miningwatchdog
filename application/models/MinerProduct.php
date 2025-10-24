<?php
class MinerProduct extends FatModel
{

    public const BASE_URL = 'https://miningwatchdog.com/api';
    public const MINING_WATCHDOG_URL = 'https://miningwatchdog.com';


    public static function import()
    {
        $page = FatApp::getConfig('CONF_IMPORT_PRODUCTS_PAGE_COUNT', FatUtility::VAR_INT, 0);
        $productData = static::fetchProducts($page);
        if (!isset($productData['data']['data']) || count($productData['data']['data']) < 1) {
            return false;
        }

        $db = FatApp::getDb();
        $brandArr = Brand::getListing(CommonHelper::getLangId());
        $catData = ProductCategory::getIdByidentifier('ASIC');
        $categoryId = !empty($catData) ? $catData['prodcat_id'] : static::saveCategory('ASIC');
        $taxCatData = Tax::getTaxCatByidentifier('electronics');
        $taxCatId = !empty($taxCatData) ? $taxCatData['taxcat_id'] : static::saveTaxCategory('electronics');
        $products = $productData['data']['data'];

        foreach ($products as $product) {
            if (empty($product['name'])) {
                continue;
            }
            $db->startTransaction();

            $brandId = 0;
            if (!empty($product['s_manufacturer'])) {
                $brandId = (int) array_search(strtolower($product['s_manufacturer']), array_map('strtolower', $brandArr));
                if ($brandId < 1) {
                    $brandData = Brand::getIdByName($product['s_manufacturer'], CommonHelper::getLangId());
                    $brandId = !empty($brandData) ? $brandData['brand_id'] : static::saveBrand($product['s_manufacturer']);
                }
                if ($brandId > 0) {
                    $brandArr[$brandId] = $product['s_manufacturer'];
                }
            }

            $product['brand_id'] = $brandId;
            $productId = static::saveProductData($product);
            if ($productId < 1) {
                $db->rollbackTransaction();
                continue;
            }
            $productObj = new Product($productId);

            if (!static::saveProductLangData($productId, $product['name'], $product['full_description'])) {
                $db->rollbackTransaction();
                continue;
            }

            if (!$productObj->saveProductCategory($categoryId)) {
                $db->rollbackTransaction();
                continue;
            }

            if (!$productObj->saveProductTax($taxCatId)) {
                $db->rollbackTransaction();
                continue;
            }

            if (!$productObj->saveProductSellerShipping(0, 0, 0)) {
                $db->rollbackTransaction();
                continue;
            }

            if (!static::saveProductSpecifics($productId)) {
                $db->rollbackTransaction();
                continue;
            }

            if (!empty($product['image'])) {
                static::saveProductImage($productId, $product['image']);
            }

            static::saveSpecification($productId, $product);
            static::saveAlgorithmsData($productId, $product);
            static::saveProfitabiltyData($productId, $product['id']);
            static::saveGraphData($productId, $product['id']);
            Tag::updateProductTagString($productId);
            Product::updateMinPrices($productId);
            $db->commitTransaction();
        }

        if (count($products) == 100) {
            $record = new TableRecord('tbl_configurations');
            $record->setFldValue('conf_val', $page + 1);
            $record->update(['smt' => 'conf_name = ?', 'vals' => ['CONF_IMPORT_PRODUCTS_PAGE_COUNT']]);
        }
        return true;
    }

    /**
     * Fetch Products
     * 
     * @param int $page
     */
    public static function fetchProducts($page)
    {
        $url = static::BASE_URL . '/asics?page=' . ($page + 1);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        curl_close($ch);
        return json_decode($result, true);
    }

    /**
     * Save Brand
     * 
     * @param string $brandName
     * @return int
     */
    public static function saveBrand(string $brandName): int
    {
        $brand = new Brand();
        $brand->assignValues([
            'brand_identifier' => $brandName,
            'brand_active' => AppConstants::YES,
            'brand_status' => AppConstants::YES
        ]);
        if (!$brand->save()) {
            return 0;
        }
        $brandId = $brand->getMainTableRecordId();
        $langId = CommonHelper::getLangId();
        $data = [
            'brandlang_brand_id' => $brandId,
            'brandlang_lang_id' => $langId,
            'brand_name' => $brandName
        ];
        (new Brand($brandId))->updateLangData($langId, $data);
        return $brandId;
    }

    /**
     * Save Product Data
     * 
     * @param array $data
     * @return int
     */
    public static function saveProductData(array $data): int
    {
        $productData = [
            'product_identifier' => $data['slug'],
            'product_type' => Product::PRODUCT_TYPE_PHYSICAL,
            'product_brand_id' => $data['brand_id'],
            'product_min_selling_price' => 1,
            'product_active' => AppConstants::YES,
            'product_approved' => AppConstants::YES,
            'product_model' => $data['model'],
            'product_miner_id' => $data['id'],
            'product_daily_profit' => isset($data['what_to_mine_profit_data']) ? $data['what_to_mine_profit_data'] : '',
            'product_sync_on' => date('Y-m-d H:i:s')
        ];
        $product = new Product();
        if (!$product->saveProductData($productData)) {
            return 0;
        }
        return $product->getMainTableRecordId();
    }

    /**
     * Save Product Lang Data
     * 
     * @param int $productId
     * @param string $productName
     * @param string $productDesc
     * @return bool
     */
    public static function saveProductLangData(int $productId, string $productName, string $productDesc): bool
    {
        $langId = CommonHelper::getLangId();
        $data = [
            'productlang_product_id' => $productId,
            'productlang_lang_id' => $langId,
            'product_name' => $productName,
            'product_description' => html_entity_decode($productDesc)
        ];
        $product = new Product($productId);
        if (!$product->updateLangData($langId, $data)) {
            return false;
        }
        return true;
    }

    /**
     * Save Product Category
     * 
     * @param string $categoryName
     * @return int
     */
    public static function saveCategory(string $categoryName): int
    {
        $data = [
            'prodcat_id' => AppConstants::NO,
            'prodcat_identifier' => $categoryName,
            'prodcat_parent' => AppConstants::NO,
            'prodcat_active' => AppConstants::YES,
            'prodcat_status' => AppConstants::YES
        ];
        $data['prodcat_name'][CommonHelper::getLangId()] = $categoryName;
        $category = new ProductCategory();
        if (!$category->saveCategoryData($data)) {
            return 0;
        }
        $categoryId = $category->getMainTableRecordId();
        (new ProductCategory($categoryId))->updateCatCode();
        return $categoryId;
    }

    /**
     * Save Tax Category
     * 
     * @param string $taxCatName
     * @return int
     */
    public static function saveTaxCategory(string $taxCatName): int
    {
        $data = [
            'taxcat_id' => AppConstants::NO,
            'taxcat_identifier' => $taxCatName,
            'taxcat_code' => $taxCatName,
            'taxcat_parent' => AppConstants::NO,
            'taxcat_plugin_id' => AppConstants::NO,
            'taxcat_active' => AppConstants::YES,
            'taxcat_deleted' => AppConstants::NO,
            'taxcat_last_updated' => date('Y-m-d H:i:s')
        ];
        $taxCat = new Tax();
        if (!$taxCat->addUpdateData($data)) {
            return 0;
        }
        return $taxCat->getMainTableRecordId();
    }

    /**
     * Save Product Specifics Data
     * 
     * @param int $productId
     * @return bool
     */
    public static function saveProductSpecifics(int $productId): bool
    {
        $prodSpecificsData = [
            'ps_product_id' => $productId,
            'product_warranty' => 0
        ];
        $productSpecifics = new ProductSpecifics();
        $productSpecifics->assignValues($prodSpecificsData);
        if (!$productSpecifics->save()) {
            return false;
        }
        return true;
    }

    /**
     * Save Product Image 
     * 
     * @param int $productId
     * @param string $productImage
     * @return bool
     */
    public static function saveProductImage(int $productId, string $productImage): bool
    {
        $imageData = explode('/', $productImage);
        $data = [
            'afile_type' => AttachedFile::FILETYPE_PRODUCT_IMAGE,
            'afile_record_id' => $productId,
            'afile_physical_path' => static::MINING_WATCHDOG_URL . '/' . $productImage,
            'afile_name' => $imageData[1]
        ];
        $record = new TableRecord(AttachedFile::DB_TBL_TEMP);
        $record->assignValues($data);
        $record->addNew();
        return true;
    }

    /**
     * Save Product Specifications 
     * 
     * @param int $productId
     * @param array $product
     * @return bool
     */
    public static function saveSpecification(int $productId, array $product): bool
    {
        $query = "INSERT INTO " . ProdSpecification::DB_TBL . " (prodspec_product_id) VALUES ";
        $query .= "('" . $productId . "'), ";
        $query .= "('" . $productId . "'), ";
        $query .= "('" . $productId . "'), ";
        $query .= "('" . $productId . "'), ";
        $query .= "('" . $productId . "'), ";
        $query .= "('" . $productId . "'), ";
        $query .= "('" . $productId . "'), ";
        $query .= "('" . $productId . "'), ";
        $query .= "('" . $productId . "'), ";
        $query .= "('" . $productId . "'), ";
        $query .= "('" . $productId . "'), ";
        $query .= "('" . $productId . "'), ";
        $query .= "('" . $productId . "'), ";
		$query .= "('" . $productId . "'), ";
        $query .= "('" . $productId . "') ";
        FatApp::getDb()->query($query);

        $firstInsertId = FatApp::getDb()->getInsertId();

        $query = "INSERT INTO " . ProdSpecification::DB_TBL_LANG . " (prodspeclang_prodspec_id, prodspec_name, prodspeclang_lang_id, prodspec_value, prodspec_group) VALUES ";
        $query .= "('" . $firstInsertId . "', 'Manufacturer', '" . CommonHelper::getLangId() . "', '" . $product['s_manufacturer'] . "', '" . $product['s_manufacturer'] . "'), ";
        $query .= "('" . ($firstInsertId + 1) . "', 'Model', '" . CommonHelper::getLangId() . "', '" . $product['s_model'] . "', '" . $product['s_model'] . "'), ";
        $query .= "('" . ($firstInsertId + 2) . "', 'Release', '" . CommonHelper::getLangId() . "', '" . $product['s_release'] . "', '" . $product['s_release'] . "'), ";
        $query .= "('" . ($firstInsertId + 3) . "', 'Size', '" . CommonHelper::getLangId() . "', '" . $product['s_size'] . "', '" . $product['s_size'] . "'), ";
        $query .= "('" . ($firstInsertId + 4) . "', 'Weight', '" . CommonHelper::getLangId() . "', '" . $product['s_weight'] . "', '" . $product['s_weight'] . "'), ";
        $query .= "('" . ($firstInsertId + 5) . "', 'Noise', '" . CommonHelper::getLangId() . "', '" . $product['s_noise'] . "', '" . $product['s_noise'] . "'), ";
        $query .= "('" . ($firstInsertId + 6) . "', 'Fans', '" . CommonHelper::getLangId() . "', '" . $product['s_fans'] . "', '" . $product['s_fans'] . "'), ";
        $query .= "('" . ($firstInsertId + 7) . "', 'Power', '" . CommonHelper::getLangId() . "', '" . $product['s_power'] . "', '" . $product['s_power'] . "'), ";
        $query .= "('" . ($firstInsertId + 8) . "', 'Voltage', '" . CommonHelper::getLangId() . "', '" . $product['s_voltage'] . "', '" . $product['s_voltage'] . "'), ";
        $query .= "('" . ($firstInsertId + 9) . "', 'Interface', '" . CommonHelper::getLangId() . "', '" . $product['s_interface'] . "', '" . $product['s_interface'] . "'), ";
        $query .= "('" . ($firstInsertId + 10) . "', 'Temperature', '" . CommonHelper::getLangId() . "', '" . $product['s_temperature'] . "', '" . $product['s_temperature'] . "'), ";
        $query .= "('" . ($firstInsertId + 11) . "', 'Humidity', '" . CommonHelper::getLangId() . "', '" . $product['s_humidity'] . "', '" . $product['s_humidity'] . "')";
        if (!empty($product['top_coin']['coin_name'])) {
            $query .= ", ('" . ($firstInsertId + 12) . "', 'Top Coin', '" . CommonHelper::getLangId() . "', '" . $product['top_coin']['coin_name'] . "', '" . $product['top_coin']['coin_name'] . "')";
        }
		if (!empty($product['gtin'])) {
            $query .= ", ('" . ($firstInsertId + 13) . "', 'GTIN', '" . CommonHelper::getLangId() . "', '" . $product['gtin'] . "', '" . $product['gtin'] . "')";
        }
		if (!empty($product['mpn'])) {
            $query .= ", ('" . ($firstInsertId + 14) . "', 'MPN', '" . CommonHelper::getLangId() . "', '" . $product['mpn'] . "', '" . $product['mpn'] . "')";
        }
        FatApp::getDb()->query($query);

        return true;
    }

    /**
     * Save Product Algorithms Data 
     * 
     * @param int $productId
     * @param array $product
     * @return bool
     */
    public static function saveAlgorithmsData(int $productId, array $product): bool
    {
        $data = [
            'pma_product_id' => $productId,
            'pma_name' => $product['a_name'],
            'pma_hashrate' => $product['a_hashrate'],
            'pma_consumption' => $product['a_consumption'],
            'pma_efficiency' => $product['a_efficiency'],
        ];
        $record = new TableRecord(Product::DB_PRODUCT_MINER_ALGORITHMS);
        $record->assignValues($data);
        $record->addNew();
        return true;
    }

    /**
     * Save Product Profitabilty Data 
     * 
     * @param int $productId
     * @param int $minerId
     * @param array $minerData
     * @return bool
     */
    public static function saveProfitabiltyData(int $productId, int $minerId, array $minerData = []): bool
    {
        $response = !empty($minerData) ? $minerData : static::fetchProfitabiltyData($minerId);

        $query = "INSERT INTO " . Product::DB_PRODUCT_MINER_PROFITABILITY . " (pmp_product_id, pmp_name, pmp_per_day, pmp_per_month, pmp_per_year) VALUES ";
        if (isset($response['data']['income']) && !empty($response['data']['income'])) {
            $incomeDay = str_replace(',', '', $response['data']['income']['income_day']);
            $incomeMonth = str_replace(',', '', $response['data']['income']['income_month']);
            $incomeYear = str_replace(',', '', $response['data']['income']['income_year']);
            $query .= "('" . $productId . "', 'Income', '" . $incomeDay . "', '" . $incomeMonth . "', '" . $incomeYear . "'), ";
        }

        if (isset($response['data']['cost']) && !empty($response['data']['cost'])) {
            $costDay = str_replace(',', '', $response['data']['cost']['cost_day']);
            $costMonth = str_replace(',', '', $response['data']['cost']['cost_month']);
            $costYear = str_replace(',', '', $response['data']['cost']['cost_year']);
            $query .= "('" . $productId . "', 'Electricity', '" . $costDay . "', '" . $costMonth . "', '" . $costYear . "'), ";
        }

        if (isset($response['data']['profit']) && !empty($response['data']['profit'])) {
            $profitDay = str_replace(',', '', $response['data']['profit']['profit_day']);
            $profitMonth = str_replace(',', '', $response['data']['profit']['profit_month']);
            $profitYear = str_replace(',', '', $response['data']['profit']['profit_year']);
            $query .= "('" . $productId . "', 'Profit', '" . $profitDay . "', '" . $profitMonth . "', '" . $profitYear . "')";
        }

        FatApp::getDb()->query($query);
        return true;
    }

    /**
     * Save Product Graph Data 
     * 
     * @param int $productId
     * @param int $minerId
     * @param int $isUpdate
     * @return bool
     */
    public static function saveGraphData(int $productId, int $minerId, int $isUpdate = 0): bool
    {
        $response = static::fetchGraphData($minerId, $isUpdate);
        if (!empty($response['data']['graph'])) {
            $query = "INSERT INTO " . Product::DB_PRODUCT_MINER_GRAPH . " (pmg_product_id, pmg_graph_id, pmg_profit, pmg_date) VALUES ";
            foreach ($response['data']['graph'] as $key => $value) {
                $pmgProfit = floor($value['graph_profit'] * 100) / 100;
                $pmgDate = date('Y-m-d', strtotime($value['created_at']));
                $query .= "('" . $productId . "', '" . $value['id'] . "', '" . $pmgProfit . "', '" . $pmgDate . "')";
                if ($key !== count($response['data']['graph']) - 1) {
                    $query .= ", ";
                }
            }
            FatApp::getDb()->query($query);
        }
        return true;
    }

    /**
     * Fetch Product Profitabilty Data
     * 
     * @param int $minerId 
     */
    public static function fetchProfitabiltyData(int $minerId)
    {
        $url = static::BASE_URL . '/asic/profitabilty/' . $minerId;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        curl_close($ch);
        return json_decode($result, true);
    }

    /**
     * Fetch Product Graph Data
     * 
     * @param int $minerId 
     * @param int $isUpdate 
     */
    public static function fetchGraphData(int $minerId, int $isUpdate)
    {
        $url = static::BASE_URL . '/asic/detail/' . $minerId;
        if ($isUpdate == AppConstants::YES) {
            $url .= '?date=' . date('Y-m-d');
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        curl_close($ch);
        return json_decode($result, true);
    }

    public static function updateProducts()
    {
        $fetchRecordCount = 50;
        $syncPageNumber = FatApp::getConfig('CONF_MINER_UPDATE_SYNC_PAGE', FatUtility::VAR_INT, 0);
        $syncPageNumber = $syncPageNumber + 1;
        $srch = new SearchBase(Product::DB_TBL, 'prod');
        $srch->addCondition('product_miner_id', '>', 0);
        $srch->addMultipleFields(['product_id', 'product_miner_id']);
        $srch->doNotCalculateRecords();
        $srch->setPageSize($fetchRecordCount);
        $srch->setPageNumber($syncPageNumber); 
        $srch->addOrder('product_id', 'asc'); 	
        $records = FatApp::getDb()->fetchAll($srch->getResultSet(), 'product_id');
        if (empty($records)) {
            $record = new TableRecord('tbl_configurations');
            $record->setFldValue('conf_val', 0);
            $record->update(['smt' => 'conf_name = ?', 'vals' => ['CONF_MINER_UPDATE_SYNC_PAGE']]);
            return true;
        }

        $srch = new SearchBase(Product::DB_PRODUCT_SPECIFICATION, 'prodSpec');
        $srch->addDirectCondition('prodspec_product_id IN (' . implode(',', array_keys($records)) . ')');
        $srch->doNotCalculateRecords();
        $prodSpecData = FatApp::getDb()->fetchAll($srch->getResultSet(), 'prodspec_id');
        if (!empty($prodSpecData)) {
            FatApp::getDb()->query("Delete from " . Product::DB_PRODUCT_SPECIFICATION . " where prodspec_product_id IN(" . implode(',', array_keys($records)) . ")");
            FatApp::getDb()->query("Delete from " . Product::DB_PRODUCT_LANG_SPECIFICATION . " where prodspeclang_prodspec_id IN(" . implode(',', array_keys($prodSpecData)) . ")");
        }

        FatApp::getDb()->query("Delete from " . Product::DB_PRODUCT_MINER_PROFITABILITY . " where pmp_product_id IN(" . implode(',', array_keys($records)) . ")");
        FatApp::getDb()->query("Delete from " . Product::DB_PRODUCT_MINER_GRAPH . " where pmg_product_id IN(" . implode(',', array_keys($records)) . ") And pmg_date ='" . date('Y-m-d') . "'");

        foreach ($records as $row) {
            $minerData = static::fetchProfitabiltyData($row['product_miner_id']);
            if (isset($minerData['data']['miners']) && !empty($minerData['data']['miners'])) {
                $productDailyProfit = '0';
                if(isset($minerData['data']['profit']['profit_day']) & !empty($minerData['data']['profit']['profit_day'])){
					$productDailyProfit = str_replace(',', '', $minerData['data']['profit']['profit_day']);
 				    $productDailyProfit = round($productDailyProfit, 2);
				}
                $productData = [
                    'product_model' => $minerData['data']['miners']['model'],
                    'product_daily_profit' => '$'.$productDailyProfit,
                    'product_sync_on' => date('Y-m-d H:i:s')
                ];
                $product = new Product($row['product_id']);
                $product->assignValues($productData);
                $product->save();

                $productLangData = [
                    'productlang_product_id' => $row['product_id'],
                    'product_name' => $minerData['data']['miners']['name'],
                    'product_description' => html_entity_decode($minerData['data']['miners']['full_description'])
                ];
                $product->updateLangData(CommonHelper::getLangId(), $productLangData);

                $algorithmData = [
                    'pma_name' => $minerData['data']['miners']['a_name'],
                    'pma_hashrate' => $minerData['data']['miners']['a_hashrate'],
                    'pma_consumption' => $minerData['data']['miners']['a_consumption'],
                    'pma_efficiency' => $minerData['data']['miners']['a_efficiency'],
                ];
                $whereCondition = ['smt' => 'pma_product_id = ?', 'vals' => [$row['product_id']]];
                FatApp::getDb()->updateFromArray(Product::DB_PRODUCT_MINER_ALGORITHMS, $algorithmData, $whereCondition);

                static::saveSpecification($row['product_id'], $minerData['data']['miners']);
                static::saveProfitabiltyData($row['product_id'], $minerData['data']['miners']['id'], $minerData);
                static::saveGraphData($row['product_id'], $minerData['data']['miners']['id'], AppConstants::YES);
            }
        }

        if(count($records) != $fetchRecordCount){
            $syncPageNumber = 0;
        }
        $record = new TableRecord('tbl_configurations');
        $record->setFldValue('conf_val', $syncPageNumber);
        $record->update(['smt' => 'conf_name = ?', 'vals' => ['CONF_MINER_UPDATE_SYNC_PAGE']]);
        return true;
    }
}
