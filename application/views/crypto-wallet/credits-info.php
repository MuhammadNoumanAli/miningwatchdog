<?php if (($userTotalBalance != $userAvailableBalance) || ($pendingWithdrawlReqAmount)) { ?>
    <div class="row">
        <div class="col-lg-12 mb-3">
            <div class="balancebox border h-100 text-center rounded p-3">
                <div class="credits-number">
                    <ul>
                        <?php if ($userTotalBalance != $userAvailableBalance) { ?>
                            <li>
                                <span class="total"><?php echo Labels::getLabel('LBL_Wallet_Balance', $siteLangId); ?>: </span>
                                <span class="total-numbers">
                                    <strong><?php echo $userTotalBalance; ?></strong>
                                </span>
                            </li>
                        <?php } ?>
                        <?php if ($pendingWithdrawlReqAmount) { ?>
                            <li>
                                <span class="total"><?php echo Labels::getLabel('LBL_Pending_Withdrawl_Requests', $siteLangId); ?>:</span>
                                <span class="total-numbers"> 
                                    <strong><?php echo $pendingWithdrawlReqAmount; ?></strong>
                                </span>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
