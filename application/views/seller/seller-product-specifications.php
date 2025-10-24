<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); 
$layout = Language::getLayoutDirection($siteDefaultLangId);
if (count($selProdSpecifications) > 0){ ?>
<div class="row" dir="<?php echo $layout; ?>">
    <div class="col-md-12">
        <div class="tablewrap">
        <?php 
            $arr_flds = array(
                'selprodspec_name' => Labels::getLabel('LBL_Specification_Name', $siteLangId),
                'selprodspec_value' => Labels::getLabel('LBL_Specification_Value', $siteLangId),
                'action' => ''
            );
           
            $tbl = new HtmlElement('table', array('width'=>'100%', 'class'=>'table'));
            $th = $tbl->appendElement('thead')->appendElement('tr');
            foreach ($arr_flds as $key=>$val) {
                $e = $th->appendElement('th', array(), $val);           
            }
            
            foreach ($selProdSpecifications as $specification){
                $tr = $tbl->appendElement('tr');
                    foreach ($arr_flds as $key=>$val){
                        $td = $tr->appendElement('td');
                        switch ($key){
                            case 'action':       
                                 $prodSpecId = $specification['selprodspec_id'];
                                 $ul = $td->appendElement('ul', array('class' => 'actions'));
                                 $li = $ul->appendElement('li');
                                 $li->appendElement('a', array('href'=>'javascript:void(0)', 'title'=>Labels::getLabel('LBL_Edit',$siteLangId), 'onClick' => 'selProdSpecForm('.$prodSpecId.')'), '<i class="fa fa-edit"></i>', true );
                                 
                                 $lia = $li->appendElement('li');
                                 $lia->appendElement('a', array('href'=>'javascript:void(0)', 'title'=>Labels::getLabel('LBL_Delete',$siteLangId) , 'onClick' => 'deleteSelProdSpec('.$prodSpecId.')'), '<i class="fa fa-trash"></i>', true );
                            break;
                            default:
                                $td->appendElement('plaintext', array(), $specification[$key], true);
                            break;
                        }
                    }
            }
            echo $tbl->getHtml();
          ?>
        </div>
    </div>
</div>
<?php }  ?>

