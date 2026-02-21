<?php
function users_file_path():string{
	return __DIR__."/users.json";
}

function load_users():array{
	$file=users_file_path();
	if(!file_exists($file)){
		return [];
	}
	$json=file_get_contents($file);
	if($json===false||trim($json)===""){
		return [];
	}
	$data=json_decode($json,true);
	return is_array($data)?$data:[];
}

function save_users(array $users):bool{
	$file=users_file_path();
	$json=json_encode($users,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);
	return file_put_contents($file,$json,LOCK_EX)!==false;
}
?>