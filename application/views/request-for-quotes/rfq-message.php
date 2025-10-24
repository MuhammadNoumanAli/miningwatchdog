<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?> <?php $this->includeTemplate('_partial/dashboardNavigation.php');

                                                            ?>
<main id="main-area" class="main" role="main">
    <div class="content-wrapper content-space">
        <div class="content-header row">
            <div class="col"> <?php $this->includeTemplate('_partial/dashboardTop.php'); ?> <h2 class="content-header-title"><?php echo Labels::getLabel('LBL_Messages', $siteLangId); ?></h2>
            </div>
        </div>
        <div class="content-body">
            <div class="cards">
                <div class="cards-header">
                    <h5 class="cards-title"><?php echo Labels::getLabel('LBL_Messages', $siteLangId); ?></h5>
                    <div class="btn-group"><a href="<?php echo CommonHelper::generateUrl('Account', 'messages'); ?>" class="btn btn-outline-primary btn--sm"><?php echo Labels::getLabel('LBL_Back_to_messages', $siteLangId); ?></a></div>
                </div>
                <div class="cards-content ">
                    <table class="table">
                        <tbody>
                            <tr class="">
                                <th><?php echo Labels::getLabel('LBL_Date', $siteLangId); ?></th>
                                <th><?php if (isset($threadDetails["thread_type"])) echo $threadTypeArr[$threadDetails['thread_type']]; ?></th>
                                <th><?php echo Labels::getLabel('LBL_RFQ_Subject', $siteLangId); ?></th>
                            </tr>
                            <tr>
                                <td><?php
                                    if (isset($threadDetails["thread_start_date"])) {
                                        echo FatDate::format($threadDetails["thread_start_date"], false);
                                    }
                                    ?>
                                </td>
                                <td><?php
                                    if (isset($threadDetails["selprod_title"])) {
                                        echo $threadDetails["selprod_title"];
                                    }

                                    ?>
                                </td>
                                <td><?php if (isset($threadDetails["thread_subject"])) echo $threadDetails["thread_subject"]; ?></td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
            <div class="gap"></div>
            <div class="gap"></div>
            <div class="cards">
                <div class="cards-content">
                    <?php echo $frmSrch->getFormHtml(); ?> <div id="loadMoreBtnDiv"></div>
                    <div id="messageListing" class="messages-list">
                        <ul></ul>
                    </div>
                    <?php if ($canEditMessages) { ?>
                        <div class="messages-list">
                            <ul>
                                <li>
                                    <div class="msg_db">
                                        <?php
                                        $userImgUpdatedOn = User::getAttributesById($loggedUserId, 'user_updated_on');
                                        $uploadedTime = AttachedFile::setTimeParam($userImgUpdatedOn);
                                        ?>
                                        <img src="<?php echo FatCache::getCachedUrl(CommonHelper::generateFileUrl('Image', 'user', array($loggedUserId, 'thumb', true)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg'); ?>" alt="<?php echo $loggedUserName; ?>">
                                    </div>
                                    <div class="msg__desc">
                                        <span class="msg__title"><?php echo $loggedUserName; ?></span> <?php
                                                                                                        $frm->setFormTagAttribute('onSubmit', 'sendMessage(this); return false;');
                                                                                                        $frm->setFormTagAttribute('class', 'form');
                                                                                                        $frm->developerTags['colClassPrefix'] = 'col-lg-12 col-md-12 col-sm-';
                                                                                                        $frm->developerTags['fld_default_col'] = 12;
                                                                                                        echo $frm->getFormHtml(); ?>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</main>