<?php
Class CategoryModel extends BaseModel
{
    const TABLE_NAME="CATEGORIES";
    public function getAllCategories($select=['*'], $limit=[])
    {
        if($this->getAll(self::TABLE_NAME,$select, $limit)!=NULL)
        {
            return $this->getAll(self::TABLE_NAME,$select, $limit);
        }
        else
        return "123";
       
    }

    public function deleteCategory($dk){

        $this->delete(self::TABLE_NAME, $dk);
    }

    public function checkCategoryByName($category_name)
    {
        $categories=$this->getById([self::TABLE_NAME], ["COUNT(CATEGORY_NAME) AS CATEGORY_AMOUNT"], "CATEGORY_NAME='$category_name'", "");
        return $categories[0]["CATEGORY_AMOUNT"];
    }

    public function addCategory($columns, $data)
    {
        $this->add2(self::TABLE_NAME, $columns, $data);
        
    }
}