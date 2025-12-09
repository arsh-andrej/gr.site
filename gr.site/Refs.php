<?php

namespace MainApp;

class Refs extends Singletone {
	
	//разбирает ссылку вида /elem1...elemN?k=v...k=v на элементы
	public function retParseShortRef(string $shortRef_STR) : array {
		
		$origLen_INT=	strlen($shortRef_STR);
		$QMPos_INT	=	strpos($shortRef_STR, '?');
		$isQMPassed_BOO	=	$QMPos_INT !== false;
		
		$resultPath_STR	=	'/'; $resultPath_ARR	=	array();
		$resultQuery_STR=	''; $resultQuery_ARR	=	array();
		
		if ($isQMPassed_BOO && $QMPos_INT + 1 < $origLen_INT) {
			
			//? передан
			$rawQuery_STR	=	substr($shortRef_STR, $QMPos_INT + 1);
			$rawPairs_ARR	=	explode('&', $rawQuery_STR);
			$pairsCount_INT	=	0;
			
			foreach ($rawPairs_ARR as $i => $queryPair_STR) {
				
				if (!str_contains($queryPair_STR, '=')) { continue; }
				$queryPair_ARR	=	explode('=', $queryPair_STR);
				
				$val_ANY	=	$queryPair_ARR[1];
				if (strlen($val_ANY) == 0) { continue; }
				
				$key_STR	=	$queryPair_ARR[0];
				if (strlen($key_STR) == 0) { continue; }
				
				$resultQuery_ARR[$key_STR]	=	$val_ANY;
				
				if ($pairsCount_INT > 0) { $resultQuery_STR	.=	'&'; }
				
				$resultQuery_STR	.=	$key_STR.'='.$queryPair_ARR[1];
				$pairsCount_INT++;
				
			}
			
		}
		
		if ($origLen_INT > 1 && $shortRef_STR[1] != '?') {
			
			$rawPath_STR	=	'';
			
			if ($isQMPassed_BOO) {
				
				$rawPath_STR	=	substr($shortRef_STR, 0, $QMPos_INT);
				
			} else { $rawPath_STR	=	$shortRef_STR; }
			
			$rawPath_STR	=	$this->retFixPath($rawPath_STR);
			$resultPath_STR	=	$rawPath_STR;
			
			if (strlen($rawPath_STR) > 1) { $resultPath_ARR	=	explode('/', substr($rawPath_STR, 1)); }
			
		}
		
		$reqMode_STR	=	_REQ_MODE_DEF_MODE_STR;
		
		if (key_exists(_REQ_DEFS_MODE_STR, $_POST)) {
			
			$reqMode_STR	=	$_POST[_REQ_DEFS_MODE_STR];
			
		} else {
		if (key_exists(_REQ_DEFS_MODE_STR, $_GET)) {
			
			$reqMode_STR	=	$_GET[_REQ_DEFS_MODE_STR];
			
		} } $reqMode_STR	=	!in_array($reqMode_STR, array('get', 'ajax')) ? _REQ_MODE_DEF_MODE_STR : $reqMode_STR;
		
		return array($resultPath_STR, $resultQuery_STR, $reqMode_STR, $resultPath_ARR, $resultQuery_ARR);
		
	}//retParseShortRef
	
	//удаляет повторяющиеся / и добавляет / в начало(если его там нет) и удаляет / в конце
	//правильная ссылка /elem0/elem1/elem2/elem3...
	public function retFixPath($path_STR) : string {
		
		$pathLen_INT	=	strlen($path_STR);
		
		if ($pathLen_INT == 0) {
			
			$path_STR	=	'/';
			
		} else { $path_STR	=	'/'.trim($path_STR, '/'); }
		
		return preg_replace('#\/+#', '/', $path_STR);
		
	}//retFixPath
	
}

?>