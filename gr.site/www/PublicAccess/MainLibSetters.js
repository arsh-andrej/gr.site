MainLib.Setters	=	{
	
    /**
    * Устанавливает значение setVal_ANY для elemNode_OBJ в зависимости от тега.
    * Безопасно для innerHTML т.к. использует textContent.
    * @param {HTMLElement} elemNode_OBJ - DOM-узел, для которого устанавливается значение.
    * @param {*} setVal_ANY - Значение, которое будет установлено как содержимое.
    * @returns {void}
    */
	setTextValByElemNode	:	function (elemNode_OBJ, setVal_ANY) {
		
		if (!(elemNode_OBJ instanceof HTMLElement)) { console.error('elemNode_OBJ не узел'); return; }
		const valPropName_STR	=	MainLib.retTextValPropNameByTag(elemNode_OBJ.tagName);
		
		if (valPropName_STR !== null) { elemNode_OBJ[valPropName_STR]	=	setVal_ANY; }
		
	},//MainLib.Setters.setTextValByElemNode()
	
}//MainLib.Setters