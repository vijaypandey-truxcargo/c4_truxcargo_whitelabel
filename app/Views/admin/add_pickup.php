<script>
    $(function(){
        var dtToday = new Date();    
        var month = ("0" + (dtToday.getMonth() + 1)).slice(-2);
        var day   = ("0" + dtToday.getDate()).slice(-2);
        var year  = dtToday.getFullYear();
        var maxDate = year + '-' + month + '-' + day;
        $('#pickup_date').attr('min', maxDate);
    });
</script>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Add Pickup Request</h3>
            <div class="col-lg-12"> <?php if(session()->getFlashdata('error')): ?> <div class="alert <?= session()->getFlashdata('error_class'); ?>"> <?= session()->getFlashdata('error'); ?> </div> <?php endif; ?> </div>
            <div class="clearfix"></div>
            <div class="well1 white">
                <fieldset> <?= form_open('admin/order/insert_pickup',['class'=>'form-floating'])?><?= csrf_field() ?>
                    <!-- CUSTOMER -->
                    <div class="col-lg-6">
                        <div class="form-group"> <label>Customer</label> <select name="login_id" id="login_id" class="form-control" required>
                                <option value="">Select Customer</option> <?php foreach ($key as $k):?> <option value="<?= $k->id;?>"><?= $k->first;?> <?= $k->last;?> (<?= $k->username;?>)</option> <?php endforeach;?>
                            </select> </div>
                    </div> <!-- PICKUP POINT -->
                    <div class="col-lg-6">
                        <div class="form-group"> <label>Pickup Point *</label> <select name="pickup_point" id="pickup_point" class="form-control" required>
                                <option value="">Please select</option>
                            </select> </div>
                    </div>
                    <div class="clearfix"></div> <!--  SERVICE -->
                    <div class="col-lg-6">
                        <div class="form-group"> <label>Service *</label> <select name="service_id" id="service_id" class="form-control" required>
                                <option value="">Select Service</option> <?php foreach($services as $s): ?> <option value="<?= $s->id ?>"><?= $s->name ?></option> <?php endforeach; ?>
                            </select> </div>
                    </div> <!--  VENDOR -->
                    <div class="col-lg-6">
                        <div class="form-group"> <label>Vendor *</label> <select name="panel" id="vendor_id" class="form-control" required>
                                <option value="">Select Vendor</option>
                            </select> </div>
                    </div>
                    <div class="clearfix"></div> <!-- PACKAGE -->
                    <div class="col-lg-6">
                        <div class="form-group"> <label>Expected Package Count *</label> <input name="package_count" type="number" class="form-control" required> </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group"> <label>Weight (KG) *</label> <input name="weight" id="pickup_weight" type="number" min="0.01" step="0.01" inputmode="decimal" placeholder="Enter Weight (e.g. 5.5)" class="form-control" required> </div>
                    </div> <!-- DATE -->
                    <div class="col-lg-6">
                        <div class="form-group"> <label>Pickup Date *</label> <input name="pickup_date" id="pickup_date" type="date" class="form-control" required> <span class='alert-danger' id='error4'></span> </div>
                    </div> <!-- TIME -->
                    <div class="col-lg-6">
                        <div class="form-group"> <label>Pickup Time *</label> <select name="pickup_time" id="pickup_time" class="form-control" required>
                                <option value="10:00">08:00 am - 10:00 am</option>
                                <option value="13:00">10:00 am - 1:00 pm</option>
                                <option value="15:00">01:00 pm - 03:00 pm</option>
                                <option value="18:00">03:00 pm - 06:00 pm</option>
                            </select> </div>
                    </div>
                    <div class="clearfix"></div> <!-- SUBMIT -->
                    <div class="col-lg-6">
                        <div class="form-group"> <?= form_submit(['value'=>'Submit','class'=>'btn btn-primary','id'=>'submit'])?> </div>
                    </div> <?= form_close();?>
                </fieldset>
                <hr> <!-- BULK UPLOAD (UNCHANGED) -->
            
            </div>
        </div>
    </div>
    <div class="loader" id="loader" style="display:none;"> <img src="<?= base_url('assets/images/loading.gif');?>"> </div>
    <script>
        $('#pickup_weight').on('input', function(){
            var value = this.value.replace(/[^0-9.]/g, '');
            var decimalAt = value.indexOf('.');
            if(decimalAt !== -1){
                value = value.substring(0, decimalAt + 1) + value.substring(decimalAt + 1).replace(/\./g, '');
            }
            this.value = value;
        });

        // CUSTOMER → PICKUP POINT
        $('#login_id').change(function(){
            $.ajax({
                url:"<?= site_url('admin/order/user_warehouse') ?>",
                method:"POST",
               data:{[csrfName]: csrfHash,login_id:this.value},
                beforeSend:function(){ $('#loader').show(); },
                success:function(data){
                    $('#loader').hide();
                    $('#pickup_point').html(data);
                }
            });
        });
        
         
        //  SERVICE → VENDOR
        function loadPickupVendors(){
            var serviceId = $('#service_id').val();
            var customerId = $('#login_id').val();
            $('#vendor_id').html('<option value="">Select Vendor</option>');
            if(!serviceId || !customerId){ return; }
            $.ajax({
                url:"<?= site_url('admin/order/get_vendors') ?>",
                method:"POST",
                data:{[csrfName]: csrfHash,service_id:serviceId,login_id:customerId},
                success:function(data){
                    $('#vendor_id').html(data);
                }
            });
        }
        $('#service_id, #login_id').on('change', loadPickupVendors);
        
        
        //  DATE VALIDATION (AFTER 2PM RULE)
        $('#pickup_date').on('change', function () { 
            var time = <?= date('Hi')?>;
            var today = '<?= date('Y-m-d')?>';
            var date = $(this).val();
        
            if(date === today && time >= 1400){
                $('#submit').hide();
                $('#pickup_time').prop('disabled', true);
                $('#error4').text("Please select next day date!");
            } else {
                $('#submit').show();
                $('#pickup_time').prop('disabled', false);
                $('#error4').text("");
            }
        });
        
    </script> 

<script>
$(function() {
    $('select[name="login_id"]').select2({width:'100%'});
    $(document).ajaxComplete(function(event,xhr) {
        var token=xhr.getResponseHeader('X-CSRF-Token');
        if(token) {
            csrfHash=token;
            $('input[type="hidden"]').filter(function(){return this.name===csrfName;}).val(token);
        }
    });
});
</script>