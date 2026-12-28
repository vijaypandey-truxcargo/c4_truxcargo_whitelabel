<?php

namespace App\Controllers\Admin;

class CustomerRateExport extends MasterController
{
    private $rateZones = ['N1', 'N2', 'N3', 'N4', 'C1', 'C2', 'W1', 'W2', 'S1', 'S2', 'S3', 'E1', 'E2', 'NE1', 'NE2'];

    public function index()
    {
        if (!in_array('View Matrix', $GLOBALS['permission'])) {
            return $this->masterRedirect('admin/login/dashboard');
        }

        $data['customers'] = $this->db
            ->select('id, code, first, last, username')
            ->where('status', 1)
            ->order_by('first', 'ASC')
            ->get('registration')->getResult();
        $data['services'] = $this->db
            ->select('id, name, mode')
            ->where('status', 1)
            ->where_in('mode', ['AIR', 'ROAD'])
            ->order_by('name', 'ASC')
            ->get('service')->getResult();

        $this->masterView('admin/header', ['page_title' => 'Customer Rate Export']);
        $this->masterView('admin/customer_rate_export', $data);
        return $this->masterView('admin/footer');
    }

    public function export()
    {
        if (!in_array('View Matrix', $GLOBALS['permission'])) {
            return $this->masterRedirect('admin/login/dashboard');
        }

        $customerId = (int) $this->masterPost('customer_id');
        $postedServiceIds = $this->masterPost('service_id');
        $postedServiceIds = is_array($postedServiceIds) ? $postedServiceIds : [$postedServiceIds];
        $serviceIds = array_values(array_unique(array_filter(array_map('intval', $postedServiceIds), function ($id) {
            return $id > 0;
        })));
        $customer = $this->db->where(['id' => $customerId, 'status' => 1])->get('registration')->getRow();

        if (!$customer || empty($serviceIds)) {
            session()->setFlashdata('error', 'Please select a valid customer and at least one AIR/ROAD service.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/CustomerRateExport');
        }

        $services = $this->db->select('id, name, mode')
            ->where('status', 1)
            ->where_in('mode', ['AIR', 'ROAD'])
            ->where_in('id', $serviceIds)
            ->get('service')->getResult();
        $servicesById = [];
        foreach ($services as $service) {
            $servicesById[(int) $service->id] = $service;
        }

        // Reject the complete request if any submitted service is invalid or inactive.
        if (count($servicesById) !== count($serviceIds)) {
            session()->setFlashdata('error', 'Please select only valid active AIR/ROAD services.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/CustomerRateExport');
        }

        $sheetPayloads = [];
        $hasExportData = false;
        foreach ($serviceIds as $serviceId) {
            $payload = $this->prepareCustomerRateSheet($customer, $servicesById[$serviceId]);
            $sheetPayloads[] = $payload;
            $hasExportData = $hasExportData || $payload['has_data'];
        }

        if (!$hasExportData) {
            session()->setFlashdata('error', 'No rate matrix or customer charges found for the selected service(s).');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/CustomerRateExport');
        }

        $safeCode = preg_replace('/[^A-Za-z0-9_-]/', '-', (string) ($customer->code ?: $customer->id));
        if ($this->masterPost('export_format') === 'pdf') {
            $html = $this->masterView('admin/customer_rate_export_pdf', ['sheets' => $sheetPayloads], true);
            $this->masterLibrary('pdf');
            $this->dompdf->loadHtml($html, 'UTF-8');
            $this->dompdf->setPaper('A4', 'landscape');
            $this->dompdf->render();
            return $this->response->download('customer-rates-' . $safeCode . '.pdf', $this->dompdf->output());
        }
        $fileSuffix = count($sheetPayloads) === 1
            ? strtolower(strtoupper(trim($sheetPayloads[0]['service']->mode)))
            : count($sheetPayloads) . '-services';

        $excelContent = $this->buildCustomerRateWorkbook($sheetPayloads);
        if (!is_string($excelContent) || $excelContent === '') {
            session()->setFlashdata('error', 'Unable to create the Excel file. Please check the server temporary-folder permissions.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/CustomerRateExport');
        }
        return $this->masterDownload(
            'customer-rates-' . $safeCode . '-' . $fileSuffix . '.xlsx',
            $excelContent
        );
    }

