<?php

class SalesReportController extends AdminBaseController
{
    private $canView;
    private $canEdit;

    public function __construct($action)
    {
        parent::__construct($action);
        $this->admin_id = AdminAuthentication::getLoggedAdminId();
        $this->canView = $this->objPrivilege->canViewSalesReport($this->admin_id, true);
        $this->canEdit = $this->objPrivilege->canEditSalesReport($this->admin_id, true);
        $this->set("canView", $this->canView);
        $this->set("canEdit", $this->canEdit);
    }

    public function index($orderDate = '')
    {
        $this->objPrivilege->canViewSalesReport();
        $frmSearch = $this->getSearchForm($orderDate);
        $this->set('frmSearch', $frmSearch);
        $this->set('orderDate', $orderDate);
        $this->_template->render();
    }

    public function search()
    {
        $this->objPrivilege->canViewSalesReport();
        $db = FatApp::getDb();
        $orderDate = FatApp::getPostedData('orderDate');

        $srchFrm = $this->getSearchForm($orderDate);

        $post = $srchFrm->getFormDataFromArray(FatApp::getPostedData());
        $page = (empty($post['page']) || $post['page'] <= 0) ? 1 : intval($post['page']);
        $pagesize = FatApp::getConfig('CONF_ADMIN_PAGESIZE', FatUtility::VAR_INT, 10);

        $srch = Report::salesReportObject();
        $fiatSrch = $this->getFiatSrchObj();
        $usdtSrch = $this->getUsdtSrchObj();
        if (!empty($orderDate)) {
            $srch->joinTable('(' . $fiatSrch->getQuery() . ')', 'LEFT JOIN', 'op.op_invoice_number = fiatData.op_invoice_number', 'fiatData');
            $srch->joinTable('(' . $usdtSrch->getQuery() . ')', 'LEFT JOIN', 'op.op_invoice_number = usdtData.op_invoice_number', 'usdtData');
        } else {
            $srch->joinTable('(' . $fiatSrch->getQuery() . ')', 'LEFT JOIN', 'DATE(order_date_added) = fiatData.order_date', 'fiatData');
            $srch->joinTable('(' . $usdtSrch->getQuery() . ')', 'LEFT JOIN', 'DATE(order_date_added) = usdtData.order_date', 'usdtData');
        }
        $srch->addMultipleFields(['fiatSalesEarnings AS totalSalesEarnings', 'usdtSalesEarnings AS totalSalesEarningsUsdt']);
        if (empty($orderDate)) {
            $date_from = FatApp::getPostedData('date_from', FatUtility::VAR_DATE, '');
            if (!empty($date_from)) {
                $srch->addCondition('o.order_date_added', '>=', $date_from . ' 00:00:00');
            }

            $date_to = FatApp::getPostedData('date_to', FatUtility::VAR_DATE, '');
            if (!empty($date_to)) {
                $srch->addCondition('o.order_date_added', '<=', $date_to . ' 23:59:59');
            }
            $srch->addGroupBy('DATE(o.order_date_added)');
        } else {
            $this->set('orderDate', $orderDate);
            $srch->addGroupBy('op_invoice_number');
            $srch->addCondition('o.order_date_added', '>=', $orderDate . ' 00:00:00');
            $srch->addCondition('o.order_date_added', '<=', $orderDate . ' 23:59:59');
            $srch->addFld(array('op.op_invoice_number'));
        }
        $srch->addOrder('order_date', 'desc');
        $srch->setPageNumber($page);
        $srch->setPageSize($pagesize);
        $rs = $srch->getResultSet();
        $arr_listing = $db->fetchAll($rs);

        $this->set("arr_listing", $arr_listing);
        $this->set('pageCount', $srch->pages());
        $this->set('recordCount', $srch->recordCount());
        $this->set('page', $page);
        $this->set('pageSize', $pagesize);
        $this->set('postedData', $post);
        $this->_template->render(false, false);
    }

