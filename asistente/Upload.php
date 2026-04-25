<?php

include '../config/configUpload.php';

class Upload {

    public function uploadPayment($file, $post) {
        $pathUpload = unserialize(uploadPagos);
        $usuario = unserialize($_SESSION['usuario']);

        if (!isset($file['payment']) || $file['payment']['name'] == '') {
            header("Location: Dashboard.php?message=Adjunte un archivo valido");
            exit;
        }

        if ($file['payment']['error'] !== UPLOAD_ERR_OK) {
            header("Location: Dashboard.php?message=Error al cargar el archivo, intente nuevamente");
            exit;
        }

        if ($file['payment']['size'] > $pathUpload['max_upload_size']) {
            header("Location: Dashboard.php?message=Archivo demasiado grande, solo se permite un maximo de 5mb.");
            exit;
        }

        $allowedMimes = array('image/jpeg', 'image/png', 'application/pdf');
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['payment']['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mimeType, $allowedMimes)) {
            header("Location: Dashboard.php?message=Solo se permiten los siguientes formatos: png,jpg,pdf");
            exit;
        }

        $allowedExtensions = array('png', 'jpg', 'jpeg', 'pdf');
        $fileExtension = strtolower(pathinfo($file['payment']['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExtension, $allowedExtensions)) {
            header("Location: Dashboard.php?message=Solo se permiten los siguientes formatos: png,jpg,pdf");
            exit;
        }

        $idPago = intval($post['idPago']);
        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($file['payment']['name']));
        $namePayment = intval($usuario['id']) . "_" . $idPago . "_" . date('dmYHis') . "_" . $safeName;
        $destination_path = $pathUpload['pathUpload'];
        $payment = $destination_path . $namePayment;

        if (!move_uploaded_file($file['payment']['tmp_name'], $payment)) {
            header("Location: Dashboard.php?message=Error al guardar el archivo, intente nuevamente");
            exit;
        }

        $this->registraPago($idPago, $payment, intval($usuario['id']));
    }

    private function registraPago($idPago, $payment, $idUsuario) {
        include '../dao/DAOUsuario.php';
        $dao = new DAOUsuario();
        $dao->registraPago($idPago, $payment, $idUsuario);
        header("Location: Dashboard.php");
    }

}

session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../index.php?message=Debe iniciar session');
}
$upload = new Upload();
$upload->uploadPayment($_FILES, $_POST);
?>