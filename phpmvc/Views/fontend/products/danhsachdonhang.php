<body>
      <?php 
        $baseController=new BaseController;
        $baseController->view('layout.header', [
          'categories' => $categories,
        ]);
      ?>
    <table style="width: 60rem; margin-left: auto; margin-right: auto;" class="table table-bordered">
      <thead>
        <tr>
          <th>mã đơn hàng</th>
          <th>trạng thái</th>
          <th>tổng tiền mua</th>
          <th>ngày mua</th>

        </tr>
      </thead>
      <tbody>
        <?php 
        $i=0;
        foreach($donHang as $key)
        {
            
          echo '<tr>
                  <td><a href="index.php?controller=cart&action=chitietdonhang&id='.$key['ID_DONHANG'].'" >'.$key['ID_DONHANG'].'</a></td>
                  <td>';
                  echo '<form action="index.php?controller=cart&action=suadonhang&id='.$key['ID_DONHANG'].'" method="post">';
                  if($key['TRANGTHAI']==0)
                  {
                    
                    echo "<input type='submit' name='submit' value='chưa thanh toán' />";
                  } else
                  {
                    echo "<input type='submit' name='submit' value='đã thanh toán' />"; 
                  } 
                  echo '</form>';
          echo '</td>
                  <td>'.$key['TONGTIEN'].'</td>
                  <td>'.$key['CREATE_AT'].'</td>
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
                        <a class="page-link" href="index.php?controller=cart&action=danhsachdonhang&page=<?php echo $current_page-1; ?>" aria-label="Previous">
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
              
                  
                  for($i=1; $i<=$total_pages; $i++)
                  {
                      if($i==$current_page)
                      {
                          echo '<li class="page-item active"><a class="page-link" href="index.php?controller=cart&action=danhsachdonhang&page='.$i.'">'.$i.'</a></li>';
                      }
                      else
                      {
                          echo '<li class="page-item"><a class="page-link" href="index.php?controller=cart&action=danhsachdonhang&page='.$i.'">'.$i.'</a></li>';
                      }
                      
                  }
              
          ?>
          
          <?php
              if($current_page!=$total_pages)
              {
                  ?>
                     
                      
                    <li class="page-item">
                    <a class="page-link" href="index.php?controller=cart&action=danhsachdonhang&page=<?php echo $current_page+1; ?>" aria-label="Next">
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
    <?php $baseController->view('layout.footer') ?>
  </body>
