<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Store keeping</title>
	<link rel="stylesheet" type="text/css" href="./style.css">
</head>
<body>
  <h1 align="center">Store keeping</h1>
  <?php
       include_once('dbconn.php');
       $connection = dbConn();
       if(!$connection){
         echo "oops not connected";
         die();
       }
       
       //for selling create code
       if(isset($_POST['salesNow']) && !empty($_POST['salesDate'])){
            createSales();
       }
       function createSales(){
         $connection = dbConn();
         $salesDate = $_POST['salesDate'];
         $customerName = $_POST['customerName'];
         $productName = $_POST['productName'];
         $sellingPrice = $_POST['sellingPrice'];
         $productQty = $_POST['productQty'];
         $productPrice = $_POST['productPrice'];

         $sql = "INSERT INTO sales 
                 (customer_name, product_name, sales_date, quantity, actual_price, selling_price)
                 VALUES 
                 ('$customerName', '$productName', '$salesDate', '$productQty', '$productPrice', '$sellingPrice')";
         $sqlQuery = mysqli_query($connection, $sql);
         if($sqlQuery){
             echo "Inserted successfully";
              header("Location: index.php?page=sales");
             exit();

         } else {
             echo "Error: " . mysqli_error($connection);
         }
     }

     // for purchase create code
     if(isset($_POST['purchaseNow']) && !empty($_POST['vendorName'])){
          purchaseNow();
     }

     function purchaseNow(){
          $connection = dbConn();
          $vendorName = $_POST['vendorName'];
          $productName = $_POST['productName'];
          $buyingPrice = $_POST['buyingPrice'];
          $sellingPrice = $_POST['sellingPrice'];
          $productQty = $_POST['productQty'];

          $sql = "INSERT INTO purchase(vendor_name, product_name, buying_price, selling_price, quantity)VALUES('$vendorName', '$productName', '$buyingPrice', '$sellingPrice', '$productQty')"; 

          $insertPurchase = mysqli_query($connection, $sql);
          if($insertPurchase){
              echo "Inserted successfully";
              header("Location: index.php?page=purchase");
             exit();
          } else {
             echo "Error: " . mysqli_error($connection);
         }
     }
       
  ?>
  <div class="wapper">
       <div class="wapper-row">
            <div class="wapper-button">
            	  <button   class="btn" id="btnSales">Sales</button>
            	  <button class="btn" id="btnPurchase">Purchase</button>
            	  <button class="btn" id="btnReport">Sales Report</button>
            </div>
            <div class="sales-div">
                   <div class="sales-form">
                        <h1 align="center">Sales</h1><hr>
                        <form method="post" action="index.php">
                              <label>
                                   Sales Date<br>
                                   <input type="date" name="salesDate"  class="myInput">
                              </label><br>

                              <label>
                                   Customer Name <br>
                                   <input type="text" name="customerName" placeholder="customer name" class="myInput">
                              </label><br>

                              <label>
                                   Product Name <br>
                                   <input type="text" name="productName" placeholder="product name" class="myInput">
                              </label><br>

                               <label>
                                   Selling Price <br>
                                   <input type="number" name="sellingPrice" placeholder="Selling price" class="myInput">
                              </label><br>

                                <label>
                                   Quantity <br>
                                   <input type="number" name="productQty" placeholder="Product Quantity" class="myInput">
                              </label><br>

                               <label>
                                   Actual Price <br>
                                   <input type="number" name="productPrice" placeholder="Total price" class="myInput">
                              </label><br>
                              <label>
                                   <button type="submit" name="salesNow">Sales Now</button>
                              </label>
                        </form>
                   </div>
                   <div class="sales-table">
                        <table  class="sales-table" border="1">
                             <thead>
                                  <tr>
                                       <th>Sn</th>
                                       <th>Sales Date</th>
                                       <th>Customer Name</th>
                                       <th>Product Name</th>
                                       <th>Quantity</th>
                                       <th>Selling Price</th>
                                       <th>Actual Price</th>
                                  </tr>
                             </thead>
                            <?php
                             $sql = "SELECT * FROM sales";
                              $sqlQuery = mysqli_query($connection,$sql);
                              if(mysqli_num_rows($sqlQuery) > 0){
                                  $salesCount = 1;
                                  while($sales = mysqli_fetch_assoc($sqlQuery)){
                                   // print_r($sales);
                              ?>
                                      <tr>
                                          <td><?php echo $salesCount++; ?></td>
                                          <td><?php echo $sales['sales_date']; ?></td>
                                          <td><?php echo $sales['customer_name']; ?></td>
                                          <td><?php echo $sales['product_name']; ?></td>
                                          <td><?php echo $sales['quantity']; ?></td>
                                          <td><?php echo $sales['selling_price']; ?></td>
                                          <td><?php echo $sales['actual_price']; ?></td>
                                      </tr>
                              <?php
                                  }
                              }
                              ?>
                        </table>
                   </div>
            </div>
            <div class="hide purchase-div">
                  <div class="sales-div">
                   <div class="sales-form">
                        <h1 align="center">Purchase</h1><hr>
                        <form method="post" action="index.php">
                              <label>
                                   vendor Name <br>
                                   <input type="text" name="vendorName" placeholder="Vendor name" class="myInput">
                              </label><br>

                              <label>
                                   Product Name <br>
                                   <input type="text" name="productName" placeholder="product name" class="myInput">
                              </label><br>

                               <label>
                                   Buying Price <br>
                                   <input type="number" name="buyingPrice" placeholder="Buying price" class="myInput">
                              </label><br>

                               <label>
                                   Selling Price <br>
                                   <input type="number" name="sellingPrice" placeholder="Selling price" class="myInput">
                              </label><br>

                                <label>
                                   Quantity <br>
                                   <input type="number" name="productQty" placeholder="Product Quantity" class="myInput">
                              </label><br>

                              
                              <label>
                                   <button type="submit" name="purchaseNow">Purchase Now</button>
                              </label>
                        </form>
                   </div>
                   <div class="sales-table">
                        <table  class="sales-table" border="1">
                             <thead>
                                  <tr>
                                       <th>Sn</th>
                                       <th>Vendor Name</th>
                                       <th>Product Name</th>
                                       <th>Quantity</th>
                                       <th>Selling Price</th>
                                       <th>Actual Price</th>
                                  </tr>
                             </thead>
                            <?php
                                 $sql = "SELECT * FROM purchase";
                                 $purchaseList = mysqli_query($connection, $sql);

                              if(mysqli_num_rows($purchaseList) > 0){
                                  $purchaseCount = 1;
                                  while($purchase = mysqli_fetch_assoc($purchaseList)){
                                   // print_r($purchase);
                              ?>
                                      <tr>
                                          <td><?php echo $purchaseCount++; ?></td>
                                          <td><?php echo $purchase['vendor_name']; ?></td>
                                          <td><?php echo $purchase['product_name']; ?></td>
                                          <td><?php echo $purchase['quantity']; ?></td>
                                          <td><?php echo $purchase['buying_price']; ?></td>
                                          <td><?php echo $purchase['selling_price']; ?></td>
                                      </tr>
                              <?php
                                  }
                              }
                              ?>
                        </table>
                   </div>
            </div>
            </div>
            <div class="hide report-div">
                  <h1>Sales Report</h1>
                   <?php
                    $reportQuery = null;
                    if(isset($_GET['reportSearch']) && !empty($_GET['dateFrom']) && !empty($_GET['dateTo'])){
                        $dateFrom = $_GET['dateFrom'];
                        $dateTo = $_GET['dateTo'];

                        $salesQuery = "SELECT * FROM sales 
                                       WHERE sales_date BETWEEN '$dateFrom' AND '$dateTo'";

                        $reportQuery = mysqli_query($connection, $salesQuery);
                    }
                    ?>
                  <div class="date-input">
                    <form method="get" action="index.php">
                         <input type="hidden" name="page" value="report">
                       <label>
                           Date From 
                           <input type="date" name="dateFrom" class="myInput">
                       </label> -

                        <label>
                           Date to
                           <input type="date" name="dateTo" class="myInput">
                       </label>

                       <button type="submit" name="reportSearch">Search</button>

                    </form>
                </div>

                <div class="report-table-div">
                    <table class="sales-table" border="1">
                          <tr>
                               <th>Sn.</th>
                               <th>Sales Date</th>
                               <th>Customer Name.</th>
                               <th>Product Name.</th>
                               <th>Quantity.</th>
                               <th>Selling Price.</th>
                               <th>Actual Price.</th>
                          </tr>
                         <?php
                         if($reportQuery && mysqli_num_rows($reportQuery) > 0){
                             $salesCount = 1;
                             while($reportDate = mysqli_fetch_assoc($reportQuery)){ ?>
                                 <tr>
                                     <td><?php echo $salesCount++; ?></td>
                                     <td><?php echo $reportDate['sales_date']; ?></td>
                                     <td><?php echo $reportDate['customer_name']; ?></td>
                                     <td><?php echo $reportDate['product_name']; ?></td>
                                     <td><?php echo $reportDate['quantity']; ?></td>
                                     <td><?php echo $reportDate['selling_price']; ?></td>
                                     <td><?php echo $reportDate['actual_price']; ?></td>
                                 </tr>
                         <?php
                             }
                         }
                         ?>
                    </table>
                 
                </div>
            </div>
       </div>
  </div>
