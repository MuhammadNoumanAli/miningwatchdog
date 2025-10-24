<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
$str = '<table cellspacing="0" cellpadding="0" border="0" width="100%" style="border:1px solid #ddd; border-collapse:collapse;">
    <tr>
    <td width="40%" style="padding:10px;background:#eee;font-size:13px;border:1px solid #ddd; color:#333; font-weight:bold;">' . Labels::getLabel('LBL_Product', $siteLangId) . '</td>
    <td width="10%" style="padding:10px;background:#eee;font-size:13px; border:1px solid #ddd;color:#333; font-weight:bold;">' . Labels::getLabel('L_Qty', $siteLangId) . '</td>
    <td width="15%" style="padding:10px;background:#eee;font-size:13px; border:1px solid #ddd;color:#333; font-weight:bold;" align="right">' . Labels::getLabel('LBL_Price', $siteLangId) . '</td>
    <td width="15%" style="padding:10px;background:#eee;font-size:13px; border:1px solid #ddd;color:#333; font-weight:bold;" align="right">' . Labels::getLabel('LBL_Shipping', $siteLangId) . '</td>
    <td width="15%" style="padding:10px;background:#eee;font-size:13px; border:1px solid #ddd;color:#333; font-weight:bold;" align="right">' . Labels::getLabel('LBL_Volume/Loyalty_Discount', $siteLangId) .
        '</td><td width="15%" style="padding:10px;background:#eee;font-size:13px; border:1px solid #ddd;color:#333; font-weight:bold;" align="right">' . Labels::getLabel('LBL_Tax_Charges', $siteLangId) . '</td>
    <td width="20%" style="padding:10px;background:#eee;font-size:13px; border:1px solid #ddd;color:#333; font-weight:bold;" align="right">' . Labels::getLabel('LBL_Total', $siteLangId) . '</td>
    </tr>';

$opCustomerBuyingPrice = CommonHelper::orderProductAmount($orderProducts, 'CART_TOTAL');
$shippingPrice = CommonHelper::orderProductAmount($orderProducts, 'SHIPPING');
$volumeDiscount = CommonHelper::orderProductAmount($orderProducts, 'VOLUME_DISCOUNT');
$rewardPoints = CommonHelper::orderProductAmount($orderProducts, 'REWARDPOINT');
$discountTotal = CommonHelper::orderProductAmount($orderProducts, 'DISCOUNT');
$taxCharged = CommonHelper::orderProductAmount($orderProducts, 'TAX');
$netAmount = CommonHelper::orderProductAmount($orderProducts, 'NETAMOUNT');

$skuCodes = $orderProducts["op_selprod_sku"];
$options = $orderProducts['op_selprod_options'];

$total = ($opCustomerBuyingPrice + $shippingPrice + $taxCharged - abs($volumeDiscount));

$prodOrBatchUrl = 'javascript:void(0)';
/* if($orderProducts["op_is_batch"]){
  $prodOrBatchUrl = CommonHelper::generateFullUrl('products','batch',array($orderProducts["op_selprod_id"]),"/");
  }else{
  $prodOrBatchUrl = CommonHelper::generateFullUrl('products','view',array($orderProducts["op_selprod_id"]),"/");
  } */
$taxChargedTxt = '';
$taxOptions = $orderProducts['taxOptions'];
if (empty($taxOptions)) {
    $taxChargedTxt = CommonHelper::displayMoneyFormat($taxCharged);
} else {
    $taxChargedTxt = '';
    foreach ($taxOptions as $key => $val) {
        $taxChargedTxt .= '<p style="color:#333"><strong>' . CommonHelper::displayTaxPercantage($val) . ': </strong>' . CommonHelper::displayMoneyFormat($val['value']) . '</p>';
    }
}

$product_name = $orderProducts["op_product_name"];
if ($orderProducts['op_type']) {
    $product_name = $orderProducts["op_selprod_title"];
}

$str .= '<tr>
    <td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;">
        <a href="' . $prodOrBatchUrl . '"
            style="font-size:13px; color:#333;">' . $product_name . '</a>';
if (!empty($orderProducts["op_brand_name"])) {
    $str .= '<br />' . Labels::getLabel('Lbl_Brand', $siteLangId) . ':' . $orderProducts["op_brand_name"];
}
$str .= '<br />' . Labels::getLabel('Lbl_Sold_By', $siteLangId) . ':' . $orderProducts["op_shop_name"] . '<br />' . $options . '        </td>
            <td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;">' . $orderProducts['op_qty'] . '</td>
            <td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . CommonHelper::displayMoneyFormat($orderProducts["op_unit_price"]) . '</td>
            <td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . CommonHelper::displayMoneyFormat($shippingPrice) . '</td>    <td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . CommonHelper::displayMoneyFormat($volumeDiscount) . '</td>

            <td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . $taxChargedTxt . '</td>

            <td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . CommonHelper::displayMoneyFormat($total) . '</td>
        </tr>';

