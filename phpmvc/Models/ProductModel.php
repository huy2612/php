
<?php 
class ProductModel extends BaseModel
{
    const TABLE_NAME="PRODUCTS";
    public function getAllProduct($select=['*'], $limit=['LIMIT' => ['0', '4']])
    {
        //echo self::TABLE_NAME;
        return $this->getAll(self::TABLE_NAME, $select, $limit);
    }

    public function getProductById($select=['*'], $dieukien=['ID_PRODUCT' => 1], $limit=['LIMIT' => ['0', '4']])
    {
        $first=0;
        $dkString="";
        //print_r($dieukien);
        foreach($dieukien as $key=>$value)
        {
            if($first==0)
            {
                if($value!="")
                {
                    
                    if($key=='PRODUCT_NAME' || $key=='ANH' || $key=='MOTA')
                    {
                        $dkString= $key." LIKE '%".$value."%'";
                    }
                    else
                    {
                        $dkString= $key." = ".$value."";
                    }
                    
                    $first=1;
                    
                    
                }
                    
                    
            }
            else
            {
                if($value!="")
                {
                
                    if($key=='PRODUCT_NAME' || $key=='ANH' || $key=='MOTA')
                    {
                        $dkString=$dkString.' AND '.$key." LIKE '%".$value."%'";
                    }
                    else
                    {
                        $dkString=$dkString.' AND '.$key." = ".$value."";
                    }
                    

                    
                    
                }
                
            }
            if($value!="")
            {
                if($key=='ID_PRODUCT')
                {
                    //echo "1";
                    $dkString=$key.' IN('.$value.')';
                }
            }
            
        }
        //echo $dkString;
        return $this->getById([self::TABLE_NAME], $select, $dkString, $limit);
    }

    public function deleteChitiet($dk)
    {
        $this->delete("CHITIETSANPHAM", $dk);
    }

    public function deleteSPByID($dk)
    {
        // $dk="";
        // foreach($id as $key=>$value)
        // {
        //     $dk=$key.'='.$value;
        // }
        return $this->delete(self::TABLE_NAME, $dk);
    }

    public function addProduct($data)
    {
        // echo '<pre>';
        //     print_r($data);
        // echo '</pre>';
        $s="SELECT count(PRODUCT_NAME) AS COUNT FROM PRODUCTS WHERE PRODUCT_NAME='".$data['PRODUCT_NAME']."'";
        
        $kq=$this->_query($s);
        $row=mysqli_fetch_assoc($kq);
        $count=$row['COUNT'];
        
        if($count==0)
        {
            $sql="INSERT INTO PRODUCTS(ID_CATEGORY, PRODUCT_NAME, GIA, GIAVON, SOLUONG, ANH, MOTA) VALUES (".$data['ID_CATEGORIES'].", '".$data['PRODUCT_NAME']."', ".$data['GIA'].", ".$data['GIAVON'].", ".$data['SOLUONG'].", '".$data['ANH']."', '".$data['MOTA']."' )";
            $this->add($sql);
            //die($sql);
            //thêm vao  bang chi tiet
            $id_product= mysqli_insert_id($this->conn);
            foreach($data['SIZE'] as $key=>$value)
            {
                $sql1="INSERT INTO chitietsanpham(ID_PRODUCT, SOLUONG, SIZE) VALUES ($id_product, $value, '".$key."')";
                $this->add($sql1);
            }

            return "lưu thành công";
        }
        else
        return "đã có sản phẩm này";
        
    }

    public function getProduct($table=[self::TABLE_NAME] ,$select=["*"], $dieukien=[], $dieukienphu="", $limit=['LIMIT' => ["0", "4"]])
    {
        $first=0;
        $dkString="";
        foreach($dieukien as $key=>$value)
        {
            if($first==0)
            {
                if($value!="")
                {
                    
                    if($key=='PRODUCT_NAME' || $key=='ANH' || $key=='MOTA')
                    {
                        $dkString= $key." LIKE '%".$value."%'";
                    }
                    else if($key=='SIZE')
                    {
                        $dkString= $key." = '".$value."'";
                    }
                    else if($key=='GIA')
                    {
                        $dkString= $key.$value;
                    }
                    else
                    {
                        $dkString= $key." = ".$value."";
                    }
                    $first=1;
                    
                    
                }
                    
                    
            }
            else
            {
                if($value!="")
                {
                    if($key=='PRODUCT_NAME' || $key=='ANH' || $key=='MOTA')
                    {
                        $dkString=$dkString.' AND '.$key." LIKE '%".$value."%'";
                    }
                    else if($key=='SIZE')
                    {
                        $dkString= $dkString.' AND '.$key." = '".$value."'";
                    }
                    else if($key=='GIA')
                    {
                        $dkString= $dkString.' AND '.$key.$value;
                    }
                    else
                    {
                        $dkString=$dkString.' AND '.$key." = ".$value."";
                    }
                    
                }
                
            }
            if($value!="")
            {
                if($key=='ID_PRODUCT')
                {
                    $dkString=$key.' IN('.$value.')';
                }
            }
            
        }

        if($dieukienphu!="" && $dkString!="")
        {
            $dkString=$dieukienphu.' AND '.$dkString;
        }
        else if($dieukienphu!="")
        {
            $dkString=$dieukienphu;
        }

        return $this->getById($table, $select, $dkString, $limit);
    }
    
    public function getConn()
    {
        $conn= $this->conn;
        return $conn;
    }

    public function countProduct($id, $size="")
    {
        $dk="";
        if($size=="")
        {
            $dk="ID_PRODUCT=$id";
        }
        else
        {
            $dk="ID_PRODUCT=$id AND SIZE='$size'";
        }
        return $this->getById(['CHITIETSANPHAM'], ["SUM(SOLUONG) AS SOLUONG"], $dk, "");
    }

    public function countAllProduct($id="")
    {
        if($id!="")
        {
            $id="ID_CATEGORY=$id";
        }
        $soluong= $this->getById(["PRODUCTS"], ["COUNT(ID_PRODUCT) AS SOLUONG"], $id, "");
        return $soluong[0]['SOLUONG'];
    }

    public function updateProduct($data="", $dieukien="")
    {
        // echo $data;
        // echo '<br>';
        // echo $dieukien;

        return $this->update(self::TABLE_NAME, $data, $dieukien);
    }

    public function updateChiTiet($data, $id_product)
    {
        foreach($data as $key=>$value)
        {
            $this->update("CHITIETSANPHAM", "SOLUONG=$value", "ID_PRODUCT='$id_product' AND SIZE='$key'");
        }
    }
}