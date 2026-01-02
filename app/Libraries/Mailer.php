<?php

namespace App\Libraries;

use CodeIgniter\Email\Email;

class Mailer
{
    protected Email $email;
    public function __construct()
    {
        $this->email = service('email');
    }
    public function sendEmailNoReply(string $to, string $subject, string $message, array $cc = [], array $bcc = [])
    {
        try {
            $email = \Config\Services::email();
            $config = [
                'protocol'   => 'smtp',
                'SMTPHost'   => 'mail.rmconsultancy.link',
                'SMTPUser'   => 'no-reply@rmconsultancy.link',
                'SMTPPass'   => 'F72b3-poUWa-',
                'SMTPPort'   => 465,
                'SMTPCrypto' => 'ssl',
                'mailType'   => 'html',
                'charset'    => 'charset',
                'newline'    => '\r\n',
                'wordWrap'   => true
            ];
            $email->initialize($config);
            $email->setFrom('no-reply@rmconsultancy.link', 'Control de asistencia');
            $email->setTo($to);
            if (!empty($cc)) {
                $email->setCC($cc);
            }
            if (!empty($bcc)) {
                $email->setBCC($bcc);
            }
            $email->setSubject($subject);
            $email->setMessage($message);
            if ($email->send()) {
                return true;
            }
            $error = $email->printDebugger(['headers', 'subject', 'body']);
            log_message('error', 'Error al enviar el correo a: ' . $to . '. Detalles: ' . $error);
            return false;
        } catch (\Throwable $e) {
            log_message('critical', 'Excepción al enviar correo a: ' . $to . '. Detalles: ' . $e->getMessage());
            return false;
        }
    }
}
