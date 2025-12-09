<?php

namespace MainApp;

class Singletone {//знаю, здесь опечатка :(
	
	private function __construct() {}
	
	public static function retInst() {
		
		static $insts_ARR	=	array();
		
		if (!key_exists(static::class, $insts_ARR)) {
			
			$insts_ARR[static::class]	=	new (static::class)();
			
		} return $insts_ARR[static::class];
		
	}//retInst
	
	
}

?>