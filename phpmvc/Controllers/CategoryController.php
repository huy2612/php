<?php 
//session_start();
class CategoryController extends BaseController
{
    private $categoryModel;
    private $productModel;
    public function __construct()
    {
        $this->loadModel("CategoryModel");
        $this->loadModel("ProductModel");
        $this->categoryModel=new CategoryModel;
        $this->productModel=new ProductModel;
    }
    public function index()
    {
        
        $products=$this->productModel->getAllProduct();
        $categories=$this->categoryModel->getAllCategories();
       
        $this->view("fontend.categories.index", [
            'categories' => $categories,
            'products' => $products,
        ]);
    }

    public function addCategory()
    {
        $err="";
        if($_SESSION['role']=='admin')
        {
            if($_SERVER["REQUEST_METHOD"]=="POST")
            {
            $category_name=$_POST['category_name'];
            
            $count=$this->categoryModel->checkCategoryByName($category_name);

            if($count==0)
            {
                $this->categoryModel->addCategory("CATEGORY_NAME", "'$category_name'");
            }
            else{
                $err="đã có loại sản phẩm này";
            }
            
            }

            $this->view('fontend.admin.categories.addCategory', [
                'err' =>$err,
            ]);
        }
        else
        {
            echo '<script>history.back();</script>';
        }
        

    }

    public function categoryList()
    {
        if($_SESSION['role']=='admin')
        {
            $categories=$this->categoryModel->getAllCategories();
            $this->view('fontend.admin.categories.categorylist',[
                'categories' => $categories,
            ]);
        }
        else{
            echo '<script>history.back();</script>';
        }
        
    }

    public function deleteCategory()
    {
        if($_SESSION['role']=='admin')
        {
            $id=$_GET['id'];
            $products=$this->productModel->getProduct(["PRODUCTS", "CHITIETSANPHAM"], ['*'], ['ID_CATEGORY'=>$id], "products.ID_PRODUCT=CHITIETSANPHAM.ID_PRODUCT", "");
            $i="";
           // print_r($products);
            foreach($products as $key)
            {
                //echo $key['ID_PRODUCT'];
                if($i=="")
                {
                    
                    $this->productModel->deleteChitiet("ID_PRODUCT=".$key['ID_PRODUCT']."");
                    unlink($key[0]['ANH']);
                    $i=$key['ID_PRODUCT'];
                }
                else
                {
                    if($i==$key['ID_PRODUCT'])
                    {
                        
                    }
                    else
                    {
                        echo "1";
                        $this->productModel->deleteChitiet("ID_PRODUCT=".$key['ID_PRODUCT']."");
                        unlink($key[0]['ANH']);
                        $i=$key['ID_PRODUCT'];
                       
                    }
                }
                //
            }
            echo "2";
            $this->productModel->deleteSPByID("ID_CATEGORY=$id");
            $this->categoryModel->deleteCategory("ID_CATEGORY=$id");
            echo '<script>history.back();</script>';
        }
        else{
            echo '<script>history.back();</script>';
        }
    }
    public function updateCategory()
    {
        if($_SESSION['role']=='admin')
        {
            
        }
        else{
            echo '<script>history.back();</script>';
        }
    }
}