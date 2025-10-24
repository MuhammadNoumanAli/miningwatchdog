<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');

$paymentMethods = User::getAffiliatePaymentMethodArr($adminLangId);
$payoutPlugins = Plugin::getNamesByType(Plugin::TYPE_PAYOUTS, $adminLangId);

$arr_flds = array(
    'listserial' => Labels::getLabel('LBL_ID', $adminLangId),
    'user_details' => Labels::getLabel('LBL_User_Details', $adminLangId),
    'user_balance' => Labels::getLabel('LBL_Balance', $adminLangId),
    'ucwr_amount' => Labels::getLabel('LBL_Amount', $adminLangId),
    'ucwr_wallet_address' => Labels::getLabel('LBL_Wallet_Address', $adminLangId),
    'ucwr_comments' => Labels::getLabel('LBL_Details', $adminLangId),
    'ucwr_request_date' => Labels::getLabel('LBL_Date', $adminLangId),
    'ucwr_status' => Labels::getLabel('LBL_Status', $adminLangId),
    'ucwr_admin_comment' => Labels::getLabel('LBL_Admin_Comments', $adminLangId),
    'action' => '',
);
if (!$canEdit) {
    unset($arr_flds['action']);
}

$tbl = new HtmlElement('table', array('width' => '100%', 'class' => 'table table--hovered table-responsive'));
$th = $tbl->appendElement('thead')->appendElement('tr');
foreach ($arr_flds as $val) {
    $e = $th->appendElement('th', array(), $val);
}

$sr_no = $page == 1 ? 0 : $pageSize * ($page - 1);
foreach ($arrListing as $sn => $row) {
    $sr_no++;
    $tr = $tbl->appendElement('tr');

    foreach ($arr_flds as $key => $val) {
        $td = $tr->appendElement('td');
        switch ($key) {
            case 'listserial':
                $td->appendElement('plaintext', array(), CryptoWithdrawalRequest::formatTransactionNumber($row["ucwr_id"]));
                break;
            case 'user_details':
                $txt = '<strong>' . Labels::getLabel('LBL_Name', $adminLangId) . ': </strong>' . $row["user_name"] . '<br>';
                $txt .= '<strong>' . Labels::getLabel('LBL_Email', $adminLangId) . ': </strong>' . $row["credential_email"] . '<br>';
                $td->appendElement('plaintext', array(), $txt, true);
                break;
            case 'ucwr_request_date':
                $td->appendElement('plaintext', array(), FatDate::format($row[$key]), true);
                break;
            case 'ucwr_status':
                $td->appendElement('plaintext', array(), $statusArr[$row['ucwr_status']], true);
                break;
            case 'action':
                if ($canEdit && $row['ucwr_status'] == CryptoWithdrawalRequest::STATUS_PENDING) {
                    $td->appendElement('a', array('href' => 'javascript:void(0)', 'class' => 'btn btn-clean btn-sm btn-icon', 'title' => Labels::getLabel('LBL_Change_Status', $adminLangId), "onclick" => "updateStatusForm(" . $row['ucwr_id'] . ")"), "<i class='fas fa-toggle-off'></i>", true);
                }
                break;
            default:
                $td->appendElement('plaintext', array(), $row[$key], true);
                break;
        }
    }
}
if (count($arrListing) == 0) {
    $tbl->appendElement('tr')->appendElement('td', array('colspan' => count($arr_flds)), Labels::getLabel('LBL_No_Records_Found', $adminLangId));
}
echo $tbl->getHtml();
$postedData['page'] = $page;
echo FatUtility::createHiddenFormFromData($postedData, array(
    'name' => 'frmSearchPaging'
));
$pagingArr = array('pageCount' => $pageCount, 'page' => $page, 'recordCount' => $recordCount, 'adminLangId' => $adminLangId);
$this->includeTemplate('_partial/pagination.php', $pagingArr, false);
