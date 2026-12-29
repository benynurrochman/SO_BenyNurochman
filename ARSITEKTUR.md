# Arsitektur Server UAS Sistem Operasi

VM Ubuntu Server (VirtualBox), IP 192.168.63.13, domain a11202516313.local.

```mermaid
flowchart TB
    H["Host Windows 192.168.63.1<br/>Browser, FileZilla, SSH client"]
    NAT["NAT: internet untuk update paket"]
    subgraph VM["VM Ubuntu Server 192.168.63.13"]
        FW["UFW: 22, 53, 80, 21, 40000-40100<br/>Fail2ban: sshd, vsftpd"]
        SSH["OpenSSH :22 (hanya key)"]
        DNS["BIND9 :53"]
        NG["Nginx :80<br/>www, admin, webmail"]
        FTP["vsftpd :21 (ftpweb)"]
        PHP["PHP-FPM<br/>Form, Panel Admin, Roundcube"]
        DB[("MariaDB (lokal)")]
        DC["Dovecot IMAP :143 (lokal)"]
        PF["Postfix SMTP :25 (lokal)"]
        MD[("Maildir: jeki, maul")]
        CR["Cron + backup-db.sh<br/>/var/backups/db"]
        WEB[("/var/www/html/projek_uts")]
    end
    H -->|Host-Only| FW
    NAT --- VM
    FW --> SSH
    FW --> DNS
    FW --> NG
    FW --> FTP
    NG --> PHP
    NG --> WEB
    FTP --> WEB
    PHP --> DB
    PHP -->|IMAP| DC
    PHP -->|SMTP| PF
    PF --> MD
    DC --> MD
    CR --> DB
```

## Domain dan subdomain

| Nama | Fungsi |
| --- | --- |
| www.a11202516313.local | Form Kritik dan Saran |
| admin.a11202516313.local | Panel Admin |
| webmail.a11202516313.local | Webmail Roundcube |
| ftp.a11202516313.local | FTP |
| mail.a11202516313.local | Server e-mail |
| ns.a11202516313.local | Name server |
