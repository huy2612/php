<?php

Class UserModel extends BaseModel
{
    const TABLE_NAME="USERS";
    public function addUser($data)
    {
        $this->_query("INSERT INTO users(ID_ROLE, USER_NAME, PASSWORD, PHONE_NUMBER, EMAIL, ADDRESS) VALUES (".$data['ID_ROLE'].", '".$data['USERNAME']."', '".$data['PASSWORD']."', '".$data['PHONE_NUMBER']."', '".$data['EMAIL']."', '".$data['ADDRESS']."')");
    }

    public function searchUser($select=['*'], $dieukien=['ID_USER' => 1], $limit=['0', '5'])
    {
        $first=0;
        $dkString="";
        foreach($dieukien as $key=>$value)
        {
            if($first==0)
            {
                if($value!="")
                {
                    if($key=='USER_NAME' || $key=='EMAIL' || $key=='ADDRESS' || $key=='PHONE_NUMBER')
                    {
                        $dkString= $key." LIKE '%".$value."%'";
                    }
                    else
                    {
                        $dkString= $key." = ".$value."";
                    }
                    
                }
                    
                    $first=1;
            }
            else
            {
                if($value!="")
                {
                    if($key=='USER_NAME' || $key=='EMAIL' || $key=='ADDRESS' || $key=='PHONE_NUMBER')
                    {
                        $dkString=$dkString.', '.$key." LIKE '%".$value."%'";
                    }
                    else
                    {
                        $dkString=$dkString.' AND '.$key." = ".$value."";
                    }
                    
                }
                
            }
            
        }

        return $this->getById(self::TABLE_NAME, $select, $dkString, $limit);
    }

    public function checkName($data)
    {
        $kq=$this->_query("SELECT* FROM USERS WHERE USER_NAME='$data'");
        $num_row=mysqli_num_rows($kq);
        return $num_row;
    }

    public function checkPassWord($data)
    {
        $kq=$this->_query("SELECT* FROM USERS WHERE PASSWORD='$data'");
        $num_row=mysqli_num_rows($kq);
        return $num_row;
    }

    public function getUser($select=['*'], $dieukien, $limit=['LIMIT' => ['0', '2']])
    {

        return $this->getById([self::TABLE_NAME], $select, $dieukien, $limit);
    }

    public function getDonhang($table=[self::TABLE_NAME] ,$select=["*"], $dieukien=[], $dieukienphu="", $limit=['LIMIT' => ["0", "4"]])
    {
        $first=0;
        $dkString="";
        if($dieukien!="")
        {
            foreach($dieukien as $key=>$value)
            {
                if($first==0)
                {
                    if($value!="")
                    {
                        
                        if($key=='USER_NAME' || $key=='ADDRESS' || $key=='MOTA')
                        {
                            $dkString= $key." LIKE '%".$value."%'";
                        }
                        else if($key=='EMAIL')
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
                        if($key=='USER_NAME' || $key=='ADDRESS' || $key=='MOTA')
                        {
                            $dkString=$dkString.' AND '.$key." LIKE '%".$value."%'";
                        }
                        else if($key=='SIZE')
                        {
                            $dkString= $dkString.' AND '.$key." = '".$value."'";
                        }
                        else if($key=='GIA')
                        {
                            $dkString= $key.$value;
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

    public function getRole($id)
    {
        $sql="SELECT*FROM ROLE WHERE ID_ROLE=".$id."";
        $kq=$this->_query($sql);
        
        $data=[];
        while($row=mysqli_fetch_assoc($kq))
        {
            array_push($data, $row);
        }

        return $data;
    }

    public function countAllDonhang($id="")
    {
        if($id!="")
        {
            $id="IDUSER=$id";
        }
        $soluong= $this->getById(["DONHANG"], ["COUNT(ID_DONHANG) AS SOLUONG"], $id, "");
        if($soluong==NULL)
        {
            return 0;
        }
        else
        {
            return $soluong[0]['SOLUONG'];
        }
        
    }

}