    public function export()
    {
        $this->objPrivilege->canViewSalesReport();
        $db = FatApp::getDb();
        $orderDate = FatApp::getPostedData('orderDate', FatUtility::VAR_DATE, '');
        $srchFrm = $this->getSearchForm($orderDate);
        $post = $srchFrm->getFormDataFromArray(FatApp::getPostedData());

        $srch = Report::salesReportObject();
        $fiatSrch = $this->getFiatSrchObj();
        $usdtSrch = $this->getUsdtSrchObj();
        if (!empty($orderDate)) {
            $srch->joinTable('(' . $fiatSrch->getQuery() . ')', 'LEFT JOIN', 'op.op_invoice_number = fiatData.op_invoice_number', 'fiatData');
            $srch->joinTable('(' . $usdtSrch->getQuery() . ')', 'LEFT JOIN', 'op.op_invoice_number = usdtData.op_invoice_number', 'usdtData');
        } else {
            $srch->joinTable('(' . $fiatSrch->getQuery() . ')', 'LEFT JOIN', 'DATE(order_date_added) = fiatData.order_date', 'fiatData');
            $srch->joinTable('(' . $usdtSrch->getQuery() . ')', 'LEFT JOIN', 'DATE(order_date_added) = usdtData.order_date', 'usdtData');
        }
        $srch->addMultipleFields(['fiatSalesEarnings AS totalSalesEarnings', 'usdtSalesEarnings AS totalSalesEarningsUsdt']);
        if (empty($orderDate)) {
            $date_from = FatApp::getPostedData('date_from', FatUtility::VAR_DATE, '');
            if (!empty($date_from)) {
                $srch->addCondition('o.order_date_added', '>=', $date_from . ' 00:00:00');
            }

            $date_to = FatApp::getPostedData('date_to', FatUtility::VAR_DATE, '');
            if (!empty($date_to)) {
                $srch->addCondition('o.order_date_added', '<=', $date_to . ' 23:59:59');
            }
            $srch->addGroupBy('DATE(o.order_date_added)');
        } else {
            $this->set('orderDate', $orderDate);
            $srch->addGroupBy('op_invoice_number');
            $srch->addCondition('o.order_date_added', '>=', $orderDate . ' 00:00:00');
            $srch->addCondition('o.order_date_added', '<=', $orderDate . ' 23:59:59');
            $srch->addFld(array('op.op_invoice_number'));
        }

        $srch->addOrder('order_date', 'desc');
        $srch->doNotCalculateRecords();
        $srch->doNotLimitRecords();
        $rs = $srch->getResultSet();

        $sheetData = array();
        $arr1 = array(Labels::getLabel('LBL_Sr_No', $this->adminLangId), Labels::getLabel('LBL_Date', $this->adminLangId), Labels::getLabel('LBL_No._Of_Orders', $this->adminLangId));
        $arr2 = array(Labels::getLabel('LBL_Sr_No', $this->adminLangId), Labels::getLabel('LBL_Invoice_Number', $this->adminLangId));
        $arr = array(Labels::getLabel('LBL_No._Of_Qty', $this->adminLangId), Labels::getLabel('LBL_Refund_Qty', $this->adminLangId), Labels::getLabel('LBL_Inventory_Value', $this->adminLangId), Labels::getLabel('LBL_Order_Net_Amount', $this->adminLangId), Labels::getLabel('LBL_Tax_Charged', $this->adminLangId), Labels::getLabel('LBL_Shipping_Charges', $this->adminLangId), Labels::getLabel('LBL_Refunded_Amount', $this->adminLangId), Labels::getLabel('LBL_Sales_Earnings', $this->adminLangId), Labels::getLabel('LBL_USDT_Sales_Earnings', $this->adminLangId));
        if (empty($orderDate)) {
            $arr = array_merge($arr1, $arr);
        } else {
            $arr = array_merge($arr2, $arr);
        }
        array_push($sheetData, $arr);

        $count = 1;
        while ($row = $db->fetch($rs)) {
            if (empty($orderDate)) {
                $arr1 = array($count, FatDate::format($row['order_date']), $row['totOrders']);
            } else {
                $arr1 = array($count, $row['op_invoice_number']);
            }
            $arr = array($row['totQtys'], $row['totRefundedQtys'], $row['inventoryValue'], $row['orderNetAmount'], $row['taxTotal'], $row['shippingTotal'], $row['totalRefundedAmount'], $row['totalSalesEarnings'], $row['totalSalesEarningsUsdt']);
            $arr = array_merge($arr1, $arr);
            array_push($sheetData, $arr);
            $count++;
        }

        CommonHelper::convertToCsv($sheetData, 'Sales_Report_' . date("d-M-Y") . '.csv', ',');
        exit;
    }

