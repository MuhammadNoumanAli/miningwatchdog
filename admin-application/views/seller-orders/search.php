<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php

$arr_flds = array(
    'op_invoice_number' => Labels::getLabel('LBL_INV_No', $adminLangId),
    'vendor' => Labels::getLabel('LBL_Seller', $adminLangId),
    'buyer_name' => Labels::getLabel('LBL_Customer', $adminLangId),
    'pmethod_name' => Labels::getLabel('LBL_Payment_Method', $adminLangId),
    'order_date_added' => Labels::getLabel('LBL_Date', $adminLangId),
    'order_net_amount' => Labels::getLabel('LBL_Amount', $adminLangId),
    'order_usdt_amount' => Labels::getLabel('LBL_USDT_Amount', $adminLangId),
    'op_status_id' => Labels::getLabel('LBL_Status', $adminLangId),
    'action' => '',
);


$tbl = new HtmlElement('table', array('width' => '100%', 'class' => 'table table--hovered table-responsive'));
$th = $tbl->appendElement('thead')->appendElement('tr');
foreach ($arr_flds as $val) {
    $e = $th->appendElement('th', array(), $val);
}
$sr_no = $page == 1 ? 0 : $pageSize * ($page - 1);
foreach ($vendorOrdersList as $sn => $row) { /* CommonHelper::printArray($row); */
    $sr_no++;
    $tr = $tbl->appendElement('tr');

    foreach ($arr_flds as $key => $val) {
        $td = $tr->appendElement('td');
        switch ($key) {
            case 'op_invoice_number':
                $td->appendElement('a', array('target' => '_blank', 'href' => CommonHelper::generateUrl('SellerOrders', 'view', array($row['op_id']))), $row[$key], true);
                break;
            case 'vendor':
                $td->appendElement('plaintext', array(), '<strong>' . Labels::getLabel('LBL_Seller_Name', $adminLangId) . ':  </strong>', true);
                if ($canViewUsers) {
                    $td->appendElement('a', array('href' => 'javascript:void(0)', 'onClick' => 'redirectfunc("' . CommonHelper::generateUrl('Users') . '", ' . $row['op_selprod_user_id'] . ')'), $row['op_shop_owner_name'], true);
                } else {
                    $td->appendElement('plaintext', array(), $row['op_shop_owner_name'], true);
                }
                $txt = '<br/><strong>' . Labels::getLabel('LBL_Shop', $adminLangId) . ':  </strong>' . $row['op_shop_name'];
                $txt .= '<br/><strong>' . Labels::getLabel('LBL_User_Name', $adminLangId) . ':  </strong>' . $row['op_shop_owner_username'];
                $txt .= '<br/><strong>' . Labels::getLabel('LBL_Email', $adminLangId) . ':   </strong><a href="mailto:' . $row['op_shop_owner_email'] . '">' . $row['op_shop_owner_email'] . '</a>';
                /* $txt .= '<br/><strong>'.Labels::getLabel('LBL_Phone',$adminLangId).':   </strong>'.$row['op_shop_owner_phone']; */
                $td->appendElement('plaintext', array(), $txt, true);
                break;
            case 'buyer_name':
                $td->appendElement('plaintext', array(), '<strong>' . Labels::getLabel('LBL_Name', $adminLangId) . ':  </strong>', true);
                if ($canViewUsers) {
                    $td->appendElement('a', array('href' => 'javascript:void(0)', 'onClick' => 'redirectfunc("' . CommonHelper::generateUrl('Users') . '", ' . $row['user_id'] . ')'), $row[$key], true);
                } else {
                    $td->appendElement('plaintext', array(), $row[$key], true);
                }
                $txt = '<br/><strong>' . Labels::getLabel('LBL_User_Name', $adminLangId) . ':  </strong>' . $row['buyer_username'];
                $txt .= '<br/><strong>' . Labels::getLabel('LBL_Email', $adminLangId) . ':  </strong><a href="mailto:' . $row['buyer_email'] . '">' . $row['buyer_email'] . '</a>';
                $txt .= '<br/><strong>' . Labels::getLabel('LBL_Phone', $adminLangId) . ':  </strong>' . $row['buyer_phone'];
                $td->appendElement('plaintext', array(), $txt, true);
                break;
            case 'order_net_amount':
                $amt = CommonHelper::displayMoneyFormat(CommonHelper::orderProductAmount($row, 'netamount', false, User::USER_TYPE_SELLER), true, true);
                $td->appendElement('plaintext', array(), $amt);
                break;
            case 'order_usdt_amount':
                $usdtAmount = CommonHelper::orderProductUsdtAmount($row, 'netamount', false, User::USER_TYPE_SELLER);
                if ($usdtAmount > 0) {
                    $td->appendElement('plaintext', array(), $usdtAmount);
                }
                break;
            case 'op_status_id':
                $td->appendElement('plaintext', array(), $row['orderstatus_name'], true);
                break;
            case 'order_date_added':
                $td->appendElement('plaintext', array(), FatDate::format($row[$key], true, true, FatApp::getConfig('CONF_TIMEZONE', FatUtility::VAR_STRING, date_default_timezone_get())));
                break;

            case 'pmethod_name':
                $selected_method = '';
                if ($row['order_pmethod_id']) {
                    $selected_method .= CommonHelper::displayNotApplicable($adminLangId, $row["pmethod_name"]);
                }
                if ($row['order_is_wallet_selected'] == AppConstants::YES) {
                    $selected_method .= ($selected_method != '') ? ' + ' . Labels::getLabel("LBL_Wallet", $adminLangId) : Labels::getLabel("LBL_Wallet", $adminLangId);
                }
                if ($row['order_reward_point_used'] > 0) {
                    $selected_method .= ($selected_method != '') ? ' + ' . Labels::getLabel("LBL_Rewards", $adminLangId) : Labels::getLabel("LBL_Rewards", $adminLangId);
                }
                if ($row['order_is_wallet_selected'] == AppConstants::YES && $row['order_usdt_coins'] > AppConstants::YES) {
                    $selected_method = Labels::getLabel("LBL_Crypto_Wallet", $adminLangId);
                }
                $td->appendElement('plaintext', array(), $selected_method, true);
                break;
            case 'action':
                $td->appendElement('a', array('href' => CommonHelper::generateUrl('SellerOrders', 'view', array($row['op_id'])), 'class' => 'btn btn-clean btn-sm btn-icon', 'title' => Labels::getLabel('LBL_View_Order_Detail', $adminLangId)), "<i class='far fa-eye icon'></i>", true);

                $orderObj = new Orders($row['order_id']);
                $notAllowedStatues = $orderObj->getNotAllowedOrderCancellationStatuses();
                if (!in_array($row["op_status_id"], $notAllowedStatues) && $canEdit) {
                    $td->appendElement('a', array('href' => CommonHelper::generateUrl('SellerOrders', 'CancelOrder', array($row['op_id'])), 'class' => 'btn btn-clean btn-sm btn-icon', 'title' => Labels::getLabel('LBL_Cancel_Order', $adminLangId)), "<i class='fas fa-times'></i>", true);

                    //$innerLi=$innerUl->appendElement('li');
                    //$innerLi->appendElement('a', array('href'=>'javascript:void(0)','onclick' => "cancelOrder('".$row['op_id']."')",'class'=>'button small green','title'=>Labels::getLabel('LBL_Cancel_Order',$adminLangId),'target'=>'_new'),Labels::getLabel('LBL_Cancel_Order',$adminLangId), true);
                }
                break;
            default:
                $td->appendElement('plaintext', array(), $row[$key], true);
                break;
        }
    }
}
if (count($vendorOrdersList) == 0) {
    $tbl->appendElement('tr')->appendElement('td', array('colspan' => count($arr_flds)), Labels::getLabel('LBL_No_Records_Found', $adminLangId));
}
echo $tbl->getHtml();
$postedData['page'] = $page;
echo FatUtility::createHiddenFormFromData($postedData, array(
    'name' => 'frmVendorOrderSearchPaging'
));
$pagingArr = array('pageCount' => $pageCount, 'page' => $page, 'pageSize' => $pageSize, 'recordCount' => $recordCount, 'adminLangId' => $adminLangId);
$this->includeTemplate('_partial/pagination.php', $pagingArr, false);
?>
