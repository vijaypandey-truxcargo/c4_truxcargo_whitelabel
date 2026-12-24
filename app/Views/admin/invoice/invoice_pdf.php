<?php
	$customer_name = trim((string)$customer->company);
	if($customer_name === ''){
		$customer_name = trim((string)$customer->first.' '.(string)$customer->last);
	}
	$customer_address = trim(implode(', ', array_filter(array(
		$customer->address, $customer->city, $customer->state, $customer->pincode
	))));
	$customer_code = !empty($customer->code) ? $customer->code : $customer->id;
	$invoice_date = date('d-m-Y', strtotime($invoice->end_date));
	$period_from = date('d-m-Y', strtotime($invoice->start_date));
	$period_to = date('d-m-Y', strtotime($invoice->end_date));
	$period_short_to = date('d-m-y', strtotime($invoice->end_date));
	$company_name = !empty($company->company) ? $company->company : 'PRAKASH AIR FREIGHT INDIA PRIVATE LIMITED';
	$company_address = !empty($company->address) ? $company->address : 'GROUND FLOOR A-7 DDA SHED OKHLA PH-2 NEW DELHI-110020';
	$company_gst = !empty($company->gst) ? $company->gst : '';
	$company_pan = !empty($company->pan) ? $company->pan : '';
	$company_cin = !empty($company->cin) ? $company->cin : '';
	$company_tan = !empty($company->tan) ? $company->tan : '';
	$bank_account = !empty($company->bank) ? $company->bank : '';
	$bank_ifsc = !empty($company->ifsc) ? $company->ifsc : '';
	$tax_total = $igst_total + $cgst_total + $sgst_total;
	$tax_rate = $taxable_total > 0 ? round(($tax_total / $taxable_total) * 100, 2) : 0;
	$amount_words = 'INR '.number_format($grand_total, 2).' ONLY';
	$orders_per_page = 25;
	$order_pages = array_chunk($orders, $orders_per_page);
	if(empty($order_pages)){ $order_pages = array(array()); }
