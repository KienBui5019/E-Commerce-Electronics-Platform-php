<?php
session_start();
    require('../lib/coreFunction.php');
    $f = new coreFunction();
    $message= "";
    $success=true;
/* ===== LOGIN ===== */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = sha1($_POST['password']) ?? '';
    if(empty($email) || empty($password))
        $message="vui long nhap cac truong!";

    $sql= "SELECT * FROM user WHERE email = ? AND password = ? AND role = ?";
    $admin = $f->getOne($sql, [$email, $password, 'admin']);
    if (empty($admin)) {
        header("Location: login.php");
    } else {
        $_SESSION['admin'] = $admin['username'];
        
        header("Location: index.php");
    }
}
?>
<div class="login-box">
   <h3>Login</h3>
        <label class="label-login">Email</label>
        <input type="email" name="email" placeholder="Enter email" required>

        <label class="label-login">Password</label>
        <input class="input-login" type="password" name="password" placeholder="Enter password" required>

        <div class="remember">
            <input type="checkbox" name="remember"> <span>Remember me</span>
        </div>

        <button type="submit" name="submit">Login</button>
   </form>
</div>



<style>
/* ép hiển thị form trong layout SB Admin */
.login-box {
    width: 360px;
    margin: 80px auto;
    padding: 25px;
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    display: block;
}

.login-box h3 {
    text-align: center;
    margin-bottom: 20px;
}

.label-login {
    display: block;
    margin-top: 12px;
    font-weight: 600;
}

.login-box input[type="email"],
.login-box input[type="password"] {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.remember {
    margin-top: 10px;
}

.login-box button {
    width: 100%;
    margin-top: 15px;
    padding: 10px;
    background: #4e73df;
    border: none;
    color: white;
    font-weight: bold;
    border-radius: 4px;
    cursor: pointer;
}

.login-box button:hover {
    background: #375adf;
}
</style>
