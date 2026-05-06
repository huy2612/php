<?php
//session_start();
Class CartController extends BaseController
{
    private $userModel;
    private $categoryModel;
    private $productModel;
    private $donhangModel;

    public function __construct()
    {
        $this->loadModel('UserModel');
        $this->loadModel("CategoryModel");
        $this->loadModel("ProductModel");
        $this->loadModel('DonHangModel');
        $this->userModel=new UserModel;
        $this->productModel=new ProductModel;
        $this->categoryModel=new CategoryModel;
        $this->donhangModel=new DonHangModel;

    }
    public function addCart()
    {
        $id=$_GET["id"];
        $size=$_POST["size"] ?? "XL";
        $soluong=$_POST["soluong"] ?? 1;
        
        // echo $id;
        // echo $size;
        // echo $soluong;
        if(isset($_SESSION["cart"][$id][$size]))
        {
            if($size)
            $_SESSION["cart"][$id][$size]=$_SESSION["cart"][$id][$size]+$soluong;
            
        }
        else{
            $_SESSION["cart"][$id][$size]=$soluong;
        }
        // echo '<pre>';
        // print_r($_SESSION["cart"]);
        // echo '</pre>';

        echo '<script>history.back()</script>';
        //header("location:javascript://history.go(-1)");
    }

    public function cart()
    {
        $categories=$this->categoryModel->getAllCategories();
        $id=""; $first=0;
        foreach($_SESSION['cart'] as $key=>$value)
        {
            if($first==0)
            {
                $id=$key;
                // echo $id;
                // echo '<br>';
                $first=1;
            }
            else
            {
                $id=$id.', '.$key;
                
            }
            // echo $_SESSION['cart'][$key][]
            // foreach($value as $key2 => $value2)
            // {
            //     echo $key2."=".$value2;
            // }
           
        }

        $products=$this->productModel->getProductById(['*'], [
            'ID_PRODUCT' => $id,
        ], "");
        // print_r($products);
       // echo $_SESSION['cart'][16]['XL'];
        
        //die;

        $this->view("fontend.products.cart",[
            'categories' => $categories,
            'products' => $products,
        ]);
    }

    public function updateCart()
    {
        
        $_SESSION['cart'][$_GET['id']][$_GET['size']]=$_POST['soluong'];
        echo '<script>window.location="index.php?controller=cart&action=cart"</script>';
    }

    public function deleteCart()
    {
        unset($_SESSION['cart'][$_GET['id']][$_GET['size']]);
        echo '<script>window.location="index.php?controller=cart&action=cart"</script>';
        //header("Location:javascript://history.go(-1)");
    }

    public function thanhtoan()
    {
        $id_user=$_SESSION['id_user'];
        $tongtien=$_POST["tt"];
        echo $tongtien;
        $conn=$this->productModel->getConn();
        mysqli_query($conn, "INSERT INTO DONHANG(IDUSER, TRANGTHAI, TONGTIEN) VALUES ($id_user, 0, $tongtien)");
        $iddh=mysqli_insert_id($conn);
        echo '<pre>';
        print_r($_SESSION['cart']);
        echo '</pre>';

        foreach($_SESSION["cart"] as $k=>$value)
        {
            echo $k;
            foreach($_SESSION["cart"][$k] as $key=>$value)
            {
                if(isset($key))
                {
                    $product=$this->productModel->getProduct(["CHITIETSANPHAM"], ["SOLUONG"], [
                        'ID_PRODUCT' => $k,
                        'SIZE' =>$key,
                    ]);
    
    
    
                    $sql="INSERT INTO chitietdonhang(ID_DONHANG, ID_PRODUCT, SOLUONG, SIZE) VALUES ($iddh, $k , $value, '$key')";
                    mysqli_query($conn, $sql);
                    $this->productModel->updateProduct('SOLUONG= '.$product[0]['SOLUONG']-$value.'', 'ID_PRODUCT = '.$k.'');
                    $this->productModel->updateChitiet([$key => $value], $k);
    
                    $product=$this->productModel->countProduct($k);
                    //die($product[0]['SOLUONG']);
                    echo $product[0]['SOLUONG']."<br>";
                    
                    unset($_SESSION['cart'][$k][$key]);
                }else unset($_SESSION['cart'][$k]);

                
            }
        
        
        //$row=mymysqli_query($conn, "SELECT*FROM HANGHOA WHERE ID=$k");

        }
        header("Location: index.php?controller=cart&action=cart");
    }

    public function danhsachdonhang()
    {
        //echo $_SESSION['role'];
        if($_SESSION['role']=='user')
        {
            $id_user=$_SESSION['id_user'];
        }
        
        // echo $_SESSION['id_user'];
        // echo "123";
        $current_page=isset($_GET['page'])? $_GET['page']:1;
        if($_SESSION['role']=='user')
        {
            $total_records=$this->userModel->countAllDonhang($id_user);
        }
        else
        {
            $total_records=$this->userModel->countAllDonhang();
        }
        //echo "123".$current_page.'<br>';
        $limit=4;
        $total_pages=ceil($total_records/($limit));
        if($total_pages<=0)
        {
            $total_pages=1;
        }
        if($current_page<1)
        {
            $current_page=1;
        }
        else if($current_page>$total_pages)
        {
            $current_page=$total_pages;
        }
        
        echo "123".$current_page.'<br>';
        $start=($current_page-1)*$limit;
        

        if($_SESSION['role']=='user')
        {
            $categories=$this->categoryModel->getAllCategories();
            $address=$_SESSION['address'];
            $dongHang=$this->userModel->getDonhang(['USERS', 'DONHANG'], ['donhang.ID_DONHANG', 'donhang.IDUSER', 'TRANGTHAI', 'TONGTIEN', 'donhang.CREATE_AT', 'users.ADDRESS'],[
                'ID_USER' => $id_user,
            ], "donhang.IDUSER=users.ID_USER", ['LIMIT' => [$start, $limit]]);

            $this->view('fontend.products.danhsachdonhang', [
                'donHang' => $dongHang,
                'id_user' => $id_user,
                'current_page' => $current_page,
                'total_pages' => $total_pages,
                'categories' => $categories,
            ]);
        }
        else if($_SESSION['role']=='admin')
        {
            $categories=$this->categoryModel->getAllCategories();
            $dongHang=$this->userModel->getDonhang(['USERS', 'DONHANG'], ['donhang.ID_DONHANG', 'donhang.IDUSER', 'TRANGTHAI', 'TONGTIEN', 'donhang.CREATE_AT', 'users.ADDRESS'],"", "donhang.IDUSER=users.ID_USER", ['LIMIT' => [$start, $limit]]);

            $this->view('fontend.admin.products.danhsachdonhang', [
                'donHang' => $dongHang,
                'current_page' => $current_page,
                'total_pages' => $total_pages,
                'categories' => $categories,
            ]);

        }
    }

    public function chitietdonhang()
    {
        $id_donhang=$_GET['id'];
        $current_page=isset($_GET['page'])? $_GET['page']:1;
        $total_records=$this->donhangModel->countAllProducttrongdonhang($id_donhang);
        $limit=4;
        $total_pages=ceil($total_records/($limit/2));
        if($current_page<1)
        {
            $current_page=1;
        }
        else if($current_page>$total_pages)
        {
            $current_page=$total_pages;
        }
        $start=($current_page-1)*$limit;

        $categories=$this->categoryModel->getAllCategories();
        $products=$this->productModel->getProduct(['chitietdonhang', 'products'], ['ID', 'chitietdonhang.SOLUONG', 'SIZE', 'products.PRODUCT_NAME', 'products.GIA'],[
            'ID_DONHANG' => $id_donhang,
        ], "chitietdonhang.ID_PRODUCT=products.ID_PRODUCT", ['LIMIT' => [$start, $limit]]);

        if($_SESSION['role']=='user')
        {
            $this->view('fontend.products.chitietdonhang', [
                'products' => $products,
                'id_donhang' => $id_donhang,
                'current_page' => $current_page,
                'total_pages' => $total_pages,
                'categories' => $categories,
            ]);
        }
        else if($_SESSION['role']=='admin')
        {
            $this->view('fontend.products.chitietdonhang', [
                'products' => $products,
                'id_donhang' => $id_donhang,
                'current_page' => $current_page,
                'total_pages' => $total_pages,
                'categories' => $categories,
            ]);
        }
        

    }

    public function suadonhang()
    {
        if($_SERVER['REQUEST_METHOD']=="POST")
        {
            if($_SESSION['role']=='admin')
            {
                $id_donhang=$_GET['id'];
                $value=$_POST['submit'];
                if($value=='đã thanh toán')
                {
                    $this->donhangModel->updateDonhang("TRANGTHAI=0", "ID_DONHANG=$id_donhang");
                }
                else
                {
                    $this->donhangModel->updateDonhang("TRANGTHAI=1", "ID_DONHANG=$id_donhang");
                }
            }
            
        }

        echo '<script>history.back();</script>';
    }
}