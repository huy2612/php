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
        include('Views/fontend/admin/products/menu.php');
      ?>
    <table style="width: 60rem; margin-left: auto; margin-right: auto;" class="table table-bordered">
      <thead>
        <tr>
          <th>ID danh mục</th>
          <th>Tên danh mục</th>
          <th>xóa</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        
        foreach($categories as $key)
        {
          echo '<tr>
                <td>'.$key['ID_CATEGORY'].'</td>
                <td><a href="index.php?controller=product&action=productList&id='.$key['ID_CATEGORY'].'">'.$key['CATEGORY_NAME'].'</a></td>
                <td><a href="index.php?controller=category&action=deleteCategory&id='.$key['ID_CATEGORY'].'">xoa</a>
                </tr>';
        }
        
        ?>
        
        
      </tbody>
    </table>

    
  </body>
</html>