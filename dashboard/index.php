<?php
session_start();

if(!isset($_SESSION['role'])){
    header("Location: /cookeasy/login.php");

}elseif($_SESSION['role']!=2){
    echo"sorry!, you can't access this dashborad  ";
    exit();
}
?>


User dashboard<br>


<?php echo $_SESSION['Username'];?>
<?php echo $_SESSION['Email'];?>
<?php echo $_SESSION['Password'];?>