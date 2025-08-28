# Uganda Presidential Elections Archive (2016 & 2021)

A Laravel 12 application that scrapes and downloads **both 2016 and 2021 Presidential Election** tally sheets from the Electoral Commission of Uganda website. Complete historical archive of official district-level results.

## 🗳️ Elections Information

### 2021 Presidential Election
- **Election Date:** January 14, 2021
- **Total Districts:** 146
- **Downloaded:** 134 PDFs (12 failed)

### 2016 Presidential Election
- **Election Date:** February 18, 2016
- **Total Districts:** 110
- **Downloaded:** 110 PDFs (100% success)

**Combined Archive:** 256 total districts, 244 PDFs downloaded

## ✨ Features

- 🏛️ **Official Data**: Direct from Electoral Commission of Uganda
- 📄 **Dual Archive**: 244 original tally sheet PDFs from both elections
- 🔍 **Advanced Filtering**: Search by district, filter by year/status
- 💾 **Database Storage**: Complete metadata with download tracking
- 🌐 **Web Interface**: User-friendly interface with election statistics
- 📊 **Historical Comparison**: Side-by-side 2016 vs 2021 data
- 🔗 **Failed Download Links**: Direct links to EC website for unavailable files
- 📱 **Network Access**: Accessible from any device on your network

## 🚀 Quick Start

1. **Install dependencies:**
   ```bash
   composer install
   ```

2. **Setup environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan migrate
   php artisan storage:link
   ```

3. **Scrape the data:**
   ```bash
   # Scrape both elections (default)
   php artisan ec:scrape

   # Scrape specific year
   php artisan ec:scrape --year=2021
   php artisan ec:scrape --year=2016
   ```

4. **Start web server:**
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

5. **Access the archive:**
   - Local: http://localhost:8000
   - Network: http://[YOUR-IP]:8000

## 📊 Current Status

- **Total Districts**: 256 (146 from 2021 + 110 from 2016)
- **Successfully Downloaded**: 244 PDFs (134 from 2021 + 110 from 2016)
- **Failed Downloads**: 12 districts (only from 2021, files not available on EC server)
- **Total Archive Size**: ~420MB
- **Network Accessible**: ✅ Running on 0.0.0.0:8000

## 🔍 Web Interface Features

### Statistics Dashboard
- Overview of election data and download statistics
- Quick access to all sections
- Election information and context

### Tally Sheets Browser
- **Election Year Filter:**
  - All Years (256)
  - 2021 Election (146)
  - 2016 Election (110)
- **Status Filter Options:**
  - All Districts
  - Downloaded PDFs (244)
  - Failed Downloads (12)
- **Search**: Find districts by name or code
- **Download Actions**: Direct PDF download or link to original source

### Failed Downloads Handling
- Clear indication of unavailable files
- Direct links to try original EC website
- Explanation of why downloads might fail
- Guidance on alternative access methods

## 🛠️ Commands

```bash
# Test scraping without downloads (both years)
php artisan ec:scrape --test

# Test specific year
php artisan ec:scrape --test --year=2016

# Full scraping with downloads (both years)
php artisan ec:scrape

# Scrape specific year only
php artisan ec:scrape --year=2021
php artisan ec:scrape --year=2016

# Run tests
php artisan test

# Start network-accessible server
php artisan serve --host=0.0.0.0 --port=8000
```

## 📁 Archive Structure

```
storage/app/public/tally_sheets/
├── 2021/
│   ├── PRESIDENT_001_APAC.pdf
│   ├── PRESIDENT_002_ARUA.pdf
│   └── ... (134 total PDFs)
└── 2016/
    ├── District001_TallySheet_PRESIDENT_1.pdf
    ├── District002_TallySheet_PRESIDENT_1.pdf
    └── ... (110 total PDFs)
```

## 🌐 Network Access

The application is configured to be accessible across your network:
- **Primary IP**: http://192.168.1.125:8000
- **From mobile devices**: Connect to same WiFi, use the IP above
- **From other computers**: Use the same network IP

## ⚠️ Failed Downloads

12 districts have tally sheets that couldn't be downloaded because:
- PDF files are not available on the EC server
- Files may have been moved or removed
- URL pattern doesn't match expected format

**For failed downloads:**
- Use the "Try Original" button to access EC website directly
- Check the main EC results page for alternative formats
- Re-run the scraper to retry: `php artisan ec:scrape`

## 📋 Requirements

- PHP 8.2+
- Composer
- Laravel 12
- SQLite (default)
- Network connection for scraping

## 📄 License

MIT License - Educational and research purposes.

## ⚖️ Disclaimer

This archive is for educational and research purposes. All data belongs to the Electoral Commission of Uganda. Please respect their terms of service.
