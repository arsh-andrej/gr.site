MainLib.classActs	=	{
	
	//class_STR - это один класс
	//вернёт true если есть такой класс у elemNode_OBJ
	retHasNodeClass   :   function (elemNode_OBJ, class_STR) {
		
		//return new RegExp("(^|\\s)" + class_STR.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'); + "(\\s|$)").test(elemNode_OBJ.className);
		
	},//MainLib.classActs.retHasNodeClass
	
	//findAllNodes_INT - передать 0 если нужен первый попавшийся элемент, 1 - если нужны все
	retFindNodesByClass  :   function (insideNode_OBJ, findClass_STR, findAllNodes_INT = 1, testChilds_INT = 1) {
		
		//0 : false - будет true если найден хотя бы 1 узел
		//1 : {} - объект найденного узла если нужен был только первый попавшийся(findAllNodes_INT == 0)
		//2 : [] - массив узлов если нужны все узлы(findAllNodes_INT == 1)
		//3 : 0 - количество найденных узлов
		let result_ARR  =   [false, {}, [], 0];
		
		//массив результата вызова в рекурсии
		let callResult_ARR  =   [];
		
		//insideNode_OBJ.children;
		
		//insideNode_OBJ.childElementCount;
		
		for (let i = 0; i < insideNode_OBJ.childElementCount; i++) {
			
			let c_elemNode_OBJ =   insideNode_OBJ.children[i];
			
			if (c_elemNode_OBJ.classList.contains(findClass_STR)) {
			//if (MainLib.classActs.retHasNodeClass(c_elemNode_OBJ, findClass_STR)) {
				
				//если нужно найти первый попавшийся узел
				if (findAllNodes_INT == 0) {
					
					result_ARR  =   [true, c_elemNode_OBJ, [], 0];
					break;
					
				} else {
					
					//нужно найти абсолютно все узлы
					result_ARR[0]	=	true;
					result_ARR[2][result_ARR[3]]	=	c_elemNode_OBJ;
					result_ARR[3]	=	result_ARR[3] + 1;
					
				}//если нужно найти первый попавшийся узел
				
			}
			
			if (testChilds_INT == 1 && c_elemNode_OBJ.childElementCount > 0) {
				
				if (findAllNodes_INT == 0) {
					
					call_result_ARR  =   MainLib.classActs.retFindNodesByClass(c_elemNode_OBJ, findClass_STR, findAllNodes_INT, testChilds_INT);
					
					if (call_result_ARR[0]) { result_ARR  =   call_result_ARR; break; }
					
				} else {
					
					call_result_ARR	=	MainLib.classActs.retFindNodesByClass(c_elemNode_OBJ, findClass_STR, findAllNodes_INT, testChilds_INT);
					
					if (call_result_ARR[0]) {
						
						//нужно найти абсолютно все узлы
						result_ARR[0]	=	true;
						result_ARR[2]	=	result_ARR[2].concat(call_result_ARR[2]);
						result_ARR[3]	=	result_ARR[3] + call_result_ARR[3];
						
					}
					
				}
				
			}
			
		} return result_ARR;
		
	},//MainLib.classActs.retFindNodesByClass
	
	
};//MainLib.classActs