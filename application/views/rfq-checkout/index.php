<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<script>
    events.initiateCheckout();
</script>
<section class="section bg-gray-dark">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-8 mb-4 mb-md-0 checkout-content-js">

            </div>
            <div class="col-lg-4 ">
                <div class="summary-listing"></div>
                <?php
                if (!empty($pageData['epage_content'])) {
                    echo FatUtility::decodeHtmlEntities($pageData['epage_content']);
                }
                ?>
            </div>
        </div>
    </div>
</section>
<input id="hasAddress" class="d-none" value="<?php echo (empty($addresses) || count($addresses) == 0) ? 0 : 1 ?>">
<script type="text/javascript">
    $("document").ready(function() {
        loadPaymentSummary("<?php echo $orderId; ?>");
        loadFinancialSummary("<?php echo $orderId; ?>");
    });
</script>