<?php $this->load->helper('mps'); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bulk MPS Labels</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #eee; color: #000; font: 13px Arial, sans-serif; }
        .toolbar { padding: 16px; text-align: center; }
        .toolbar a, .toolbar button { margin: 0 8px; font: inherit; }
        #download-mps { background: #ff6b14; color: #fff; border: 0; border-radius: 24px; padding: 12px 24px; cursor: pointer; }
        #download-mps:disabled { opacity: .65; cursor: wait; }
        #download-status { color: #b3261e; }
        .mps-label { width: 4in; height: 2.5in; padding: 14px 20px; margin: 10px auto; border: 2px solid #000; background: #fff; overflow: hidden; }
        .vendor { text-align: right; font-weight: bold; margin-bottom: 10px; }
        .barcode { text-align: center; }
        .barcode img { max-width: 100%; height: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { padding: 6px 0; font-weight: bold; }
        th { text-align: left; width: 25%; }
        td { text-align: center; overflow-wrap: anywhere; }
        @page { size: 4in 2.5in; margin: 0; }
        @media print {
            body { background: #fff; }
            .toolbar { display: none; }
            .mps-label { margin: 0; break-inside: avoid; break-after: page; }
            .mps-label:last-child { break-after: auto; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="<?= base_url('admin/order/bulk_mps'); ?>">Back to Bulk MPS Generate</a>
        <button type="button" id="download-mps" onclick="downloadMpsLabels()">Download</button>
        <button type="button" onclick="window.print()">Print</button>
        <p id="download-status" role="status" aria-live="polite"></p>
        <p><?= count($shipments); ?> shipment(s)</p>
    </div>
    <?php foreach ($shipments as $shipment):
        $order = $shipment['order'];
        $mode = $order->panel;
        if ($mode === 'Bluedart' || $mode === 'Bluedart Surface') { $mode = 'ROAD'; }
        elseif ($mode === 'Bluedart Air') { $mode = 'EXPRESS'; }
        elseif ($mode === 'Bluedart DP') { $mode = 'Documents Express'; }
        foreach ($shipment['pieces'] as $index=>$piece): ?>
            <section class="mps-label">
                <div class="vendor"><?= html_escape($mode); ?></div>
                <div class="barcode"><img src="<?= mps_barcode_data_uri($piece); ?>" alt="<?= html_escape($piece); ?>"></div>
                <table>
                    <tr><th>MPS :</th><td><?= html_escape($piece); ?></td></tr>
                    <tr><th>Ref no :</th><td><?= html_escape($order->order_id); ?></td></tr>
                    <tr><th>PCS :</th><td><?= ($index + 1).' OF '.count($shipment['pieces']); ?></td></tr>
                    <tr><th>Rout :</th><td><?= html_escape(($shipment['pickup']->city ?? '').' TO '.($shipment['address']->city ?? '')); ?></td></tr>
                </table>
            </section>
        <?php endforeach;
    endforeach; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
    <script>
        async function downloadMpsLabels() {
            const button = document.getElementById('download-mps');
            const status = document.getElementById('download-status');
            if (button.disabled) return;
            button.disabled = true;
            status.textContent = '';
            try {
                if (typeof jsPDF !== 'function' || typeof html2canvas !== 'function') {
                    throw new Error('PDF tools could not load. Refresh the page and try again.');
                }
                const labels = Array.from(document.querySelectorAll('.mps-label'));
                if (!labels.length) throw new Error('No labels available to download.');
                if (document.fonts) await document.fonts.ready;
                await Promise.all(labels.map(async function (label) {
                    const barcode = label.querySelector('img');
                    if (!barcode.complete) {
                        await new Promise(function (resolve, reject) {
                            barcode.addEventListener('load', resolve, { once: true });
                            barcode.addEventListener('error', function () {
                                reject(new Error('A barcode could not load. Refresh the page and try again.'));
                            }, { once: true });
                        });
                    }
                    if (!barcode.naturalWidth) throw new Error('A barcode could not load. Refresh the page and try again.');
                }));
                // Use PDF points for custom sizes (4 x 2.5 inches) on every page.
                const pageWidth = 288;
                const pageHeight = 180;
                const pdf = new jsPDF('l', 'pt', [pageWidth, pageHeight]);
                for (let index = 0; index < labels.length; index++) {
                    button.textContent = 'Preparing ' + (index + 1) + ' / ' + labels.length;
                    const canvas = await html2canvas(labels[index], { scale: 3, backgroundColor: '#ffffff' });
                    if (index > 0) pdf.addPage([pageWidth, pageHeight], 'l');
                    // Opaque JPEG avoids PNG transparency/decoder issues in jsPDF 1.5.
                    pdf.addImage(canvas.toDataURL('image/jpeg', 1.0), 'JPEG', 0, 0, pageWidth, pageHeight);
                    canvas.width = 0;
                    canvas.height = 0;
                }
                pdf.save('bulk-mps-labels.pdf');
            } catch (error) {
                status.textContent = error.message || 'Download failed. Please try again.';
            } finally {
                button.disabled = false;
                button.textContent = 'Download';
            }
        }
    </script>
</body>
</html>
