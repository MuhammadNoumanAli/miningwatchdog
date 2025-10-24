<?php defined('SYSTEM_INIT') or die('Invalid usage');
if (!empty($records)) {
    foreach ($records as $record) { ?>

        <div class="faq__item js-trigger">
            <div class="faq-question">
                <h6><?php echo $record['faq_title']; ?></h6>
            </div>
            <div class="faq-answer js-target">
                <p><?php echo $record['faq_content']; ?></p>
            </div>
        </div>
<?php
    }
}
