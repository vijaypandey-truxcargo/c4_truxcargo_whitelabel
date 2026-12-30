<?php
$draft=session()->get('draft');
$isDtdc=(bool)preg_grep('/dtdc/i',$quote['vendors']);
$isXpress=(bool)preg_grep('/xpressbees/i',$quote['vendors']);
$isBluedart=(bool)preg_grep('/bluedart/i',$quote['vendors']);
$categories=['Document','Electronic','Goods','Liquid','Metal','Furniture','Pharmaceuticals','Auto Parts','Food Stuff','Garments','Baby Product'];
?>
<style>
#customer .order-detail-card {border:1px solid #8750e8;border-radius:3px;margin-bottom:14px}
#customer .order-detail-card .card-body {padding:24px}
#customer .order-detail-card h4 {font-size:1.1rem;color:#111;margin-bottom:20px}
#customer .order-detail-card .form-group {margin-bottom:12px}
#customer .order-detail-card .form-control {width:100%}
#customer .order-detail-card .red {color:#c62828}
#customer .lr-options label {margin-right:14px;font-weight:500}
#customer .lr-options input {vertical-align:middle}
#customer .invoice-add-area {min-height:38px}
</style>
<div class="row align-items-center mb-2">
    <div class="col mt-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">Create New Order</li>
                <li class="breadcrumb-item">Choose Shipping Partners</li>
                <li class="breadcrumb-item active" aria-current="page">Create Order Details for B2B</li>
            </ol>
        </nav>
        <button type="button" class="btn btn-primary rounded-pill my-3" onclick="back1()"><i class="fa fa-reply"></i> Back To Shipping Partners</button>
    </div>
