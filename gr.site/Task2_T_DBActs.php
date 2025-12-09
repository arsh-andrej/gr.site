<?php

namespace MainApp;

trait Task2_T_DBActs {
	
	public function logVisitYandexGeoReq($visitIPAddr_STR, $unsafe_geoAddr_STR, $form_geoAddr_STR, $metrosCount_INT) : array {
		
		$_se	=	$_he	=	$_su	=	0; $_tr	=	'';
		
		$isInsertReq_BOO	=	false;
		$oMainApp	=	MainApp::retInst();
		$oDB	=	null;
		
		if ($oMainApp->getDBInst($oDB)) {
			
			//я уверен что здесь не может быть SQL инъекции
			$encoded_unsafe_geoAddr_STR	=	base64_encode($unsafe_geoAddr_STR);
			$encoded_form_geoAddr_STR	=	base64_encode($form_geoAddr_STR);
			
			$isReqInHistory_BOO	=	false;
			$callResult_ARR	=	$this->getHasVisitReqInHistory($isReqInHistory_BOO, $visitIPAddr_STR, $encoded_unsafe_geoAddr_STR);
			
			if (Results::retInst()->retIsResultDataSucceed($callResult_ARR)) {
				
				if ($isReqInHistory_BOO) {
					
					//запрос повторный, записывать нужно только уникальные
					$_su	=	__LINE__;
					
				} else { $isInsertReq_BOO	=	true; }
				
			} else { Results::retInst()->getCopyResultData($_se, $_he, $_su, $_tr, $callResult_ARR); }
			
		} else { $_he	=	__LINE__; $_tr	=	'Подключение к БД не выполнено'; }
		
		if ($isInsertReq_BOO) {
			
			$SQLColsAndVals_ARR	=	array(
				
				'visit_ip_addr'	=>	array($visitIPAddr_STR, true),
				'orig_req_b64'	=>	array($encoded_unsafe_geoAddr_STR, true),
				'form_req_b64'	=>	array($encoded_form_geoAddr_STR, true),
				'metros_count'	=>	array($metrosCount_INT, false),
				'date_time'	=>	array('NOW()', false)
				
			);
			
			$SQLQuery_STR	=	$oMainApp->retGenSimpleDBSQLInsert('visits_yandex_geo_reqs', $SQLColsAndVals_ARR);
			//var_dump($SQLQuery_STR);
			
			$oDBConnect	=	$oDB->oDBConnect;
			$SQLQuery_OBJ	=	$oDBConnect->prepare($SQLQuery_STR);
			$SQLQuery_OBJ->execute();
			
			if ($SQLQuery_OBJ->errorCode() == '00000' && $SQLQuery_OBJ->rowCount() == 1) {
				
				$_su	=	__LINE__;
				
			} else { $_he	=	__LINE__; $_tr	=	$SQLQuery_OBJ->errorInfo(); }
			
		} return Results::retInst()->retFormResultData($_se, $_he, $_su, $_tr);
		
	}//logVisitYandexGeoReq
	
	public function getHasVisitReqInHistory(&$isReqInHistory_BOO_REF, $visitIPAddr_STR, $origReqB64_STR) : array {
		
		$_se	=	$_he	=	$_su	=	0; $_tr	=	'';
		
		$isInsertReq_BOO	=	false;
		$oMainApp	=	MainApp::retInst();
		$oDB	=	null;
		
		if ($oMainApp->getDBInst($oDB)) {
			
			$SQLQuery_STR	=
				'SELECT COUNT(*) FROM visits_yandex_geo_reqs WHERE '.
				'visit_ip_addr = '.'\''.$_SERVER['REMOTE_ADDR'].'\' AND '.
				'orig_req_b64 = \''.$origReqB64_STR.'\'';
			
			$oDBConnect	=	$oDB->oDBConnect;
			$SQLQuery_OBJ	=	$oDBConnect->prepare($SQLQuery_STR);
			$SQLQuery_OBJ->execute();
			
			if ($SQLQuery_OBJ->errorCode() == '00000' && $SQLQuery_OBJ->rowCount() == 1) {
				
				$_su	=	__LINE__;
				$isReqInHistory_BOO_REF	=	$SQLQuery_OBJ->fetchColumn();
				
			} else { $_he	=	__LINE__; $_tr	=	$SQLQuery_OBJ->errorInfo(); }
			
		} else { $_he	=	__LINE__; $_tr	=	'Подключение к БД не выполнено'; }
		
		return Results::retInst()->retFormResultData($_se, $_he, $_su, $_tr);
		
	}//getHasVisitReqInHistory
	
}

?>