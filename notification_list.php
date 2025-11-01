<?php
include 'session.php';
include 'db.php';?>

<?php include 'inc/head.php';?>

<body class="crm_body_bg">

<?php include 'inc/nav.php';?>

<section class="main_content dashboard_part large_header_bg">

<?php include 'inc/profile.php';?>

<div class="main_content_iner ">
<div class="container-fluid p-0">
<div class="row justify-content-center">
<div class="col-lg-12">
<div class="white_card card_height_100 mb_30">

<div class="white_card_body">
<div class="QA_section">
<div class="white_box_tittle list_header" style=" display: flex; margin-top: 16px; align-items: center; justify-content: space-between;">
<h4>Notifications</h4>
<div class="box_right d-flex lms_block">
<div class="add_button ml-10">
</div>
</div>
</div>
<div class="QA_table mb_30">

<table class="table lms_table_active ">
<thead>
<tr>
<th scope="col">Title</th>
<th scope="col">Message</th>
<th scope="col">Image</th>
<th scope="col">Action</th>

</tr>
</thead>
<tbody>

 <!-- start here  -->


 <?php
 $sql = "SELECT * FROM notifications";
 $offer = mysqli_query($link, $sql);
  while($offer_row = mysqli_fetch_assoc($offer)) {
   

 ?>
 <tr>
 <td> <?php echo $offer_row['title']; ?></td>
 <td> <?php echo $offer_row['message']; ?></td>
 <th scope="row"><img src="<?php echo $offer_row['image']; ?>" alt="" style="width: 80px;"></th>

 <th scope="col">
 <div class="action_btns d-flex">

 <form action="admin_api.php" method="post">
   <input type="hidden" name="clm_name" value="notifications">
   <input type="hidden" name="r_id" value="<?php echo $offer_row['id']; ?>">
   <input type="hidden" name="url" value="notification_list.php">
   <input type="hidden" name="delt">
 <button style="border: none;" type="submit" class="action_btn"> <i class="fas fa-trash"></i> </button>
 </form>
 </div>
 </th>
 </tr>
 <?php
 }
 ?>





<!-- end here  -->
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
<div class="col-12">
 </div>
</div>
</div>
</div>
</section>

<?php include 'inc/foot.php';?>