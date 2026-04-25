<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Mail
 *
 * @author pato
 */
class Mail {

    private $config;

    function __construct() {
        $this->config = unserialize(mailConfig);
    }

    private static function sanitizeMail($address) {
        return filter_var(trim($address), FILTER_VALIDATE_EMAIL) ? trim($address) : '';
    }

    public static function sendMail($to) {
        $to = self::sanitizeMail($to);
        if ($to === '') return;
        $title = "!Bienvenido!";
        $message = "Gracias por tu registro, ahora podras acceder con esta direccion de correo y podras inscribirte a los talleres o ciclo de conferencias que mas te agraden.";
        $body = wordwrap($message, 70, "\r\n");
        $cabeceras = 'From: roxana@kokosys.com' . "\r\n" .
                'Reply-To: roxana@kokosys.com' . "\r\n" .
                'X-Mailer: PHP/' . phpversion();
        mail($to, $title, $body, $cabeceras);
    }

    public static function sendMailPaymentAproved($to, $event) {
        $to = self::sanitizeMail($to);
        if ($to === '') return;
        $event = strip_tags($event);
        $title = "Aprobacion de pago";
        $message = "¡Gracias por participar! Te confirmamos que tu pago se ha validado:";
        $message .= "Evento que pagaste: " . $event;
        $body = wordwrap($message, 70, "\r\n");
        $cabeceras = 'From: roxana@kokosys.com' . "\r\n" .
                'Reply-To: roxana@kokosys.com' . "\r\n" .
                'X-Mailer: PHP/' . phpversion();
        mail($to, $title, $body, $cabeceras);
    }

    public static function sendMassiveMail($to, $title, $message) {
        $to = self::sanitizeMail($to);
        if ($to === '') return;
        $title = "Bienvenido!";
        $message = "Gracias por tu registro, ahora podras acceder con esta direccion de correo y pdras inscribirte a los talleres o ciclo de conferencias que mas te agraden";
        $body = wordwrap($message, 70, "\r\n");
        $cabeceras = 'From: roxana@kokosys.com' . "\r\n" .
                'Reply-To: roxana@kokosys.com' . "\r\n" .
                'X-Mailer: PHP/' . phpversion();
        mail($to, $title, $body, $cabeceras);
    }

}
