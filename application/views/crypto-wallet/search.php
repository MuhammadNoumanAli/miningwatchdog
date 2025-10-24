<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
$arr_flds = array(
    'ucwallet_id' => Labels::getLabel('LBL_Txn_ID', $siteLangId),
    'ucwallet_date' => Labels::getLabel('LBL_Date', $siteLangId),
    'ucwallet_credit' => Labels::getLabel('LBL_Credit', $siteLangId),
    'ucwallet_debit' => Labels::getLabel('LBL_Debit', $siteLangId),
    'ucwallet_comments' => Labels::getLabel('LBL_Comments', $siteLangId),
    'ucwallet_status' => Labels::getLabel('LBL_Status', $siteLangId),
);

$tbl = new HtmlElement('table', array('class' => 'table'));
$th = $tbl->appendElement('thead')->appendElement('tr', array('class' => ''));
foreach ($arr_flds as $val) {
    $e = $th->appendElement('th', array(), $val);
}

$sr_no = 0;
foreach ($arrListing as $sn => $row) {
    $sr_no++;
    $tr = $tbl->appendElement('tr', array('class' => ''));

    foreach ($arr_flds as $key => $val) {
        $td = $tr->appendElement('td');
        switch ($key) {
            case 'ucwallet_id':
                $td->appendElement('plaintext', array(), CryptoWallet::formatTransactionNumber($row[$key]), true);
                break;
            case 'ucwallet_date':
                $td->appendElement('plaintext', array(), FatDate::format($row[$key]), true);
                break;
            case 'ucwallet_status':
                $td->appendElement('plaintext', array(), $statusArr[$row[$key]], true);
                break;
            case 'ucwallet_comments':
                $td->appendElement('plaintext', array(), CryptoWallet::formatTransactionComments($row[$key]), true);
                break;
            default:
                $td->appendElement('plaintext', array(), $row[$key], true);
                break;
        }
    }
}

echo $tbl->getHtml();
if (count($arrListing) == 0) {
    $message = Labels::getLabel('LBL_No_Records_Found', $siteLangId);
    $this->includeTemplate('_partial/no-record-found.php', array('siteLangId' => $siteLangId, 'message' => $message));
}
$postedData['page'] = $page;
echo FatUtility::createHiddenFormFromData($postedData, array('name' => 'frmSearchPaging'));
$pagingArr = array('pageCount' => $pageCount, 'page' => $page, 'recordCount' => $recordCount, 'callBackJsFunc' => 'goToSearchPage');
$this->includeTemplate('_partial/pagination.php', $pagingArr, false);
