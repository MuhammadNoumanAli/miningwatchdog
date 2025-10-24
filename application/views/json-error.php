<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
$response = [
  'msg' => $error,
  'status' => '0'
];
die(FatUtility::convertToJson($response, 0));
