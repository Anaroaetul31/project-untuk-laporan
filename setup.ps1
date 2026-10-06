# Install Laravel ke folder temporary
composer create-project laravel/laravel temp_project

# Copy file Controller & Model buatan kita tadi ke dalam folder Laravel
Copy-Item -Path "app\*" -Destination "temp_project\app" -Recurse -Force
Copy-Item -Path "routes\*" -Destination "temp_project\routes" -Recurse -Force

# Hapus folder app dan routes buatan awal untuk menghindari konflik saat dipindahkan
Remove-Item -Path "app" -Recurse -Force
Remove-Item -Path "routes" -Recurse -Force

# Pindahkan semua file Laravel dari temp_project ke direktori utama
Get-ChildItem -Path "temp_project" -Force | Move-Item -Destination ".\" -Force

# Hapus folder temp_project yang sudah kosong
Remove-Item "temp_project" -Recurse -Force

# Generate Application Key
php artisan key:generate

# Mulai server artisan di background
Start-Process -NoNewWindow -FilePath "php" -ArgumentList "artisan serve"
