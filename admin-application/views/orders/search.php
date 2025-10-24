<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php

$arr_flds = array(
    'listserial' => '',
    'order_id' => Labels::getLabel('LBL_Order_ID', $adminLangId),
    'buyer_user_name' => Labels::getLabel('LBL_Customer_Name', $adminLangId),
    'pmethod_name' => Labels::getLabel('LBL_Payment_Method', $adminLangId),
    'order_date_added' => Labels::getLabel('LBL_Order_Date', $adminLangId),
    'order_net_amount' => Labels::getLabel('LBL_Amount', $adminLangId),
    'order_usdt_amount' => Labels::getLabel('LBL_USDT_Amount', $adminLangId),
    'order_is_paid' => Labels::getLabel('LBL_Payment_Status', $adminLangId),
    'action' => Labels::getLabel('LBL_Action', $adminLangId),
);
if ($deletedOrders) {
    unset($arr_flds['order_is_paid']);
}
$tbl = new HtmlElement('table', array('width' => '100%', 'class' => 'table table--hovered table-responsive'));
$th = $tbl->appendElement('thead')->appendElement('tr');
foreach ($arr_flds as $val) {
    $e = $th->appendElement('th', array(), $val);
}
$sr_no = $page == 1 ? 0 : $pageSize * ($page - 1);
foreach ($ordersList as $sn => $row) {
    $sr_no++;
    $tr = $tbl->appendElement('tr');

    foreach ($arr_flds as $key => $val) {
        $td = $tr->appendElement('td');
        switch ($key) {
            case 'listserial':
                $td->appendElement('plaintext', array(), $sr_no);
                break;
            case 'order_id':
                $td->appendElement('a', array('target' => '_blank', 'href' => CommonHelper::generateUrl('Orders', 'view', array($row[$key]))), $row[$key], true);
                break;
            case 'buyer_user_name':
                if ($canViewUsers) {
                    $td->appendElement('a', array('href' => 'javascript:void(0)', 'onClick' => 'redirectfunc("' . CommonHelper::generateUrl('Users') . '", ' . $row['user_id'] . ')'), $row[$key], true);
                } else {
                    $td->appendElement('plaintext', array(), $row[$key], true);
                }
                $td->appendElement('plaintext', array(), '<br/>' . $row['buyer_email'], true);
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
            case 'order_net_amount':
                $orderAmount = CommonHelper::displayMoneyFormat($row['order_net_amount'], true, true);
                $td->appendElement('plaintext', array(), $orderAmount);
                break;
            case 'order_usdt_amount':
                if ($row['order_usdt_coins'] > 0) {
                    $td->appendElement('plaintext', array(), $row['order_usdt_coins']);
                }
                break;
            case 'order_date_added':
                $td->appendElement('plaintext', array(), FatDate::format(
                    $row[$key],
                    true,
                    true,
                    FatApp::getConfig('CONF_TIMEZONE', FatUtility::VAR_STRING, date_default_timezone_get())
                ));
                break;
            case 'order_is_paid':
                $cls = 'label-info';
                switch ($row[$key]) {
                    case Orders::ORDER_IS_PENDING:
                        $cls = 'label-info';
                        break;
                    case Orders::ORDER_IS_PAID:
                        $cls = 'label-success';
                        break;
                    case Orders::ORDER_IS_CANCELLED:
                        $cls = 'label-danger';
                        break;
                }

                $value = Orders::getOrderPaymentStatusArr($adminLangId)[$row[$key]];
                if ('' != $row['pmethod_name'] && 'CashOnDelivery' == $row['pmethod_code']) {
                    $value .= ' (' . $row['pmethod_name'] . ' )';
                }

                $td->appendElement('span', array('class' => 'label ' . $cls), $value);
                break;
            case 'action':
                $ul = $td->appendElement("ul", array("class" => "actions actions--centered"));

                $li = $ul->appendElement("li", array('class' => 'droplink'));
                $li->appendElement('a', array('href' => 'javascript:void(0)', 'class' => 'button small green', 'title' => Labels::getLabel('LBL_Edit', $adminLangId)), '<i class="ion-android-more-horizontal icon"></i>', true);
                $innerDiv = $li->appendElement('div', array('class' => 'dropwrap'));
                $innerUl = $innerDiv->appendElement('ul', array('class' => 'linksvertical'));

                $innerLi = $innerUl->appendElement('li');
                $innerLi->appendElement('a', array('href' => CommonHelper::generateUrl('Orders', 'view', array($row['order_id'])), 'class' => 'button small green redirect--js', 'title' => Labels::getLabel('LBL_View_Order_Detail', $adminLangId)), Labels::getLabel('LBL_View_Order_Detail', $adminLangId), true);


                if (!$row['order_deleted'] && $canViewSellerOrders) {
                    $innerLi = $innerUl->appendElement('li');
                    $innerLi->appendElement('a', array('href' => CommonHelper::generateUrl('SellerOrders', 'index', array($row['order_id'])), 'class' => 'button small green redirect--js', 'title' => Labels::getLabel('LBL_View_seller_Order', $adminLangId), 'target' => '_new'), Labels::getLabel('LBL_View_seller_Order', $adminLangId), true);
                }
                if (!$row['order_deleted'] && $canEdit) {
                    if ($row['order_is_paid'] == Orders::ORDER_IS_PAID) {
                        $innerLi = $innerUl->appendElement('li');
                        $innerLi->appendElement('a', array('href' => 'javascript:void(0)', 'onclick' => "cancelOrder('" . $row['order_id'] . "')", 'class' => 'button small green', 'title' => Labels::getLabel('LBL_Cancel_Order', $adminLangId), 'target' => '_new'), Labels::getLabel('LBL_Cancel_Order', $adminLangId), true);
                    }
                    $twoDaysAfter = date('Y-m-d H:i:s', strtotime($row['order_date_added'] . ' + 2 days'));
                    if ($row['order_is_paid'] == Orders::ORDER_IS_PENDING && $twoDaysAfter < date('Y-m-d')) {
                        $innerLi = $innerUl->appendElement('li');
                        $innerLi->appendElement('a', array('href' => 'javascript:void(0)', 'onclick' => "deleteOrder('" . $row['order_id'] . "')", 'class' => 'button small green', 'title' => Labels::getLabel('LBL_Delete_Order', $adminLangId), 'target' => '_new'), Labels::getLabel('LBL_Delete_Order', $adminLangId), true);
                    }
                }
                break;
            default:
                $td->appendElement('plaintext', array(), $row[$key], true);
                break;
        }
    }
}
if (count($ordersList) == 0) {
    $tbl->appendElement('tr')->appendElement('td', array('colspan' => count($arr_flds)), Labels::getLabel('LBL_No_Records_Found', $adminLangId));
}
echo $tbl->getHtml();
$postedData['page'] = $page;
echo FatUtility::createHiddenFormFromData($postedData, array(
    'name' => 'frmOrderSearchPaging'
));
$pagingArr = array('pageCount' => $pageCount, 'page' => $page, 'pageSize' => $pageSize, 'recordCount' => $recordCount, 'adminLangId' => $adminLangId);
$this->includeTemplate('_partial/pagination.php', $pagingArr, false);
?>
