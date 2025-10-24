 <?php
    $count = 0;
    foreach ($collections as $collection_id => $row) {
        if (isset($row['products']) && count($row['products'])) {
            $count = count($row['products']);
        }
    }
    $carousel = [];
    $parts = floor($count / 4);
    if ($parts >= 1) {
        $offset1 = 0;
        $offset2 = 4;
        for ($item = 1; $item <= $parts; $item++) {
            $carousel[$item] = array_slice($row['products'], $offset1, $offset2);
        }
        $itemleft = $count % 4;
        if (FatUtility::int($item) > FatUtility::int($parts) && FatUtility::int($itemleft) > 0) {
            $carousel[$item] = array_slice($row['products'], FatUtility::int($offset2), FatUtility::int($offset2 + $itemleft));
        }
    }
    ?>
 <div class="box-outlined">
     <div class="box-outlined__head">
         <div class="d-flex align-items-center justify-content-between">
             <div>
                 <h1><?php echo Labels::getLabel("LBL_Hot_Popular_Products", $siteLangId); ?></h1>
             </div>
             <div>
                 <div class="caraousel-controls caraousel-controls-js"></div>
             </div>
         </div>
     </div>
     <div class="box-outlined__body">
         <div class="site-caraousel site-caraousel-1-js m-0">
             <?php foreach ($carousel as $key => $products) { ?>
                 <!-- CARAOUSEL ITEM 1 =========== -->
                 <div>
                     <div class="site-caraousel__item">
                         <div class="collection-vertical collection-vertical--compact">
                             <?php foreach ($products as $product) { ?>
                                 <div class="collection-vertical__item">
                                     <div class="product-card product-card--horizontal product-card--small product-card--hovered">
                                         <?php $this->includeTemplate('_partial/collection/product-card.php', array('product' => $product, 'smallThumb' => true, 'siteLangId' => $siteLangId), false); ?>

                                     </div>
                                 </div>
                                 <!-- ] -->
                             <?php
                                }
                                ?>
                         </div>
                     </div>
                 </div>
                 <!-- ] -->
             <?php } ?>
         </div>
     </div>
 </div>