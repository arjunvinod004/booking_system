<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css" integrity="sha512-t7Few9xlddEmgd3oKZQahkNI4dS6l80+eGEzFQiqtyVYdvcSG2D3Iub77R20BdotfRPA9caaRkg1tyaJiPmO0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <style>
        body{
            background-color:  #f8f9fa;

        }
    </style>
</head>
<body>
<!-- <div class="container py-4"> -->

<div class="container mt-3">
    <div class="row justify-content-center align-items-center vh-100">

      <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
            <?php echo $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>


        <div class="col-md-4">
            <div class="card shadow">

                <div class="card-header text-center">
                    <h5>Booking Form</h5>
                </div>


               
                
                <div class="card-body">
                    <form  method="post" action="<?= base_url('booking/add_user_room'); ?>" >
   
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control"  name="name" value="<?= set_value('name'); ?>" placeholder="Enter Username" >
                            <?= form_error('name', '<small class="text-danger">', '</small>'); ?> 

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="text" class="form-control" value="<?= set_value('email'); ?>"  name="email" placeholder="Enter email" >
                             <?= form_error('email', '<small class="text-danger">', '</small>'); ?>
                        </div>

                         <div class="mb-3">
                            <label class="form-label">Phone number</label>
                            <input type="text" class="form-control"  name="phone_no" value ="<?= set_value('phone_no'); ?>" placeholder="Enter phone number" >
                             <?= form_error('phone_no', '<small class="text-danger">', '</small>'); ?>
                        </div>

                         <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" value="<?= set_value('address'); ?>"  name="address" placeholder="Enter address" >
                             <?= form_error('address', '<small class="text-danger">', '</small>'); ?>
                        </div>


                       
                        <div class="mb-3">
                            <label class="form-label">Select Room</label>
                            <select  class="form-select" name="room" id="room" value="<?= set_value('room'); ?>" >
                            <option value="">please select rooms</option>
                            <?php
                            foreach($rooms as $room){?>
                                <option value="<?=$room['room_type']?>"  data-price="<?=$room['price']?>" ><?=$room['room_type']?></option>
                            <?php }?>
                            
                            >
                            </select>
                             <?= form_error('room', '<small class="text-danger">', '</small>'); ?>
                        </div>
                        

                        <div class="mb-3 " id="priceDiv" style="display:none;">
                            <label class="form-label">Price</label>
                            <input id="price"  type="text" class="form-control"   name="price"  placeholder="Enter price"  readonly>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                              Submit
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>


<!-- <form action="post">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Title</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Description</label>
    <input type="text" class="form-control" id="exampleInputPassword1">
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form> -->
<!-- </div> -->
</body>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js" integrity="sha512-+k1pnlgt4F1H8L7t3z95o3/KO+o78INEcXTbnoJQ/F2VqDVhWoaiVml/OEHv9HsVgxUaVW+IbiZPUJQfF/YxZw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>

$(document).ready(function() {

    $('#room').change(function() {

        var price = $(this).find(':selected').data('price');

        if(price){
            $('#price').val(price);
            $('#priceDiv').show();
        } else {
            $('#price').val('');
            $('#priceDiv').hide();
        }

    });

});
</script>
</html> 