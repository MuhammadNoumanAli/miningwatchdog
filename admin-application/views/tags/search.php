<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?> <?php
$arr_flds = array(
    'listserial' => 'Sr.',
    'tag_name' => Labels::getLabel('LBL_Name', $adminLangId),
	'user_name' => Labels::getLabel('LBL_Added_By', $adminLangId),
	'tag_type' => Labels::getLabel('LBL_Type', $adminLangId),
    /*'tag_active' => Labels::getLabel('LBL_Status', $adminLangId),*/
    'action' => '',
);
    if (!$canEdit) {
        unset($arr_flds['select_all'], $arr_flds['action']);
    }
$tbl = new HtmlElement('table', array('width'=>'100%', 'class'=>'table table-responsive table--hovered','id'=>'post'));
$th = $tbl->appendElement('thead')->appendElement('tr');
foreach ($arr_flds as $val) {
    $e = $th->appendElement('th', array(), $val);
}


$sr_no = $page==1?0:$pageSize*($page-1);

foreach ($arr_listing as $sn => $row) {
    $sr_no++;
    $tr = $tbl->appendElement('tr');
    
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
				if(isset($typeArr[$row['tag_type']])){
					$td->appendElement('plaintext', array(), $typeArr[$row['tag_type']], true);
                }
				break;
			
			case 'user_name':
                    if ($canViewUsers) {
                        !empty($row[$key]) ? $td->appendElement('a', array('href' => 'javascript:void(0)', 'onClick' => 'redirectfunc("'.CommonHelper::generateUrl('Users').'",'.$row['tag_user_id'].')'), $row[$key]) : $td->appendElement('plaintext', array(), (!empty($row[$key]) ? $row[$key] : 'Admin'), true);
                    } else {
                        $td->appendElement('plaintext', array(), (!empty($row[$key]) ? $row[$key] : 'Admin'), true);
                    }
                    break;
					
			case 'tag_active':
                $active = "";
                if (0 < $row[$key]) {
                    $active = 'checked';
                }
                $status = ($row[$key] + 1) % 2;
                
				//$statusAct = ($canEdit === true) ? 'toggleStatus(event,this,' .AppConstants::YES. ')' : 'toggleStatus(event,this,' .AppConstants::NO. ')';
				$statusClass = ($canEdit === false) ? 'disabled' : '';
				$str='<label class="statustab -txt-uppercase">
                     <input '.$active.' type="checkbox" id="switch'.$row['tag_id'].'" value="'.$row['tag_id'].'" onclick="changeStatus('.$row['tag_id'].', '.$status.')" class="switch-labels"/>
                                      	<i class="switch-handles '.$statusClass.'"></i></label>';
				$td->appendElement('plaintext', array(), $str, true);
				break;
            case 'action':
				$td->appendElement('a', array('href'=>'javascript:void(0)', 'class'=>'btn btn-clean btn-sm btn-icon', 'title'=>Labels::getLabel('LBL_Edit', $adminLangId),"onclick"=>"addTagForm(".$row['tag_id'].")"), "<i class='far fa-edit icon'></i>", true);
                $td->appendElement('a', array('href'=>"javascript:void(0)", 'class'=>'btn btn-clean btn-sm btn-icon', 'title'=>Labels::getLabel('LBL_Delete', $adminLangId),"onclick"=>"deleteTag(".$row['tag_id'].")"), "<i class='fa fa-trash  icon'></i>", true);				
                break;
            default:
                $td->appendElement('plaintext', array(), $row[$key], true);
                break;
        }
    }
}
if (count($arr_listing) == 0) {
    $tbl->appendElement('tr')->appendElement('td', array('colspan'=>count($arr_flds)), Labels::getLabel('LBL_No_Records_Found', $adminLangId));
}

$frm = new Form('frmTagListing', array('id'=>'frmTagListing'));
$frm->setFormTagAttribute('class', 'web_form last_td_nowrap actionButtons-js');
$frm->setFormTagAttribute('onsubmit', 'formAction(this, reloadList ); return(false);');

echo $frm->getFormTag();
echo $tbl->getHtml(); ?>
</form>
<?php $postedData['page']=$page;
echo FatUtility::createHiddenFormFromData($postedData, array(
        'name' => 'frmSearchPaging'
));
$pagingArr=array('pageCount'=>$pageCount,'page'=>$page,'recordCount'=>$recordCount,'adminLangId'=>$adminLangId);
$this->includeTemplate('_partial/pagination.php', $pagingArr, false);
