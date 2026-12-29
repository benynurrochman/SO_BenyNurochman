# Server UAS Sistem Operasi

Konfigurasi server Ubuntu untuk Tugas Capstone Projek Sistem Operasi, Universitas Dian Nuswantoro.

Beny Nurochman, A11.2025.16313. Dosen: Adhitya Nugraha S.Kom, M.CS.

Server: Ubuntu Server 26.04.1 LTS (VirtualBox), IP 192.168.63.13, domain a11202516313.local.

## Dokumentasi

- [Arsitektur server](ARSITEKTUR.md)
- [Deployment runbook](RUNBOOK.md)

## Layanan

- Nginx dan PHP: form Kritik dan Saran, Panel Admin, webmail Roundcube
- MariaDB, BIND9, vsftpd, Postfix, Dovecot
- Keamanan: UFW, Fail2ban, SSH hanya dengan key
- Backup database terjadwal dengan cron

## Isi repository

| File | Keterangan |
| --- | --- |
| nginx.conf, nginx-sites/ | Web server dan virtual host |
| db.a11202516313.local, named.conf.local, named.conf.options | DNS |
| my.cnf, 50-server.cnf | MariaDB |
| vsftpd.conf | FTP |
| main.cf, 99-local.conf | Postfix dan Dovecot |
| roundcube-config.redacted.php | Webmail, rahasia disamarkan |
| 00-hardening.conf, jail.local, ufw-rules.txt | SSH, Fail2ban, firewall |
| backup-db.sh, backup-db | Skrip backup dan jadwal cron |
| index.php | Panel Admin |

Password dan kunci rahasia tidak disimpan di repository ini.
