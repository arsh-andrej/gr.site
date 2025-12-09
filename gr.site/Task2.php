<?php

namespace MainApp;

class Task2 extends Singletone {
	
	use Task2_T_DBActs;
	
	public function retShowMainForm($visitName_STR) : string {
		
		$oMainApp	=	MainApp::retInst();
		
		$xFormId_STR	=	MainLib::retGenHTMLElemId();
		$xReqAddr_STR	=	'/task2/handle-form';
		$ffGeoAddrId_STR	=	MainLib::retGenHTMLElemId();
		$xSendButtonId_STR	=	MainLib::retGenHTMLElemId();
		
		$CSRFToken_STR	=	'';
		
		if ($oMainApp->getGenCSRFToken($CSRFToken_STR, $visitName_STR)) {
			
			$CSRFData_JSON	=	json_encode(array(_FIELD_CSRF_TOKEN_NAME_STR, $CSRFToken_STR));
			
			ob_start();
			include './task2-main-form.html';
			return ob_get_clean();
			
		} else { return MainLib::retGenErrorMessage('CSRF токен не создан'); }
		
	}//retShowMainForm
	
	public function retHandleMainForm($isTestRun_BOO, $visitName_STR, $argDataSource_ARR = array(), $validateCSRF_BOO = true) : array {
		
		$_se	=	$_he	=	$_su	=	0; $_tr	=	''; $_ap	=	array();
		$formDataSource_ARR	=	array();
		$isPrevStepPass_BOO	=	false;
		
		$oMainApp	=	MainApp::retInst();
		
		if (count($argDataSource_ARR) > 0) {
			
			$formDataSource_ARR	=	$argDataSource_ARR;
			
		} else {
			
			$formDataSource_ARR	=	json_decode(file_get_contents('php://input'), true);
			//print_r($formDataSource_ARR);
			//print_r(file_get_contents('php://input'));
			//exit();
			
		}
		
		$_ap['summary_data']	=	array();
		$summaryData_ARR_REF	=	&$_ap['summary_data'];
		$unsafe_geoAddr_STR		=	'';
		
		if (!$validateCSRF_BOO || $oMainApp->retValidateCSRFTokenByArray($visitName_STR, $formDataSource_ARR)) {
			
			if (key_exists(_FIELD_GEO_ADDR_NAME_STR, $formDataSource_ARR['d'])) {
				
				$targIndex_INT	=	$formDataSource_ARR['d'][_FIELD_GEO_ADDR_NAME_STR];
				$unsafe_geoAddr_STR	=	urldecode($formDataSource_ARR['c'][$targIndex_INT][2]);
				
			}
			
			$unsafe_geoAddrLen_INT	=	mb_strlen($unsafe_geoAddr_STR);
			
			if ($unsafe_geoAddrLen_INT == 0) {
				
				$_se	=	__LINE__; $_tr	=	'Впишите хоть что-то';
				
			} else {
			if ($unsafe_geoAddrLen_INT > 200) {
				
				$_se	=	__LINE__; $_tr	=	'Максимум 200 символов';
				
			} else {
				
				$oReqs	=	Requests::retInst();
				$addrInfo_ARR	=	array();
				$_rd	=	$oReqs->getInfoByGeoAddr($addrInfo_ARR, $isTestRun_BOO, $visitName_STR, $unsafe_geoAddr_STR);
				//print_r($_rd);
				//print_r($addrInfo_ARR);
				//exit();
				
				if (Results::retInst()->getIsResultDataSucceed($_rd, $_se, $_he, $_su, $_tr)) {
					
					$yGeoObjectCollect_ARR	=	$addrInfo_ARR['response']['GeoObjectCollection'];
					$yGeoRespData_ARR	=	$yGeoObjectCollect_ARR['metaDataProperty']['GeocoderResponseMetaData'];
					
					//это количество результатов в $yGeoObjectCollect_ARR['featureMember']
					$isAddrFound_BOO	=	$yGeoRespData_ARR['found'] > 0;
					
					if ($isAddrFound_BOO) {
						
						$yOneGeoObject_ARR	=	$yGeoObjectCollect_ARR['featureMember'][0]['GeoObject'];
						
						//координаты искомого адреса вида : долгота широта
						$addrGeoCoords_STR	=	$yOneGeoObject_ARR['Point']['pos'];
						
						//print_r($yOneGeoObject_ARR);
						//var_dump($addrGeoCoords_STR);
						
						$geoCoordsInfo_ARR	=	array();
						$_rd	=	$oReqs->getInfoByGeoCoords($geoCoordsInfo_ARR, $isTestRun_BOO, $visitName_STR, $addrGeoCoords_STR);
						
						$isPrevStepPass_BOO	=	Results::retInst()->getIsResultDataSucceed($_rd, $_se, $_he, $_su, $_tr);
						
					} else { $_se	=	__LINE__; $_tr	=	'Адрес не найден : '.$yGeoRespData_ARR['request']; }
					
				}
				
			} }
			
		} else { $_se	=	__LINE__; $_tr	=	'CSRF токен не прошёл проверку'; }
		
		if ($isPrevStepPass_BOO) {
			
			$isPrevStepPass_BOO	=	false;
			$metroGeoObjectsCollect_ARR	=	$geoCoordsInfo_ARR['response']['GeoObjectCollection'];
			
			//какой был запрос
			//район города
			//улица
			//дом
			//станции метро(первые 5)
			
			$address_ARR	=
			$yGeoObjectCollect_ARR['featureMember'][0]['GeoObject']['metaDataProperty']['GeocoderMetaData']['Address'];
			
			$form_reqAddr_STR	=	$address_ARR['formatted'];
			$resp_metrosList_ARR=	array();
			
			$resp_street_STR	=	$oReqs->retNameByKindFromAddressArray('street', $address_ARR);
			$resp_house_STR		=	$oReqs->retNameByKindFromAddressArray('house', $address_ARR);
			
			$metrosCount_INT	=	(int) $metroGeoObjectsCollect_ARR['metaDataProperty']['GeocoderResponseMetaData']['found'];
			$resp_metrosCount_INT	=	0;
			
			if ($metrosCount_INT > 0) {
				
				$resp_metrosCount_INT	=	min($metrosCount_INT, _YANDEX_GEO_MAX_METROS_COUNT_INT);
				
				for ($i = 0; $i < $resp_metrosCount_INT; $i++) {
					
					$c_metroInfo_ARR	=	$metroGeoObjectsCollect_ARR['featureMember'][$i]['GeoObject'];
					
					$resp_metrosList_ARR[]	=	array(
						
						'name'	=>	'> '.mb_ucfirst($c_metroInfo_ARR['name']),
						'descr'	=>	$c_metroInfo_ARR['description']
						
					);
					
				} $_su	=	__LINE__;
				
			} else { $_se	=	__LINE__; $_tr	=	'Станции метро не найдены'; }
			
			if (strlen($resp_street_STR) > 0) { $resp_street_STR=	mb_ucfirst($resp_street_STR); }
			if (strlen($resp_house_STR) > 0) { $resp_house_STR	=	'Дом '.$resp_house_STR; }
			
			$summaryData_ARR_REF	=	array(
				
				'req_address'	=>	'Вы искали : '.$form_reqAddr_STR,
				'metros_list'	=>	$resp_metrosList_ARR,
				'metros_count'	=>	$resp_metrosCount_INT,
				//район города?
				'street'=>	$resp_street_STR,
				'house'	=>	$resp_house_STR//я бы назвал ключ building вместо house
				
			);
			
			$this->logVisitYandexGeoReq($_SERVER['REMOTE_ADDR'], $unsafe_geoAddr_STR, $form_reqAddr_STR, $metrosCount_INT);
			
			/*
			print_r($summaryData_ARR_REF);
			print_r($addrInfo_ARR);
			print_r($geoCoordsInfo_ARR);
			*/
			
		}
		
		return Responses::retInst()->retBuildAJAXRespData($_se, $_he, $_su, $_tr, $_ap);
		
	}//retHandleMainForm
	
}

?>