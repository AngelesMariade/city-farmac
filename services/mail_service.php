<?php

class MailService
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function enviar(string $toEmail, string $toName, string $subject, string $body, ?string $replyToEmail = null): bool
    {
        $driver = $this->config['driver'] ?? 'log';

        if ($driver === 'smtp' && !empty($this->config['host'])) {
            return $this->enviarSmtp($toEmail, $toName, $subject, $body, $replyToEmail);
        }

        return $this->registrarEnLog($toEmail, $toName, $subject, $body, $replyToEmail);
    }

    private function registrarEnLog(string $toEmail, string $toName, string $subject, string $body, ?string $replyToEmail): bool
    {
        $logPath = $this->config['log_path'] ?? (__DIR__ . '/../storage/mails.log');
        $dir = dirname($logPath);

        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $entry = sprintf(
            "========================================\nFecha: %s\nPara: %s <%s>\nResponder a: %s\nAsunto: %s\n\n%s\n",
            date('Y-m-d H:i:s'),
            $toName,
            $toEmail,
            $replyToEmail ?: ($this->config['from'] ?? 'no-reply@cityfarmac.com'),
            $subject,
            $body
        );

        return file_put_contents($logPath, $entry, FILE_APPEND | LOCK_EX) !== false;
    }

    private function enviarSmtp(string $toEmail, string $toName, string $subject, string $body, ?string $replyToEmail): bool
    {
        $host = $this->config['host'];
        $port = (int) ($this->config['port'] ?? 2525);
        $user = $this->config['user'] ?? '';
        $pass = $this->config['pass'] ?? '';
        $from = $this->config['from'] ?? 'no-reply@cityfarmac.com';
        $fromName = $this->config['from_name'] ?? 'City Farmac';

        $socket = @fsockopen($host, $port, $errno, $errstr, 10);
        if (!$socket) {
            error_log("Error conectando a SMTP {$host}:{$port} - {$errstr} ({$errno})");
            return false;
        }

        stream_set_timeout($socket, 10);

        $read = function () use ($socket): string {
            $data = '';
            while ($line = fgets($socket, 512)) {
                $data .= $line;
                if (isset($line[3]) && $line[3] === ' ') {
                    break;
                }
            }
            return $data;
        };

        $cmd = function (string $command) use ($socket, $read): string {
            fwrite($socket, $command . "\r\n");
            return $read();
        };

        $read();
        $cmd('EHLO localhost');

        if ($user !== '' && $pass !== '') {
            $cmd('AUTH LOGIN');
            $cmd(base64_encode($user));
            $cmd(base64_encode($pass));
        }

        $cmd("MAIL FROM:<{$from}>");
        $cmd("RCPT TO:<{$toEmail}>");
        $cmd('DATA');

        $headers = [
            "From: {$fromName} <{$from}>",
            "To: {$toName} <{$toEmail}>",
            'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
        ];
        if ($replyToEmail) {
            $headers[] = "Reply-To: {$replyToEmail}";
        }

        $message = implode("\r\n", $headers) . "\r\n\r\n" . str_replace(["\r\n", "\r", "\n"], "\r\n", $body) . "\r\n.";
        $response = $cmd($message);
        $cmd('QUIT');
        fclose($socket);

        return str_starts_with(trim($response), '250');
    }
}