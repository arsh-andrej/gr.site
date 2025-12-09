<?php

namespace MainApp;

//для действий не трубующих связи с БД
class MainLib {
	
	public static function retGenHTMLElemId() : string {
		
		static $elemsCount_INT	=	0;
		return 'eid'.++$elemsCount_INT;
		
	}
	
	public static function retGenErrorMessage($text_STR) : string {
		
		return self::retGenMessage($text_STR, 'm-error');
		
	}
	
	public static function retGenNormalMessage($text_STR) : string {
		
		return self::retGenMessage($text_STR, 'm-normal');
		
	}
	
	public static function retGenMessage($text_STR, $addClass_STR = '') : string {
		
		$addClass_STR	=	$addClass_STR != '' ? ' '.$addClass_STR : $addClass_STR;
		
		return '<div class="message'.$addClass_STR.'">'.$text_STR.'</div>';
		
	}
	
}