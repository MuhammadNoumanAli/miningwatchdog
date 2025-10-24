<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php if ($footerData) { ?>
<section class="footer__secondary">
    <div class="container">
        <div class="row">
            <?php echo FatUtility::decodeHtmlEntities($footerData['epage_content']); ?>
        </div>
    </div>
</section>
<?php } ?>
<div class="footer-top-bg">
    <svg viewBox="0 0 900 150" preserveAspectRatio="xMinYMin meet" class="hide-mobile">
        <path d="M0,100 C350,200 700,0 1000,200 L0,1000 L0,0 Z" style="stroke: none; fill: #6748e1;" width="100%" height="100%"></path>
    </svg>
</div>