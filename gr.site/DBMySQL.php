<?php

namespace MainApp;
use PDO;

class DBMySQL extends Singletone {
	
	public ?object $oDBConnect	=	null;
	public bool $haveTried_BOO	=	false;
	public bool $tryResult_BOO	=	false;
	
	//открывает соединение с БД если оно не было открыто ранее
	public function retInitConnect($DBName_STR, $DBUserName_STR, $DBUserPassw_STR, $DBHost_STR = 'localhost', $DBPort_INT = '3306') {
		
		$result_BOO	=	false;
		
		if ($this->haveTried_BOO) {
			
			$result_BOO	=	$this->tryResult_BOO;
			
		} else {
			
			//попыток не было, пробуем подключиться
			$this->haveTried_BOO	=	true;
			
			try {
				
				$this->oDBConnect	=	new PDO(
					
					'mysql:'.
					'dbname='.$DBName_STR.
					';host='.$DBHost_STR.
					';port='.$DBPort_INT,
					$DBUserName_STR,
					$DBUserPassw_STR,
					array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8', PDO::MYSQL_ATTR_FOUND_ROWS => true)
					
				); $result_BOO	=	true;
				
			} catch (PDOException $PDOExcept_OBJ) { $result_BOO	=	false; }
			
			$this->tryResult_BOO	=	$result_BOO;
			
		} return $result_BOO;
		
	}//retInitConnect
	
}

?>