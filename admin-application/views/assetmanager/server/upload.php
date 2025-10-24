<?php
/*
Uploadify v2.1.4
Release Date: November 8, 2010

Copyright (c) 2010 Ronnie Garcia, Travis Nickels

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in
all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.
*/
include_once(dirname(dirname(__FILE__)) . "/config.php");

$path_for_images = '';
require_once $_SESSION['WYSIWYGFileManagerRequirements'];

if (!empty($_FILES)) {
	$tempFile = $_FILES['Filedata']['tmp_name'];
//	$targetPath = WEBSITEROOT_LOCALPATH . $_REQUEST['folder'] . '/';
	//$targetPath = WEBSITEROOT_LOCALPATH ."/user-uploads/backend" . '/';
	$targetPath = WEBSITEROOT_LOCALPATH .$path_for_images . '/';
	
	$targetFile =  str_replace('//','/',$targetPath) . $_FILES['Filedata']['name'];

     $allowedExt = UPLOAD_FILE_TYPES;

	 $fileTypes = str_replace('*.','',$allowedExt);
	 $fileTypes  = str_replace(';','|',$fileTypes);
	 $typesArray = explode('|',$fileTypes);
	 $fileParts  = pathinfo($_FILES['Filedata']['name']);
	$uploadedFileMimeType = mime_content_type($tempFile);
	$uploadedFileExtension = strtolower($fileParts['extension']);

	if (!in_array($uploadedFileExtension, $typesArray)) {
		$res = ['msg' => Labels::getLabel("LBL_Invalid_Media_Type", CommonHelper::getLangId()), "status" => 0];
		die(json_encode($res));
	}

	$supportedMimeTypeForThisExtension = 	AppConstants::getAllowedMimeTypeByFileExtension($fileParts['extension']);
	if (empty($supportedMimeTypeForThisExtension) || !in_array($uploadedFileMimeType, $supportedMimeTypeForThisExtension)) {
		$res = ['msg' => Labels::getLabel("LBL_Invalid_Media_Type", CommonHelper::getLangId()), "status" => 0];
		die(json_encode($res));
	}

	move_uploaded_file($tempFile, $targetFile);
	$path = str_replace(WEBSITEROOT_LOCALPATH, '', urlencode($targetFile));
	$res = ['msg' => Labels::getLabel("LBL_Media_Uploaded_Successfully", CommonHelper::getLangId()), "status" => 1];
	die(json_encode($res));
}
?>