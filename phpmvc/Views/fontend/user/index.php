<style>
    @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+JP&display=swap');
* {box-sizing: border-box}
body{
  font-family: 'Noto Sans JP', sans-serif;
}
h1, label{
  color: DodgerBlue;
}
/* Full-width input fields */
  input[type=text], input[type=password] {
  width: 100%;
  padding: 15px;
  margin: 5px 0 22px 0;
  display: inline-block;
  border: none;
  width:100%;
  resize: vertical;
  padding:15px;
  border-radius:15px;
  border:0;
  box-shadow:4px 4px 10px rgba(0,0,0,0.2);
}

input[type=text]:focus, input[type=password]:focus {
  outline: none;
}

hr {
  border: 1px solid #f1f1f1;
  margin-bottom: 25px;
}

/* Set a style for all buttons */
button {
  background-color: #4CAF50;
  color: white;
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  cursor: pointer;
  width: 100%;
  opacity: 0.9;
}

button:hover {
  opacity:1;
}

/* Extra styles for the cancel button */
.cancelbtn {
  padding: 14px 20px;
  background-color: #f44336;
}

/* Float cancel and signup buttons and add an equal width */
.signupbtn {
  float: left;
  width: 100%;
  border-radius:15px;
  border:0;
  box-shadow:4px 4px 10px rgba(0,0,0,0.2);
}

/* Add padding to container elements */
.container {
  padding: 16px;
}

/* Clear floats */
.clearfix::after {
  content: "";
  clear: both;
  display: table;
}

a{
  text-decoration:none;
}
a:hover
{
  opacity: 0.5;
}
</style>
<!--Source frome https://www.w3schools.com/howto/howto_css_signup_form.asp-->
<form action="index.php?controller=user" method='post' >
  <div class="container">
    <h1>Form Đăng Ký</h1>
    <p>Xin hãy nhập biểu mẫu bên dưới để đăng ký. nếu có tài khoản hãy <a href="index.php?controller=user&action=dangNhap">Đăng nhập</a></p>
    <hr>
    <label for="username"><b>User name</b></label>
    <input type="text" placeholder="Nhập tên tài khoản" name="username" required>
    <p style="color: red"><?php echo $nameErr;?></p>

    <label for="password"><b>Mật Khẩu</b></label>
    <input type="password" placeholder="Nhập Mật Khẩu" name="password" required>

    <label for="sodienthoai"><b>Số điện thoại</b></label>
    <input type="text" placeholder="Nhập Số điện thoại" name="sodienthoai" required>
    <p style="color: red"><?php echo $sdtErr;?></p>

    <label for="email"><b>Email</b></label>
    <input type="text" placeholder="Nhập Email" name="email" required>
    <p style="color: red"><?php echo $emailErr;?></p>

    <label for="diachi"><b>Địa chỉ</b></label>
    <input type="text" placeholder="Nhập địa chỉ" name="diachi" required>

    

    <div class="clearfix">
      <button type="submit" class="signupbtn">Sign Up</button>
    </div>
  </div>
</form>