    private function prepareCustomerRateSheet($customer, $service): array
    {
        $rates = $this->db->where('panel', $service->name)
            ->where('login_id', $customer->id)
            ->order_by('zone', 'ASC')->get('matrix')->getResult();

        // Match the customer price list behavior: use the default customer rate when no customer-specific rate exists.
        if (empty($rates)) {
            $rates = $this->db->where('panel', $service->name)
                ->group_start()->where('login_id', '')->or_where('login_id IS NULL', null, false)->group_end()
                ->order_by('zone', 'ASC')->get('matrix')->getResult();
        }

        $this->db->select('rm.*, charge.name AS charge_name')
            ->from('rate_modifier rm')
            ->join('charge', 'charge.id = rm.charge_id', 'left')
            ->where('rm.status', 1)
            ->where_in('rm.billing_type', ['SALE', 'BOTH'])
            ->where('FIND_IN_SET(' . (int) $service->id . ', rm.service_id) >', 0, false)
            // Export only explicit customer assignments for this service.
            ->where('FIND_IN_SET(' . (int) $customer->id . ', rm.customer_id) >', 0, false)
            ->order_by('charge.name', 'ASC');
        $modifiers = $this->db->get()->getResult();

        $mode = strtoupper(trim($service->mode));
        $customerName = trim(($customer->first ?? '') . ' ' . ($customer->last ?? ''));
        if ($customerName === '') $customerName = $customer->username;
        $excelRows = [
            ['Customer', $customerName, 'Customer Code', $customer->code ?? ''],
            ['Service', $service->name, 'Mode', $mode],
            [],
            ['RATE MATRIX'],
            array_merge(['FROM / TO'], $this->rateZones)
        ];

        if (empty($rates)) {
            $excelRows[] = ['No rate matrix found for this customer and service.'];
        } else {
            foreach ($rates as $rateRow) {
                $row = [$rateRow->zone];
                foreach ($this->rateZones as $zone) {
                    $row[] = isset($rateRow->$zone) ? $rateRow->$zone : '';
                }
                $excelRows[] = $row;
            }
        }

        $zoneOverview = [
            ['N1', 'Delhi,Faridabad,Ghaziabad,Gurgaon,Noida,Sahibabad'],
            ['N2', 'Jaipur,Ludhiana,Lucknow,Chandigarh'],
            ['N3', 'Haryana,Punjab,Rajasthan,Uttar Pradesh,Uttarakhand'],
            ['N4', 'Himachal Pradesh,Jammu & Kashmir,Leh-Ladhak'],
            ['C1', 'Bhopal,Indore,Raipur'],
            ['C2', 'Chhattisgarh,Madhya Pradesh'],
            ['W1', 'Ahmedabad,Mumbai'],
            ['W2', 'Dadra and Nagar Haveli,Daman & Diu,Goa,Gujarat,Maharashtra,Pithampur'],
            ['E1', 'Kolkata'],
            ['E2', 'Bihar,Jharkhand,Orrisa,West Bengal'],
            ['S1', 'Bangalore,Chennai,Hyderabad'],
            ['S2', 'Andhra Pradesh,Ernakulum,Karnataka,Tamil Nadu,Telangana'],
            ['S3', 'Pondicherry'],
            ['S4', 'Kerala'],
            ['NE1', 'Guwahati'],
            ['NE2', 'Arunachal Pradesh,Assam,Manipur,Meghalaya,Mizoram,Nagaland,Sikkim,Tripura'],
            ['Remote Area', 'Bihar,Jharkhand,Orrisa,Kerala,J&K,Leh,Ladhak']
        ];

        // $excelRows[] = [];
        // $excelRows[] = ['ZONE OVERVIEW'];
        // $excelRows[] = ['Zone', '', '', '', '', '', '', '', 'Cities', '', '', '', '', '', '', ''];
        // $customMerges = [];
        // $zoneHeaderRow = count($excelRows);
        // $customMerges[] = 'A' . $zoneHeaderRow . ':H' . $zoneHeaderRow;
        // $customMerges[] = 'I' . $zoneHeaderRow . ':P' . $zoneHeaderRow;
        // foreach ($zoneOverview as $zoneRow) {
        //     $overviewRow = count($excelRows) + 1;
        //     $excelRows[] = array_merge(
        //         [$zoneRow[0]],
        //         array_fill(0, 7, ''),
        //         [$zoneRow[1]],
        //         array_fill(0, 7, '')
        //     );
        //     $customMerges[] = 'A' . $overviewRow . ':H' . $overviewRow;
        //     $customMerges[] = 'I' . $overviewRow . ':P' . $overviewRow;
        // }



        $excelRows[] = [];
        $excelRows[] = ['ZONE OVERVIEW'];

        // Divide all zones into two equal side-by-side parts.
        $halfCount = (int) ceil(count($zoneOverview) / 2);
        $leftZones  = array_slice($zoneOverview, 0, $halfCount);
        $rightZones = array_slice($zoneOverview, $halfCount);

        $excelRows[] = [
            'Zone', '', 'Cities', '', '', '', '', '',
            'Zone', '', 'Cities', '', '', '', '', ''
        ];

        $customMerges = [];
        $zoneHeaderRow = count($excelRows);

        // Two independent Zone/Cities groups.
        $customMerges[] = 'A' . $zoneHeaderRow . ':B' . $zoneHeaderRow;
        $customMerges[] = 'C' . $zoneHeaderRow . ':H' . $zoneHeaderRow;
        $customMerges[] = 'I' . $zoneHeaderRow . ':J' . $zoneHeaderRow;
        $customMerges[] = 'K' . $zoneHeaderRow . ':P' . $zoneHeaderRow;

        $totalRows = max(count($leftZones), count($rightZones));

        for ($i = 0; $i < $totalRows; $i++) {
            $left  = $leftZones[$i] ?? ['', ''];
            $right = $rightZones[$i] ?? ['', ''];

            $overviewRow = count($excelRows) + 1;

            $excelRows[] = [
                $left[0], '', $left[1], '', '', '', '', '',
                $right[0], '', $right[1], '', '', '', '', ''
            ];

            $customMerges[] = 'A' . $overviewRow . ':B' . $overviewRow;
            $customMerges[] = 'C' . $overviewRow . ':H' . $overviewRow;
            $customMerges[] = 'I' . $overviewRow . ':J' . $overviewRow;
            $customMerges[] = 'K' . $overviewRow . ':P' . $overviewRow;
        }


        // Export only modifiers actually assigned to the selected customer/service.
        $formatModifierNumber = function ($value) {
            return rtrim(rtrim(number_format((float) $value, 2), '0'), '.');
        };
        $customModifierRows = [];
        foreach ($modifiers as $m) {
            $cName = strtoupper(trim($m->charge_name ?? ''));
            $chargeLabel = trim($m->charge_name ?? '') . ':';
            $details = [];

            if (strpos($cName, 'AWB') !== false || strpos($cName, 'DOCKET') !== false) {
                if (!empty($m->fixed_amount) && (float) $m->fixed_amount > 0) {
                    $details[] = 'INR ' . $formatModifierNumber($m->fixed_amount) . ' /- Per AWB';
                }
            } elseif (strpos($cName, 'FOV') !== false) {
                if (!empty($m->percentage_on_shipment_value)) {
                    $details[] = $formatModifierNumber($m->percentage_on_shipment_value) . '% of the declared invoice value';
                }
                if (!empty($m->min_amount)) {
                    $details[] = 'Minimum Rs. ' . $formatModifierNumber($m->min_amount) . '/- Per AWB';
                }
                $liabilityNote = trim((string) ($m->fov_liability_note ?? ''));
                if ($liabilityNote !== '') {
                    $details[] = $liabilityNote;
                }
            } elseif (!empty($m->min_chargeable_weight) && (float) $m->min_chargeable_weight > 0) {
                $details[] = $formatModifierNumber($m->min_chargeable_weight) . ' KG';
            } else {
                if (!empty($m->fixed_amount) && (float) $m->fixed_amount > 0) {
                    $details[] = 'INR ' . $formatModifierNumber($m->fixed_amount) . '/-';
                }
                if (!empty($m->percentage_on_freight) && (float) $m->percentage_on_freight > 0) {
                    $details[] = $formatModifierNumber($m->percentage_on_freight) . '% on Freight';
                }
                if (!empty($m->min_amount) && (float) $m->min_amount > 0) {
                    $details[] = 'Min INR ' . $formatModifierNumber($m->min_amount) . '/-';
                }
            }

            $customModifierRows[] = [$chargeLabel, implode("\n", $details) ?: 'As applicable'];
        }

        if (!empty($customModifierRows)) {
            $excelRows[] = [];
            $excelRows[] = ['ADDITIONAL CHARGES', 'ADD Per Shipment', '', '', '', '', '', '', '', '', '', '', '', '', '', ''];

            foreach ($customModifierRows as $cmr) {
                $excelRows[] = [$cmr[0], $cmr[1], '', '', '', '', '', '', '', '', '', '', '', '', '', ''];
            }
        }

        $excelRows[] = [];
        $excelRows[] = ['Fuel & Diesel Surcharge Policy'];
        $excelRows[] = ['PAFEX follows the prices of diesel as announced on the Indian Oil Corporation website.'];
        $excelRows[] = ['PAFEX takes the average price of non-branded diesel in the four metro cities (New Delhi/Mumbai/Kolkata/Chennai).'];
        $excelRows[] = ['Average base diesel price is considered across four metro cities of India. For every Rs. 2/- increase in diesel price from the basic rate, Fuel Surcharge will increase by 1%.'];
        $excelRows[] = ['FUEL SURCHARGE IS APPLICABLE ON ALL THE COMPONENTS OF PRICING.'];
        $excelRows[] = ['Additional Information & Terms'];
        $excelRows[] = ['Actual weight or volumetric weight, whichever is higher, will be considered for freight calculation.'];
        $excelRows[] = ['Next chargeable weight is the next round of zero.'];
        $excelRows[] = ['There shall be an annual increment every January of the year to the tune of ________.'];
        $excelRows[] = ['Peak surcharge of 5% will be applicable in festival months i.e. Sept to Dec.'];
        $excelRows[] = ["All consignments are carried subject to the company's conditions of carriage, a shortened version of which is printed overleaf of the Trade Agreement. This rate agreement will come into effect only when it has been signed by the customer and returned to PAFEX. Customer invoice will be issued by PAFEX every month. Please note that these tariffs exclude GST and Fuel Surcharge. All shipments will be subject to an index-based surcharge due to fluctuation of fuel prices. Visit www.pafex.in for monthly updates on the fuel price index. PAFEX AIR FREIGHT INDIA PRIVATE LIMITED reserves the right to review its prices. This rate agreement will come into effect only when it has been signed by the customer and returned to PAFEX. Customer invoice will be issued by SPOTON within 7 days from shipment date. Please note that these tariffs exclude GST and Fuel Surcharge. All shipments will be subject to an index-based surcharge due to fluctuation of fuel prices."];

        return [
            'service' => $service,
            'rows' => $excelRows,
            'merges' => $customMerges,
            'has_data' => !empty($rates) || !empty($modifiers),
        ];
    }

