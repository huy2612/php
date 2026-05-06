<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Hello, Bootstrap Table!</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <body>
      <?php 
        $baseController=new BaseController;
        $baseController->view('fontend.admin.layout.header');
        include("menu.php");
      ?>
    <table style="width: 60rem; margin-left: auto; margin-right: auto;" class="table table-bordered">
      <thead>
        <tr>
          <th>Tên sản phẩm</th>
          <th>giá sản phẩm</th>
          <th>giá vốn sản phẩm</th>
          <th>ảnh</th>
          <th>số lượng size X</th>
          <th>số lượng size XL</th>
          <th>ngày tạo sản phẩm</th>
          <th>ngày sửa sản phẩm</th>
          <th>sửa</th>
          <th>xóa</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $i=0;
        foreach($products as $key)
        {
          if($i==0)
          {
            $i=$key;
          }
          else
          {
            if($i['ID_PRODUCT']==$key['ID_PRODUCT'])
            {
              echo '<tr>
                      <td>'.$key['PRODUCT_NAME'].'</td>
                      <td>'.$key['GIA'].'</td>
                      <td>'.$key['GIAVON'].'</td>
                      <td><img height="50px" width=40px src="'.$key['ANH'].'" /></td>
                      <td>'.$key['SOLUONG'].'</td>
                      <td>'.$i['SOLUONG'].'</td>
                      <td>'.$key['CREATE_AT'].'</td>
                      <td>'.$key['UPDATE_AT'].'</td>
                      <td><a href="index.php?controller=product&action=updateProduct&id='.$key['ID_PRODUCT'].'"><img height="30px" width="30px" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQJmnFkOLY8oO24VCCRD4MdtBB2O3VuV0DsxA&usqp=CAU" alt=""></a></td>
                      <td><a href="index.php?controller=product&action=deleteProduct&id='.$key['ID_PRODUCT'].'"><img height="30px" width="30px" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRy9i-3h-7wdqyK3pzl5vZ_qzFzIYfZgKl6m6_QFHpH5w&s" alt=""></td>
                    </tr>';
            }
            else
            {
              $i=$key;
              continue;
            }
          }
          
        }
        
        ?>
        
        
      </tbody>
    </table>
        
    <?php 
      
    ?>
    <div class="col-12 pb-1">
      <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center mb-3">
            <?php
                  
                      if($current_page!=1)
                      {
                          
                          if($id_category!="")
                          {
                              ?>
                              <li class="page-item">
                              <a class="page-link" href="index.php?controller=product&action=productList&page=<?php echo $current_page-1; ?>&id=<?php echo $id_category; ?>" aria-label="Previous">
                              <span aria-hidden="true">&laquo;</span>
                              <span class="sr-only">Previous</span>
                              </a>
                              </li>
                              <?php 
                          }
                          else
                          {
                              ?>
                              <li class="page-item">
                              <a class="page-link" href="index.php?controller=product&action=productList&page=<?php echo $current_page-1; ?>" aria-label="Previous">
                              <span aria-hidden="true">&laquo;</span>
                              <span class="sr-only">Previous</span>
                              </a>
                              </li>
                              <?php
                          }
                      }
                      else
                      {?>
                          <li class="page-item disabled">
                              <a class="page-link" href="#" aria-label="Previous">
                              <span aria-hidden="true">&laquo;</span>
                              <span class="sr-only">Previous</span>
                              </a>
                          </li>
                          <?php
                      }
                      
                  
                  
            ?>
          
          <?php
              if($id_category!="")
              {
                  for($i=1;$i<=$total_pages;$i++)
                  {
                      if($i==$current_page)
                      {
                          echo '<li class="page-item active"><a class="page-link" href="index.php?controller=product&action=productList&page="'.$i.'"&id="'.$id_category.'"">'.$i.'</a></li>';
                      }
                      else
                      {
                          echo '<li class="page-item"><a class="page-link" href="index.php?controller=product&action=productList&page="'.$i.'"&id="'.$id_category.'"">'.$i.'</a></li>';
                      }
                      
                  }
              }
              else
              {
                  for($i=1; $i<=$total_pages; $i++)
                  {
                      if($i==$current_page)
                      {
                          echo '<li class="page-item active"><a class="page-link" href="index.php?controller=product&action=productList&page='.$i.'">'.$i.'</a></li>';
                      }
                      else
                      {
                          echo '<li class="page-item"><a class="page-link" href="index.php?controller=product&action=productList&page='.$i.'">'.$i.'</a></li>';
                      }
                      
                  }
              }
          ?>
          
          <?php
              if($current_page!=$total_pages)
              {
                  if($id_category!="")
                  {?>
                      <li class="page-item">
                      <a class="page-link" href="index.php?controller=product&action=productList&page=<?php echo $current_page+1; ?>&id=<?php echo $id_category;?>" aria-label="Next">
                      <span aria-hidden="true">&raquo;</span>
                      <span class="sr-only">Next</span>
                      </a>
                      </li>
                      <?php
                  }
                  else
                  {?>
                      <li class="page-item">
                      <a class="page-link" href="index.php?controller=product&action=productList&page=<?php echo $current_page+1; ?>" aria-label="Next">
                      <span aria-hidden="true">&raquo;</span>
                      <span class="sr-only">Next</span>
                      </a>
                      </li>
                      <?php
                  }
              }
              else
              {?>
                  <li class="page-item disabled">
                      <a class="page-link" href="#" aria-label="Next">
                      <span aria-hidden="true">&raquo;</span>
                      <span class="sr-only">Next</span>
                      </a>
                  </li>
                  <?php
              }
          ?>
          
        </ul>
      </nav>
  </div>
    
  </body>
</html>