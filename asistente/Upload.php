<?php

include '../config/configUpload.php';

class Upload {

    public function uploadPayment($file, $post) {
        $pathUpload = unserialize(uploadPagos);
        $usuario = unserialize($_SESSION['usuario']);
        $message = "ERROR";
        if (isset($file['payment'])) {
            if ($file['payment']['name']=='') {
                header("Location: Dashboard.php?message=Adjunte un archivo valido");
            }
            if ($file['payment']['name']) {
                $fileExtencion = pathinfo($file['payment']['name'], PATHINFO_EXTENSION);
                if ($fileExtencion == 'png' || $fileExtencion == 'jpg' || $fileExtencion == 'pdf') {
                    if ($file['payment']['size'] > $pathUpload['max_upload_size']) {
                        if ($file['payment']['error']) {
                            $message = 'Error al cargar el archivo ' . $file['payment']['error'];
                        } else {
                            //$destination_path = getcwd() . DIRECTORY_SEPARATOR . $pathUpload['pathUpload'] . DIRECTORY_SEPARATOR;                    

                            $namePayment = $usuario['id'] . "_" . $post['idPago'] . "_" . date('dmYHis') . "_" . $file["payment"]["name"];
                            echo "Payment: " . $namePayment;
                            $destination_path = $pathUpload['pathUpload'];
                            //$target_path = $destination_path . basename($file["payment"]["name"]);

                            $payment = $destination_path . basename($namePayment);
                            move_uploaded_file($file['payment']['tmp_name'], $payment);
                            $message = "OK";

                            $this->registraPago($post['idPago'], $payment, $usuario['id']);
                        }
                        echo $message;
                    } else {
                        echo "Archivo demasiado grande";
                    }
                } else {
                    header("Location: Dashboard.php?message=Solo se permiten los siguientes formatos: png,jpg,pdf");
                }
            }
        } else {
            header("Location: Dashboard.php?message=Archivo demasiado grande, solo se permite un maximo de 5mb.");
        }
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