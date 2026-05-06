<?php
//session_start();
Class UserController extends BaseController
{
    private $userModel;
    private $productModel;
    private $categoryModel;
    private $donhangModel;

    public function __construct()
    {
        $this->loadModel('UserModel');
        $this->loadModel('ProductModel');
        $this->loadModel('CategoryModel');
        $this->loadModel('DonHangModel');

        $this->userModel= new UserModel;
        $this->productModel= new ProductModel;
        $this->categoryModel= new CategoryModel;
        $this->donhangModel=new DonHangModel;
    }

    public function index()
    {
        $nameErr=$sdtErr=$emailErr="";
        if($_SERVER["REQUEST_METHOD"]=="POST")
        {
            $name=$_POST['username'];
            $pass=$_POST['password'];
            $sdt=$_POST['sodienthoai'];
            $email=$_POST['email'];
            $diachi=$_POST['diachi'];
            $count=0;
            if(!preg_match('/^(0?)(3[2-9]|5[6|8|9]|7[0|6-9]|8[0-6|8|9]|9[0-4|6-9])[0-9]{7}$/', $sdt))
            {
                $sdtErr="số điện thoại không hợp lệ";
                $count=1;
            }
            if(!preg_match('/^[a-zA-Z0-9_.-]+@[a-zA-Z0-9-]+.[a-zA-Z0-9-.]+$/', $email))
            {
                $emailErr="email không hợp lệ";
                $count=1;
            }
            
            if($this->userModel->checkName($name)>0)
            {
                $nameErr="đã có tên";
                $count=1;
            }

            if($count==0)
            {
                $this->userModel->addUser(
                    [
                        'ID_ROLE' => 2,
                        'USERNAME' => $name,
                        'PASSWORD' => md5($pass),
                        'PHONE_NUMBER' => $sdt,
                        'EMAIL' => $email,
                        'ADDRESS' => $address,
                    ]
                );

                header('Location: index.php?controller=user&action=dangNhap');
            }

        }

        $this->view('fontend.user.index', [
            'nameErr' => $nameErr,
            'sdtErr' =>$sdtErr,
            'emailErr' =>$emailErr,
        ]);
    }

    public function dangNhap()
    {
        echo '123';
        if($_SERVER["REQUEST_METHOD"]=="POST")
        {
            echo "123";
            $name=$_POST['username'];
            $pass=md5($_POST['password']);

            echo $name;
            echo $pass;
            echo $this->userModel->checkName($name);
            echo $this->userModel->checkPassWord($pass);
            if($this->userModel->checkName($name)>0 && $this->userModel->checkPassWord($pass)>0)
            {
                $user=$this->userModel->getUser(['*'], "USER_NAME='".$name."' AND PASSWORD='".$pass."' ");
                print_r($user);
                $_SESSION['username']=$name;
                echo $_SESSION['username'];
                $_SESSION['id_user']=$user[0]['ID_USER'];
                $_SESSION['address']=$user[0]['ADDRESS'];
                echo $user[0]['ID_ROLE'];
                $role=$this->userModel->getRole($user[0]['ID_ROLE']);
                
                $_SESSION['role']=$role[0]['TEN_ROLE'];
                $_SESSION['cart']=[];
                header("Location: index.php?controller=category&action=index");
            }
        }
        $this->view('fontend.user.dangnhap');
    }

    public function dangXuat()
    {
        
        session_destroy();

        header("Location: index.php?controller=user&action=dangNhap");
    }
    
    public function gotoAdmin()
    {
        if($_SESSION['role']=='admin')
        {
            $count_all_product=$this->productModel->countAllProduct();
            $donhang_danggiao=$this->productModel->getProduct(["DONHANG"], ['COUNT(ID_DONHANG) AS SOLUONG'], [
                'TRANGTHAI' => 0,
            ], "", "");
            if($donhang_danggiao==NULL)
            {
                $donhang_danggiao[0]['SOLUONG']=0;
            }

            $donhang_dathanhtoan=$this->productModel->getProduct(['DONHANG'], ['COUNT(ID_DONHANG) AS SOLUONG', 'SUM(TONGTIEN) AS TONGTIEN'], [
                'TRANGTHAI' => 1,
            ], "", "");

            $product_hetHang=$this->productModel->getProduct(['PRODUCTS'], ['COUNT(ID_PRODUCT) AS SOLUONGP'], [
                'SOLUONG' => 0,
            ], "", "");

            if($donhang_dathanhtoan==NULL)
            {
                $donhang_dathanhtoan=[
                    [
                        'SOLUONG' => 0,
                        'TONGTIEN' => 0,
                    ]
                ];
            }

            $this->view('fontend.admin.index', [
                'count_all_product' => $count_all_product,
                'donhang_danggiao' => $donhang_danggiao,
                'donhang_dathanhtoan' => $donhang_dathanhtoan,
                'product_hetHang' => $product_hetHang,
            ]);
        }
        else
        {
            $this->view('fontend.user.dangnhap');
        }
        
    }
    
}