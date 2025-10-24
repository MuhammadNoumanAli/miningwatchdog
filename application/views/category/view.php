<div id="body" class="body" role="main">
    <?php echo $this->includeTemplate('products/listing-page.php', $data, false); ?>
</div>
<?php
if (isset($data['category']) && isset($data['category']['prodcat_content_block']) && $data['category']['prodcat_content_block'] != '') { ?>
    <section class="section section-cms">
        <div class="container">
            <?php echo FatUtility::decodeHtmlEntities($data['category']['prodcat_content_block']); ?>

        </div>
    </section>
<?php
} ?>