</body>
<script>
      document.getElementById('btnSales').onclick = function(){
      	 document.getElementsByClassName('sales-div')[0].classList.remove('hide');
           document.getElementsByClassName('sales-div')[0].classList.add('show');

           document.getElementsByClassName('purchase-div')[0].classList.add('hide');
           document.getElementsByClassName('purchase-div')[0].classList.add('hide');
           document.getElementsByClassName('report-div')[0].classList.remove('show');
            document.getElementsByClassName('report-div')[0].classList.add('hide');
      }

      document.getElementById('btnPurchase').onclick = function(){
           document.getElementsByClassName('purchase-div')[0].classList.remove('hide');
           document.getElementsByClassName('purchase-div')[0].classList.add('show');

            document.getElementsByClassName('sales-div')[0].classList.remove('show');
            document.getElementsByClassName('sales-div')[0].classList.add('hide');
            document.getElementsByClassName('report-div')[0].classList.remove('show');
            document.getElementsByClassName('report-div')[0].classList.add('hide');
      }

         document.getElementById('btnReport').onclick = function(){
           document.getElementsByClassName('report-div')[0].classList.remove('hide');
           document.getElementsByClassName('report-div')[0].classList.add('show');
           document.getElementsByClassName('sales-div')[0].classList.add('hide');

          document.getElementsByClassName('sales-div')[0].classList.remove('show');
          document.getElementsByClassName('purchase-div')[0].classList.remove('show');
          document.getElementsByClassName('purchase-div')[0].classList.add('hide');
      }


      // stay in same page 
          window.onload = function() {
              const urlParams = new URLSearchParams(window.location.search);
              const page = urlParams.get('page');

              if(page === 'purchase'){
                  document.getElementsByClassName('purchase-div')[0].classList.remove('hide');
                  document.getElementsByClassName('sales-div')[0].classList.add('hide');
              }

              if(page === 'sales'){
                  document.getElementsByClassName('sales-div')[0].classList.remove('hide');
                  document.getElementsByClassName('purchase-div')[0].classList.add('hide');
              }
               if(page === 'report'){
                  document.getElementsByClassName('report-div')[0].classList.remove('hide');
                  document.getElementsByClassName('sales-div')[0].classList.add('hide');
                  document.getElementsByClassName('purchase-div')[0].classList.add('hide');
              }
          }

   
</script>
</html>