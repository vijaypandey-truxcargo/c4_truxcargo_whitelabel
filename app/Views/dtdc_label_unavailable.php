<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DTDC Label Unavailable</title>
    <style>
        body { margin:0; background:#f4f5f8; color:#243247; font:16px/1.6 Arial,sans-serif; }
        main { max-width:480px; margin:12vh auto; padding:32px; background:#fff; border:1px solid #e1e5eb; border-radius:10px; }
        h1 { font-size:23px; margin:0 0 16px; }
        p { margin:12px 0; }
        a { display:inline-block; margin-top:12px; padding:10px 18px; background:#c52e23; color:#fff; border-radius:5px; text-decoration:none; }
        @media(max-width:560px) { main { margin:40px 16px; padding:24px; } }
    </style>
</head>
<body>
    <main>
        <h1>Label unavailable</h1>
        <p>LR No: <strong><?= html_escape($lrnum); ?></strong></p>
        <p>DTDC could not provide the selected label for this shipment. Please try another label format or try again later.</p>
        <a href="<?= html_escape(base_url('all/')); ?>">Back to Orders</a>
    </main>
</body>
</html>
 