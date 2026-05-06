
<?php 
$baseController=new BaseController;

$baseController->view('layout.header', [
    'categories' => $categories,
]) ;

?>
 <!-- Cart Start -->
 <div class="container-fluid pt-5">
        <div class="row px-xl-5">
            <div class="col-lg-8 table-responsive mb-5">
                <table class="table table-bordered text-center mb-0">
                    <thead class="bg-secondary text-dark">
                        <tr>
                            <th>Products</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Size</th>
                            <th>Total</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                    <tbody class="align-middle">
                        <?php 
                            $subtotal=0;
                            foreach($products as $key)
                            {
                                //echo $key['ID_PRODUCT'];
                                foreach($_SESSION['cart'][$key['ID_PRODUCT']] as $key2=>$value)
                                {
                                    //echo $key2.'='.$value;
                                    echo '<tr>
                                    <td class="align-middle"><img src="'.$key['ANH'].'" alt="" style="width: 50px;">'.$key['PRODUCT_NAME'].'</td>
                                    <td class="align-middle">'.$key['GIA'].'</td>
                                    <form action="index.php?controller=cart&action=updateCart&id='.$key['ID_PRODUCT'].'&size='.$key2.'" method="post">
                                    <td class="align-middle">
                                        <div class="input-group quantity mx-auto" style="width: 100px;">
                                            <div class="input-group-btn">
                                                <button id="btn-g" class="btn btn-sm btn-primary btn-minus" >
                                                <i class="fa fa-minus"></i>
                                                </button>
                                            </div>
                                            <input type="text" name="soluong" class="form-control form-control-sm bg-secondary text-center" value="'.$value.'">
                                            <div class="input-group-btn">
                                                <button id="btn-t" class="btn btn-sm btn-primary btn-plus">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    </form>
                                    <td class="align-middle">'.$key2.'</div></td>

                                    <td class="align-middle">'.$value*$key['GIA'].'</td>

                                    <td class="align-middle"><a href="index.php?controller=cart&action=deleteCart&id='.$key['ID_PRODUCT'].'&size='.$key2.'"><i class="fa fa-times"></i></a></td>
                                    </tr>';
                                    $subtotal=$value*$key['GIA']+$subtotal;
                                }
                                
                                
                            }
                        ?>
                        
                        
                    </tbody>
                </table>
            </div>
            <div class="col-lg-4">
                <!-- <form class="mb-5" action="">
                    <div class="input-group">
                        <input type="text" class="form-control p-4" placeholder="Coupon Code">
                        <div class="input-group-append">
                            <button class="btn btn-primary">Apply Coupon</button>
                        </div>
                    </div>
                </form> -->
                <div class="card border-secondary mb-5">
                    <div class="card-header bg-secondary border-0">
                        <h4 class="font-weight-semi-bold m-0">Cart Summary</h4>
                    </div>
                    <div class="card-body">
                        <!-- <div class="d-flex justify-content-between mb-3 pt-1">
                            <h6 class="font-weight-medium">Subtotal</h6>
                            <h6 class="font-weight-medium"><?php echo $subtotal; ?></h6>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h6 class="font-weight-medium">Shipping</h6>
                            <h6 class="font-weight-medium">$10</h6>
                        </div> -->
                    </div>
                    <div class="card-footer border-secondary bg-transparent">
                        <div class="d-flex justify-content-between mt-2">
                            <h5 class="font-weight-bold">Total</h5>
                            <h5 class="font-weight-bold"><?php echo $subtotal; ?></h5>
                        </div>
                        <form action="index.php?controller=cart&action=thanhtoan" method="post">
                            <input hidden type="text" name="tt" value="<?php echo $subtotal; ?>">
                            <input type="submit" class="btn btn-block btn-primary my-3 py-3" value="Proceed To Checkout">
                        </form>
                        <!-- <a class="btn btn-block btn-primary my-3 py-3" href="index.php?controller=cart&action=thanhtoan&tt=<?php echo $subtotal; ?>" style="color=black;">Proceed To Checkout</a> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Cart End -->
<?php $baseController->view('layout.footer'); ?>