var Task2	=	{
	
	//+
	handleMainFormResp	:	function (AJAXRespData_OBJ, respResultParams_ARR, xFormId_STR) {
		
		//console.log(AJAXRespData_OBJ);
		//respResultParams_ARR[isSuccess_BOO, isRespContentNodeFound_BOO, xFormRespContentNode_OBJ]
		
		//если не было ошибок
		if (respResultParams_ARR[0] && respResultParams_ARR[1]) {
			
			let showResultNode_OBJ	=	respResultParams_ARR[2];
			showResultNode_OBJ.innerHTML	=	'';
			
			let summaryData_OBJ	=	AJAXRespData_OBJ[_RESULT_DEFS_ADD_PARAMS_OBJ]['summary_data'];
			Task2.addRowElementToNode(showResultNode_OBJ, summaryData_OBJ['req_address']);
			Task2.addRowElementToNode(showResultNode_OBJ, summaryData_OBJ['street']);
			Task2.addRowElementToNode(showResultNode_OBJ, summaryData_OBJ['house']);
			
			if (summaryData_OBJ['metros_count'] > 0) {
				
				summaryData_OBJ['metros_list'].forEach(
					
					function(metro_OBJ) {
						
						Task2.addRowElementToNode(showResultNode_OBJ, metro_OBJ.name + "\r\n" + metro_OBJ.descr);
						
					}
				)
				
			}
			
		}
		
	},//Task2.handleMainFormResp()
	
	//+
	addRowElementToNode	:	function (parentNode_OBJ, setVal_STR) {
		
		if (setVal_STR.length == 0) { return false; }
		
		let rowElement_OBJ	=	document.createElement('div');
		rowElement_OBJ.textContent	=	setVal_STR;
		rowElement_OBJ.classList.add('task2-info-row');
		rowElement_OBJ.setAttribute('style', 'white-space: pre;');
		
		parentNode_OBJ.appendChild(rowElement_OBJ);
		
	},//Task2.addRowElementToNode()
	
};//Task2