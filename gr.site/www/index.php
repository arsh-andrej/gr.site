<?php

declare(strict_types = 1);
namespace MainApp;


//файл с константами
require '../Consts.php';

//автозагрузчик
spl_autoload_register(function($loadNS_STR) {
	
	$includeFileName_STR	=	$loadNS_STR;
	
	if (str_contains($loadNS_STR, '\\')) {
		
		$includeFileName_STR	=	explode('\\', $loadNS_STR)[1];
		
	} include '../'.$includeFileName_STR.'.php';
	
});

//объект класса для работы со ссылками
$oRefs	=	Refs::retInst();

//объект класса для работы с ответами
$oResponses	=	Responses::retInst();

//разобрать тек ссылку/запрос
$parsedShortRef_ARR	=	$oRefs->retParseShortRef($_SERVER['REQUEST_URI']);
$isAJAXReq_BOO	=	$parsedShortRef_ARR[2] == 'ajax';

$reqPathElems_ARR	=	$parsedShortRef_ARR[3];
$pathElem_0_STR	=	key_exists(0, $reqPathElems_ARR) ? $reqPathElems_ARR[0] : _REQ_DEF_PATH_ELEM_0_STR;
$pathElem_1_STR	=	key_exists(1, $reqPathElems_ARR) ? $reqPathElems_ARR[1] : '';
$pathElem_2_STR	=	key_exists(2, $reqPathElems_ARR) ? $reqPathElems_ARR[2] : '';

//что вывести при GET-запросе, обычном открытии страницы
$mainContent_STR	=	'';

//что вывести при AJAX-запросе
$mainAJAXRespData_ARR	=	$oResponses->retDefAJAXRespData();

//уникальное "имя" для тек посетителя(32 символа)
$sessVisitName_STR	=	md5($_SERVER['REMOTE_ADDR']);

if ($pathElem_0_STR == 'task2') {
	
	$oTask2	=	Task2::retInst();
	$formDataSource_ARR	=	array();
	
	if ($isAJAXReq_BOO && $pathElem_1_STR == 'handle-form') {
		
		//обработать AJAX-запрос
		$mainAJAXRespData_ARR	=	$oTask2->retHandleMainForm(false, $sessVisitName_STR, $formDataSource_ARR);
		
	} else {
		
		//показать форму
		$mainContent_STR	=	$oTask2->retShowMainForm($sessVisitName_STR);
		
	}
	
} else {
	
	if ($isAJAXReq_BOO) {
		
		$mainAJAXRespData_ARR	=	$oResponses->retBuildAJAXRespData(__LINE__, 0, 0, 'Какая-то ошибка...');
		
	} else {
		
		//главная страница/страница по умолчанию
		$mainContent_STR	=	MainLib::retGenNormalMessage('Выберите задачу');
		
	}
	
}

if ($isAJAXReq_BOO) {
	
	echo json_encode($mainAJAXRespData_ARR);
	
} else {
	
	//подгрузить шаблон сайта
	include './main-template.html';
	
}

?>