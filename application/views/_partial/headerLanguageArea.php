<?php defined('SYSTEM_INIT') or die('Invalid Usage'); ?>


<li class="menu-secondary__item menu-secondary__dropdown menu-secondary__item-right">
    <a href="javascript:void(0)">
        <span class="site-icon site-icon--small">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 14 14">
                <path id="Path_18" data-name="Path 18" d="M4.965,5.117a5.6,5.6,0,0,0,6.172,9.061,2.419,2.419,0,0,0-.168-1.205,8.613,8.613,0,0,0-1.577-1.991c-.237-.248-.221-.44-.137-1.006l.009-.064c.057-.388.154-.617,1.46-.825a.9.9,0,0,1,1.079.527l.081.12a1.282,1.282,0,0,0,.657.529c.116.053.259.119.451.227.456.261.456.556.456,1.2v.073a3.674,3.674,0,0,1-.069.724,5.6,5.6,0,0,0-2.174-8.639,5.514,5.514,0,0,0-1.1.886c-.094.129-.229.792-.665.847a2.567,2.567,0,0,1-.429-.006c-.435-.028-1.03-.066-1.221.451a2.05,2.05,0,0,0,.249,1.68.408.408,0,0,1,.032.363.71.71,0,0,1-.2.349,2.018,2.018,0,0,1-.293-.3,1.92,1.92,0,0,0-.848-.672c-.129-.036-.27-.065-.408-.095-.384-.08-.819-.172-.921-.388a1.514,1.514,0,0,1-.074-.605,2.229,2.229,0,0,0-.143-.942.893.893,0,0,0-.214-.3ZM9,16a7,7,0,1,1,7-7A7,7,0,0,1,9,16Z" transform="translate(-2 -2)"></path>
            </svg>

        </span>
        <?php echo $currencies[$siteCurrencyId]; ?> / <?php echo $languages[$siteLangId]['language_name']; ?></a>

    <span class="menu-secondary__trigger menu-secondary__trigger-js"></span>

    <div class="menu-secondary__target menu-secondary__target-js">
        <div class="site-settings form">
            <div class="site-settings__item">
                <span class="site-settings__label"><?php echo Labels::getLabel("LBL_Select_Currency", $siteLangId); ?></span>

                <?php foreach ($currencies as $currencyId => $currency) { ?>

                    <label class="site-settings__selection-item">
                        <span class="radio">
                            <input type="radio" onchange="setSiteDefaultCurrency(this.value);" <?php echo ($siteCurrencyId == $currencyId) ? "checked" : ""; ?> value="<?php echo $currencyId; ?>">
                            <i class="input-helper"></i>
                        </span>

                        <?php echo $currency; ?>
                    </label>
                <?php } ?>

            </div>
            <div class="site-settings__item">
                <span class="site-settings__label"><?php echo Labels::getLabel("LBL_Select_Language", $siteLangId); ?></span>
                <?php foreach ($languages as $langId => $language) { ?>
                    <label class="site-settings__selection-item">
                        <span class="radio">
                            <input type="radio" onchange="setSiteDefaultLang(this.value);" <?php echo ($siteLangId == $langId) ? "checked" : ""; ?> value="<?php echo $langId; ?>">
                            <i class="input-helper"></i>
                        </span>

                        <?php echo $language['language_name']; ?>
                    </label>


                <?php } ?>

            </div>
        </div>
    </div>
</li>