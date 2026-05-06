
<?php
//session_start();
class ProductController extends BaseController
{
    private $productModel;
    private $categoryModel;
    public function __construct()
    {
        $this->loadModel("ProductModel");
        $this->loadModel('CategoryModel');
        $this->productModel= new ProductModel;
        $this->categoryModel= new CategoryModel;
    }

    public function chiTiet()
    {
        $id_product=$_GET['id'];

        //echo $id_product;
        
        $product=$this->productModel->getProductById(['*'], ['ID_PRODUCT' => $id_product]);
        $categories=$this->categoryModel->getAllCategories();
        // echo '<pre>';
        // print_r($categories);
        // echo '</pre>';
        $this->view('fontend.products.detail', [
            'product' => $product,
            'categories' => $categories,
        ]);

    }

    public function index()
    {
        $id_category="";
        $current_page=isset($_GET['page'])? $_GET['page']:1;
        $total_records=$this->productModel->countAllProduct($id_category);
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
        //echo '<script>alert("URL của trang web hiện tại là: " + window.location.href);</script>';

        //echo $_SERVER["REQUEST_URI"]; 
        //echo "123";
        
        $product_name=$_POST['product-name'] ?? "";
        //echo $product_name.'<br>';
        $size=$_POST['size'] ?? "";
        $gia=$_POST['gia'] ?? "";
        if(isset($_GET['id']))
        {
            $id_category=$_GET['id'];
            $products=$this->productModel->getProduct(["PRODUCTS", "CHITIETSANPHAM"], ['products.ID_PRODUCT', 'ID_CATEGORY', 'PRODUCT_NAME', 'GIA', 'GIAVON', 'ANH', 'chitietsanpham.SOLUONG'], [
                'ID_CATEGORY' => $id_category,
                'PRODUCT_NAME' => $product_name,
                'SIZE' => $size,
                'GIA' => $gia,
            ], "products.ID_PRODUCT=CHITIETSANPHAM.ID_PRODUCT",['LIMIT' => [$start, $limit]]);
        }
        else
        {
            $products=$this->productModel->getProduct(["PRODUCTS", "CHITIETSANPHAM"], ['products.ID_PRODUCT', 'ID_CATEGORY', 'PRODUCT_NAME', 'GIA', 'GIAVON', 'ANH', 'chitietsanpham.SOLUONG, SIZE'], [
                'PRODUCT_NAME' => $product_name,
                'SIZE' => $size,
                'GIA' => $gia,
            ], "products.ID_PRODUCT=CHITIETSANPHAM.ID_PRODUCT", ['LIMIT' => [$start, $limit]]);
        }
        $categories=$this->categoryModel->getAllCategories();
        // echo '<pre>';
        //     print_r($products);
        //     echo '</pre>';
        //echo "13";
        $this->view("fontend.products.index", [
            'products'=>$products,
            'categories' => $categories,
            'total_pages' => $total_pages,
            'current_page' => $current_page,
            'id_category' => $id_category,
        ]);
        

    }

    

    public function themSp()
    {
        $upload_err="";
        if($_SESSION['role']=='admin')
        {
            if($_SERVER['REQUEST_METHOD']=="POST")
            {
                $file=$_FILES['anh'];
                echo '<pre>';
                print_r($file);
                echo '</pre>';
            // echo $_POST['soluongXL'] + $_POST['soluongX'];
                $soluongXL=$_POST['soluongXL'];
                $soluongX=$_POST['soluongX'];
                
                //dổi tên file
                $filename=explode('.', $file['name']);
                $ext=end($filename);
                $newfilename=uniqid().'.'.$ext;
                $newPath='img/'.$newfilename;

                $allow_ext=['png', 'jpg', 'jpeg'];
                if(in_array($ext, $allow_ext))
                {
                    $upload=move_uploaded_file($file['tmp_name'], $newPath);
                    if(!$upload)
                    {
                        $upload_err="upload err";
                    }
                    else{
                        $this->productModel->addProduct(
                            [
                                'ID_CATEGORIES' => $_POST['id_category'],
                                'PRODUCT_NAME' => $_POST['product_name'],
                                'GIA' => $_POST['gia'],
                                'GIAVON' =>$_POST['giavon'],
                                'SOLUONG' => $soluongX + $soluongXL,
                                'ANH' => $newPath,
                                'MOTA' => $_POST['mota'],
                                'SIZE' => ['XL' => $soluongXL, 'X' => $soluongX],
                            ]
                        );
                    }
                    
                }
            }  
            $categories=$this->categoryModel->getAllCategories();
            $this->view('fontend.admin.products.addProduct', [
                'categories' => $categories,
                'err' =>$upload_err,
            ]);
        }
        else
        {
            
            echo '<script>history.back();</script>';
        }
        
        
        
    }

