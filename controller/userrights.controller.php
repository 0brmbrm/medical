<?php
class ControllerUserRights{
	static public function ctrUserLogin(){
		if (isset($_POST["loginUser"])) {
				$encryptpass = $_POST["loginPass"];
				$table = 'userrights';
				$item = 'username';
				$value = $_POST["loginUser"];
				$answer = (new ModelUserRights)->mdlGetUserCredentials($table, $item, $value);

				if(!empty($answer) && $answer["username"] == $_POST["loginUser"] && $answer["upassword"] == $encryptpass){
					$_SESSION["loggedIn"] = "ok";
					$_SESSION["id"] = $answer["id"];
                    $_SESSION["username"] = $answer["username"];
					
                        echo '<script>
									window.location = "../index.php";
								</script>';
				    
                    
				}else{
					echo '<br><div style="text-align:center;" class="alert alert-danger">User or password incorrect</div>';
				}
			
		}
	}
}