    private function getSearchForm($orderDate = '')
    {
        $frm = new Form('frmSalesReportSearch');
        $frm->addHiddenField('', 'page');
        $frm->addHiddenField('', 'orderDate', $orderDate);
        if (empty($orderDate)) {
            $frm->addDateField(Labels::getLabel('LBL_Date_From', $this->adminLangId), 'date_from', '', array('readonly' => 'readonly', 'class' => 'small dateTimeFld field--calender'));
            $frm->addDateField(Labels::getLabel('LBL_Date_To', $this->adminLangId), 'date_to', '', array('readonly' => 'readonly', 'class' => 'small dateTimeFld field--calender'));
            $fld_submit = $frm->addSubmitButton('', 'btn_submit', Labels::getLabel('LBL_Search', $this->adminLangId));
            $fld_cancel = $frm->addButton("", "btn_clear", Labels::getLabel('LBL_Clear_Search', $this->adminLangId), array('onclick' => 'clearSearch();'));
            $fld_submit->attachField($fld_cancel);
        }
        return $frm;
    }

    private function getFiatSrchObj()
    {
        $orderDate = FatApp::getPostedData('orderDate', FatUtility::VAR_DATE, '');
        $dateFrom = FatApp::getPostedData('date_from', FatUtility::VAR_DATE, '');
        $dateTo = FatApp::getPostedData('date_to', FatUtility::VAR_DATE, '');

        $fiatSrch = new OrderProductSearch(0, true);
        $fiatSrch->joinPaymentMethod();
        $fiatSrch->addMultipleFields(['DATE(order_date_added) AS order_date', 'SUM(op_commission_charged - op_refund_commission) AS fiatSalesEarnings']);
        $cnd = $fiatSrch->addCondition('o.order_is_paid', '=', Orders::ORDER_IS_PAID);
        $cnd->attachCondition('pmethod_code', '=', 'cashondelivery');
        $fiatSrch->addStatusCondition(unserialize(FatApp::getConfig('CONF_COMPLETED_ORDER_STATUS')));
        $fiatSrch->addDirectCondition('op_usdt_commission_charged IS NULL');
        $fiatSrch->doNotCalculateRecords();
        $fiatSrch->doNotLimitRecords();
        if (!empty($orderDate)) {
            $fiatSrch->addCondition('o.order_date_added', '>=', $orderDate . ' 00:00:00');
            $fiatSrch->addCondition('o.order_date_added', '<=', $orderDate . ' 23:59:59');
            $fiatSrch->addMultipleFields(['op_invoice_number']);
            $fiatSrch->addGroupBy('op_invoice_number');
        } else {
            if (!empty($dateFrom)) {
                $fiatSrch->addCondition('o.order_date_added', '>=', $dateFrom . ' 00:00:00');
            }
            if (!empty($dateTo)) {
                $fiatSrch->addCondition('o.order_date_added', '<=', $dateTo . ' 23:59:59');
            }
            $fiatSrch->addGroupBy('DATE(o.order_date_added)');
        }
        return $fiatSrch;
    }

    private function getUsdtSrchObj()
    {
        $orderDate = FatApp::getPostedData('orderDate', FatUtility::VAR_DATE, '');
        $dateFrom = FatApp::getPostedData('date_from', FatUtility::VAR_DATE, '');
        $dateTo = FatApp::getPostedData('date_to', FatUtility::VAR_DATE, '');

        $usdtSrch = new OrderProductSearch(0, true);
        $usdtSrch->joinPaymentMethod();
        $usdtSrch->addMultipleFields(['DATE(order_date_added) AS order_date', 'SUM(op.op_usdt_commission_charged - ifnull(op.op_usdt_refund_commission, 0)) AS usdtSalesEarnings']);
        $cnd = $usdtSrch->addCondition('o.order_is_paid', '=', Orders::ORDER_IS_PAID);
        $cnd->attachCondition('pmethod_code', '=', 'cashondelivery');
        $usdtSrch->addStatusCondition(unserialize(FatApp::getConfig('CONF_COMPLETED_ORDER_STATUS')));
        $usdtSrch->addDirectCondition('op_usdt_commission_charged IS NOT NULL');
        $usdtSrch->doNotCalculateRecords();
        $usdtSrch->doNotLimitRecords();
        if (!empty($orderDate)) {
            $usdtSrch->addCondition('o.order_date_added', '>=', $orderDate . ' 00:00:00');
            $usdtSrch->addCondition('o.order_date_added', '<=', $orderDate . ' 23:59:59');
            $usdtSrch->addMultipleFields(['op_invoice_number']);
            $usdtSrch->addGroupBy('op_invoice_number');
        } else {
            if (!empty($dateFrom)) {
                $usdtSrch->addCondition('o.order_date_added', '>=', $dateFrom . ' 00:00:00');
            }
            if (!empty($dateTo)) {
                $usdtSrch->addCondition('o.order_date_added', '<=', $dateTo . ' 23:59:59');
            }
            $usdtSrch->addGroupBy('DATE(o.order_date_added)');
        }
        return $usdtSrch;
    }
}
