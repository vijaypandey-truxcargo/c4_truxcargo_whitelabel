<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3>GENERATING INVOICE PDFs</h3>
            <div class="alert alert-info" id="pdfGenerationStatus">
                Preparing PDF 1 of <?= count($invoice_ids); ?>...
            </div>
            <div class="progress">
                <div id="pdfGenerationProgress" class="progress-bar progress-bar-success"
                     style="width:0%">0%</div>
            </div>
            <iframe id="invoicePdfFrame" title="Invoice PDF generator"
                    style="position:absolute;width:1px;height:1px;border:0;left:-9999px"></iframe>
        </div>
    </div>
</div>

<script>
    (function(){
        var invoiceIds = <?= json_encode(array_values($invoice_ids)); ?>;
        var currentIndex = 0;
        var $frame = $('#invoicePdfFrame');

        function loadNextInvoice(){
            if(currentIndex >= invoiceIds.length){
                $('#pdfGenerationStatus')
                    .removeClass('alert-info')
                    .addClass('alert-success')
                    .text('All ' + invoiceIds.length + ' invoice PDFs were saved successfully.');
                setTimeout(function(){
                    window.location.href = <?= json_encode(base_url('admin/invoice/b2b')); ?>;
                }, 1200);
                return;
            }

            $('#pdfGenerationStatus').text(
                'Generating PDF ' + (currentIndex + 1) + ' of ' + invoiceIds.length + '...'
            );
            $frame.attr(
                'src',
                <?= json_encode(base_url('admin/invoice_customer/invoice_pdf/')); ?>
                    + invoiceIds[currentIndex] + '?autosave=1'
            );
        }

        window.addEventListener('message', function(event){
            if(!event.data || event.data.type !== 'invoicePdfSaved'){ return; }
            if(parseInt(event.data.invoiceId, 10) !== parseInt(invoiceIds[currentIndex], 10)){ return; }

            currentIndex++;
            var percent = Math.round((currentIndex / invoiceIds.length) * 100);
            $('#pdfGenerationProgress').css('width', percent + '%').text(percent + '%');
            loadNextInvoice();
        });

        loadNextInvoice();
    })();
</script>
