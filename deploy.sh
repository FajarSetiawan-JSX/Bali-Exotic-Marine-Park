CronJob image (hapus setelah 1 menit)
mkdir -p /home/poij6812/bemp/storage/app/public && [ ! -e /home/poij6812/public_html/bemp-dev.pointpro.my.id/storage ] && ln -s /home/poij6812/bemp/storage/app/public /home/poij6812/public_html/bemp-dev.pointpro.my.id/storage

Cronjob clear cache (hapus setelah 1 menit)
cd /home/poij6812/bemp && /usr/local/bin/php artisan config:clear

Cronjob queue (biarkan hidup)
cd /home/poij6812/bemp && /usr/bin/flock -n storage/queue.lock /usr/local/bin/php artisan queue:work --queue=download_user_pdf,download_all_user_pdf,download_user_xlsx,download_all_user_xlsx,download_schedule_pdf,download_schedule_xlsx,download_templete_xlsx,upload_presence_xlsx,download_absence_pdf,download_absence_xlsx,download_effective_schedule_pdf,download_effective_schedule_xlsx --stop-when-empty --tries=3 --timeout=300 >> storage/logs/queue.log 2>&1