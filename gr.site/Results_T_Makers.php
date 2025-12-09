<?php

namespace MainApp;

trait Results_T_Makers {
	
	public function retFormSimpleSuccessResultData($success_INT, $textRes_STR = '') {
		
		return $this->retFormResultData(0, 0, $success_INT, $textRes_STR);
		
	}
	
	public function retFormSimpleErrorResultData($softErr_INT, $hardErr_INT, $textRes_STR) {
		
		return $this->retFormResultData($softErr_INT, $hardErr_INT, 0, $textRes_STR);
		
	}
	
	public function retFormResultData($softErr_INT = 0, $hardErr_INT = 0, $success_INT = 0, $textRes_STR = '', $addParams_ARR = array(), $defMeansError_BOO = _RESULT_DEF_MEANS_ERROR_BOO) : array {
		
		$isSuccess_INT	=	(int) $this->retIsSuccess($softErr_INT, $hardErr_INT, $success_INT, $defMeansError_BOO);
		
		if ($isSuccess_INT == 0 && $softErr_INT + $hardErr_INT == 0) {
			
			$softErr_INT	=	$hardErr_INT	=	1;
			$textRes_STR	=	'Неизвестная ошибка #'.__LINE__;
			
		} $addParams_ARR[_RESULT_ADD_PARAMS_DEFS_IS_SUCCESS_INT]	=	$isSuccess_INT;
		
		return $this->retBuildResultData($softErr_INT, $hardErr_INT, $success_INT, $textRes_STR, $addParams_ARR);
		
	}
	
	private function retBuildResultData($softErr_INT = 0, $hardErr_INT = 0, $success_INT = 0, $textRes_STR = '', $addParams_ARR = array()) : array {
		
		return array(
			
			_RESULT_DEFS_SOFT_ERR_INT	=>	$softErr_INT,
			_RESULT_DEFS_HARD_ERR_INT	=>	$hardErr_INT,
			_RESULT_DEFS_SUCCESS_INT	=>	$success_INT,
			_RESULT_DEFS_TEXT_RES_STR	=>	$textRes_STR,
			_RESULT_DEFS_ADD_PARAMS_ARR	=>	$addParams_ARR
			
		);
		
	}//retBuildResultData
	
}

?>