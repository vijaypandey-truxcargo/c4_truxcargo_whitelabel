<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CSVReader {
    
    // Columns names after parsing
    private $fields;
    // Maximum row size to be used for decoding
    private $max_row_size = 0;
    
    /**
     * Parse a CSV file and returns as an array.
     *
     * @access    public
     * @param    filepath    string    Location of the CSV file
     *
     * @return mixed|boolean
     */
    function parse_csv($filepath){
        
        // If file doesn't exist, return false
        if(!file_exists($filepath)){
            return FALSE;            
        }
        
        // Open uploaded CSV file with read-only mode
        $csvFile = fopen($filepath, 'r');
        if (!$csvFile) return false;

        // Accept both comma and semicolon CSV files. Parse with fgetcsv so quoted
        // customer-code lists containing commas remain a single column value.
        $firstLine = fgets($csvFile);
        if ($firstLine === false) {
            fclose($csvFile);
            return [];
        }
        $commaCount = substr_count($firstLine, ',');
        $semicolonCount = substr_count($firstLine, ';');
        $separator = $semicolonCount > $commaCount ? ';' : ',';
        rewind($csvFile);

        $this->fields = fgetcsv($csvFile, $this->max_row_size, $separator, '"', '');
        if (!is_array($this->fields)) {
            fclose($csvFile);
            return [];
        }
        $keys = array_map(function ($key) {
            return trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $key));
        }, $this->fields);
        
        // Store CSV data in an array
        $csvData = array();
        $i = 1;
        while(($row = fgetcsv($csvFile, $this->max_row_size, $separator, '"', '')) !== FALSE){
            // Skip empty lines
            if ($row === [null] || $row === []) continue;
            if (count($keys) !== count($row)) continue;

            $arr = [];
            foreach ($keys as $index => $key) {
                if ($key !== '') $arr[$key] = trim((string) ($row[$index] ?? ''));
            }
            $csvData[$i++] = $arr;
        }
        // Close opened CSV file
        fclose($csvFile);
        
        return $csvData;
    }

    function escape_string($data){
        $result = array();
        foreach($data as $row){
            $result[] = str_replace('"', '', $row);
        }
        return $result;
    }   
}
