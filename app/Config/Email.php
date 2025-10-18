
namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public $fromEmail  = 'tucorreo@gmail.com'; // 💌 tu correo Gmail
    public $fromName   = 'Schooltime';
    public $recipients = '';

    public $protocol = 'smtp';
    public $SMTPHost = 'smtp.gmail.com';
    public $SMTPUser = 'tucorreo@gmail.com'; // 💌 mismo correo Gmail
    public $SMTPPass = 'tu_contraseña_de_aplicación'; // ⚠️ ver paso 2
    public $SMTPPort = 587;
    public $SMTPCrypto = 'tls';

    public $mailType = 'html';
    public $charset  = 'utf-8';
    public $wordWrap = true;
}
