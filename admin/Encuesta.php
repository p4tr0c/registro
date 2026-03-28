<?php

include '../dao/DAOUsuario.php';
session_start();
if (isset($_SESSION['usuario'])) {
    $usuario = unserialize($_SESSION['usuario']);
    if ($usuario['id_rol'] == 1) {
        $daoUsuario = new DAOUsuario();
        $resultado = $daoUsuario->getResultadoEncuesta();
    } else {
        $_SESSION = array();
        session_destroy();
        header('Location: ../index.php?message=Permisos insuficientes');
    }
} else {
    header('Location: ../index.php?message=Debe iniciar session');
}
if (isset($_GET['message'])) {
    echo $_GET['message'];
}
?>
<?php

$estadistica = $resultado['estadistica'];
$puntos = $resultado['puntos'];
$comentarios = $resultado['comentarios'];
//var_dump($estadistica);
/*for ($index = 0; $index < count($estadistica); $index++) {
    echo "<tr><td>" . $estadistica[$index]['votos'] . "</td><td>" . $estadistica[$index]['calificacion'] . "</td><td>" . $estadistica[$index]['pregunta'] . "</td></tr>";
}*/

ob_clean();
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=export_' . date("Y-m-d-H-i-s") . '.csv');
header('Expires: 0');
header('Cache-Control: no-cache');

$output = fopen('php://output', 'w');
// output the column headings
fputcsv($output,array('Se muestra el numero de votos agrupados por calificacion, cabe mencionar que la califacion esta medida de 1 a 5'));
fputcsv($output, array('Numero de Votos', 'Calificacion', 'Pregunta'));
$data = $estadistica;
for ($x = 0; $x < sizeof($data); $x++) {
    fputcsv($output, $data[$x]);
}

fputcsv($output, array(''));
fputcsv($output,array('Se muestra el puntaje total por cada pregunta'));
fputcsv($output, array('Calificacion', 'Pregunta'));
$data = $puntos;
for ($x = 0; $x < sizeof($data); $x++) {
    fputcsv($output, $data[$x]);
}

fputcsv($output, array(''));
fputcsv($output,array('Se muestran los comentarios obtenidos de las preguntas abiertas'));
fputcsv($output, array('Comentarios', 'Pregunta'));
$data = $comentarios;
for ($x = 0; $x < sizeof($data); $x++) {
    fputcsv($output, $data[$x]);
}

fclose($output);
?>