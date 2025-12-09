<?php

namespace MainApp;

class Responses extends Singletone {
	
	//мд ответа со значениями по умолчанию
	public function retDefAJAXRespData() : array { return $this->retBuildAJAXRespData(); }
	
	public function retBuildAJAXRespData($softErr_INT = 0, $hardErr_INT = 0, $success_INT = 0, $textRes_STR = '', $addParams_ARR = array(), $defMeansError_BOO = _RESULT_DEF_MEANS_ERROR_BOO) : array {
		
		return Results::retInst()->retFormResultData($softErr_INT, $hardErr_INT, $success_INT, $textRes_STR, $addParams_ARR);
		
	}//retGenAJAXRespData
	
}