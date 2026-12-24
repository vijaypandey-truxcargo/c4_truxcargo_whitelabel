<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DTDC Label: <?= html_escape($label_title); ?></title>
    <style>
        body { margin:0; background:#f3f3f3; color:#666; font:14px Arial,sans-serif; }
        .toolbar { display:flex; justify-content:flex-end; align-items:center; gap:20px; padding:20px 5%; flex-wrap:wrap; }
        button,a { border:0; border-radius:24px; padding:13px 28px; color:white; font:16px Arial,sans-serif; cursor:pointer; text-decoration:none; }
        button { background:#c72e20; } a { background:#fc7014; }
        button:disabled { opacity:.55; cursor:wait; }
        iframe { display:block; width:min(820px,96%); height:calc(100vh - 100px); min-height:500px; margin:0 auto; border:0; background:white; }
        #notice { text-align:center; }
    </style> 
</head>
<body>
    <div class="toolbar">
        <strong>DTDC Label: <?= html_escape($label_title); ?></strong>
        <button type="button" id="print-label" disabled>Print</button>
        <a id="download-label" download="<?= html_escape($filename); ?>">Download</a>
    </div>
    <p id="notice" hidden>Use Download to open and print this PDF if your browser cannot print the preview.</p>
    <iframe id="label-preview" title="DTDC shipping label preview"></iframe>
    <script>
        const encoded = <?= json_encode($pdf_base64); ?>;
        const bytes = Uint8Array.from(atob(encoded), character => character.charCodeAt(0));
        const pdfUrl = URL.createObjectURL(new Blob([bytes], {type:'application/pdf'}));
        const preview = document.getElementById('label-preview');
        const printButton = document.getElementById('print-label');
        document.getElementById('download-label').href = pdfUrl;
        preview.addEventListener('load', () => { printButton.disabled = false; });
        preview.src = pdfUrl + '#toolbar=0&navpanes=0&view=FitH';
        printButton.addEventListener('click', () => {
            try { preview.contentWindow.focus(); preview.contentWindow.print(); }
            catch (error) { document.getElementById('notice').hidden = false; }
        });
        window.addEventListener('pagehide', () => URL.revokeObjectURL(pdfUrl));
    </script>
</body>
</html>
