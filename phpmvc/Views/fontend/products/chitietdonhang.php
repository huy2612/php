<body>
      <?php 
        $baseController=new BaseController;
        if($_SESSION['role']=='user')
        {
          $baseController->view('layout.header', [
            'categories' => $categories,
          ]);
        }
        else
        {
          $baseController->view('fontend.admin.layout.header');
        }
        
      ?>
    <table style="width: 60rem; margin-left: auto; margin-right: auto;" class="table table-bordered">
      <thead>
        <tr>
          <th>Tên sản phẩm</th>
          <th>đơn giá sản phẩm</th>
          <th>số lượng sản phẩm</th>
          <th>size</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $i=0;
        foreach($products as $key)
        {
          
          
            echo '<tr>
                    <td>'.$key['PRODUCT_NAME'].'</td>
                    <td>'.$key['GIA'].'</td>
                    
                    <td>'.$key['SOLUONG'].'</td>
                    
                    <td>'.$key['SIZE'].'</td>
                    
                </tr>';
        
          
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
                          
                        ?>
                        <li class="page-item">
                        <a class="page-link" href="index.php?controller=cart&action=chitietdonhang&page=<?php echo $current_page-1; ?>&id=<?php echo $id_donhang; ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                        <span class="sr-only">Previous</span>
                        </a>
                        </li>
                        
                        <?php
                        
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
              
                for($i=1;$i<=$total_pages;$i++)
                {
                    if($i==$current_page)
                    {
                        echo '<li class="page-item active"><a class="page-link" href="index.php?controller=cart&action=chitietdonhang&page="'.$i.'"&id="'.$id_donhang.'"">'.$i.'</a></li>';
                    }
                    else
                    {
                        echo '<li class="page-item"><a class="page-link" href="index.php?controller=cart&action=chitietdonhang&page="'.$i.'"&id="'.$id_donhang.'"">'.$i.'</a></li>';
                    }
                    
                }
              
          ?>
          
          <?php
              if($current_page!=$total_pages)
              {
                  ?>
                    <li class="page-item">
                    <a class="page-link" href="index.php?controller=cart&action=chitietdonhang&page=<?php echo $current_page+1; ?>&id=<?php echo $id_donhang;?>" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                    <span class="sr-only">Next</span>
                    </a>
                    </li>
                
                    <?php
                  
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
    <?php 
    if($_SESSION['role']=='user')
    {
      $baseController->view('layout.footer');
    }
    else
    {
      $baseController->view('fontend.admin.layout.footer');
    }
    
    ?>
  </body>