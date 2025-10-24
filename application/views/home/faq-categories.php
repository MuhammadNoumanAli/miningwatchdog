<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
if (!empty($faqCategories)) {
    foreach ($faqCategories as $faqCat) {
?>
        <a href="javascript:void(0);" onClick="searchFaqs(<?php echo $faqCat['faqcat_id']; ?>);" id="<?php echo $faqCat['faqcat_id']; ?>" class="<?php echo ($faqCat['faqcat_id'] == $faqMainCat ? 'is--active' : '') ?>">
            <?php echo $faqCat['faqcat_name']; ?>
        </a>
<?php
    }
}
