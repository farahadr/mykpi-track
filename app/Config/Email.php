<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public $fromEmail = 'farahmohamadisa@gmail.com';
    public $fromName  = 'MyKPI Track System';

    public $protocol  = 'smtp';
    public $SMTPHost  = 'smtp.gmail.com';
    public $SMTPUser  = 'farahmohamadisa@gmail.com';
    public $SMTPPass  = 'gqhe sqou kdrf yxup';
    public $SMTPPort  = 587;
    public $SMTPCrypto = 'tls';

    public $mailType = 'html';
    public $charset  = 'UTF-8';
    public $newline  = "\r\n";
    public $CRLF     = "\r\n";
}
