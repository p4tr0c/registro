<?php

if (isset($_POST['data_export'])) {
    //header('Content-Type: text/csv; charset=utf-8');
    //header('Content-Disposition: attachment; filename=data.csv');
    ob_clean();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=export_'.date("Y-m-d-H-i-s").'.csv');
    header('Expires: 0');
    header('Cache-Control: no-cache');

    $output = fopen('php://output', 'w');
// output the column headings
//fputcsv($output, array('Column 1', 'Column 2', 'Column 3'));
    $data = json_decode($_POST['data_export'], true);
    for ($x = 0; $x < sizeof($data); $x++) {
        fputcsv($output, $data[$x]);
    }
    fclose($output);
}
?>