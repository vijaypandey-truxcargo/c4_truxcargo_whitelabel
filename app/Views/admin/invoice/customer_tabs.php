<div class="invoice-customer-tabs">
    <a href="<?= site_url('admin/invoice_customer/customer_single');?>" class="<?= $active_tab == 'single' ? 'active' : '';?>">
        <i class="fa fa-user"></i> SINGLE CUSTOMER
    </a>
    <a href="<?= site_url('admin/invoice_customer/customer_multiple');?>" class="<?= $active_tab == 'multiple' ? 'active' : '';?>">
        <i class="fa fa-users"></i> MULTIPLE CUSTOMER
    </a>
     <a href="<?= site_url('admin/invoice/b2b'); ?>">
        <i class="fa fa-list"></i> LIST INVOICE
    </a>
</div>

<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
