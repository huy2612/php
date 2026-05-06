<?php

class DonHangModel extends BaseModel
{
    const TABLE_NAME="DONHANG";
    public function countAllProducttrongdonhang($id)
    {
        if($id!="")
        {
            $id="ID_DONHANG=$id";
        }
        $soluong= $this->getById(["CHITIETDONHANG"], ["COUNT(ID) AS SOLUONG"], $id, "");

        return $soluong[0]['SOLUONG'];
    }

    public function countAllDonhang($id="")
    {
        if($id!="")
        {
            $id="IDUSER=$id";
        }
        $soluong= $this->getById(["DONHANG"], ["COUNT(ID_DONHANG) AS SOLUONG"], $id, "");
        return $soluong[0]['SOLUONG'];
    }

    public function updateDonhang($data="", $dieukien="")
    {
        echo $data;
        echo '<br>';
        echo $dieukien;

        return $this->update(self::TABLE_NAME, $data, $dieukien);
    }
}