/* $str .= '<tr><td colspan="4" style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">'.Labels::getLabel('L_TOTAL', $siteLangId).'</td><td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">'.CommonHelper::displayMoneyFormat($total).'</td></tr>'; */

$str .= '<tr><td colspan="6" style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . Labels::getLabel('L_CART_TOTAL_(_QTY_*_Product_price_)', $siteLangId) . '</td><td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . CommonHelper::displayMoneyFormat($opCustomerBuyingPrice) . '</td></tr>';

if ($shippingPrice > 0) {
    $str .= '<tr>
    <td colspan="6" style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . Labels::getLabel('LBL_SHIPPING', $siteLangId) . '</td>
    <td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . CommonHelper::displayMoneyFormat($shippingPrice) . '</td>
    </tr>';
}

if ($taxCharged > 0) {
    if (empty($taxOptions)) {
        $str .= '<tr>
        <td colspan="6" style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . Labels::getLabel('LBL_Tax', $siteLangId) . '</td>
        <td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . CommonHelper::displayMoneyFormat($taxCharged) . '</td>
        </tr>';
    } else {
        foreach ($taxOptions as $key => $val) {
            $str .= '<tr>
            <td colspan="6" style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . CommonHelper::displayTaxPercantage($val, true) . '</td>
            <td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . CommonHelper::displayMoneyFormat($val['value']) . '</td>
            </tr>';
        }
    }
}

if ($discountTotal) {
    $str .= '<tr>
    <td colspan="6" style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . Labels::getLabel('LBL_Discount', $siteLangId) . '</td>
    <td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . CommonHelper::displayMoneyFormat($discountTotal) . '</td>
    </tr>';
}
if ($volumeDiscount) {
    $str .= '<tr>
    <td colspan="6" style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . Labels::getLabel('LBL_Volume/Loyalty_Discount', $siteLangId) . '</td>
    <td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . CommonHelper::displayMoneyFormat($volumeDiscount) . '</td>
    </tr>';
} if ($rewardPoints) {
    $str .= '<tr>
    <td colspan="6" style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . Labels::getLabel('LBL_Reward_Point_Discount', $siteLangId) . '</td>
    <td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right">' . CommonHelper::displayMoneyFormat($rewardPoints) . '</td>
    </tr>';
}

$str .= '<tr>
<td colspan="6" style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right"><strong>' . Labels::getLabel('LBL_ORDER_TOTAL', $siteLangId) . '</strong></td>
<td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right"><strong>' . CommonHelper::displayMoneyFormat(CommonHelper::orderProductAmount($orderProducts, 'NETAMOUNT')) . '</strong></td></tr>';

$netUsdtAmount = CommonHelper::orderProductUsdtAmount($orderProducts);
if($netUsdtAmount > 0){
    $str .= '<tr>
    <td colspan="6" style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right"><strong>' . Labels::getLabel('LBL_USDT_Amount', $siteLangId) . '</strong></td>
    <td style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right"><strong>' . $netUsdtAmount . '</strong></td></tr>';
}

?>
<?php

if ($orderProducts['op_status_id'] == FatApp::getConfig("CONF_DEFAULT_QUALITY_INSPECTION_ORDER_STATUS", FatUtility::VAR_INT, 0)) {
    $imageType = array('png', 'jpeg', 'jpg', 'gif', 'bmp', 'ico', 'tiff', 'tif');
    $qcFiles = AttachedFile::getMultipleAttachments(AttachedFile::FILETYPE_ORDER_PRODUCT_QUALITY_CERTIFICATE, $orderProducts['op_id']);

    if (!empty($qcFiles)) {
        $str .= '<tr><td colspan="2" style="padding:10px;font-size:13px; color:#333;border:1px solid #ddd;" align="right"><strong>' . Labels::getLabel('LBL_Quality_Inspection_Documents', $siteLangId) . '</strong></td>';
        $str .= '<td colspan="5" style="text-align:left; padding: 10px;">';
        $filesHtml = '';
        $index = 1;
        $totalFiles = count($qcFiles);
        foreach ($qcFiles as $document) {
            $attachmentId = $document['afile_id'];
            $documentUrl = CommonHelper::generateFullUrl('home', 'downloadOrderDocument', [$document["afile_record_id"], $document["afile_id"], $document['afile_type']], CONF_WEBROOT_FRONTEND);
            $filesHtml .= '<a href="' . $documentUrl . '"> ' . $document['afile_name'] . ' </a>';
            if ($index < $totalFiles) {
                $filesHtml .= '<hr style="border-top: 1px solid rgba(0, 0, 0, 0.1) !important;" />';
            }
            $index++;
        }
        $str .= $filesHtml . '</td></tr>';
    }
}

$str .= '</table>';
echo $str;