?> 
<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<title><?= html_escape($invoice_number); ?> Invoice</title>
		<style>
			@page { 
				size: A4;
				margin: 0;
			}

			* {
				box-sizing: border-box;
			}

			html { 
				-webkit-print-color-adjust: exact;
				print-color-adjust: exact;
			}

			body {
				margin: 0;
				padding: 18px 0;
				background: #edf0f4;
				color: #000;
				font-family: Arial, Helvetica, sans-serif;
				font-size: 10.5px;
				line-height: 1.25;
			}

			.page {
				position: relative;
				width: 210mm;
				min-height: 297mm;
				margin: 0 auto 18px;
				padding: 6.5mm 6mm;
				background: #fff;
				box-shadow: 0 12px 34px rgba(15, 23, 42, 0.14);
			}

			.invoice {
				width: 100%;
				border: 1.6px solid #111;
			}

			table {
				width: 100%;
				border-collapse: collapse;
				border-spacing: 0;
			}

			td,
			th {
				vertical-align: top;
			}

			.bordered td,
			.bordered th {
				border: 1px solid #111;
			}

			.bt {
				border-top: 1px solid #111;
			}

			.bb {
				border-bottom: 1px solid #111;
			}

			.br {
				border-right: 1px solid #111;
			}

			.center {
				text-align: center;
			}

			.right {
				text-align: right;
			}

			.bold {
				font-weight: 700;
			}

			.logo-cell {
				width: 31%;
				height: 66px;
				padding: 9px 16px;
			}

			.company-cell {
				height: 66px;
				padding: 14px 10px 8px 0;
			}

			.logo-mark {
				display: inline-block;
				width: 155px;
				height: 56px;
			}

			.pdf-actions {
				position: fixed;
				top: 10px;
				right: 18px;
				z-index: 9999;
			}

			.pdf-actions button {
				padding: 9px 16px;
				border: 0;
				border-radius: 3px;
				background: #198754;
				color: #fff;
				font-weight: 700;
				cursor: pointer;
			}

			.logo-fallback {
				display: inline-block;
				color: #e41f25;
				font-size: 25px;
				line-height: 22px;
				font-weight: 800;
			}

			.logo-fallback .wing { color: #14184c; }
			.logo-fallback small {
				display: block;
				color: #14184c;
				font-size: 7px;
				line-height: 9px;
			}

			.pdf-barcode {
				display: block;
				width: 255px;
				height: 36px;
				margin: 0 auto;
			}

			.logo-cell > svg,
			.detail-head > svg,
			.barcode-area > svg,
			.ack-barcode-wrap > svg {
				display: none;
			}

			.logo-text {
				font-size: 32px;
				font-weight: 800;
				letter-spacing: -1px;
				fill: #e41f25;
			}

			.logo-blue {
				fill: #14184c;
			}

			.tagline {
				fill: #14184c;
				font-size: 9px;
				font-weight: 700;
				letter-spacing: 0.5px;
			}

			.company-name {
				margin: 0;
				font-size: 18px;
				line-height: 1.1;
				font-weight: 800;
				letter-spacing: 0;
			}

			.company-address {
				margin-top: 3px;
				font-size: 12px;
				line-height: 1.15;
			}

			.statutory {
				width: 60%;
				height: 74px;
				padding: 5px;
				font-size: 10.5px;
				line-height: 1.55;
			}

			.bank-wrap {
				width: 40%;
				height: 74px;
			}

			.bank-table td {
				height: 15px;
				padding: 2px 4px;
				font-size: 10.5px;
			}

			.bank-heading {
				height: 18px;
				text-align: center;
				font-size: 11px;
			}

			.buyer-cell {
				width: 50%;
				height: 191px;
				padding: 5px;
				font-size: 10.5px;
			}

			.buyer-address {
				margin-top: 4px;
				min-height: 54px;
				line-height: 1.3;
			}

			.barcode-area {
				margin: 18px 0 8px;
				text-align: center;
			}

			.barcode {
				width: 255px;
				height: 36px;
				display: block;
				margin: 0 auto;
			}

			.barcode-number {
				margin-top: 8px;
				font-size: 11px;
			}

			.buyer-tax {
				margin-top: 8px;
				line-height: 1.7;
			}

			.invoice-meta {
				width: 50%;
				height: 191px;
			}

			.invoice-meta td {
				height: 16px;
				padding: 3px 4px;
				font-size: 10px;
			}

			.invoice-meta .label {
				width: 45%;
			}

			.note {
				min-height: 75px;
				padding: 16px 5px 5px;
				font-size: 9px;
				line-height: 1.28;
			}

			.customer-note {
				padding: 4px 6px;
				font-size: 9px;
				line-height: 1.3;
				text-align: left;
			}

			.company-strip {
				height: 20px;
				padding: 4px 5px;
				text-align: center;
				font-size: 10.5px;
			}

			.payment-title {
				height: 20px;
				padding: 5px 4px;
				text-align: center;
				font-size: 9px;
			}

			.payment-meta td {
				height: 20px;
				padding: 4px;
				font-size: 9px;
			}

			.payment-grid td {
				height: 19px;
				padding: 4px;
				font-size: 9px;
			}

			.ack-company {
				height: 23px;
				padding: 6px 4px;
				text-align: center;
				font-size: 12px;
				font-weight: 800;
			}

			.ack-title {
				height: 20px;
				padding: 5px 4px;
				text-align: center;
				font-size: 9px;
			}

			.ack-meta td {
				height: 19px;
				padding: 4px;
				font-size: 9px;
			}

			.receiver {
				height: 86px;
				padding: 6px;
				font-size: 9px;
			}

			.receiver .small-label {
				display: block;
				margin-bottom: 10px;
			}

			.ack-barcode-wrap {
				margin-top: 12px;
				text-align: center;
			}

			.ack-right {
				height: 86px;
				padding: 22px 7px 4px;
				font-size: 11px;
			}

			.qr-label {
				padding-top: 1px;
				text-align: right;
				white-space: nowrap;
			}

			.qr-code {
				width: 76px;
				height: 76px;
				margin-left: 8px;
			}

			.page + .page {
				page-break-before: always;
				break-before: page;
			}

			.k-pdf-export .page {
				margin: 0;
				box-shadow: none;
				width: 210mm;
				max-width: 210mm;
			}

			.k-pdf-export .invoice,
			.k-pdf-export table {
				max-width: 100%;
			}

			#invoice-document.pdf-exporting {
				/* Include the full rendered invoice width. The legacy Kendo
				   engine measures table padding outside the declared A4 box. */
				width: 225mm !important;
				max-width: 225mm !important;
				margin: 0 !important;
				padding: 0 !important;
			}

			#invoice-document.pdf-exporting .page {
				/* Kendo 2017 treats width + horizontal padding as content-box.
				   198mm + 6mm left + 6mm right = exact 210mm A4 width. */
				width: 198mm !important;
				max-width: 198mm !important;
				margin: 0 !important;
				box-shadow: none !important;
			}

			.report-page {
				position: relative;
				font-size: 11px;
			}

			.report-company {
				margin: 8px 0 50px;
				text-align: center;
			}

			.report-company h2 {
				margin: 0 0 12px;
				font-size: 21px;
				line-height: 1.1;
				font-weight: 800;
			}

			.report-company div {
				font-size: 16px;
			}

			.report-line {
				border-top: 1px solid #111;
				margin-bottom: 17px;
			}

			.report-title {
				margin: 0 0 12px;
				text-align: center;
				font-size: 18px;
				font-weight: 400;
			}

			.detail-head {
				display: block;
				width: 100%;
				margin-bottom: 24px;
				overflow: hidden;
			}

			.detail-head > * {
				display: block;
				float: left;
				width: 32%;
				margin-right: 1%;
			}

			.detail-head .logo-mark {
				width: 156px;
				height: 66px;
				margin-left: 40px;
			}

			.mini-table td,
			.mini-table th {
				border: 1px solid #111;
				height: 32px;
				padding: 6px;
				font-size: 11px;
				text-align: center;
				white-space: nowrap;
			}

			.mini-table th {
				font-weight: 700;
			}

			.ledger {
				font-size: 11px;
			}

			.ledger th,
			.ledger td {
				border: 1px solid #111;
				padding: 4px;
				text-align: center;
				vertical-align: middle;
				white-space: nowrap;
			}

			.ledger .party {
				height: 72px;
				padding: 8px 5px;
				text-align: left;
				vertical-align: top;
				font-size: 11.5px;
				line-height: 1.45;
				white-space: normal;
			}

			.ledger .party strong {
				display: block;
				margin-bottom: 3px;
				font-size: 13px;
			}

			.ledger .gst-line {
				height: 24px;
				text-align: left;
				font-size: 11.5px;
				white-space: normal;
			}

			.ledger th {
				font-weight: 700;
			}

			.page-no {
				position: absolute;
				right: 8mm;
				bottom: 1.5mm;
				font-size: 11px;
			}

			.page-three .detail-head {
				margin-top: 24px;
				margin-bottom: 24px;
			}

			.page-three {
				font-size: 10.5px;
			}

			.page-three .report-title {
				margin-bottom: 10px;
				font-size: 18px;
				font-weight: 700;
			}

			.page-three .detail-head {
				grid-template-columns: 30% 34% 30%;
				column-gap: 8px;
				margin-top: 6px;
				margin-bottom: 20px;
			}

			.page-three .detail-head .logo-mark {
				width: 150px;
				height: 64px;
				margin-left: 34px;
			}

			.page-three .mini-table td,
			.page-three .mini-table th {
				height: 31px;
				padding: 6px;
				font-size: 11px;
			}

			.page-three .ledger {
				font-size: 10px;
			}

			.page-three .ledger th,
			.page-three .ledger td {
				padding: 4px;
			}

			.page-three .ledger .party {
				height: 56px;
				font-size: 10.5px;
				line-height: 1.35;
			}

			.page-three .ledger .party strong {
				font-size: 11px;
			}

			.page-three .ledger .gst-line {
				height: 20px;
				font-size: 10px;
			}

			.blank-ledger-space {
				height: 264px;
			}

			.summary-box {
				border: 1px solid #111;
				font-size: 13px;
			}

			.summary-top {
				display: block;
				width: 100%;
				min-height: 238px;
				overflow: hidden;
			}

			.summary-top > * {
				display: block;
				float: left;
			}

			.summary-top .shipment-count { width: 62%; }
			.summary-top .totals { width: 38%; }
			}

			.page-three .summary-box {
				font-size: 10.5px;
			}

			.page-three .summary-top {
				grid-template-columns: 1fr 248px;
				min-height: 168px;
			}

			.shipment-count {
				padding: 22px 9px;
				font-weight: 700;
			}

			.page-three .shipment-count {
				padding: 16px 8px;
			}

			.totals {
				padding: 14px 20px 8px 0;
			}

			.page-three .totals {
				padding: 10px 14px 6px 0;
			}

			.totals table td {
				padding: 4px 0;
				font-weight: 700;
			}

			.page-three .totals table td {
				padding: 2px 0;
			}

			.totals table td:first-child {
				text-align: right;
				padding-right: 26px;
			}

			.totals table td:last-child {
				text-align: right;
				width: 100px;
			}

			.totals .sep td {
				border-top: 1px solid #999;
				padding-top: 14px;
			}

			.page-three .totals .sep td {
				padding-top: 8px;
			}

			.amount-row {
				border-top: 1px solid #111;
				padding: 8px 10px;
				font-weight: 700;
			}

			.page-three .amount-row {
				padding: 5px 8px;
			}

			.bank-sign {
				display: block;
				width: 100%;
				border-top: 1px solid #111;
				min-height: 190px;
				overflow: hidden;
			}

			.bank-sign > * {
				display: block;
				float: left;
			}

			.bank-details { width: 56%; }
			.signature { width: 44%; }

			.page-three .bank-sign {
				min-height: 120px;
			}

			.bank-details {
				padding: 38px 10px 8px;
				font-weight: 700;
				line-height: 1.25;
			}

			.page-three .bank-details {
				padding: 24px 8px 6px;
				line-height: 1.22;
			}

			.signature {
				padding: 12px 35px 8px 5px;
				text-align: center;
				font-weight: 700;
			}

			.page-three .signature {
				padding: 8px 28px 6px 5px;
			}

			.stamp {
				width: 92px;
				height: 92px;
				margin: 58px auto 12px;
			}

			.page-three .stamp {
				width: 68px;
				height: 68px;
				margin: 28px auto 6px;
			}

			.terms {
				padding: 0 10px 8px;
				font-size: 16px;
				line-height: 1.25;
			}

			.page-three .terms {
				padding: 0 8px 6px;
				font-size: 11.5px;
				line-height: 1.16;
			}

			.terms-title {
				margin-top: 12px;
				font-size: 17px;
			}

			.page-three .terms-title {
				margin-top: 8px;
				font-size: 13px;
			}

			.terms-note {
				margin-top: 22px;
				font-size: 14px;
				line-height: 1.25;
			}

			.page-three .terms-note {
				margin-top: 13px;
				font-size: 10.5px;
				line-height: 1.18;
			}

			@media print {
				.pdf-actions { display: none; }
				body {
					background: #fff;
					padding: 0;
				}

				.page {
					width: 210mm;
					height: auto;
					min-height: 297mm;
					margin: 0;
					padding: 6.5mm 6mm;
					box-shadow: none;
					overflow: visible;
				}

				/* Shipment rows may span several physical sheets. Do not lock
				   their container to one A4 height, otherwise the fixed summary
				   page starts before the overflowing rows have finished. */
				.report-page:not(.page-three) {
					height: auto;
					min-height: 297mm;
					page-break-after: always;
				}

				.report-page:not(.page-three) .ledger {
					page-break-inside: auto;
				}

				.report-page:not(.page-three) .ledger tr {
					page-break-inside: avoid;
					page-break-after: auto;
				}

				.page-three {
					page-break-before: always;
				}

				.page:last-child {
					page-break-after: auto;
				}
			}
		</style>
	</head>
	<body>
		<div class="pdf-actions">
			<button type="button" onclick="GenerateInvoicePdf(true)">Download PDF</button>
		</div>
		<div id="invoice-document">
		<main class="page">
			<section class="invoice">
				<table>
					<tr>
						<td class="logo-cell">
							<div class="logo-fallback"><span class="wing">&#9654;</span>PAFEX<small>Express Courier &amp; Cargo<br>Fulfilling Our Commitments...</small></div>
							<svg
								class="logo-mark"
								viewBox="0 0 175 74"
								role="img"
								aria-label="PAFEX Express Courier and Cargo"
							>
								<polygon
									class="logo-blue"
									points="0,42 55,0 88,0 48,42"
								></polygon>
								<polygon
									fill="#e41f25"
									points="48,16 75,16 70,21 43,21"
								></polygon>
								<polygon
									fill="#e41f25"
									points="41,25 68,25 63,30 36,30"
								></polygon>
								<polygon
									fill="#e41f25"
									points="34,34 61,34 56,39 29,39"
								></polygon>
								<text x="62" y="30" class="logo-text">PAFEX</text>
								<text
									x="0"
									y="50"
									class="logo-blue"
									font-size="12"
									font-weight="700"
								>
									Express Courier &amp; Cargo
								</text>
								<text x="2" y="70" class="tagline">
									Fulfilling Our Commitments...
								</text>
							</svg>
						</td>
						<td class="company-cell center">
							<h1 class="company-name">
								<?= html_escape($company_name); ?>
							</h1>
							<div class="company-address">
								<?= html_escape($company_address); ?>
							</div>
						</td>
					</tr>
				</table>

				<table class="bt">
					<tr>
						<td class="statutory br">
							GSTIN : <?= html_escape($company_gst); ?><br />
							Permanent Account Number : <?= html_escape($company_pan); ?><br />
							CIN : <?= html_escape($company_cin); ?><br />
							TAN : <?= html_escape($company_tan); ?><br />
							STATE CODE : 07 , SAC CODE : 996812
						</td>
						<td class="bank-wrap">
							<table class="bank-table">
								<tr>
									<td colspan="2" class="bank-heading bb">
										Bank RTGS Details:-
									</td>
								</tr>
								<tr>
									<td class="br bb" style="width: 38%">Bank Name</td>
									<td class="bb">ICICI BANK LTD</td>
								</tr>
								<tr>
									<td class="br bb">Account No</td>
									<td class="bb"><?= html_escape($bank_account); ?></td>
								</tr>
								<tr>
									<td class="br bb">Account Type</td>
									<td class="bb">CURRENT A/C</td>
								</tr>
								<tr>
									<td class="br">IFSC Code</td>
									<td><?= html_escape($bank_ifsc); ?></td>
								</tr>
							</table>
						</td>
					</tr>
				</table>

				<table class="bt">
					<tr>
						<td class="buyer-cell br">
							<div><?= html_escape($customer_name); ?></div>
							<div class="buyer-address">
								<?= html_escape($customer_address); ?>
							</div>

							<div class="barcode-area">
								<img class="pdf-barcode" alt="<?= html_escape($invoice_number); ?> barcode"
									src="<?= base_url('barcode1.php').'?text='.rawurlencode($invoice_number); ?>">
								<svg
									class="barcode"
									viewBox="0 0 330 39"
									aria-label="PAF-D/26-27/630 barcode"
								>
									<rect width="330" height="39" fill="#fff"></rect>
									<g fill="#000">
										<rect x="0" y="0" width="3" height="39"></rect>
										<rect x="7" y="0" width="2" height="39"></rect>
										<rect x="12" y="0" width="5" height="39"></rect>
										<rect x="21" y="0" width="2" height="39"></rect>
										<rect x="26" y="0" width="2" height="39"></rect>
										<rect x="32" y="0" width="6" height="39"></rect>
										<rect x="42" y="0" width="2" height="39"></rect>
										<rect x="47" y="0" width="4" height="39"></rect>
										<rect x="56" y="0" width="2" height="39"></rect>
										<rect x="62" y="0" width="5" height="39"></rect>
										<rect x="72" y="0" width="2" height="39"></rect>
										<rect x="77" y="0" width="2" height="39"></rect>
										<rect x="83" y="0" width="6" height="39"></rect>
										<rect x="93" y="0" width="2" height="39"></rect>
										<rect x="99" y="0" width="4" height="39"></rect>
										<rect x="108" y="0" width="2" height="39"></rect>
										<rect x="113" y="0" width="5" height="39"></rect>
										<rect x="122" y="0" width="2" height="39"></rect>
										<rect x="127" y="0" width="3" height="39"></rect>
										<rect x="135" y="0" width="6" height="39"></rect>
										<rect x="145" y="0" width="2" height="39"></rect>
										<rect x="151" y="0" width="2" height="39"></rect>
										<rect x="157" y="0" width="5" height="39"></rect>
										<rect x="167" y="0" width="2" height="39"></rect>
										<rect x="172" y="0" width="5" height="39"></rect>
										<rect x="181" y="0" width="2" height="39"></rect>
										<rect x="186" y="0" width="3" height="39"></rect>
										<rect x="194" y="0" width="7" height="39"></rect>
										<rect x="205" y="0" width="2" height="39"></rect>
										<rect x="210" y="0" width="4" height="39"></rect>
										<rect x="219" y="0" width="2" height="39"></rect>
										<rect x="224" y="0" width="5" height="39"></rect>
										<rect x="234" y="0" width="2" height="39"></rect>
										<rect x="240" y="0" width="6" height="39"></rect>
										<rect x="250" y="0" width="2" height="39"></rect>
										<rect x="256" y="0" width="3" height="39"></rect>
										<rect x="264" y="0" width="5" height="39"></rect>
										<rect x="274" y="0" width="2" height="39"></rect>
										<rect x="279" y="0" width="6" height="39"></rect>
										<rect x="289" y="0" width="2" height="39"></rect>
										<rect x="294" y="0" width="4" height="39"></rect>
										<rect x="303" y="0" width="2" height="39"></rect>
										<rect x="309" y="0" width="5" height="39"></rect>
										<rect x="319" y="0" width="2" height="39"></rect>
										<rect x="325" y="0" width="4" height="39"></rect>
									</g>
								</svg>
								<div class="barcode-number"><?= html_escape($invoice_number); ?></div>
							</div>

							<div class="buyer-tax">
								GSTIN. <?= html_escape($customer->gst); ?><br />
								ACK NO :<br />
								ACK DATE :<br /><br />
								IRN :
							</div>
						</td>
						<td class="invoice-meta">
							<table>
								<tr>
									<td class="label br bb">Invoice Period</td>
									<td class="bb"><?= $period_from; ?> To <?= $period_to; ?></td>
								</tr>
								<tr>
									<td class="label br bb">Invoice No:</td>
									<td class="bb"><?= html_escape($invoice_number); ?></td>
								</tr>
								<tr>
									<td class="label br bb">PO NUMBER</td>
									<td class="bb"></td>
								</tr>
								<tr>
									<td class="label br bb">REF#</td>
									<td class="bb"></td>
								</tr>
								<tr>
									<td class="label br bb">Invoice Date</td>
									<td class="bb"><?= $invoice_date; ?></td>
								</tr>
								<tr>
									<td class="label br bb">Freight Amount</td>
									<td class="bb"><?= number_format($freight_total, 2, '.', ''); ?></td>
								</tr>
								<tr>
									<td class="label br bb">Fuel Charges</td>
									<td class="bb"><?= number_format($fuel_total, 2, '.', ''); ?></td>
								</tr>
								<tr>
									<td class="label br bb">CGST</td>
									<td class="bb"><?= number_format($cgst_total, 2, '.', ''); ?></td>
								</tr>
								<tr>
									<td class="label br bb">SGST</td>
									<td class="bb"><?= number_format($sgst_total, 2, '.', ''); ?></td>
								</tr>
								<tr>
									<td class="label br bb">IGST</td>
									<td class="bb"><?= number_format($igst_total, 2, '.', ''); ?></td>
								</tr>
								<tr>
									<td class="label br bb">Other Charges(NonTaxable)</td>
									<td class="bb"><?= number_format($other_total, 2, '.', ''); ?></td>
								</tr>
								<tr>
									<td class="label br bb">Round Off</td>
									<td class="bb"></td>
								</tr>
								<tr>
									<td class="label br">Grand Total</td>
									<td><?= number_format($grand_total, 2, '.', ''); ?></td>
								</tr>
							</table>
						</td>
					</tr>
				</table>

				<div class="note bt">
					This is a computer generated invoice and does not require any official
					signature kindly notify us immediately for any<br />
					discrepancy in the details of transactions<br />
					Dear Customer, Please note our new Centralized Customer Service no:
					01141020724<br />
					All Invoice to be paid 7 days of the date of receiving of the
					bills.<br />
					Payments to be made by an Account Payee Demand Draft/Cheque in favor
					of <span class="bold"><?= html_escape($company_name); ?></span
					><br />
					Interest @ 24 % per month will be charges on delayed payments
				</div>

				<?php if(trim((string)$invoice->note) !== ''): ?>
					<div class="customer-note bt">
						<span class="bold">Note:</span>
						<?= nl2br(html_escape($invoice->note)); ?>
					</div>
				<?php endif; ?>

				<div class="company-strip bt">
					<?= html_escape($company_name); ?>
				</div>
				<div class="payment-title bt">
					Payment Advice (Please detach and return with your payment)
				</div>

				<table class="payment-meta bordered">
					<tr>
						<td style="width: 17%">Invoice No:</td>
						<td style="width: 17%"><?= html_escape($invoice_number); ?></td>
						<td style="width: 17%">Date:</td>
						<td style="width: 17%"><?= $invoice_date; ?></td>
						<td style="width: 16%">Client Code:</td>
						<td style="width: 16%"><?= html_escape($customer_code); ?></td>
					</tr>
					<tr>
						<td colspan="6">No:</td>
					</tr>
				</table>

				<table class="payment-grid bordered">
					<tr>
						<td style="width: 17%">Name Of Bank</td>
						<td style="width: 17%">Cheque/DD No</td>
						<td style="width: 17%">Cheque/DD Date</td>
						<td style="width: 17%">Invoice Amount(Rs)</td>
						<td style="width: 17%">Invoice Amount(Rs)</td>
						<td style="width: 15%">Net Amount(Rs.)</td>
					</tr>
					<tr>
						<td>ICICI BANK LTD</td>
						<td></td>
						<td></td>
						<td><?= number_format($grand_total, 2, '.', ''); ?></td>
						<td><?= number_format($grand_total, 2, '.', ''); ?></td>
						<td><?= number_format($grand_total, 2, '.', ''); ?></td>
					</tr>
					<tr>
						<td>Amount in Word</td>
						<td colspan="5">
							<?= html_escape($amount_words); ?>
						</td>
					</tr>
					<tr>
						<td>Name</td>
						<td colspan="2">Signature</td>
						<td colspan="3">Date</td>
					</tr>
				</table>

				<div class="ack-company bt">
					<?= html_escape($company_name); ?>
				</div>
				<div class="ack-title bt">BILL ACKNOWLEDGMENT</div>

				<table class="ack-meta bordered">
					<tr>
						<td class="bold" style="width: 13%">Client Code:</td>
						<td style="width: 14%"><?= html_escape($customer_code); ?></td>
						<td class="bold" style="width: 13%">Invoice No:</td>
						<td style="width: 15%"><?= html_escape($invoice_number); ?></td>
						<td class="bold" style="width: 8%">Date:</td>
						<td style="width: 14%"><?= $invoice_date; ?></td>
						<td class="bold right" style="width: 13%">Net Amount(INR) :</td>
						<td style="width: 10%"><?= number_format($grand_total, 2, '.', ''); ?></td>
					</tr>
					<tr>
						<td class="bold">Client Name</td>
						<td colspan="7" style="font-size: 16px"><?= html_escape($customer_name); ?></td>
					</tr>
				</table>

				<table class="bt">
					<tr>
						<td class="receiver br" style="width: 50%">
							<span class="small-label bold">Name of the Receiver</span>
							<span class="small-label bold">Received Date</span>
							<div class="ack-barcode-wrap">
								<img class="pdf-barcode" alt="<?= html_escape($invoice_number); ?> acknowledgement barcode"
									src="<?= base_url('barcode1.php').'?text='.rawurlencode($invoice_number); ?>">
								<svg
									class="barcode"
									viewBox="0 0 330 39"
									aria-label="PAF-D/26-27/630 acknowledgement barcode"
								>
									<rect width="330" height="39" fill="#fff"></rect>
									<g fill="#000">
										<rect x="0" y="0" width="3" height="39"></rect>
										<rect x="7" y="0" width="2" height="39"></rect>
										<rect x="12" y="0" width="5" height="39"></rect>
										<rect x="21" y="0" width="2" height="39"></rect>
										<rect x="26" y="0" width="2" height="39"></rect>
										<rect x="32" y="0" width="6" height="39"></rect>
										<rect x="42" y="0" width="2" height="39"></rect>
										<rect x="47" y="0" width="4" height="39"></rect>
										<rect x="56" y="0" width="2" height="39"></rect>
										<rect x="62" y="0" width="5" height="39"></rect>
										<rect x="72" y="0" width="2" height="39"></rect>
										<rect x="77" y="0" width="2" height="39"></rect>
										<rect x="83" y="0" width="6" height="39"></rect>
										<rect x="93" y="0" width="2" height="39"></rect>
										<rect x="99" y="0" width="4" height="39"></rect>
										<rect x="108" y="0" width="2" height="39"></rect>
										<rect x="113" y="0" width="5" height="39"></rect>
										<rect x="122" y="0" width="2" height="39"></rect>
										<rect x="127" y="0" width="3" height="39"></rect>
										<rect x="135" y="0" width="6" height="39"></rect>
										<rect x="145" y="0" width="2" height="39"></rect>
										<rect x="151" y="0" width="2" height="39"></rect>
										<rect x="157" y="0" width="5" height="39"></rect>
										<rect x="167" y="0" width="2" height="39"></rect>
										<rect x="172" y="0" width="5" height="39"></rect>
										<rect x="181" y="0" width="2" height="39"></rect>
										<rect x="186" y="0" width="3" height="39"></rect>
										<rect x="194" y="0" width="7" height="39"></rect>
										<rect x="205" y="0" width="2" height="39"></rect>
										<rect x="210" y="0" width="4" height="39"></rect>
										<rect x="219" y="0" width="2" height="39"></rect>
										<rect x="224" y="0" width="5" height="39"></rect>
										<rect x="234" y="0" width="2" height="39"></rect>
										<rect x="240" y="0" width="6" height="39"></rect>
										<rect x="250" y="0" width="2" height="39"></rect>
										<rect x="256" y="0" width="3" height="39"></rect>
										<rect x="264" y="0" width="5" height="39"></rect>
										<rect x="274" y="0" width="2" height="39"></rect>
										<rect x="279" y="0" width="6" height="39"></rect>
										<rect x="289" y="0" width="2" height="39"></rect>
										<rect x="294" y="0" width="4" height="39"></rect>
										<rect x="303" y="0" width="2" height="39"></rect>
										<rect x="309" y="0" width="5" height="39"></rect>
										<rect x="319" y="0" width="2" height="39"></rect>
										<rect x="325" y="0" width="4" height="39"></rect>
									</g>
								</svg>
								<div class="barcode-number"><?= html_escape($invoice_number); ?></div>
							</div>
						</td>
						<td class="ack-right" style="width: 50%">
							<table>
								<tr>
									<td style="width: 38%; font-size: 11px">Sign &amp; Seal</td>
									<td class="qr-label" style="width: 35%; font-size: 11px">
										Payment QR code
									</td>
									<td style="width: 27%">
										<img
											class="qr-code"
											src="<?= base_url('uploads/payment_qr.png'); ?>"
											alt="Payment QR code"
										>
										<svg
											style="display: none"
											viewBox="0 0 105 105"
											aria-label="Payment QR code"
										>
											<rect width="105" height="105" fill="#fff"></rect>
											<g fill="#000">
												<rect x="0" y="0" width="27" height="27"></rect>
												<rect
													x="5"
													y="5"
													width="17"
													height="17"
													fill="#fff"
												></rect>
												<rect x="10" y="10" width="7" height="7"></rect>
												<rect x="78" y="0" width="27" height="27"></rect>
												<rect
													x="83"
													y="5"
													width="17"
													height="17"
													fill="#fff"
												></rect>
												<rect x="88" y="10" width="7" height="7"></rect>
												<rect x="0" y="78" width="27" height="27"></rect>
												<rect
													x="5"
													y="83"
													width="17"
													height="17"
													fill="#fff"
												></rect>
												<rect x="10" y="88" width="7" height="7"></rect>
												<rect x="35" y="0" width="5" height="5"></rect>
												<rect x="45" y="0" width="5" height="5"></rect>
												<rect x="55" y="0" width="10" height="5"></rect>
												<rect x="70" y="0" width="5" height="5"></rect>
												<rect x="35" y="10" width="10" height="5"></rect>
												<rect x="50" y="10" width="5" height="5"></rect>
												<rect x="65" y="10" width="10" height="5"></rect>
												<rect x="30" y="20" width="5" height="5"></rect>
												<rect x="45" y="20" width="15" height="5"></rect>
												<rect x="65" y="20" width="5" height="5"></rect>
												<rect x="0" y="35" width="5" height="5"></rect>
												<rect x="15" y="35" width="10" height="5"></rect>
												<rect x="35" y="35" width="5" height="5"></rect>
												<rect x="45" y="35" width="20" height="5"></rect>
												<rect x="75" y="35" width="5" height="5"></rect>
												<rect x="90" y="35" width="15" height="5"></rect>
												<rect x="5" y="45" width="10" height="5"></rect>
												<rect x="25" y="45" width="15" height="5"></rect>
												<rect x="50" y="45" width="5" height="5"></rect>
												<rect x="60" y="45" width="10" height="5"></rect>
												<rect x="85" y="45" width="5" height="5"></rect>
												<rect x="100" y="45" width="5" height="5"></rect>
												<rect x="0" y="55" width="10" height="5"></rect>
												<rect x="20" y="55" width="5" height="5"></rect>
												<rect x="35" y="55" width="15" height="5"></rect>
												<rect x="55" y="55" width="5" height="5"></rect>
												<rect x="70" y="55" width="20" height="5"></rect>
												<rect x="95" y="55" width="10" height="5"></rect>
												<rect x="10" y="65" width="5" height="5"></rect>
												<rect x="30" y="65" width="10" height="5"></rect>
												<rect x="45" y="65" width="5" height="5"></rect>
												<rect x="60" y="65" width="15" height="5"></rect>
												<rect x="80" y="65" width="5" height="5"></rect>
												<rect x="95" y="65" width="5" height="5"></rect>
												<rect x="35" y="75" width="10" height="5"></rect>
												<rect x="50" y="75" width="5" height="5"></rect>
												<rect x="65" y="75" width="5" height="5"></rect>
												<rect x="80" y="75" width="15" height="5"></rect>
												<rect x="35" y="85" width="5" height="5"></rect>
												<rect x="50" y="85" width="20" height="5"></rect>
												<rect x="75" y="85" width="5" height="5"></rect>
												<rect x="90" y="85" width="15" height="5"></rect>
												<rect x="30" y="95" width="15" height="5"></rect>
												<rect x="50" y="95" width="5" height="5"></rect>
												<rect x="65" y="95" width="20" height="5"></rect>
												<rect x="90" y="95" width="5" height="5"></rect>
												<rect x="100" y="95" width="5" height="5"></rect>
											</g>
										</svg>
									</td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</section>
		</main>

		<?php foreach($order_pages as $order_page_index => $page_orders): ?>
		<main class="page report-page">
			<header class="report-company">
				<h2><?= html_escape($company_name); ?></h2>
				<div><?= html_escape($company_address); ?></div>
			</header>

			<div class="report-line"></div>
			<h2 class="report-title">TAX INVOICE</h2>

			<section class="detail-head">
				<div class="logo-fallback"><span class="wing">&#9654;</span>PAFEX<small>Express Courier &amp; Cargo<br>Fulfilling Our Commitments...</small></div>
				<svg
					class="logo-mark"
					viewBox="0 0 175 74"
					role="img"
					aria-label="PAFEX Express Courier and Cargo"
				>
					<polygon class="logo-blue" points="0,42 55,0 88,0 48,42"></polygon>
					<polygon fill="#e41f25" points="48,16 75,16 70,21 43,21"></polygon>
					<polygon fill="#e41f25" points="41,25 68,25 63,30 36,30"></polygon>
					<polygon fill="#e41f25" points="34,34 61,34 56,39 29,39"></polygon>
					<text x="62" y="30" class="logo-text">PAFEX</text>
					<text x="0" y="50" class="logo-blue" font-size="12" font-weight="700">
						Express Courier &amp; Cargo
					</text>
					<text x="2" y="70" class="tagline">
						Fulfilling Our Commitments...
					</text>
				</svg>

				<table class="mini-table">
					<tr>
						<th>Invoice No.</th>
						<th>Invoice Period</th>
					</tr>
					<tr>
						<td><?= html_escape($invoice_number); ?></td>
						<td><?= $period_from; ?> To <?= $period_short_to; ?></td>
					</tr>
				</table>

				<table class="mini-table">
					<tr>
						<th>Account No.</th>
						<th>Date</th>
					</tr>
					<tr>
						<td><?= html_escape($bank_account); ?></td>
						<td><?= $invoice_date; ?></td>
					</tr>
				</table>
			</section>

			<table class="ledger">
				<colgroup>
					<col style="width: 5%" />
					<col style="width: 10%" />
					<col style="width: 10%" />
					<col style="width: 12.5%" />
					<col style="width: 12.5%" />
					<col style="width: 10.5%" />
					<col style="width: 10%" />
					<col style="width: 10%" />
					<col style="width: 10%" />
					<col style="width: 9.5%" />
				</colgroup>
				<tr>
					<td class="party" colspan="5">
						<strong><?= html_escape($customer_name); ?></strong>
						<?= html_escape($customer_address); ?>
					</td>
					<td class="party" colspan="5">
						<strong><?= html_escape($company_name); ?></strong>
						<?= html_escape($company_address); ?>
					</td>
				</tr>
				<tr>
					<td class="gst-line" colspan="5">GSTIN: <?= html_escape($customer->gst); ?></td>
					<td class="gst-line" colspan="5">GSTIN: <?= html_escape($company_gst); ?></td>
				</tr>
				<tr>
					<th>SNo</th>
					<th>Date</th>
					<th>AWB No.</th>
					<th>Origin</th>
					<th>Destination</th>
					<th>RefNo</th>
					<th>Mode</th>
					<th>Pcs</th>
					<th>Wt</th>
					<th>Amount</th>
				</tr>
				<?php foreach($page_orders as $index => $order): ?>
				<tr>
					<td><?= ($order_page_index * $orders_per_page) + $index + 1; ?></td>
					<td><?= date('d-m-Y', strtotime($order->date)); ?></td>
					<td><?= html_escape($order->lrnum); ?></td>
					<td><?= html_escape($order->origin); ?></td>
					<td><?= html_escape($order->destination); ?></td>
					<td><?= html_escape($order->order_id); ?></td>
					<td><?= html_escape($order->d_mode); ?></td>
					<td><?= html_escape($order->qty); ?></td>
					<td><?= number_format((float)$order->cweight, 2); ?></td>
					<td><?= number_format((float)$order->invoice_amount, 2); ?></td>
				</tr>
				<?php endforeach; ?>
				<?php if(FALSE): ?>
				<tr>
					<td>1</td>
					<td>02-06-2026</td>
					<td>990056520</td>
					<td>Sriperumbudur</td>
					<td>Medchal</td>
					<td>7310403284</td>
					<td>ROAD</td>
					<td>1</td>
					<td>21.00</td>
					<td>971.80</td>
				</tr>
				<tr>
					<td>2</td>
					<td>05-06-2026</td>
					<td>51623091962</td>
					<td>Sriperumbudur</td>
					<td>Medchal</td>
					<td></td>
					<td>ROAD</td>
					<td>1</td>
					<td>20.00</td>
					<td>421.00</td>
				</tr>
				<tr>
					<td>3</td>
					<td>06-06-2026</td>
					<td>51623092135</td>
					<td>Sriperumbudur</td>
					<td>Medchal</td>
					<td></td>
					<td>ROAD</td>
					<td>3</td>
					<td>20.00</td>
					<td>1251.45</td>
				</tr>
				<tr>
					<td>4</td>
					<td>10-06-2026</td>
					<td>51623092286</td>
					<td>Sriperumbudur</td>
					<td>Medchal</td>
					<td></td>
					<td>ROAD</td>
					<td>3</td>
					<td>130.00</td>
					<td>4649.00</td>
				</tr>
				<tr>
					<td>5</td>
					<td>15-06-2026</td>
					<td>51623090691</td>
					<td>Sriperumbudur</td>
					<td>Medchal</td>
					<td></td>
					<td>ROAD</td>
					<td>2</td>
					<td>20.00</td>
					<td>1070.30</td>
				</tr>
				<tr>
					<td>6</td>
					<td>16-06-2026</td>
					<td>51623090735</td>
					<td>Sriperumbudur</td>
					<td>Medchal</td>
					<td></td>
					<td>ROAD</td>
					<td>3</td>
					<td>243.00</td>
					<td>8738.75</td>
				</tr>
				<tr>
					<td>7</td>
					<td>22-06-2026</td>
					<td>51623091225</td>
					<td>Sriperumbudur</td>
					<td>Medchal</td>
					<td></td>
					<td>ROAD</td>
					<td>4</td>
					<td>67.00</td>
					<td>2506.13</td>
				</tr>
				<tr>
					<td>8</td>
					<td>24-06-2026</td>
					<td>51623090934</td>
					<td>Sriperumbudur</td>
					<td>Medchal</td>
					<td></td>
					<td>ROAD</td>
					<td>1</td>
					<td>20.00</td>
					<td>949.63</td>
				</tr>
				<tr>
					<td>9</td>
					<td>25-06-2026</td>
					<td>51623090971</td>
					<td>Sriperumbudur</td>
					<td>Medchal</td>
					<td></td>
					<td>ROAD</td>
					<td>2</td>
					<td>37.00</td>
					<td>1268.97</td>
				</tr>
				<tr>
					<td>10</td>
					<td>26-06-2026</td>
					<td>51623091111</td>
					<td>Sriperumbudur</td>
					<td>Medchal</td>
					<td></td>
					<td>ROAD</td>
					<td>1</td>
					<td>20.00</td>
					<td>421.00</td>
				</tr>
				<?php endif; ?>
			</table>
		</main>
		<?php endforeach; ?>

		<main class="page report-page page-three">
			<h2 class="report-title">TAX INVOICE</h2>

			<section class="detail-head">
				<div class="logo-fallback"><span class="wing">&#9654;</span>PAFEX<small>Express Courier &amp; Cargo<br>Fulfilling Our Commitments...</small></div>
				<svg
					class="logo-mark"
					viewBox="0 0 175 74"
					role="img"
					aria-label="PAFEX Express Courier and Cargo"
				>
					<polygon class="logo-blue" points="0,42 55,0 88,0 48,42"></polygon>
					<polygon fill="#e41f25" points="48,16 75,16 70,21 43,21"></polygon>
					<polygon fill="#e41f25" points="41,25 68,25 63,30 36,30"></polygon>
					<polygon fill="#e41f25" points="34,34 61,34 56,39 29,39"></polygon>
					<text x="62" y="30" class="logo-text">PAFEX</text>
					<text x="0" y="50" class="logo-blue" font-size="12" font-weight="700">
						Express Courier &amp; Cargo
					</text>
					<text x="2" y="70" class="tagline">
						Fulfilling Our Commitments...
					</text>
				</svg>

				<table class="mini-table">
					<tr>
						<th>Invoice No.</th>
						<th>Invoice Period</th>
					</tr>
					<tr>
						<td><?= html_escape($invoice_number); ?></td>
						<td><?= $period_from; ?> To <?= $period_short_to; ?></td>
					</tr>
				</table>

				<table class="mini-table">
					<tr>
						<th>Account No.</th>
						<th>Date</th>
					</tr>
					<tr>
						<td><?= html_escape($bank_account); ?></td>
						<td><?= $invoice_date; ?></td>
					</tr>
				</table>
			</section>

			<table class="ledger">
				<colgroup>
					<col style="width: 5%" />
					<col style="width: 10%" />
					<col style="width: 10%" />
					<col style="width: 12.5%" />
					<col style="width: 12.5%" />
					<col style="width: 10.5%" />
					<col style="width: 10%" />
					<col style="width: 10%" />
					<col style="width: 10%" />
					<col style="width: 9.5%" />
				</colgroup>
				<tr>
					<td class="party" colspan="5">
						<strong><?= html_escape($customer_name); ?></strong>
						<?= html_escape($customer_address); ?>
					</td>
					<td class="party" colspan="5">
						<strong><?= html_escape($company_name); ?></strong>
						<?= html_escape($company_address); ?>
					</td>
				</tr>
				<tr>
					<td class="gst-line" colspan="5">GSTIN: <?= html_escape($customer->gst); ?></td>
					<td class="gst-line" colspan="5">GSTIN: <?= html_escape($company_gst); ?></td>
				</tr>
				<tr>
					<th>SNo</th>
					<th>Date</th>
					<th>AWB No.</th>
					<th>Origin</th>
					<th>Destination</th>
					<th>RefNo</th>
					<th>Mode</th>
					<th>Pcs</th>
					<th>Wt</th>
					<th>Amount</th>
				</tr>
			</table>

				<div class="blank-ledger-space"></div>

			<section class="summary-box">
				<div class="summary-top">
					<div class="shipment-count">Total Shipment : <?= count($orders); ?></div>
					<div class="totals">
						<table>
							<tr>
								<td>Sub Total:</td>
								<td><?= number_format($freight_total, 2); ?></td>
							</tr>
							<tr>
								<td>Fuel Surcharge:</td>
								<td><?= number_format($fuel_total, 2); ?></td>
							</tr>
							<tr>
								<td style="padding-top: 24px">Non Taxable Amount:</td>
								<td style="padding-top: 24px"><?= number_format($other_total, 2); ?></td>
							</tr>
							<tr>
								<td>Taxable Amount:</td>
								<td><?= number_format($taxable_total, 2); ?></td>
							</tr>
							<tr class="sep">
								<td>IGST (18%)</td>
								<td><?= number_format($igst_total, 2); ?></td>
							</tr>
							<tr>
								<td>SGST :</td>
								<td><?= number_format($sgst_total, 2); ?></td>
							</tr>
							<tr>
								<td>CGST :</td>
								<td><?= number_format($cgst_total, 2); ?></td>
							</tr>
							<tr class="sep">
								<td>Round Off :</td>
								<td>0.26</td>
							</tr>
							<tr>
								<td>Grand Total :</td>
								<td><?= number_format($grand_total, 2); ?></td>
							</tr>
						</table>
					</div>
				</div>

				<div class="amount-row">
					Amount in words : <?= html_escape($amount_words); ?>
				</div>

				<div class="bank-sign">
					<div class="bank-details">
						Bank Details<br />
						Bank Name :ICICI BANK LTD<br />
						Bank Branch :&nbsp; MAIN ROAD KALKAJI NEW DELHI-110019<br />
						A/C No :<?= html_escape($bank_account); ?><br />
						IFSC Code : <?= html_escape($bank_ifsc); ?><br />
						SORT CODE :<br />
						UPI ID :
					</div>
					<div class="signature">
						For <?= html_escape($company_name); ?>
						<svg class="stamp" viewBox="0 0 100 100" aria-label="Company stamp">
							<circle
								cx="50"
								cy="50"
								r="40"
								fill="none"
								stroke="#4d73c7"
								stroke-width="2"
							></circle>
							<circle
								cx="50"
								cy="50"
								r="27"
								fill="none"
								stroke="#4d73c7"
								stroke-width="1.5"
							></circle>
							<text
								x="50"
								y="44"
								fill="#4d73c7"
								font-size="12"
								text-anchor="middle"
							>
								PAFEX
							</text>
							<text
								x="50"
								y="61"
								fill="#4d73c7"
								font-size="8"
								text-anchor="middle"
							>
								DELHI
							</text>
							<path
								d="M30 78 C42 86, 58 72, 72 80"
								fill="none"
								stroke="#826fe0"
								stroke-width="2"
							></path>
						</svg>
						Authorization Signatory
					</div>
				</div>

				<div class="terms">
					<div>E. &amp; O. E.</div>
					<div class="terms-title">TERMS &amp; CONDITIONS :</div>
					<div>
						1.Please Pay By Cheque/DD In Favour of PRAKASH AIR FREIGHT INDIA
						PRIVATE LIMITED
					</div>
					<div>
						2.Please Inform Within 07 Days From Invoice Date In Case of Any
						Query in Invoice.
					</div>
					<div>3.Payment Should Be Made Within 7 Days From Invoice Date.</div>
					<div>
						4.Late Payments are Subject to an Interest Charges of 2% Per Month
						and 24% Per Annum
					</div>
					<div>5.All disputes Subject to Delhi Jurisdiction.</div>
					<div>
						6.SAC Code - 996812, GSTIN - <?= html_escape($company_gst); ?>,
						PAN No - <?= html_escape($company_pan); ?>, CIN No - <?= html_escape($company_cin); ?>.
					</div>
					<div>7.TAN - <?= html_escape($company_tan); ?></div>
					<div>8.* Other charges applicable</div>
					<p class="terms-note">
						This is a computer generated invoice and does not require any
						official signature. For any queries about this Invoice please call
						PAFEX&nbsp; Customer Service at 9871420063 (International Shipments)
						or 011-41020724(Domestic Shipments) or write to us at info@pafex.in
						within&nbsp; 7 days from Invoice date otherwise this invoice shall
						be deemed to be correct and payable by you
					</p>
				</div>
			</section>
		</main>
		</div>
		<script src="<?= base_url('backend/js/jquery.min.js'); ?>"></script>
		<script src="<?= base_url('backend/js/pdf.js'); ?>"></script>
		<script>
			var invoicePdfBusy = false;

			function GenerateInvoicePdf(downloadFile) {
				if(invoicePdfBusy){ return; }
				invoicePdfBusy = true;
				var invoiceDocument = $("#invoice-document");
				invoiceDocument.addClass("pdf-exporting");

				kendo.drawing.drawDOM("#invoice-document", {
					forcePageBreak: ".page + .page",
					paperSize: "auto",
					margin: { top: "0cm", bottom: "0cm", left: "0cm", right: "0cm" },
					scale: 1
				}).then(function(group) {
					invoiceDocument.removeClass("pdf-exporting");
					return kendo.drawing.exportPDF(group);
				}).then(function(pdfData) {
					return $.ajax({
						url: <?= json_encode(base_url('admin/invoice_customer/save_invoice_pdf')); ?>,
						type: "POST",
						dataType: "json",
						data: {
							invoice_id: <?= (int)$invoice->id; ?>,
							pdf_data: pdfData,
							<?= json_encode($this->security->get_csrf_token_name()); ?>:
								<?= json_encode($this->security->get_csrf_hash()); ?>
						}
					}).then(function(response) {
						if(!response.success){ throw new Error(response.message || "PDF save failed."); }
						if(downloadFile){
							kendo.saveAs({
								dataURI: pdfData,
								fileName: <?= json_encode(preg_replace('/[^A-Za-z0-9_-]/', '_', $invoice_number).'.pdf'); ?>
							});
						}
						window.parent.postMessage({
							type: "invoicePdfSaved",
							invoiceId: <?= (int)$invoice->id; ?>
						}, "*");
					});
				}, function(error) {
					invoiceDocument.removeClass("pdf-exporting");
					alert(error.message || "Unable to generate invoice PDF.");
				}).always(function() {
					invoicePdfBusy = false;
				});
			}

			<?php if(!empty($auto_save)): ?>
			$(window).on("load", function() {
				setTimeout(function(){ GenerateInvoicePdf(false); }, 300);
			});
			<?php endif; ?>
		</script>
	</body>
</html>
