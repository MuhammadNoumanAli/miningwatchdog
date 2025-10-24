<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
    $keywordFld = $frmProductSearch->getField('keyword');
    $keywordFld->overrideFldType("hidden");
    echo $frmProductSearch->getFormTag();
?>

      
    <?php
        echo $frmProductSearch->getFieldHTML('keyword');
        echo $frmProductSearch->getFieldHtml('category');
        echo $frmProductSearch->getFieldHtml('sortOrder');
        echo $frmProductSearch->getFieldHtml('page');
        echo $frmProductSearch->getFieldHtml('shop_id');
        echo $frmProductSearch->getFieldHtml('collection_id');
        echo $frmProductSearch->getFieldHtml('join_price');
        echo $frmProductSearch->getFieldHtml('featured');
        echo $frmProductSearch->getFieldHtml('currency_id');
        echo $frmProductSearch->getFieldHtml('brand_id');
        echo $frmProductSearch->getFieldHtml('countries');
        echo $frmProductSearch->getFieldHtml('ratings');
        echo $frmProductSearch->getFieldHtml('top_products');
        echo $frmProductSearch->getExternalJS();
    ?>
    </form>
