<?php
$modifierRoute = $modifierRoute ?? 'admin/RateModifier';
$modifierTitle = $modifierTitle ?? 'Rate Modifier';
$master = $master ?? false;
?>
<style>
.rate-modifier-edit-multiselect + .select2-container .select2-selection--multiple {
    max-height: 110px !important;
    overflow: hidden !important;
}

.rate-modifier-edit-multiselect + .select2-container .select2-selection--multiple .select2-selection__rendered {
    display: block !important;
    max-height: 108px !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
}

.select2-container--open .select2-results__options {
    max-height: 250px !important;
    overflow-y: auto !important;
}
</style>

<div id="page-wrapper">
<div class="graphs">
<div class="xs">

<h3 class="pull-left">Edit <?= $modifierTitle ?></h3>
<?= anchor($modifierRoute,'View ' . $modifierTitle,['class'=>'btn btn-success pull-right']); ?>
<div class="clearfix"></div>

<div class="well1 white">
<?= form_open($modifierRoute . '/update/'.$row->id); ?>

<div class="row">
    
    <div class="col-md-6">
        <label>Charge<span class="text-danger">*</span></label>

        <select class="form-control select2" disabled>
            <option value="">Select</option>
            <?php foreach($charge_master as $c): ?>
                <option value="<?php echo $c->id; ?>" <?php if($row->charge_id == $c->id){ echo 'selected'; } ?>>
                    <?php echo $c->name; ?>
                </option>
            <?php endforeach; ?>
        </select>

    <input type="hidden" name="charge_id" value="<?= $row->charge_id ?>">
    </div>

    <div class="col-md-6">
        <label>Fixed Amount</label>
        <input type="text" name="fixed_amount" class="form-control" value="<?= $row->fixed_amount ?>">
    </div>

</div>

 <div class="row" style="margin-top: 20px;">
     <div class="col-md-6">
        <label>Min Amount</label>
        <input type="text" name="min_amount" class="form-control" value="<?= $row->min_amount ?>">
    </div>
    <div class="col-md-6">
        <label>Rate Per</label>
        <select name="rate_mod" class="form-control select2">
            <option value="">Select</option>
            <?php foreach($rates as $k=>$v): ?>
                <option value="<?= $k ?>" <?= ($row->rate_mod==$k)?'selected':'' ?>><?= $v ?></option>
            <?php endforeach; ?>
        </select>
    </div>

   
</div>


<div class="row" style="margin-top: 20px;">
    <?php 
    $selected_services = !empty($row->service_id) ? explode(',', $row->service_id) : [];
    ?>

    <div class="col-md-6">
        <label>Service</label>
        <select name="service_id[]" class="form-control select2 rate-modifier-edit-multiselect" multiple>
            <option></option>
            <option value="all">Select All</option>

            <?php foreach($services as $s): ?>
                <option value="<?= $s->id ?>" 
                    <?= in_array($s->id, $selected_services) ? 'selected' : '' ?>>
                    <?= strtoupper($s->name) ?>
                </option>
            <?php endforeach; ?>

        </select>
    </div>
     <div class="col-md-6">
       <?php if ($master): ?>
                    <label>Applies To</label><div>All Customers</div>
                    <?php else: ?>
                    <label>Customer</label>
       <select name="customer_id[]" class="form-control select2 rate-modifier-edit-multiselect" multiple>
           <option></option>
           <option value="all">Select All</option>
           <?php foreach($customers as $c): ?>
               <option value="<?= $c->id ?>" <?= in_array($c->id, explode(',',$row->customer_id))?'selected':'' ?>>
                   <?= strtoupper($c->code.' - '.$c->userName) ?>
               </option>
           <?php endforeach; ?>
       </select>
                    <?php endif; ?>
    </div>

<div class="row" style="margin-top: 25px;">
    <div class="col-md-12">
        <button type="submit" class="btn btn-success">Update</button>
    </div>
</div>


<?= form_close(); ?>
</div>
</div>
</div>

<script>
 $(window).load(function() {

    $(".select2").select2({
        placeholder: "Select Service",
        allowClear: true,
        closeOnSelect: false
    });

    $('#charge_select').val('<?= $row->charge_id ?>').trigger('change');

    $('.select2').on('select2:select', function (e) {
        if (e.params.data.id === "all") {

            let allValues = [];

            $(this).find('option').each(function () {
                if ($(this).val() !== "all" && $(this).val() !== "") {
                    allValues.push($(this).val());
                }
            });

            $(this).val(allValues).trigger("change.select2");
        }
    });

});
</script>
