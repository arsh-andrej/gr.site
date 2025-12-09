var FNO	=	{};//для разработки и тестов

const _RESULT_DEFS_SOFT_ERR_INT	=	'resp_se';
const _RESULT_DEFS_HARD_ERR_INT	=	'resp_he';
const _RESULT_DEFS_SUCCESS_INT	=	'resp_su';
const _RESULT_DEFS_TEXT_RES_STR	=	'resp_tr';
const _RESULT_DEFS_ADD_PARAMS_OBJ	=	'resp_ap';

const _REQ_DEFS_MODE_STR	=	'rm';
const _RESULT_ADD_PARAMS_DEFS_IS_SUCCESS_INT	=	'resp_ap_isu';

MainLib.xForms	=	{
	
	//+
	protoOfAJAXRespData_OBJ	:	{
		
		[_RESULT_DEFS_SOFT_ERR_INT]	:	0,
		[_RESULT_DEFS_HARD_ERR_INT]	:	0,
		[_RESULT_DEFS_SUCCESS_INT]	:	0,
		[_RESULT_DEFS_TEXT_RES_STR]	:	'',
		[_RESULT_DEFS_ADD_PARAMS_OBJ]	:	{}
		
	},//MainLib.xForms.protoOfAJAXRespData_OBJ
	
	//+
	onSendButtonClick	:	function (xFormNode_OBJ, xSendButtonNode_OBJ, handleContext = null, encodeVals_INT = 1) {
		
		FNO	=	xFormNode_OBJ;//для разработки и тестов
		
		if (!(xFormNode_OBJ instanceof HTMLElement) || !(xSendButtonNode_OBJ instanceof HTMLElement)) { console.error('Объект формы или кнопки не передан'); return; }
		
		//получить все узлы с классом x-input находящиеся в форме xFormNode_OBJ
		let xInputsResult_ARR	=	MainLib.classActs.retFindNodesByClass(xFormNode_OBJ, 'x-input', 1, 1);
		if (xInputsResult_ARR[3] == 0) { console.error('Поля и вводы не найдены'); return; }
		
		//получить id, name и value всех x-input в виде массива [id, name, value]
		let xFormInputData_ARR	=	MainLib.xForms.getInputsValsByNodes(xInputsResult_ARR[2], xInputsResult_ARR[3], encodeVals_INT);
		
		//получить мд csrf
		let CSRFData_ARR	=	JSON.parse(xFormNode_OBJ.dataset.csrf_data);
		
		//имя поля
		let CSRFFieldName_STR	=	CSRFData_ARR[0];
		
		//CSRF токен
		let CSRFFieldVal_STR	=	CSRFData_ARR[1];
		
		//подготовить объект тела POST
		let POSTParams_OBJ	=	{
			
			//ID формы
			'a'	:	xFormNode_OBJ.id,
			
			//ID кнопки
			'b'	:	xSendButtonNode_OBJ ? xSendButtonNode_OBJ.id : '',
			
			//массив всех x-input в виде массива [[id, name, value]]
			'c'	:	xFormInputData_ARR[0],
			
			//объект сопоставлений вида name : index(в 'c')
			'd'	:	xFormInputData_ARR[1]
			
		};
		
		//CSRF токен, имя поля(ввода) : значение
		POSTParams_OBJ[CSRFFieldName_STR]	=	CSRFFieldVal_STR;
		
		//console.log(POSTParams_OBJ);
		//console.log(xInputsVals_ARR);
		
		MainLib.xForms.sendAJAXReq(xFormNode_OBJ.dataset.req_addr, POSTParams_OBJ, handleContext, xFormNode_OBJ.id);
		
	},//MainLib.xForms.onSendButtonClick()
	
	//+
	getInputsValsByNodes	:	function (xInputsNodes_ARR, xInputsCount_INT, encodeVals_INT) {
		
		let xInputsVals_ARR	=	[];
		let xFormAssigns_OBJ=	{};
		
		if (xInputsCount_INT > 0) {
			
			for (let i = 0; i < xInputsCount_INT; i++) {
				
				let c_xInputVal_STR	=	MainLib.xForms.getInputValByNode(xInputsNodes_ARR[0], encodeVals_INT);
				let c_pairsCount_INT=	xInputsVals_ARR.length;
				
				xInputsVals_ARR[c_pairsCount_INT]	=	[xInputsNodes_ARR[0].id, xInputsNodes_ARR[0].name, c_xInputVal_STR];
				xFormAssigns_OBJ[xInputsNodes_ARR[0].name]	=	c_pairsCount_INT;
				
			}
			
		} return [xInputsVals_ARR, xFormAssigns_OBJ];
		
	},//MainLib.xForms.getInputsValsByNodes()
	
	//+
	getInputValByNode	:	function (inputNode_OBJ, encodeVals_INT) {
		
		let valPropName_STR	=	MainLib.retTextValPropNameByTag(inputNode_OBJ.tagName);
		if (valPropName_STR === null) { return ''; }
		
		let inputVal_STR	=	inputNode_OBJ[valPropName_STR];
		if (encodeVals_INT) { inputVal_STR	=	encodeURIComponent(inputVal_STR); }
		
		return inputVal_STR;
		
	},//MainLib.xForms.getInputValByNode()
	
	//+
	sendAJAXReq	:	async function (reqAddr_STR, POSTParams_OBJ, handleContext, xFormId_STR = null) {
		
		let addReqMode_BOO = false;
		
		if (reqAddr_STR.includes('?')) {
			
			addReqMode_BOO = !reqAddr_STR.includes(_REQ_DEFS_MODE_STR);
			
		} else { reqAddr_STR	+=	'?'; addReqMode_BOO	=	true; }
		
		if (addReqMode_BOO) { reqAddr_STR	+=	_REQ_DEFS_MODE_STR + '=' + 'ajax'; }
		
		try {
			
			//отправить запрос
			const fetchResp_OBJ	=	await fetch(reqAddr_STR,
				{
					method	:	'POST',
					body	:	JSON.stringify(POSTParams_OBJ),
					headers	:
					{
						'Content-Type': 'application/json; charset=utf-8;'
					}
				}
			);
			
			//выбросить исключение при ошибке в HTTP
			if (!fetchResp_OBJ.ok) { throw new Error('HTTP error ' + fetchResp_OBJ.status); }
			
			//разобрать JSON-строку пришедшую ответом на запрос
			const AJAXRespData_OBJ	=	await fetchResp_OBJ.json();
			
			//этот код выполнится только после УСПЕШНОГО окончания разбора JSON-строки
			MainLib.xForms.handleAJAXResp(true, handleContext, AJAXRespData_OBJ, xFormId_STR);
			
		} catch (error_ANY) {
			
			//ошибка в запросе или при разборе JSON-строки
			console.error("Ошибка AJAX:", error_ANY);
			MainLib.xForms.handleAJAXResp(false, handleContext, {}, xFormId_STR);
			
		}
		
	},//MainLib.xForms.sendAJAXReq()
	
	//+
	//обязательная, промежуточная функция обработки AJAX ответа
	handleAJAXResp	:	function (isHTTPSuccess_BOO, handleContext, AJAXRespData_OBJ, xFormId_STR = null) {
		
		//console.log(AJAXRespData_OBJ);
		let isRespContentNodeFound_BOO	=	false;
		let xFormRespContentNode_OBJ	=	null;
		
		if (xFormId_STR !== null && xFormId_STR.length >= 4) {
			
			let xFormNode_OBJ	=	document.getElementById(xFormId_STR);
			
			if (xFormNode_OBJ instanceof HTMLElement) {
				
				let xRespNodeResult_ARR	=	MainLib.classActs.retFindNodesByClass(xFormNode_OBJ, 'x-resp-content', 0, 1);
				
				//console.log(xFormNode_OBJ);
				//console.log(xRespNodeResult_ARR);
				
				isRespContentNodeFound_BOO	=	xRespNodeResult_ARR[0];
				xFormRespContentNode_OBJ	=	xRespNodeResult_ARR[1];
				
			}
			
		}
		
		let showMessage_BOO	=	false;
		let isSuccess_BOO	=	false;
		
		let _tr	=	'';
		let isTrSet_BOO	=	false;
		
		if (isHTTPSuccess_BOO && MainLib.retCompareProtoAndInst(MainLib.xForms.protoOfAJAXRespData_OBJ, AJAXRespData_OBJ)) {
			
			_tr	=	AJAXRespData_OBJ[_RESULT_DEFS_TEXT_RES_STR];
			isTrSet_BOO	=	_tr !== null && _tr != 'not-set' && _tr.length > 0;
			
			let _ap	=	AJAXRespData_OBJ[_RESULT_DEFS_ADD_PARAMS_OBJ];
			isSuccess_BOO	=	_ap[_RESULT_ADD_PARAMS_DEFS_IS_SUCCESS_INT] > 0;
			
		}
		
		if (!isSuccess_BOO && !isTrSet_BOO) {
			
			_tr	=	'Неизвестная ошибка #js';
			showMessage_BOO	=	true;
			
		} else { showMessage_BOO	=	isTrSet_BOO; }
		
		if (showMessage_BOO) {
			
			if (isRespContentNodeFound_BOO) {
				
				MainLib.Setters.setTextValByElemNode(xFormRespContentNode_OBJ, _tr);
				
			} else { alert(_tr); }
			
		}
		
		if (typeof handleContext === 'function') {
			
			handleContext(AJAXRespData_OBJ, [isSuccess_BOO, isRespContentNodeFound_BOO, xFormRespContentNode_OBJ], xFormId_STR);
			
		}
		
	},//MainLib.xForms.handleAJAXResp()
	
};//MainLib.xForms