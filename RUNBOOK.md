# Deployment Runbook Server UAS Sistem Operasi

Beny Nurochman, A11.2025.16313. Ubuntu Server 26.04.1 LTS, IP 192.168.63.13, domain a11202516313.local.

![Arsitektur server](arsitektur-server.png)

## Layanan

| Layanan | Fungsi | Konfigurasi | Cek status |
| --- | --- | --- | --- |
| Nginx | Web www, admin, webmail | /etc/nginx/sites-available/ | `systemctl status nginx` |
| PHP-FPM | Menjalankan PHP | /etc/php/8.5/fpm/ | `systemctl status php8.5-fpm` |
| MariaDB | Database | /etc/mysql/ | `systemctl status mariadb` |
| BIND9 | DNS internal | /etc/bind/ | `systemctl status named` |
| vsftpd | Transfer file (akun ftpweb) | /etc/vsftpd.conf | `systemctl status vsftpd` |
| Postfix | SMTP | /etc/postfix/main.cf | `systemctl status postfix` |
| Dovecot | IMAP | /etc/dovecot/conf.d/ | `systemctl status dovecot` |
| Roundcube | Webmail | /etc/roundcube/config.inc.php | buka webmail di browser |
| OpenSSH | Akses jarak jauh (hanya key) | /etc/ssh/sshd_config.d/ | `systemctl status ssh` |
| UFW | Firewall | /etc/ufw/ | `sudo ufw status verbose` |
| Fail2ban | Anti brute-force | /etc/fail2ban/jail.local | `sudo fail2ban-client status` |
| Backup | Dump database, cron 01.00 UTC | /usr/local/sbin/backup-db.sh, /etc/cron.d/backup-db | `sudo ls -lh /var/backups/db` |

## Memeriksa semua layanan

```bash
systemctl is-active ssh named nginx php8.5-fpm mariadb vsftpd postfix dovecot fail2ban
```

Jika ada yang tidak active: `sudo systemctl restart NAMA`, lalu `sudo journalctl -u NAMA -n 30`.

## Backup manual

```bash
sudo /usr/local/sbin/backup-db.sh
sudo ls -lh /var/backups/db
```

## Uji restore (data asli tidak berubah)

```bash
F=$(sudo sh -c 'ls -t /var/backups/db/*.sql.gz | head -n1'); echo $F
sudo mariadb -e "DROP DATABASE IF EXISTS db_restore_test; CREATE DATABASE db_restore_test;"
sudo zcat "$F" | sudo mariadb db_restore_test
sudo mariadb -e "SELECT COUNT(*) FROM db_restore_test.data_test;"
```

## Pemulihan database asli (menimpa tabel yang ada)

```bash
sudo zcat /var/backups/db/NAMA_FILE.sql.gz | sudo mariadb db_projek_uts
```

## Jika terblokir Fail2ban (dari konsol VM)

```bash
sudo fail2ban-client unban 192.168.63.1
```

## Catatan

- Fungsi array_first/array_last pada bootstrap.php Roundcube dibungkus function_exists karena bentrok dengan PHP 8.5. Pembaruan paket dapat menimpa perbaikan ini.
- Password dan kunci rahasia tidak disimpan di repository.
