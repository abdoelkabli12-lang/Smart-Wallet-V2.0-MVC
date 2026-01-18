<?php
require_once __DIR__ . '/../email_send.php';

class OtpService
{
    public function send(string $email): bool
    {
        return sendOTP($email);
    }
}

