<?php if ($addresses) { ?>
	<div class="address-selection">
		<div class="address-selection__trigger <?php if (count($addresses) > 1) { ?> address-selection__trigger-arrow address-selection-js address-sel-val-top-js<?php } ?> ">

			<?php $isDefaultAddress = FALSE;
			$addressId = 0;
			foreach ($addresses as $address) {
				if ($address['ua_is_default'] == AppConstants::YES) {
					$isDefaultAddress = TRUE;
					$addressId = $address['ua_id']; ?>

					<span class="site-icon site-icon--small mr-2">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
							<path d="M18.364 17.364L12 23.728l-6.364-6.364a9 9 0 1 1 12.728 0zM12 15a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm0-2a2 2 0 1 1 0-4 2 2 0 0 1 0 4z"></path>
						</svg>
					</span>
					<span class="address-selection__value"><strong><?php echo ($address['ua_identifier'] != '') ? $address['ua_identifier'] . ': ' . $address['ua_name'] : $address['ua_name']; ?></strong> -
						<?php echo $address['ua_address1']; ?>,
						<?php echo (strlen($address['ua_address2']) > 0) ? $address['ua_address2'] . ',' : ''; ?>
						<?php echo (strlen($address['ua_city']) > 0) ? $address['ua_city'] . ',' : ''; ?>
						<?php echo (strlen($address['state_name']) > 0) ? $address['state_name'] . ',' : ''; ?>
						<?php echo (strlen($address['country_name']) > 0) ? $address['country_name'] . ',' : ''; ?>
						<?php echo (strlen($address['ua_zip']) > 0) ? Labels::getLabel('LBL_Zip:', $siteLangId) . $address['ua_zip'] . ',' : ''; ?>
						<?php echo (strlen($address['ua_phone']) > 0) ? Labels::getLabel('LBL_Phone:', $siteLangId) . $address['ua_phone'] . ',' : ''; ?>
					</span>
				<?php }
			}
			if ($isDefaultAddress == FALSE) {
				foreach ($addresses as $address) {
					$addressId = $address['ua_id']; ?>

					<span class="site-icon site-icon--small mr-2">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
							<path d="M18.364 17.364L12 23.728l-6.364-6.364a9 9 0 1 1 12.728 0zM12 15a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm0-2a2 2 0 1 1 0-4 2 2 0 0 1 0 4z"></path>
						</svg>
					</span>
					<span class="address-selection__value"><strong><?php echo ($address['ua_identifier'] != '') ? $address['ua_identifier'] . ': ' . $address['ua_name'] : $address['ua_name']; ?></strong> -
						<?php echo $address['ua_address1']; ?>,
						<?php echo (strlen($address['ua_address2']) > 0) ? $address['ua_address2'] . ',' : ''; ?>
						<?php echo (strlen($address['ua_city']) > 0) ? $address['ua_city'] . ',' : ''; ?>
						<?php echo (strlen($address['state_name']) > 0) ? $address['state_name'] . ',' : ''; ?>
						<?php echo (strlen($address['country_name']) > 0) ? $address['country_name'] . ',' : ''; ?>
						<?php echo (strlen($address['ua_zip']) > 0) ? Labels::getLabel('LBL_Zip:', $siteLangId) . $address['ua_zip'] . ',' : ''; ?>
						<?php echo (strlen($address['ua_phone']) > 0) ? Labels::getLabel('LBL_Phone:', $siteLangId) . $address['ua_phone'] . ',' : ''; ?>
					</span>
			<?php
					break;
				}
			} ?>

		</div>
		<input type="hidden" id="address_id" value="<?php echo isset($addressId) ? $addressId : 0; ?>" name="rfq_address_id">
		<?php if (count($addresses) > 1) { ?>
			<div class="address-selection__target address-target-js">

				<div class="address-selection__list">

					<?php foreach ($addresses as $address) { ?>


						<div onClick="pickAddress(this)" data-id="<?php echo $address['ua_id']; ?>" class="address-selection__trigger <?php echo ($address['ua_is_default'] == AppConstants::YES) ? 'is-active' : ''; ?> ">

							<span class="site-icon site-icon--small mr-2">
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
									<path d="M18.364 17.364L12 23.728l-6.364-6.364a9 9 0 1 1 12.728 0zM12 15a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm0-2a2 2 0 1 1 0-4 2 2 0 0 1 0 4z"></path>
								</svg>
							</span>
							<span class="address-selection__value address-sel-val-bottom-js">
								<strong><?php echo ($address['ua_identifier'] != '') ? $address['ua_identifier'] . ': ' . $address['ua_name'] : $address['ua_name']; ?></strong> -
								<?php echo $address['ua_address1']; ?>,
								<?php echo (strlen($address['ua_address2']) > 0) ? $address['ua_address2'] . ',' : ''; ?>
								<?php echo (strlen($address['ua_city']) > 0) ? $address['ua_city'] . ',' : ''; ?>
								<?php echo (strlen($address['state_name']) > 0) ? $address['state_name'] . ',' : ''; ?>
								<?php echo (strlen($address['country_name']) > 0) ? $address['country_name'] . ',' : ''; ?>
								<?php echo (strlen($address['ua_zip']) > 0) ? Labels::getLabel('LBL_Zip:', $siteLangId) . $address['ua_zip'] . ',' : ''; ?>
								<?php echo (strlen($address['ua_phone']) > 0) ? Labels::getLabel('LBL_Phone:', $siteLangId) . $address['ua_phone'] . ',' : ''; ?>
							</span>
						</div>
					<?php  } ?>

				</div>
			</div>
		<?php  } ?>

	</div>
<?php } else { ?>

	<small class="color-light mb-2 mt-2 d-block"><?php echo Labels::getLabel("LBL_You_havn't_added_delivery_address_yet", $siteLangId); ?></small>

<?php } ?>


<script>
	$(".address-selection-js").click(function() {
		$(".address-target-js").slideToggle();
	});
</script>