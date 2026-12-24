<div class="invoice-customer-tabs">
    <a href="<?= base_url('admin/invoice_customer/customer_single');?>" class="<?= $active_tab == 'single' ? 'active' : '';?>">
        <i class="fa fa-user"></i> SINGLE CUSTOMER
    </a>
    <a href="<?= base_url('admin/invoice_customer/customer_multiple');?>" class="<?= $active_tab == 'multiple' ? 'active' : '';?>">
        <i class="fa fa-users"></i> MULTIPLE CUSTOMER
    </a>
     <a href="<?= base_url('admin/invoice/b2b'); ?>">
        <i class="fa fa-list"></i> LIST INVOICE
    </a>
</div>
