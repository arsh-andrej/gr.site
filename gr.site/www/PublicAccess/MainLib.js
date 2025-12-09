const MainLib	=	{

	/**
	* Возвращает имя свойства для чтения/присвоения значения для указанного HTML тега.
	* Например, для тега 'input' возвращает 'value', для тега 'div' — 'innerHTML'.
	* Если тег не найден, возвращает null.
	*
	* @param {string} tagName_STR - Имя HTML тега (например, 'input', 'div').
	* @returns {string|null} Имя свойства, или null, если тег не найден в карте.
	* 
	* @example
	* MainLib.retTextValPropNameByTag('input'); // 'value'
	* MainLib.retTextValPropNameByTag('div');   // 'innerHTML'
	* MainLib.retTextValPropNameByTag('span');  // null
	*/
	retTextValPropNameByTag(tagName_STR) {
		
		const oTagsMap	=	new Map([
			
			['input', 'value'],
			['div', 'textContent']
			
		]); return oTagsMap.get(tagName_STR.toLowerCase()) || null;
		
	},//MainLib.retTextValPropNameByTag()
	
	//+
	retCompareProtoAndInst(proto_OBJ, inst_OBJ) {
		
		if (!inst_OBJ || typeof inst_OBJ !== 'object') { return false; }
		
		return Object.keys(proto_OBJ).every(key => inst_OBJ.hasOwnProperty(key));
		
	},//MainLib.retCompareProtoAndInst()
	
};//MainLib