    private function buildCustomerRateWorkbook(array $sheetPayloads): string
    {
        if (count($sheetPayloads) === 1) {
            return $this->buildCustomerRateSheetXlsx($sheetPayloads[0]['rows'], $sheetPayloads[0]['merges']);
        }

        $sheetEntries = [];
        $usedSheetNames = [];
        $stylesXml = '';
        $logoContent = null;

        foreach ($sheetPayloads as $index => $payload) {
            $singleSheetXlsx = $this->buildCustomerRateSheetXlsx($payload['rows'], $payload['merges']);
            $sourcePath = $this->createCustomerRateTempFile('customer_rate_source_');
            if ($sourcePath === false || file_put_contents($sourcePath, $singleSheetXlsx) === false) {
                if ($sourcePath !== false && is_file($sourcePath)) unlink($sourcePath);
                return '';
            }

            $sourceZip = new \ZipArchive();
            if ($sourceZip->open($sourcePath, \ZipArchive::RDONLY) !== true) {
                unlink($sourcePath);
                return '';
            }

            $sheetXml = $sourceZip->getFromName('xl/worksheets/sheet1.xml');
            $sheetRelations = $sourceZip->getFromName('xl/worksheets/_rels/sheet1.xml.rels');
            if ($index === 0) {
                $stylesXml = $sourceZip->getFromName('xl/styles.xml');
            }
            if ($logoContent === null) {
                $logoContent = $sourceZip->getFromName('xl/media/pafex_logo.png');
            }
            $drawingXml = $sourceZip->getFromName('xl/drawings/drawing1.xml');
            $drawingRelations = $sourceZip->getFromName('xl/drawings/_rels/drawing1.xml.rels');
            $sourceZip->close();
            unlink($sourcePath);

            if ($sheetXml === false || $stylesXml === false) {
                return '';
            }

            $sheetEntries[] = [
                'name' => $this->uniqueExcelSheetName($payload['service']->name, $index + 1, $usedSheetNames),
                'xml' => $sheetXml,
                'relations' => $sheetRelations,
                'drawing' => $drawingXml,
                'drawing_relations' => $drawingRelations,
            ];
        }

        if (empty($sheetEntries)) {
            return '';
        }

        $workbookRelations = '';
        $contentTypeSheets = '';
        $contentTypeDrawings = '';
        $hasLogo = $logoContent !== false && $logoContent !== null;

        foreach ($sheetEntries as $index => $entry) {
            $sheetNumber = $index + 1;
            $sheetXml = $entry['xml'];
            if ($sheetNumber > 1) {
                $sheetXml = str_replace(' tabSelected="1"', '', $sheetXml);
            }
            $sheetEntries[$index]['xml'] = $sheetXml;
            if ($hasLogo && $entry['relations'] !== false && $entry['relations'] !== null) {
                $sheetEntries[$index]['relations'] = str_replace(
                    'drawing1.xml',
                    'drawing' . $sheetNumber . '.xml',
                    $entry['relations']
                );
            }
            $workbookRelations .= '<Relationship Id="rId' . $sheetNumber . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $sheetNumber . '.xml"/>';
            $contentTypeSheets .= '<Override PartName="/xl/worksheets/sheet' . $sheetNumber . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';

            if ($hasLogo) {
                $contentTypeDrawings .= '<Override PartName="/xl/drawings/drawing' . $sheetNumber . '.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/>';
            }
        }

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . ($hasLogo ? '<Default Extension="png" ContentType="image/png"/>' : '')
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . $contentTypeSheets
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . $contentTypeDrawings
            . '</Types>';

        $workbookSheets = '';
        foreach ($sheetEntries as $index => $entry) {
            $workbookSheets .= '<sheet name="' . htmlspecialchars($entry['name'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . '" sheetId="' . ($index + 1) . '" r:id="rId' . ($index + 1) . '"/>';
        }

        $workbookRelations .= '<Relationship Id="rId' . (count($sheetEntries) + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';
        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . $workbookSheets . '</sheets>'
            . '</workbook>';
        $workbookRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . $workbookRelations
            . '</Relationships>';
        $rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $temporaryFile = $this->createCustomerRateTempFile('customer_rate_export_');
        $zip = new \ZipArchive();
        if ($temporaryFile === false || $zip->open($temporaryFile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            if ($temporaryFile !== false && is_file($temporaryFile)) unlink($temporaryFile);
            return '';
        }

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rootRels);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
        $zip->addFromString('xl/styles.xml', $stylesXml);

        foreach ($sheetEntries as $index => $entry) {
            $sheetNumber = $index + 1;
            $zip->addFromString('xl/worksheets/sheet' . $sheetNumber . '.xml', $entry['xml']);
            if ($entry['relations'] !== false && $entry['relations'] !== null) {
                $zip->addFromString('xl/worksheets/_rels/sheet' . $sheetNumber . '.xml.rels', $entry['relations']);
            }
            if ($hasLogo) {
                $zip->addFromString('xl/drawings/drawing' . $sheetNumber . '.xml', $entry['drawing']);
                $zip->addFromString('xl/drawings/_rels/drawing' . $sheetNumber . '.xml.rels', $entry['drawing_relations']);
            }
        }
        if ($hasLogo) {
            $zip->addFromString('xl/media/pafex_logo.png', $logoContent);
        }
        $zip->close();

        $excelContent = file_get_contents($temporaryFile);
        unlink($temporaryFile);
        return $excelContent;
    }

    private function uniqueExcelSheetName($serviceName, $index, array &$usedNames): string
    {
        $name = preg_replace('/[\\\\\/\\?\\*\\[\\]:]/', '-', trim((string) $serviceName));
        $name = trim($name, "' ");
        if ($name === '') {
            $name = 'Service ' . $index;
        }
        $name = function_exists('mb_substr') ? mb_substr($name, 0, 31) : substr($name, 0, 31);
        $baseName = $name;
        $suffixNumber = 1;
        while (in_array(strtolower($name), $usedNames, true)) {
            $suffixNumber++;
            $suffix = ' (' . $suffixNumber . ')';
            $availableLength = 31 - strlen($suffix);
            $name = (function_exists('mb_substr') ? mb_substr($baseName, 0, $availableLength) : substr($baseName, 0, $availableLength)) . $suffix;
        }
        $usedNames[] = strtolower($name);
        return $name;
    }

    private function createCustomerRateTempFile($prefix)
    {
        $directories = [];
        if (defined('FCPATH')) {
            $directories[] = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . 'tmp';
        }
        $uploadTempDirectory = trim((string) ini_get('upload_tmp_dir'));
        if ($uploadTempDirectory !== '') {
            $directories[] = $uploadTempDirectory;
        }
        $directories[] = sys_get_temp_dir();

        foreach (array_unique($directories) as $directory) {
            if (!is_dir($directory) || !is_writable($directory)) {
                continue;
            }

            $temporaryFile = @tempnam($directory, $prefix);
            if ($temporaryFile !== false) {
                return $temporaryFile;
            }
        }

        return false;
    }

    private function buildCustomerRateSheetXlsx(array $rows, array $customMerges = []): string
    {
        $sheetRows = '';
        $mergeCells = $customMerges;
        $tableWidth = 16;
        $rateMatrixWidth = count($this->rateZones) + 1;
        $modifierTableWidth = 16;
        $currentSection = 'META';

        foreach ($rows as $rowIndex => $row) {
            $excelRow = $rowIndex + 1;
            if (empty($row)) {
                $sheetRows .= '<row r="' . $excelRow . '"/>';
                continue;
            }

            $firstValue = (string) reset($row);
            if ($firstValue === 'RATE MATRIX') {
                $currentSection = 'RATE_MATRIX';
            } elseif ($firstValue === 'ZONE OVERVIEW') {
                $currentSection = 'ZONE_OVERVIEW';
            } elseif (trim($firstValue) === 'ADDITIONAL CHARGES') {
                $currentSection = 'VALUE_ADD';
            } elseif (in_array($firstValue, ['Fuel & Diesel Surcharge Policy', 'Additional Information & Terms'], true)) {
                $currentSection = 'POLICY';
            }

            $colCount = count($row);
            $targetCols = max($colCount, $tableWidth);
            $rowHeightAttr = ' ht="19" customHeight="1"';

            if (in_array($firstValue, ['Customer', 'Service'], true)) {
                $targetCols = 16;
            }

            if ($firstValue === 'RATE MATRIX') {
                $targetCols = max($colCount, $rateMatrixWidth);
                $mergeCells[] = 'A' . $excelRow . ':' . $this->excelColumnName($targetCols) . $excelRow;
                $rowHeightAttr = ' ht="26" customHeight="1"';
            } elseif ($firstValue === 'FROM / TO') {
                $targetCols = max($colCount, $rateMatrixWidth);
                $rowHeightAttr = ' ht="22" customHeight="1"';
            } elseif ($firstValue === 'No rate matrix found for this customer and service.') {
                $targetCols = $rateMatrixWidth;
                $mergeCells[] = 'A' . $excelRow . ':' . $this->excelColumnName($targetCols) . $excelRow;
                $rowHeightAttr = ' ht="20" customHeight="1"';
            } elseif ($firstValue === 'ZONE LIST') {
                $targetCols = max($colCount, $rateMatrixWidth);
                $mergeCells[] = 'A' . $excelRow . ':' . $this->excelColumnName($targetCols) . $excelRow;
                $rowHeightAttr = ' ht="26" customHeight="1"';
            } elseif ($firstValue === 'ZONE OVERVIEW') {
                $targetCols = 16;
                $mergeCells[] = 'A' . $excelRow . ':P' . $excelRow;
                $rowHeightAttr = ' ht="26" customHeight="1"';
            } elseif ($firstValue === 'Zone' && $currentSection === 'ZONE_OVERVIEW') {
                $targetCols = 16;
                $rowHeightAttr = ' ht="22" customHeight="1"';
            } elseif ($currentSection === 'ZONE_OVERVIEW') {
                $targetCols = 16;
                $rowHeightAttr = ' ht="30" customHeight="1"';
            } elseif ($firstValue === '#') {
                $targetCols = max($colCount, $rateMatrixWidth);
                $mergeCells[] = 'C' . $excelRow . ':' . $this->excelColumnName($targetCols) . $excelRow;
                $rowHeightAttr = ' ht="22" customHeight="1"';
            } elseif ($currentSection === 'ZONE_LIST') {
                $targetCols = max($colCount, $rateMatrixWidth);
                $mergeCells[] = 'C' . $excelRow . ':' . $this->excelColumnName($targetCols) . $excelRow;
                $rowHeightAttr = ' ht="20" customHeight="1"';
            } elseif ($firstValue === 'CUSTOMER RATE MODIFIER CHARGES') {
                $targetCols = max($colCount, $modifierTableWidth);
                $mergeCells[] = 'A' . $excelRow . ':' . $this->excelColumnName($targetCols) . $excelRow;
                $rowHeightAttr = ' ht="26" customHeight="1"';
            } elseif ($firstValue === 'Charge Name') {
                $targetCols = max($colCount, $modifierTableWidth);
                $rowHeightAttr = ' ht="22" customHeight="1"';
            } elseif ($firstValue === 'No active rate modifier charges assigned for this customer and service.') {
                $targetCols = $modifierTableWidth;
                $mergeCells[] = 'A' . $excelRow . ':' . $this->excelColumnName($targetCols) . $excelRow;
                $rowHeightAttr = ' ht="20" customHeight="1"';
            } elseif ($currentSection === 'VALUE_ADD' && trim($firstValue) === 'ADDITIONAL CHARGES') {
                $targetCols = 16;
                $mergeCells[] = 'B' . $excelRow . ':P' . $excelRow;
                $rowHeightAttr = ' ht="22" customHeight="1"';
            } elseif ($currentSection === 'VALUE_ADD') {
                $targetCols = 16;
                $mergeCells[] = 'B' . $excelRow . ':P' . $excelRow;
                $lineCount = substr_count((string) ($row[1] ?? ''), "\n") + 1;
                $rowHeightAttr = ' ht="' . max(26, $lineCount * 18 + 8) . '" customHeight="1"';
            } elseif ($currentSection === 'POLICY') {
                $targetCols = 16;
                $mergeCells[] = 'A' . $excelRow . ':P' . $excelRow;
                if (in_array($firstValue, ['Fuel & Diesel Surcharge Policy', 'Additional Information & Terms'], true)) {
                    $rowHeightAttr = ' ht="24" customHeight="1"';
                } else {
                    $rowHeightAttr = ' ht="' . max(24, (int) ceil(strlen($firstValue) / 210) * 18 + 6) . '" customHeight="1"';
                }
            } elseif (in_array($firstValue, ['Customer', 'Service'], true)) {
                $rowHeightAttr = $firstValue === 'Customer' ? ' ht="54" customHeight="1"' : ' ht="20" customHeight="1"';
            }

            $cells = '';
            for ($colIdx = 0; $colIdx < $targetCols; $colIdx++) {
                $cellValue = $row[$colIdx] ?? '';
                $styleId = 0;

                if ($currentSection === 'META') {
                    if ($colIdx === 0 || $colIdx === 2) {
                        $styleId = 1; // Meta Label (Navy Blue, Bold White, Left)
                    } else {
                        $styleId = 2; // Meta Value (Soft Slate, Dark Text, Left)
                    }
                    // Draw one continuous outer frame around the two-row metadata/logo block.
                    if ($excelRow === 1) {
                        $styleId = $colIdx === 0 ? 24 : ($colIdx === 2 ? 26 : ($colIdx === 15 ? 27 : ($colIdx >= 4 ? 32 : 25)));
                    } elseif ($excelRow === 2) {
                        $styleId = $colIdx === 0 ? 28 : ($colIdx === 2 ? 30 : ($colIdx === 15 ? 31 : ($colIdx >= 4 ? 33 : 29)));
                    }
                } elseif ($firstValue === 'RATE MATRIX') {
                    $styleId = 3; // Rate Matrix Title Banner (Dark Forest Green, 12pt Bold White, Center)
                } elseif ($firstValue === 'FROM / TO') {
                    $styleId = 4; // Rate Matrix Column Header (Emerald Green, 10pt Bold White, Center)
                } elseif ($firstValue === 'No rate matrix found for this customer and service.') {
                    $styleId = 13; // Empty note
                } elseif ($currentSection === 'RATE_MATRIX') {
                    if ($colIdx === 0) {
                        $styleId = 5; // Matrix Zone Col A (Light Mint Green, Bold Green, Center)
                    } else {
                        $styleId = ($rowIndex % 2 === 0) ? 6 : 7; // Matrix Data (Even: White, Odd: Subtle Mint)
                    }
                } elseif ($firstValue === 'ZONE LIST') {
                    $styleId = 14; // Zone List Title Banner (Deep Indigo, 12pt Bold White, Center)
                } elseif ($firstValue === 'ZONE OVERVIEW') {
                    $styleId = 14; // Zone Overview Title Banner
                } 
                // elseif ($currentSection === 'ZONE_OVERVIEW' && $firstValue === 'Zone') {
                //     $styleId = 15; // Zone Overview Header
                // } elseif ($currentSection === 'ZONE_OVERVIEW') {
                //     if ($colIdx === 0) {
                //         $styleId = 16; // Zone code
                //     } elseif ($colIdx === 8) {
                //         $styleId = ($rowIndex % 2 === 0) ? 18 : 19; // Cities
                //     }
                // } 

 elseif ($currentSection === 'ZONE_OVERVIEW' && $firstValue === 'Zone') {
    $styleId = 15;
} elseif ($currentSection === 'ZONE_OVERVIEW') {
    if ($colIdx === 0 || $colIdx === 8) {
        $styleId = 16; // Zone code
    } elseif ($colIdx === 2 || $colIdx === 10) {
        $styleId = ($rowIndex % 2 === 0) ? 18 : 19; // Cities
    }
}

                elseif ($firstValue === '#') {
                    $styleId = 15; // Zone List Column Header (Vibrant Indigo, 10pt Bold White, Center)
                } elseif ($currentSection === 'ZONE_LIST') {
                    if ($colIdx === 0) {
                        $styleId = 16; // Zone List # Col A (Light Lavender, Bold Indigo, Center)
                    } elseif ($colIdx === 1) {
                        $styleId = 17; // Zone List Zone Col B (Light Lavender, Bold Indigo, Center)
                    } else {
                        $styleId = ($rowIndex % 2 === 0) ? 18 : 19; // Zone List Cities Col C..P (Even: White, Odd: Subtle Slate, Left)
                    }
                } elseif ($firstValue === 'CUSTOMER RATE MODIFIER CHARGES') {
                    $styleId = 8; // Modifier Charges Title Banner (Dark Orange/Amber, 12pt Bold White, Center)
                } elseif ($currentSection === 'VALUE_ADD' && trim($firstValue) === 'ADDITIONAL CHARGES') {
                    $styleId = 9; // Value Added Charges Header
                } elseif ($currentSection === 'VALUE_ADD') {
                    if ($colIdx === 0) {
                        $styleId = 20; // Charge labels, wrapped for optional notes
                    } elseif ($colIdx === 1) {
                        $styleId = 21; // Charge values, wrapped for optional notes
                    }
                } elseif ($currentSection === 'POLICY') {
                    $styleId = in_array($firstValue, ['Fuel & Diesel Surcharge Policy', 'Additional Information & Terms'], true) ? 22 : 23;
                } elseif ($firstValue === 'Charge Name') {
                    $styleId = 9; // Modifier Charges Column Header (Vibrant Orange, 10pt Bold White, Center)
                } elseif ($firstValue === 'No active rate modifier charges assigned for this customer and service.') {
                    $styleId = 13; // Empty note
                } elseif ($currentSection === 'MODIFIERS') {
                    if ($colIdx === 0) {
                        $styleId = 10; // Modifier Charge Name (Light Warm Peach, Bold Amber, Left)
                    } else {
                        $styleId = ($rowIndex % 2 === 0) ? 11 : 12; // Modifier Data (Even: White, Odd: Subtle Peach)
                    }
                }

                $cellRef = $this->excelColumnName($colIdx + 1) . $excelRow;
                $escaped = htmlspecialchars((string) ($cellValue ?? ''), ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $cells .= '<c r="' . $cellRef . '" t="inlineStr" s="' . $styleId . '"><is><t xml:space="preserve">' . $escaped . '</t></is></c>';
            }

            $sheetRows .= '<row r="' . $excelRow . '"' . $rowHeightAttr . '>' . $cells . '</row>';
        }

        $mergeCellsXml = '';
        if (!empty($mergeCells)) {
            $mergeCellsXml = '<mergeCells count="' . count($mergeCells) . '">';
            foreach ($mergeCells as $mergeRef) {
                $mergeCellsXml .= '<mergeCell ref="' . $mergeRef . '"/>';
            }
            $mergeCellsXml .= '</mergeCells>';
        }

        $lastExportRow = max(1, count($rows));
        $outerBorderRules = '<conditionalFormatting sqref="A1:P' . $lastExportRow . '">'
            . '<cfRule type="expression" dxfId="0" priority="1"><formula>ROW()=1</formula></cfRule>'
            . '<cfRule type="expression" dxfId="1" priority="2"><formula>ROW()=' . $lastExportRow . '</formula></cfRule>'
            . '<cfRule type="expression" dxfId="2" priority="3"><formula>COLUMN()=1</formula></cfRule>'
            . '<cfRule type="expression" dxfId="3" priority="4"><formula>COLUMN()=16</formula></cfRule>'
            . '</conditionalFormatting>';

        $logoPath = FCPATH . 'assets/images/logo/pafex_logo.png';
        $hasLogo = is_file($logoPath);

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheetViews><sheetView tabSelected="1" workbookViewId="0" showGridLines="0"/></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="18"/>'
            . '<cols>'
            . '<col min="1" max="16" width="14" customWidth="1"/>'
            . '<col min="17" max="20" width="14" customWidth="1"/>'
            . '</cols>'
            . '<sheetData>' . $sheetRows . '</sheetData>'
            . $mergeCellsXml
            . $outerBorderRules
            . ($hasLogo ? '<drawing r:id="rId1"/>' : '')
            . '</worksheet>';

        $drawingXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<xdr:wsDr xmlns:xdr="http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<xdr:oneCellAnchor><xdr:from><xdr:col>12</xdr:col><xdr:colOff>0</xdr:colOff><xdr:row>0</xdr:row><xdr:rowOff>0</xdr:rowOff></xdr:from>'
            . '<xdr:ext cx="2194560" cy="927000"/><xdr:pic><xdr:nvPicPr><xdr:cNvPr id="1" name="PAFEX Logo"/><xdr:cNvPicPr><a:picLocks noChangeAspect="1"/></xdr:cNvPicPr></xdr:nvPicPr>'
            . '<xdr:blipFill><a:blip r:embed="rId1"/><a:stretch><a:fillRect/></a:stretch></xdr:blipFill>'
            . '<xdr:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="2194560" cy="927000"/></a:xfrm><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></xdr:spPr>'
            . '</xdr:pic><xdr:clientData/></xdr:oneCellAnchor></xdr:wsDr>';

        $worksheetRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/drawing" Target="../drawings/drawing1.xml"/>'
            . '</Relationships>';

        $drawingRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../media/pafex_logo.png"/>'
            . '</Relationships>';

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Default Extension="png" ContentType="image/png"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . ($hasLogo ? '<Override PartName="/xl/drawings/drawing1.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/>' : '')
            . '</Types>';

        $rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Customer Rate Export" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $workbookRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="9">'
            . '<font><sz val="10"/><name val="Calibri"/><color rgb="FF1E293B"/></font>'
            . '<font><b/><sz val="10"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font>'
            . '<font><b/><sz val="10"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font>'
            . '<font><b/><sz val="12"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font>'
            . '<font><b/><sz val="10"/><name val="Calibri"/><color rgb="FF065F46"/></font>'
            . '<font><b/><sz val="10"/><name val="Calibri"/><color rgb="FF9A3412"/></font>'
            . '<font><b/><sz val="10"/><name val="Calibri"/><color rgb="FF0F172A"/></font>'
            . '<font><i/><sz val="10"/><name val="Calibri"/><color rgb="FF64748B"/></font>'
            . '<font><b/><sz val="10"/><name val="Calibri"/><color rgb="FF312E81"/></font>'
            . '</fonts>'
            . '<fills count="17">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1E3A8A"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF1F5F9"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF047857"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF059669"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFDCFCE7"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFFFFFF"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF0FDF4"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFC2410C"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFEA580C"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFFEDD5"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFFF7ED"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF312E81"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF4F46E5"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFEEF2FF"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="14">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFE2E8F0"/></left><right style="thin"><color rgb="FFE2E8F0"/></right><top style="thin"><color rgb="FFE2E8F0"/></top><bottom style="thin"><color rgb="FFE2E8F0"/></bottom><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFCBD5E1"/></left><right style="thin"><color rgb="FFCBD5E1"/></right><top style="thin"><color rgb="FFCBD5E1"/></top><bottom style="thin"><color rgb="FFCBD5E1"/></bottom><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FF047857"/></left><right style="thin"><color rgb="FF047857"/></right><top style="thin"><color rgb="FF047857"/></top><bottom style="thin"><color rgb="FF047857"/></bottom><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFC2410C"/></left><right style="thin"><color rgb="FFC2410C"/></right><top style="thin"><color rgb="FFC2410C"/></top><bottom style="thin"><color rgb="FFC2410C"/></bottom><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FF312E81"/></left><right style="thin"><color rgb="FF312E81"/></right><top style="thin"><color rgb="FF312E81"/></top><bottom style="thin"><color rgb="FF312E81"/></bottom><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FF1E3A8A"/></left><right/><top style="thin"><color rgb="FF1E3A8A"/></top><bottom/><diagonal/></border>'
            . '<border><left/><right/><top style="thin"><color rgb="FF1E3A8A"/></top><bottom/><diagonal/></border>'
            . '<border><left/><right style="thin"><color rgb="FF1E3A8A"/></right><top style="thin"><color rgb="FF1E3A8A"/></top><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FF1E3A8A"/></left><right/><top/><bottom/><diagonal/></border>'
            . '<border><left/><right style="thin"><color rgb="FF1E3A8A"/></right><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FF1E3A8A"/></left><right/><top/><bottom style="thin"><color rgb="FF1E3A8A"/></bottom><diagonal/></border>'
            . '<border><left/><right/><top/><bottom style="thin"><color rgb="FF1E3A8A"/></bottom><diagonal/></border>'
            . '<border><left/><right style="thin"><color rgb="FF1E3A8A"/></right><top/><bottom style="thin"><color rgb="FF1E3A8A"/></bottom><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="34">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="6" fillId="3" borderId="0" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="4" borderId="3" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="5" borderId="3" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="6" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="7" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="8" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="9" borderId="4" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="10" borderId="4" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="5" fillId="11" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="7" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="12" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="7" fillId="12" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="13" borderId="5" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="14" borderId="5" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="8" fillId="15" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="8" fillId="15" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="7" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="16" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="5" fillId="11" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="11" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="8" fillId="15" borderId="5" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="7" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="6" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="6" fillId="3" borderId="7" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="7" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="8" xfId="0" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="11" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="6" fillId="3" borderId="12" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="12" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="13" xfId="0" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="7" xfId="0" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="12" xfId="0" applyBorder="1"/>'
            . '</cellXfs>'
            . '<dxfs count="4">'
            . '<dxf><border><top style="medium"><color rgb="FFCC0000"/></top></border></dxf>'
            . '<dxf><border><bottom style="medium"><color rgb="FFCC0000"/></bottom></border></dxf>'
            . '<dxf><border><left style="medium"><color rgb="FFCC0000"/></left></border></dxf>'
            . '<dxf><border><right style="medium"><color rgb="FFCC0000"/></right></border></dxf>'
            . '</dxfs>'
            . '</styleSheet>';

        $temporaryFile = $this->createCustomerRateTempFile('customer_rate_export_');
        $zip = new \ZipArchive();
        if ($temporaryFile === false || $zip->open($temporaryFile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            if ($temporaryFile !== false && is_file($temporaryFile)) unlink($temporaryFile);
            return '';
        }

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rootRels);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        if ($hasLogo) {
            $zip->addFromString('xl/worksheets/_rels/sheet1.xml.rels', $worksheetRels);
            $zip->addFromString('xl/drawings/drawing1.xml', $drawingXml);
            $zip->addFromString('xl/drawings/_rels/drawing1.xml.rels', $drawingRels);
            $zip->addFile($logoPath, 'xl/media/pafex_logo.png');
        }
        $zip->close();

        $excelContent = file_get_contents($temporaryFile);
        unlink($temporaryFile);
        return $excelContent;
    }

    private function excelColumnName($columnNumber)
    {
        $columnName = '';
        while ($columnNumber > 0) {
            $columnNumber--;
            $columnName = chr(65 + ($columnNumber % 26)) . $columnName;
            $columnNumber = (int) floor($columnNumber / 26);
        }
        return $columnName;
    }
}
