<?php

namespace app\Core;

class SmtpClient
{
    private $host;
    private $port;
    private $user;
    private $pass;
    private $fromEmail;
    private $fromName;

    public function __construct($host, $port, $user, $pass, $fromEmail, $fromName)
    {
        $this->host = $host;
        $this->port = $port;
        $this->user = $user;
        $this->pass = $pass;
        $this->fromEmail = $fromEmail;
        $this->fromName = $fromName;
    }

    public function send($to, $subject, $body)
    {
        $crlf = "\r\n";
        // Connect to server
        $socket = fsockopen($this->host, $this->port, $errno, $errstr, 15);
        if (!$socket) {
            error_log("SMTP Error: Could not connect to {$this->host}:{$this->port} - $errstr");
            return false;
        }

        $this->readResponse($socket);

        // EHLO
        fputs($socket, "EHLO " . $_SERVER['HTTP_HOST'] . $crlf);
        $this->readResponse($socket);

        // STARTTLS if port 587
        if ($this->port == 587) {
            fputs($socket, "STARTTLS$crlf");
            $this->readResponse($socket);
            stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            fputs($socket, "EHLO " . $_SERVER['HTTP_HOST'] . $crlf);
            $this->readResponse($socket);
        }

        // AUTH LOGIN
        if (!empty($this->user) && !empty($this->pass)) {
            fputs($socket, "AUTH LOGIN$crlf");
            $this->readResponse($socket);
            fputs($socket, base64_encode($this->user) . $crlf);
            $this->readResponse($socket);
            fputs($socket, base64_encode($this->pass) . $crlf);
            $this->readResponse($socket);
        }

        // MAIL FROM
        fputs($socket, "MAIL FROM: <{$this->fromEmail}>$crlf");
        $this->readResponse($socket);

        // RCPT TO
        fputs($socket, "RCPT TO: <$to>$crlf");
        $this->readResponse($socket);

        // DATA
        fputs($socket, "DATA$crlf");
        $this->readResponse($socket);

        // Send Headers & Body
        $message = "To: $to$crlf";
        $message .= "From: {$this->fromName} <{$this->fromEmail}>$crlf";
        $message .= "Subject: $subject$crlf";
        $message .= "MIME-Version: 1.0$crlf";
        $message .= "Content-Type: text/html; charset=UTF-8$crlf";
        $message .= $crlf . $body . $crlf;
        $message .= ".$crlf";

        fputs($socket, $message);
        $this->readResponse($socket);

        // QUIT
        fputs($socket, "QUIT$crlf");
        fclose($socket);

        return true;
    }

    private function readResponse($socket)
    {
        $data = "";
        while ($str = fgets($socket, 515)) {
            $data .= $str;
            if (substr($str, 3, 1) == " ") {
                break;
            }
        }
        return $data;
    }
}
