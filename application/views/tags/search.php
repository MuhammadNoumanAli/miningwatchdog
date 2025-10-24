<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
$arr_flds = array(
    'listserial' => 'Sr.',
    'tag_name' => Labels::getLabel('LBL_Name', $siteLangId),
	'tag_type' => Labels::getLabel('LBL_Type', $siteLangId),
    /*'tag_active' => Labels::getLabel('LBL_Status', $siteLangId),*/
    'action' => '',
);

$tbl = new HtmlElement('table', array('width' => '100%', 'class' => 'table'));
$th = $tbl->appendElement('thead')->appendElement('tr', array('class' => ''));
foreach ($arr_flds as $val) {
    $e = $th->appendElement('th', array(), $val);
}

$sr_no = ($page == 1) ? 0 : ($pageSize * ($page - 1));

foreach ($arr_listing as $sn => $row) {
    $sr_no++;
    $tr = $tbl->appendElement('tr', array('class' => ''));

    foreach ($arr_flds as $key => $val) {
        $td = $tr->appendElement('td');
        switch ($key) {
            case 'listserial':
                $td->appendElement('plaintext', array(), $sr_no, true);
                break;
            /* case 'tag_identifier':
                $td->appendElement('plaintext', array(), $row['tag_name'] . '<br>', true);
                //$td->appendElement('plaintext', array(), '(' . $row[$key] . ')', true);
                break; */
            case 'tag_type':
                $td->appendElement('plaintext', array(), $typeArr[$row['tag_type']], true);
                break;

           case 'tag_active':
				if($row['tag_user_id']){
					$active = "";
					if (0 < $row[$key]) {
						$active = 'checked';
					}
					$status = ($row[$key] + 1) % 2;
					$str = '<label class="toggle-switch" for="switch' . $row['tag_id'] . '"><input ' . $active . ' type="checkbox" id="switch' . $row['tag_id'] . '" onclick="changeStatus('.$row['tag_id'].', '.$status.')"/><div class="slider round"></div></label>';
					$td->appendElement('plaintext', array(), $str, true);
				}else{
					$td->appendElement('plaintext', array(), 'NA', true);
				}
			   break;
            case 'action':
				if($row['tag_user_id']){
					$ul = $td->appendElement("ul", array('class' => 'actions'), '', true);
					$li = $ul->appendElement("li");
					$li->appendElement(
						'a',
						array('href' => CommonHelper::generateUrl('Tags', 'form', [$row['tag_id']]), 'class' => '', 'title' => Labels::getLabel('LBL_Edit', $siteLangId), true),
						'<i class="fa fa-edit"></i>',
						true
					);
					$li = $ul->appendElement("li");
					$li->appendElement(
						'a',
						array('href' => '#', 'class' => '', 'onclick'=> 'deleteTag('.$row['tag_id'].')', 'title' => Labels::getLabel('LBL_Delete', $siteLangId), true),
						'<i class="fa fa-trash"></i>',
						true
					);
                }else{
					$td->appendElement('plaintext', array(), 'NA', true);
				}    
                break;
            default:
                $td->appendElement('plaintext', array(), $row[$key], true);
                break;
        }
    }
}
echo $tbl->getHtml();
if (count($arr_listing) == 0) {
    $message = Labels::getLabel('LBL_No_result_found', $siteLangId);
	$linkArr = array(
	0 => array(
		'href' => CommonHelper::generateUrl('Tags', 'form'),
		'label' => Labels::getLabel('LBL_Add_New_Tag', $siteLangId),
		)
	);
    $this->includeTemplate('_partial/no-record-found.php', array('siteLangId' => $siteLangId, 'linkArr' => $linkArr, 'message' => $message));
}


$postedData['page'] = $page;
echo FatUtility::createHiddenFormFromData($postedData, array('name' => 'frmTagSearchPaging'));

$pagingArr = array('pageCount' => $pageCount, 'page' => ($page > 0) ? $page : 1, 'callBackJsFunc' => 'goToServicesProductSearchPage');
$this->includeTemplate('_partial/pagination.php', $pagingArr, false);
