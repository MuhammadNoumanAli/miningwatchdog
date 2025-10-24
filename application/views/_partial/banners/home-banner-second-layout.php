<?php
defined('SYSTEM_INIT') or die('Invalid Usage');
$bCount = 1;
if (!empty($bannerLayout1['banners']) && $bannerLayout1['blocation_active']) { ?>
    <section class="section">
        <div class="container">
            <div class="row justify-content-center">
                <?php foreach ($bannerLayout1['banners'] as $val) {
                    $desktop_url = '';
                    $tablet_url = '';
                    $mobile_url = '';
                    $defaultImgUrl = '';

                    if (!AttachedFile::getMultipleAttachments(AttachedFile::FILETYPE_BANNER, $val['banner_id'], 0, $siteLangId)) {
                        continue;
                    } else {
                        $slideArr = AttachedFile::getMultipleAttachments(AttachedFile::FILETYPE_BANNER, $val['banner_id'], 0, $siteLangId);
                        foreach ($slideArr as $slideScreen) {
                            $uploadedTime = AttachedFile::setTimeParam($slideScreen['afile_updated_at']);
                            $mobile_url = FatCache::getCachedUrl(CommonHelper::generateFileUrl('Banner', 'HomePageBannerBottomLayout', array($val['banner_id'], $siteLangId, AppConstants::SCREEN_MOBILE)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg') . ",";
                            $tablet_url = FatCache::getCachedUrl(CommonHelper::generateFileUrl('Banner', 'HomePageBannerBottomLayout', array($val['banner_id'], $siteLangId, AppConstants::SCREEN_IPAD)) . $uploadedTime) . ",";
                            $defaultImgUrl = FatCache::getCachedUrl(CommonHelper::generateFileUrl('Banner', 'HomePageBannerBottomLayout', array($val['banner_id'], $siteLangId, AppConstants::SCREEN_DESKTOP)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                            $desktop_url = $defaultImgUrl . ",";


                            /*
            switch ($slideScreen['afile_screen']) {
                    case AppConstants::SCREEN_MOBILE:
                        $mobile_url = FatCache::getCachedUrl(CommonHelper::generateFileUrl('Banner', 'HomePageBannerBottomLayout', array($val['banner_id'], $siteLangId, AppConstants::SCREEN_MOBILE)).$uploadedTime, CONF_IMG_CACHE_TIME, '.jpg').",";
                        break;
                    case AppConstants::SCREEN_IPAD:
                        $tablet_url = FatCache::getCachedUrl(CommonHelper::generateFileUrl('Banner', 'HomePageBannerBottomLayout', array($val['banner_id'], $siteLangId, AppConstants::SCREEN_IPAD)).$uploadedTime).",";
                        break;
                    case AppConstants::SCREEN_DESKTOP:
                        $defaultImgUrl = FatCache::getCachedUrl(CommonHelper::generateFileUrl('Banner', 'HomePageBannerBottomLayout', array($val['banner_id'], $siteLangId, AppConstants::SCREEN_DESKTOP)).$uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                        $desktop_url = $defaultImgUrl.",";
                        break;
                }
                */
                        }
                    }

                    if ($val['banner_record_id'] > 0 && $val['banner_type'] == Banner::TYPE_PPC) {
                        Promotion::updateImpressionData($val['banner_record_id']);
                    }/* else{
            Banner::updateImpressionData($val['banner_id']);
            
        } */
                ?>
                    <div class="col-md-6">
                        <div class="banner-ppc 1">
                            <a target="<?php echo $val['banner_target']; ?>" href="<?php echo CommonHelper::generateFileUrl('Banner', 'url', array($val['banner_id'])); ?>" title="<?php echo $val['banner_title']; ?>">
                                <picture>
                                    <source data-aspect-ratio="4:3" srcset="<?php echo $mobile_url; ?>" media="(max-width: 767px)">
                                    <source data-aspect-ratio="4:3" srcset="<?php echo $tablet_url; ?>" media="(max-width: 1024px)">
                                    <source data-aspect-ratio="10:3" srcset="<?php echo $desktop_url; ?>">
                                    <img data-aspect-ratio="39:16" srcset="<?php echo $desktop_url; ?>" alt="">
                                </picture>
                            </a>
                        </div>
                    </div>
                <?php $bCount++;
                } ?>
            </div>
        </div>
    </section>
<?php }     ?>