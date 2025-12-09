<?php

namespace MainApp;

trait Requests_T_YandexGeoAPI {
	
	protected function getRequestToGeoAPI(&$APIResp_ARR_REF, $visitName_STR, $queryParams_ARR = array(), $postParams_ARR = array(), $respFormat_STR = 'json') {
		
		$_se	=	$_he	=	$_su	=	0; $_tr	=	'';
		
		$leftPartOfURL_STR	=	'https://geocode-maps.yandex.ru/v1/';
		$rightPartOfURL_STR	=	'';
		$queryParams_ARR['format']	=	$respFormat_STR;
		$queryParams_ARR['apikey']	=	_YANDEX_GEO_API_KEY_STR;
		
		$reqURL_STR	=	$leftPartOfURL_STR.'?'.http_build_query($queryParams_ARR);
		$reqResp_ANY	=	false;
		
		$options_ARR	=	array(
			
			'http'	=>	array(
				
				'ignore_errors'	=>	true
				
			)
			
		);
		
		$context_RES	=	stream_context_create($options_ARR);
		
		if (count($postParams_ARR) > 0) {
			
			//POST-запрос
			
		}
		
		$reqResp_ANY	=	@file_get_contents($reqURL_STR, false, $context_RES);
		//var_dump('This : '.$reqResp_ANY);//!!!//
		
		$visitDirPath_STR	=	'../YandexGeoAPI/VisitsReqs/'.$visitName_STR;
		if (!file_exists($visitDirPath_STR)) { mkdir($visitDirPath_STR, 0777); }//только для разработки
		file_put_contents($visitDirPath_STR.'/'.microtime(true).'.json', $reqResp_ANY);
		
		if ($reqResp_ANY === false) {
			
			$_he	=	__LINE__;
			$_tr	=	'Ошибка при запросе к Яндекс.GeoAPI #1';
			
		} else {
			
			$APIResp_ARR_REF	=	json_decode($reqResp_ANY, true);
			
			if (is_array($APIResp_ARR_REF)) {
				
				if (key_exists('error', $APIResp_ARR_REF)) {
					
					$_he	=	__LINE__;
					$_tr	=	'Ошибка при запросе к Яндекс.GeoAPI #2 : '.$APIResp_ARR_REF['error'];
					
				} else { $_su	=	__LINE__; }
				
			} else { $_he	=	__LINE__; $_tr	=	'Ошибка при запросе к Яндекс.GeoAPI #3'; }
			
		}
		
		if ($_su > 0 && $_se + $_he == 0) {
			
			return Results::retInst()->retFormSimpleSuccessResultData($_su);
			
		} else { return Results::retInst()->retFormSimpleErrorResultData($_se, $_he, $_tr); }
		
		//заменить на : Results::retInst()->retFormSimpleResultData($_se, $_he, $_su, $_tr);
		
	}//getRequestToGeoAPI
	
	public function getInfoByGeoAddr(&$addrInfo_ARR_REF, $isTestRun_BOO, $visitName_STR, $geoAddr_STR) {
		
		$_se	=	$_he	=	$_su	=	0; $_tr	=	'';
		
		if ($isTestRun_BOO) { goto APIResp; }
		
		$queryParams_ARR	=	array(
			
			'geocode'	=>	$geoAddr_STR
			
		);
		
		$resultData_ARR	=	$this->getRequestToGeoAPI($addrInfo_ARR_REF, $visitName_STR, $queryParams_ARR);
		
		if (Results::retInst()->getIsResultDataSucceed($resultData_ARR, $_se, $_he, $_su, $_tr)) {
			
			return Results::retInst()->retFormSimpleSuccessResultData(__LINE__);
			
		} else {  return $resultData_ARR; }
		
		APIResp :
		
		$addrInfo_ARR_REF	=	json_decode(file_get_contents('../Tests/YandexGeoAPITestResp_1.json'), true);
		return Results::retInst()->retFormSimpleSuccessResultData(__LINE__);
		
	}//getInfoByGeoAddr
	
	//да, копипаста, но так удобней
	public function getInfoByGeoCoords(&$addrInfo_ARR_REF, $isTestRun_BOO, $visitName_STR, $geoCoords_STR) {
		
		$_se	=	$_he	=	$_su	=	0; $_tr	=	'';
		
		if ($isTestRun_BOO) { goto APIResp; }
		
		$queryParams_ARR	=	array(
			
			'geocode'	=>	$geoCoords_STR,
			'sco'	=>	'longlat',
			'kind'	=>	'metro',
			'results'	=>	_YANDEX_GEO_MAX_METROS_COUNT_INT
			
		);
		
		$resultData_ARR	=	$this->getRequestToGeoAPI($addrInfo_ARR_REF, $visitName_STR, $queryParams_ARR);
		
		if (Results::retInst()->getIsResultDataSucceed($resultData_ARR, $_se, $_he, $_su, $_tr)) {
			
			return Results::retInst()->retFormSimpleSuccessResultData(__LINE__);
			
		} else { return $resultData_ARR; }
		
		APIResp :
		
		$addrInfo_ARR_REF	=	json_decode(file_get_contents('../Tests/YandexGeoAPITestResp_2.json'), true);
		return Results::retInst()->retFormSimpleSuccessResultData(__LINE__);
		
	}//getInfoByGeoCoords
	
	public function retNameByKindFromAddressArray($kind_STR, $address_ARR) : string {
		
		foreach ($address_ARR['Components'] as $i => $compData_ARR) {
			
			if ($compData_ARR['kind'] == $kind_STR) { return $compData_ARR['name']; }
			
		} return '';
		
	}
		
}

?>