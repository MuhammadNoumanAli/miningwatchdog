<?php
require '../vendor/autoload.php';

use Google\Analytics\Data\V1beta\BetaAnalyticsDataClient;
use Google\Analytics\Data\V1beta\DateRange;
class DummyController extends AdminBaseController
{
    public function testAnalytics()
    {

        include_once(CONF_INSTALLATION_PATH . 'library/ga4/autoloader.php');
        $analytics = new Analytics();
        $statsInfo = $analytics->getVisitsByDate();
        echo "<pre>";
        print_r($statsInfo);
        exit;
        exit;


        $client = new BetaAnalyticsDataClient(['credentials' => static::getClientJson()]);

        $response = $client->runReport([
            'property' => 'properties/377029446',
            'dateRanges' => [$statsInfo],
            'metrics' => [],
            'dimensions' => [],
            'limit' => 10,
            'offset' => 0,
            'orderBys' => [],

        ]);

        foreach ($response->getRows() as $row) {
            foreach ($row->getDimensionValues() as $dimensionValue) {
                print 'Dimension Value: ' . $dimensionValue->getValue() . PHP_EOL;
            }
        }
    }
    public function index()
    {
        $srch = Product::getSearchObject($this->adminLangId);
        $cnd = $srch->addCondition('product_id', '>', '5');
        $cnd->attachCondition('mysql_func_product_brand_id', '>=', 'mysql_func_product_added_by_admin_id', 'OR', true);
        echo $srch->getQuery();
        exit;
        echo time();
        $arr1 = array('a' => '1');
        $arr2 = array('b' => '2');
        array_push($arr1, $arr2);
        var_dump($arr1);

        exit;


        echo "<br>";
        echo $colCount++;
        echo "<br>";
        echo $colCount++;
        exit;
        $arr = unserialize(FatApp::getConfig('CONF_COMPLETED_ORDER_STATUS'));
        var_dump($arr);
        exit;

        $statsObj = new Statistics();
        $data = $statsObj->getTopProducts('YEARLY');
        var_dump($data);
    }

    public function test123()
    {
        $langId = 1;
        $spreviewId = 1;
        $schObj = new SelProdReviewSearch($langId);
        $schObj->joinUser();
        $schObj->joinProducts($langId);
        $schObj->joinSellerProducts($langId);
        $schObj->addCondition('spreview_id', '=', $spreviewId);
        $schObj->addCondition('spreview_status', '!=', SelProdReview::STATUS_PENDING);
        $schObj->addMultipleFields(array('spreview_selprod_id', 'spreview_status', 'product_name', 'selprod_title', 'user_name', 'credential_email', ));
        $spreviewData = FatApp::getDb()->fetch($schObj->getResultSet());
        $productUrl = CommonHelper::generateFullUrl('Products', 'View', array($spreviewData["spreview_selprod_id"]), CONF_WEBROOT_FRONT_URL);
        echo $prodTitleAnchor = "<a href='" . $productUrl . "'>" . $spreviewData['selprod_title'] . "</a>";
        CommonHelper::printArray($prodTitleAnchor);
        die;
    }

    private static function getClientJson(): array
    {
        $authConfig = FatApp::getConfig('CONF_GOOGLE_ANALYTICS_CLIENT_JSON', FatUtility::VAR_STRING, '');
        $authConfig = json_decode($authConfig, true);
        if (!$authConfig || empty($authConfig)) {
            throw new Exception(Labels::getLabel('ERR_INVALID_GOOGLE_ANALYTICS_CLIENT_JSON.'));
        }
        return $authConfig;
    }
}
