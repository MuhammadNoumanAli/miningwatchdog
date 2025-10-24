 <?php
 $count = 0;
    $collectionName = '';
    $i = 1;
    $prodFromAllColl = [];
    foreach ($collections as $collection_id => $row) {
        if (isset($row['products']) && count($row['products'])) {
            $prodFromAllColl = array_merge($prodFromAllColl, $row['products']);
            if ($i == 1) {
                $collectionName = $row['collection_name'];
            }
        }
        $i++;
    }
    
    $carousel = [];
    
    if(!empty($prodFromAllColl)) {
        $item = 1;
        $flag = 0;
        foreach($prodFromAllColl as $prodDetail) {
            if($flag == 4) {
                $item += 1;
                $flag = 0;
            }
            $carousel[$item][] = $prodDetail;
            $flag++;
        }
    }
    
    ?>
 <div class="box-outlined">
     <div class="box-outlined__head">
         <div class="d-flex align-items-center justify-content-between">
             <div>
                 <h5><?php echo $collectionName; ?></h5>
             </div>
             <div>
                 <div class="caraousel-controls caraousel-controls-js"></div>
             </div>
         </div>
     </div>
     <div class="box-outlined__body">
         <div class="site-caraousel site-caraousel-1-js m-0 homeTopRight">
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