<?php

namespace MainApp;

trait Results_T_Checkers {
	
	//вернёт true если "успех" при проверке $resultData_ARR
	public function getIsResultDataSucceed(
		
		$resultData_ARR,
		
		&$softErr_INT_REF, &$hardErr_INT_REF,
		&$success_INT_REF, &$textRes_STR_REF,
		
		/*
		перетаскивать значения softErr_INT_REF, hardErr_INT_REF, success_INT_REF, textRes_STR_REF
		если "успех", при ошибке перетаскиваются всегда
		*/
		$changeIfSuccess_BOO	=	false,
		
		//смотри описание retIsSuccess()
		$defMeansError_BOO	=	_RESULT_DEF_MEANS_ERROR_BOO,
		
	) : bool {
		
		$isSuccess_BOO	=	$this->retIsResultDataSucceed($resultData_ARR, $defMeansError_BOO);
		$isChangeRequired_BOO	=	!$isSuccess_BOO || ($isSuccess_BOO && $changeIfSuccess_BOO);
		
		if ($isChangeRequired_BOO) {
			
			$this->getCopyResultData($softErr_INT_REF, $hardErr_INT_REF,$success_INT_REF, $textRes_STR_REF, $resultData_ARR);
			
		} return $isSuccess_BOO;
		
	}//getIsResultDataSucceed
	
	public function getCopyResultData(&$softErr_INT_REF, &$hardErr_INT_REF, &$success_INT_REF, &$textRes_STR_REF, $resultData_ARR) {
		
		$softErr_INT_REF	=	$resultData_ARR[_RESULT_DEFS_SOFT_ERR_INT];
		$hardErr_INT_REF	=	$resultData_ARR[_RESULT_DEFS_HARD_ERR_INT];
		$success_INT_REF	=	$resultData_ARR[_RESULT_DEFS_SUCCESS_INT];
		$textRes_STR_REF	=	$resultData_ARR[_RESULT_DEFS_TEXT_RES_STR];
		
	}//getCopyResultData
	
	public function retIsResultDataSucceed($resultData_ARR, $defMeansError_BOO = _RESULT_DEF_MEANS_ERROR_BOO) : bool {
		
		return $this->retIsSuccess($resultData_ARR[_RESULT_DEFS_SOFT_ERR_INT], $resultData_ARR[_RESULT_DEFS_HARD_ERR_INT], $resultData_ARR[_RESULT_DEFS_SUCCESS_INT], $defMeansError_BOO);
		
	}//retIsResultDataSucceed
	
	/*
	 * @param bool $defMeansError_BOO если передать true, то значения по умолчанию(== 0) для $softErr_INT, $hardErr_INT, $success_INT будут считаться "сообщением" о провале/ошибке. Т.е. все три переменные должны быть == 0.
	 * */
	public function retIsSuccess($softErr_INT, $hardErr_INT, $success_INT, $defMeansError_BOO = _RESULT_DEF_MEANS_ERROR_BOO) : bool {
		
		if ($softErr_INT + $hardErr_INT == 0) {
			
			//значит ошибок не было, но...
			
			if ($success_INT == 0) {
				
				//значит и успеха тоже не было
				
				if ($defMeansError_BOO) {
					
					//стоят значения по умолчанию, значит результат "провал/ошибка"
					return false;
					
				} else { return true; }
				
			} else { return true; }
			
		} else { return false; }
		
	}//retIsSuccess
	
	public function retIsError($softErr_INT, $hardErr_INT, $success_INT, $defMeansError_BOO = _RESULT_DEF_MEANS_ERROR_BOO) {
		
		return !$this->retIsSuccess($softErr_INT, $hardErr_INT, $success_INT, $defMeansError_BOO);
		
	}
	
}

?>