</div>
<input type="hidden" id="is_bluedart_vendor" value="<?= $isBluedart?'1':'0' ?>">
<div class="rate_form">
    <div class="card order-detail-card">
        <div class="card-body">
            <h4>Order Details</h4>
            <div class="row">
                <div class="col-lg-3">
                    <div class="form-group">
                        <div class="lr-options">
                            <label><input type="radio" name="ltype" value="Manual" onchange="lrcheck()"> Manual</label>
                            <label><input type="radio" name="ltype" value="Automatic" checked onchange="lrcheck()"> Automatic</label>
                        </div>
                        <input type="text" name="lr" id="lr" class="form-control" onkeyup="checkInput(this)" placeholder="LR No. *" readonly>
                        <span id="lrerror" class="red"></span>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group">
                        <label>Product Description <span class="red">*</span></label>
                        <?php if($isDtdc): ?>
                            <select name="description" id="description" class="form-control" required data-dtdc-product="1" onchange="document.getElementById('dtdc_commodity_id').value=this.options[this.selectedIndex].getAttribute('data-commodity-id')||'';">
                                <option value="">Select Product</option>
                                <?php foreach($products as $product): ?><option value="<?= esc($product->product_name,'attr') ?>" data-commodity-id="<?= esc($product->commodity_id,'attr') ?>"><?= esc($product->product_name) ?></option><?php endforeach; ?>
                            </select>
                            <input type="hidden" name="dtdc_commodity_id" id="dtdc_commodity_id">
                        <?php elseif($isXpress): ?>
                            <select name="description" id="description" class="form-control" required>
                                <option value="">Select Category</option>
                                <?php foreach($categories as $category): ?><option value="<?= esc($category,'attr') ?>" <?= ($draft->description??'')===$category?'selected':'' ?>><?= esc($category) ?></option><?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input name="description" id="description" class="form-control" placeholder="Enter Your Product Name" value="<?= esc($draft->description??'','attr') ?>" required>
                        <?php endif; ?>
                        <span id="deserror" class="red"></span>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group">
                        <label>Client Reference ID/ Order ID <span class="red">*</span></label>
                        <input name="order_id[]" id="order_id0" class="form-control" placeholder="Client Reference ID/ Order ID" value="<?= esc($draft->order_id??'','attr') ?>" onkeyup="removeSpace(this)" required>
                        <span id="oerror" class="red"></span>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group">
                        <label>Pickup Point<span class="red">*</span></label>
                        <select name="pickup" id="pickup" class="form-control form-select" required>
                            <?php if(!$pickup): ?><option value="">Select Pickup Point</option><?php endif; ?>
                            <?php foreach($pickup as $row): ?><option value="<?= (int)$row->id ?>" <?= (int)($draft->pickup??0)===(int)$row->id?'selected':'' ?>><?= esc($row->nickname.' ('.$row->address.','.$row->city.','.$row->state.'-'.$row->pincode.')') ?></option><?php endforeach; ?>
                        </select>
                        <span id="perror" class="red"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card order-detail-card">
        <div class="card-body">
            <h4>Invoice Details</h4>
            <div id="pay-invoice">
                <div class="row">
                    <div class="col-lg-3"><div class="form-group">
                        <label>Ewaybill</label>
                        <input name="ewaybill[]" id="ewaybill0" class="form-control" placeholder="ewaybill" maxlength="12" onkeyup="checkInput(this);getSubtotal(0);getEway(0)">
                        <span id="eerror0" class="red"></span>
                    </div></div>
                    <div class="col-lg-3"><div class="form-group">
                        <label>Amount <span class="red">*</span></label>
                        <input name="n_value[]" id="n_value0" class="form-control amt" value="<?= esc($input['invoice'],'attr') ?>" placeholder="Amount" onkeyup="checkInput(this);getSubtotal(0)" required>
                        <span id="nerror0" class="red"></span>
                    </div></div>
                    <div class="col-lg-3"><div class="form-group">
                        <label>Invoice No. <span class="red">*</span></label>
                        <input name="inv[]" id="inv0" class="form-control" placeholder="Invoice No." value="<?= esc(explode(',',(string)($draft->inv??''))[0],'attr') ?>" <?= $isBluedart?'maxlength="10"':'' ?> onkeyup="getSubtotal(0)" required>
                        <span id="ierror0" class="red"></span>
                    </div></div>
                    <div class="col-lg-3"><div class="form-group">
                        <label>HSN Code <span class="red">*</span></label>
                        <input name="hsn" id="hsn" class="form-control" placeholder="HSN Code" value="<?= esc($draft->hsn??'','attr') ?>" required>
                        <span id="hserror" class="red"></span>
                    </div></div>
                </div>
            </div>
            <div class="text-center invoice-add-area mt-2"><button type="button" id="add" class="btn btn-danger" onclick="addbutton()" style="opacity:0">+ Add More</button></div>
        </div>
    </div>
    <div class="card order-detail-card">
        <div class="card-body">
            <h4>GST Details</h4>
            <div class="row">
                <div class="col-lg-4"><div class="form-group">
                    <label>Shipper GSTIN</label>
                    <input name="seller_gst_tin" id="seller_gst_tin" class="form-control" placeholder="Shipper GSTIN" value="<?= esc($draft->seller_gst_tin??'','attr') ?>">
                    <span id="serror" class="red"></span>
                </div></div>
                <div class="col-lg-4"><div class="form-group">
                    <label>Consignee GSTIN</label>
                    <input name="consignee_gst_tin" id="consignee_gst_tin" class="form-control" placeholder="Consignee GSTIN" value="<?= esc($draft->consignee_gst_tin??'','attr') ?>">
                    <span id="gerror" class="red"></span>
                </div></div>
                <div class="col-lg-4"><div class="form-group">
                    <label>Invoice Document <span class="red">*</span></label>
                    <input type="file" id="inv_copy" name="inv_copy" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                </div></div>
            </div>
        </div>
    </div>
    <div class="card order-detail-card">
        <div class="card-body">
            <h4>Destination Details</h4>
            <div class="row">
                <div class="col-lg-9"><div class="form-group">
                    <input type="hidden" id="search1" value="<?= esc($input['pincode2'],'attr') ?>">
                    <div class="input-group"><input id="search" class="form-control" placeholder="Search Your Consignee/Company Name"><button type="button" class="btn btn-light border" onclick="searchAddress()" aria-label="Search consignee"><i class="fa fa-search"></i></button></div>
                </div></div>
                <div id="store_result" class="col-lg-12"></div>
                <div class="col-lg-4"><div class="form-group"><label>Company Name</label><input name="company" id="company" class="form-control" placeholder="Enter Company Name" value="<?= esc($draft->company??'','attr') ?>"></div></div>
                <div class="col-lg-4"><div class="form-group"><label>Customer Name<span class="red">*</span></label><input name="name" id="name" class="form-control" placeholder="Enter Customer Name" value="<?= esc($draft->name??'','attr') ?>" required><span id="nameerror" class="red"></span></div></div>
                <div class="col-lg-4"><div class="form-group"><label>Phone Number <span class="red">*</span></label><input name="phone" id="phone" class="form-control" placeholder="Enter Phone Number" value="<?= esc($draft->phone??'','attr') ?>" onkeyup="checkInput(this)" maxlength="10" required><span id="phoneerror" class="red"></span></div></div>
                <div class="col-lg-4"><div class="form-group"><label>Email Address</label><input type="email" name="email" id="email" class="form-control" placeholder="Enter Email" value="<?= esc($draft->email??'','attr') ?>"></div></div>
                <div class="col-lg-4"><div class="form-group"><label>Address<span class="red">*</span></label><input name="address" id="address" class="form-control" placeholder="Enter Address" value="<?= esc($draft->address??'','attr') ?>" required><span id="addresserror" class="red"></span></div></div>
                <div class="col-lg-4"><div class="form-group"><label>City<span class="red">*</span></label><input name="city" id="city" class="form-control" value="<?= esc($destination['city'],'attr') ?>" placeholder="Enter City" required><span id="cityerror" class="red"></span></div></div>
                <div class="col-lg-4"><div class="form-group"><label>State<span class="red">*</span></label><input name="state" id="state" class="form-control" value="<?= esc($destination['state'],'attr') ?>" readonly required><span id="stateerror" class="red"></span></div></div>
                <div class="col-lg-12 text-center"><button type="submit" id="mainor" class="btn btn-success rounded-pill w-50 btn-green-gradient mt-2">Add Order</button></div>
            </div>
        </div>
    </div>
</div>
