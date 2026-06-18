# Simple Java + PHP Project

Repo sederhana yang berisi dua program calculator kecil: satu ditulis dalam Java (console app), satu ditulis dalam PHP (web app). Cocok untuk testing/upload ke GitHub.

## Struktur Folder

```
simple-java-php-project/
├── java/
│   └── Calculator.java
├── php/
│   └── index.php
└── README.md
```

## Cara Menjalankan Java

Pastikan JDK sudah terinstall (`java -version` dan `javac -version`).

```bash
cd java
javac Calculator.java
java Calculator
```

Program akan minta dua angka dan satu operator (+, -, *, /), lalu menampilkan hasilnya di terminal.

## Cara Menjalankan PHP

Pastikan PHP sudah terinstall (`php -v`).

```bash
cd php
php -S localhost:8000
```

Lalu buka browser ke `http://localhost:8000`. Akan muncul form calculator sederhana yang dihitung oleh PHP.

## Cara Upload ke GitHub

1. Buat repo baru di GitHub (jangan tambahkan README/gitignore otomatis kalau mau pakai punya ini).
2. Di folder project ini, jalankan:

```bash
git init
git add .
git commit -m "Initial commit: Java + PHP simple calculator"
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPO.git
git push -u origin main
```

Ganti `USERNAME` dan `NAMA-REPO` sesuai repo kamu.
