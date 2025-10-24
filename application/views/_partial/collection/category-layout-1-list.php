<div class="section-body">
    <div class="site-caraousel site-caraousel--5 site-caraousel-5-js">
        <?php foreach ($row['categories'] as $key => $category) { ?>
            <div>
                <div class="site-caraousel__item">

                    <div class="category-card">
                        <div class="category-card__head">
                            <div class="category-media ratio ratio--4by3">
                                <a href="<?php echo CommonHelper::generateUrl("Category", "View", [$category['catData']['prodcat_id']]); ?>"><img loading="lazy" src="<?php echo CommonHelper::generateFileUrl("Category", "Collectionimage", [$category['catData']['prodcat_id'], $siteLangId, "COLLECTION"]); ?>" alt=""></a>
                            </div>
                        </div>
                        <div class="category-card__body">
                            <a href="<?php echo CommonHelper::generateUrl("Category", "View", [$category['catData']['prodcat_id']]); ?>" class="category-action"><?php echo $category['catData']['prodcat_name']; ?></a>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>