    public function productList()
    {
        if($_SESSION['role']=='admin')
        {
            $id_category="";
            $current_page=isset($_GET['page'])? $_GET['page']:1;
            $total_records=$this->productModel->countAllProduct($id_category);
            $limit=8;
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
            //echo '<script>alert("URL của trang web hiện tại là: " + window.location.href);</script>';
            echo $total_records;
            //echo $_SERVER["REQUEST_URI"]; 
            //echo "123";
            
            $product_name=$_POST['product-name'] ?? "";
            $size=$_POST['size'] ?? "";
            $gia=$_POST['gia'] ?? "";
            if(isset($_GET['id']))
            {
                $id_category=$_GET['id'];
                $products=$this->productModel->getProduct(["PRODUCTS", "CHITIETSANPHAM"], ['products.ID_PRODUCT', 'ID_CATEGORY', 'PRODUCT_NAME', 'GIA', 'GIAVON', 'ANH', 'chitietsanpham.SOLUONG', 'CREATE_AT', 'UPDATE_AT'], [
                    'ID_CATEGORY' => $id_category,
                    'PRODUCT_NAME' => $product_name,
                    'SIZE' => $size,
                    'GIA' => $gia,
                ], "products.ID_PRODUCT=CHITIETSANPHAM.ID_PRODUCT",['LIMIT' => [$start, $limit]]);
            }
            else
            {
                $products=$this->productModel->getProduct(["PRODUCTS", "CHITIETSANPHAM"], ['products.ID_PRODUCT', 'ID_CATEGORY', 'PRODUCT_NAME', 'GIA', 'GIAVON', 'ANH', 'chitietsanpham.SOLUONG', 'CREATE_AT', 'UPDATE_AT'], [
                    'PRODUCT_NAME' => $product_name,
                    'SIZE' => $size,
                    'GIA' => $gia,
                ], "products.ID_PRODUCT=CHITIETSANPHAM.ID_PRODUCT", ['LIMIT' => [$start, $limit]]);
            }
            $categories=$this->categoryModel->getAllCategories();
            
            //echo "13";
            $this->view("fontend.admin.products.productlist", [
                'products'=>$products,
                'categories' => $categories,
                'total_pages' => $total_pages,
                'current_page' => $current_page,
                'id_category' => $id_category,
            ]);
        }
        else{
            echo '<script>history.back();</script>';
        }
        
    }
    
    public function updateProduct()
    {
        if($_SESSION['role']=='admin')
        {
            $id_product=$_GET['id'];
            $product=$this->productModel->getProduct(["PRODUCTS"], ["*"], [
                'ID_PRODUCT' => $id_product,
            ]);
            $soluongXL=$this->productModel->countProduct($id_product, "XL");
            
            $soluongX=$this->productModel->countProduct($id_product, "X");
            $upload_err="";
            if($_SERVER['REQUEST_METHOD']=="POST")
            {
               
                // echo $_POST['soluongXL'] + $_POST['soluongX'];
                $soluongXL=$_POST['soluongXL'];
                $soluongX=$_POST['soluongX'];
                $id_category=$_POST['id_category'];
                $product_name=$_POST['product_name'];
                $gia=$_POST['gia'];
                $giavon=$_POST['giavon'];
                $soluong=$soluongX + $soluongXL;
                $mota=$_POST['mota'];
    
                if($_FILES['anh']['tmp_name']!="")
                {
                    $file=$_FILES['anh'];
                    // echo '<pre>';
                    // print_r($file);
                    // echo '</pre>';
                    //dổi tên file
                    $filename=explode('.', $file['name']);
                    $ext=end($filename);
                    $newfilename=uniqid().'.'.$ext;
                    $newPath='img/'.$newfilename;
                }
                else
                {
                    $filename=explode('.', $product[0]['ANH']);
                    $ext=end($filename);
                    //echo "C:/xampp/htdocs/phpmvc/".$product[0]['ANH'];
                    $newPath=$product[0]['ANH'];
                }
                 //echo "123";
                $allow_ext=['png', 'jpg', 'jpeg'];
                if(in_array($ext, $allow_ext))
                {
                    if(isset($file))
                    {
                        $upload=move_uploaded_file($file['tmp_name'], $newPath);
                    }
                    else{
                        $upload=true;
                    }
                    
                    
                    if(!$upload)
                    {
                        //echo "123";
                        $upload_err="upload err";
                    }
                    else{
    
                        $this->productModel->updateChiTiet(['XL' => $soluongXL, 'X' => $soluongX], $id_product);
                        $this->productModel->updateProduct("ID_CATEGORY=$id_category, PRODUCT_NAME='$product_name', GIA=$gia, GIAVON=$giavon, SOLUONG=$soluong, ANH='$newPath', MOTA='$mota' ", "ID_PRODUCT=$id_product");
                        //die;
                        if(isset($file))
                        {
                            unlink($product[0]['ANH']);
                        }
                        
                        header("Location: index.php?controller=product&action=productList");
                    }
                    
                }
    
            }  
            //echo $newPath;
            $categories=$this->categoryModel->getAllCategories();
            $this->view('fontend.admin.products.updateProduct', [
                'categories' => $categories,
                'product' => $product,
                'err' =>$upload_err,
                'soluongX' => $soluongX,
                'soluongXL' =>$soluongXL,
            ]);
        }
        else{
            echo '<script>history.back();</script>';
        }

        
        
    }

    public function deleteProduct()
    {
        if($_SESSION['role']=='admin')
        {
            $id_product=$_GET['id'];
            $product=$this->productModel->getProduct(["PRODUCTS", "CHITIETSANPHAM"], ['*'], ['ID_PRODUCT'=>$id], "products.ID_PRODUCT=CHITIETSANPHAM.ID_PRODUCT", "");
            $this->productModel->deleteChitiet("ID_PRODUCT=$id_product");
            $this->productModel->deleteSPByID("ID_PRODUCT=$id_product");
            unlink($product[0]['ANH']);
            echo '<script>history.back();</script>';
        }
        else{
            echo '<script>history.back();</script>';
        }
        

        
        
    }
    
}