<?php

namespace MainApp;

//общий класс для методов которые не вынесены в отдельные классы
class MainApp extends Singletone {
	
	public function getDBInst(&$oDB_REF) : bool {
		
		$oDB_REF	=	DBMySQL::retInst();
		
		if (file_exists('../Environment-Dev.json')) {
			
			return $oDB_REF->retInitConnect(
				
				_DB_NAME_STR, _DB_USER_NAME_STR, _DB_USER_PASSW_STR,
				_DB_HOST_STR, _DB_PORT_INT
				
			);
			
		} else {
			
			return $oDB_REF->retInitConnect(
				
				_DB_NAME_STR, _DB_USER_NAME_STR, _DB_USER_PASSW_STR,
				_DOCKER_DB_HOST_STR, _DB_PORT_INT
				
			);
			
		}
		
	}
	
	public function retGenSimpleDBSQLInsert($tableName_STR, $colsAndVals_ARR) {
		
		$_colsSet_STR	=	'';
		$_valsSet_STR	=	'';
		
		foreach ($colsAndVals_ARR as $colName_STR => $valParams_ARR) {
			
			$_colsSet_STR	.=	$colName_STR.', ';
			
			if ($valParams_ARR[1]) {
				
				$_valsSet_STR	.=	'\''.$valParams_ARR[0].'\', ';
				
			} else { $_valsSet_STR	.=	$valParams_ARR[0].', '; }
			
		}
		
		if (count($colsAndVals_ARR) > 0) {
			
			$_colsSet_STR	=	substr($_colsSet_STR, 0, -2);
			$_valsSet_STR	=	substr($_valsSet_STR, 0, -2);
			
		}
		
		return 'INSERT INTO '.$tableName_STR.' ('.$_colsSet_STR.') VALUES ('.$_valsSet_STR.')';
		
	}//retGenSimpleDBSQLInsert
	
	public function retGenCSRFVisitTokensDirPath($visitName_STR) {
		
		return '../CSRFTokens/'.$visitName_STR;
		
	}
	
	public function getGenCSRFToken(&$csrf_STR_REF, $visitName_STR) : bool {
		
		$result_BOO	=	false;
		$visitTokensPath_STR=	$this->retGenCSRFVisitTokensDirPath($visitName_STR);
		
		if (!file_exists($visitTokensPath_STR)) { mkdir($visitTokensPath_STR, 0777); }
		
		$scanned_ANY	=	scandir($visitTokensPath_STR);
		
		if (is_array($scanned_ANY)) {
			
			//удалить предыдущие токены
			foreach ($scanned_ANY as $i => $itemFullName_STR) {
				
				if ($itemFullName_STR == '.' || $itemFullName_STR == '..') { continue; }
				unlink($visitTokensPath_STR.'/'.$itemFullName_STR);
				
			}
			
			//сгенерить токен/имя файла
			$tokenFileName_STR	=	md5(microtime(true).$visitName_STR.rand(1000, 1000000));
			$tokenFilePath_STR	=	$visitTokensPath_STR.'/'.$tokenFileName_STR.'.txt';
			
			//создать файл
			file_put_contents($tokenFilePath_STR, time());
			
			if (file_exists($tokenFilePath_STR)) {
				
				//токен готов к использованию
				$csrf_STR_REF	=	$tokenFileName_STR;
				$result_BOO	=	true;
				
			}
			
		} return $result_BOO;
		
	}//getGenCSRFToken
	
	public function retValidateCSRFTokenByArray($visitName_STR, $array_ARR) : bool {
		
		$result_BOO	=	false;
		
		$CSRFToken_STR	=	key_exists(_FIELD_CSRF_TOKEN_NAME_STR, $array_ARR) ? $array_ARR[_FIELD_CSRF_TOKEN_NAME_STR] : '';
		
		//удалить левые символы
		$CSRFToken_STR	=	preg_replace('#[^a-z0-9]#', '', $CSRFToken_STR);
		
		if (strlen($CSRFToken_STR) == 32) {
			
			$tokensDirPath_STR	=	$this->retGenCSRFVisitTokensDirPath($visitName_STR);
			$result_BOO	=	file_exists($tokensDirPath_STR.'/'.$CSRFToken_STR.'.txt');
			
		} return $result_BOO;
		
	}//retValidateCSRFTokenByArray
	
}

?>