<?php
namespace App\Libraries;

use DateTimeImmutable;
use DateTimeZone;
use RuntimeException;

class DelhiveryAppointment
{
    public function payload($appointment, $expiry)
    {
        $date = $this->date($appointment->date);
        $expiry = $this->date($expiry);
        if ($date < new DateTimeImmutable('today', new DateTimeZone('Asia/Kolkata'))) {
            throw new RuntimeException('Appointment date cannot be in the past.');
        }
        if ($expiry < $date) throw new RuntimeException('PO expiry date cannot be before the appointment date.');
        $startText = strtoupper(trim($appointment->start));
        $endText = strtoupper(trim($appointment->end));
        $start = DateTimeImmutable::createFromFormat('!h:i A', $startText);
        $end = DateTimeImmutable::createFromFormat('!h:i A', $endText);
        if (!$start || !$end || $start->format('h:i A') !== $startText || $end->format('h:i A') !== $endText || $end <= $start) throw new RuntimeException('Select a valid appointment time slot with end time after start time.');
        $numbers = array_values(array_filter(array_map('trim', explode(',', (string)$appointment->po)), 'strlen'));
        if (!$numbers || count($numbers) > 5) throw new RuntimeException('Enter between one and five PO numbers separated by commas.');
        if (!preg_match('/^[0-9]+$/D', (string)$appointment->lrnum)) throw new RuntimeException('Invalid Delhivery LR number.');
        return [
            'lrn' => (string)$appointment->lrnum,
            'date' => $date->format('d/m/Y'),
            'appointment_slot' => $start->format('h:i A').'-'.$end->format('h:i A'),
            'po_number' => $numbers,
            'appointment_id' => trim((string)($appointment->aid ?? '')),
            'po_expiry_date' => $expiry->format('d/m/Y'),
        ];
    }

    private function date($value)
    {
        foreach (['Y-m-d', 'd/m/Y'] as $format) {
            $date = DateTimeImmutable::createFromFormat('!'.$format, trim((string)$value), new DateTimeZone('Asia/Kolkata'));
            if ($date && $date->format($format) === trim((string)$value)) return $date;
        }
        throw new RuntimeException('Enter a valid appointment date and PO expiry date.');
    }

    public function book(array $payload, $token, array $settings)
    {
        if (trim((string)$token) === '' || preg_match('/[\r\n]/', $token)) throw new RuntimeException('Delhivery account token is missing or invalid.');
        if (!in_array($settings['environment'], ['test', 'production'], true)) throw new RuntimeException('Invalid Delhivery appointment environment.');
        $url = $settings[$settings['environment'] === 'test' ? 'test_url' : 'production_url'];
        $result = $this->send($url, $token, $payload, (int)$settings['timeout']);
        return $this->confirmed($result['http'], $result['body']);
    }

    protected function send($url, $token, array $payload, $timeout)
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true, CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => ['Authorization: Bearer '.trim($token), 'Content-Type: application/json', 'Accept: application/json'],
            CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 10, CURLOPT_TIMEOUT => $timeout,
            CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2,
        ]);
        $body = curl_exec($ch);
        $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $failed = $body === false;
        curl_close($ch);
        if ($failed) throw new RuntimeException('Delhivery response was not received. Check the appointment with Delhivery before retrying.');
        return ['http'=>$http, 'body'=>$body];
    }

    public function confirmed($http, $body)
    {
        if ($http < 200 || $http >= 300) throw new RuntimeException('Delhivery rejected the appointment request (HTTP '.(int)$http.').');
        $response = json_decode($body, true);
        if (!is_array($response)) throw new RuntimeException('Delhivery returned an unreadable response. Check the appointment before retrying.');
        foreach (['error','errors'] as $key) {
            if (!empty($response[$key])) throw new RuntimeException('Delhivery reported an appointment error. Check the request details.');
        }
        $confirmed = false;
        foreach (['success','status'] as $key) {
            if (!array_key_exists($key, $response)) continue;
            $value = $response[$key];
            if (!is_scalar($value)) continue;
            if ($value === false || in_array(strtolower((string)$value), ['false','failed','failure','error','0'], true)) {
                throw new RuntimeException('Delhivery did not accept the appointment.');
            }
            if ($value === true || in_array(strtolower((string)$value), ['success','successful','ok'], true)) $confirmed = true;
        }
        if (!$confirmed) {
            log_message('error', 'Delhivery appointment response needs contract review; top-level keys: '.implode(',', array_keys($response)));
            throw new RuntimeException('Delhivery confirmation could not be verified. Check the appointment with Delhivery before retrying; no local charges were applied.');
        }
        return $response;
    }
}
