# 🚀 Setup Guide - Our Love Journey AshTha

## Quick Start (5 Minutes)

### Step 1: Install Local Server
Download and install **XAMPP** (recommended):
- Windows: https://www.apachefriends.org/download.html
- Install to default location (C:\xampp)

### Step 2: Copy Project Files
1. Copy the entire `our-love-journey-ashtha` folder
2. Paste into: `C:\xampp\htdocs\`
3. Final path should be: `C:\xampp\htdocs\our-love-journey-ashtha\`

### Step 3: Start Services
1. Open XAMPP Control Panel
2. Click "Start" for **Apache**
3. Click "Start" for **MySQL**

### Step 4: Create Database
1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click "New" to create database
3. Database name: `ashtha_love`
4. Click "Create"
5. Click "Import" tab
6. Choose file: `db/ashtha_love.sql`
7. Click "Go"

### Step 5: Test Website
1. Open browser
2. Go to: `http://localhost/our-love-journey-ashtha/`
3. You should see the beautiful landing page! 💕

### Step 6: Access Admin Panel
1. Go to: `http://localhost/our-love-journey-ashtha/admin/login.php`
2. Username: `admin`
3. Password: `ashtha2026`
4. **IMPORTANT**: Change password immediately in settings!

---

## 📸 Adding Your Photos

### Method 1: Via Admin Panel (Recommended)
1. Login to admin panel
2. Click "Manage Photos"
3. Upload images one by one with captions

### Method 2: Manual Upload
1. Copy your photos to: `assets/images/`
2. Rename them meaningfully:
   - `first-meeting.jpg`
   - `first-chat.jpg`
   - `first-love.jpg`
   - `special-moments.jpg`
   - `forever.jpg`
3. Update image paths in HTML files

---

## 🎵 Adding Background Music

1. Find a romantic song (MP3 format)
2. Rename it to: `romantic.mp3`
3. Copy to: `assets/music/romantic.mp3`
4. The music will auto-play on landing page

**Recommended Songs:**
- Perfect by Ed Sheeran
- All of Me by John Legend
- A Thousand Years by Christina Perri

---

## 🌐 Hosting Online (Free)

### Option 1: InfinityFree (Recommended)
1. Sign up: https://infinityfree.net/
2. Create account (free)
3. Create new website
4. Note your FTP details
5. Upload files via FileZilla:
   - Host: Your FTP hostname
   - Username: Your FTP username
   - Password: Your FTP password
6. Create MySQL database in control panel
7. Import `db/ashtha_love.sql`
8. Update `db/config.php` with new database credentials

### Option 2: 000webhost
1. Sign up: https://www.000webhost.com/
2. Create website
3. Use File Manager to upload files
4. Create database and import SQL
5. Update config.php

---

## 🎨 Customization Tips

### Change Colors
Edit `assets/css/style.css`:
```css
:root {
    --blush-pink: #FFB6C1;  /* Change this */
    --deep-rose: #FF1493;   /* Change this */
    --soft-white: #FFF5F7;  /* Change this */
}
```

### Edit Love Story Timeline
1. Login to admin panel
2. Go to "Edit Love Story"
3. Add/edit/delete timeline events

### Add More Love Reasons
1. Login to admin panel
2. Go to "Manage Reasons"
3. Add as many reasons as you want!

### Edit Love Letters
Edit `letters.html` directly or create admin page for it

---

## 🎁 Surprise Delivery Ideas

### Idea 1: QR Code Gift
1. Generate QR code: https://www.qr-code-generator.com/
2. Enter your website URL
3. Download QR code image
4. Print on beautiful card
5. Write: "Scan this to see how much I love you 💕"

### Idea 2: Treasure Hunt
Create clues leading to the website:
- Clue 1: "Where we first met..."
- Clue 2: "Our favorite place..."
- Final Clue: QR code or URL

### Idea 3: Morning Surprise
Send the link on Feb 23 morning with message:
"Good morning my love! I made something special for you... ❤️"

---

## 🔒 Security Tips

1. **Change Admin Password**:
   - Login to admin panel
   - Go to Settings
   - Change default password

2. **Hide Admin URL**:
   - Rename `admin` folder to something secret
   - Example: `ashtha-secret-admin`

3. **Backup Database**:
   - Export database regularly from phpMyAdmin
   - Keep backup safe

---

## 📱 Mobile Testing

Test on mobile before sharing:
1. Find your computer's IP address
2. On mobile, go to: `http://YOUR_IP/our-love-journey-ashtha/`
3. Check all pages work properly

---

## 🐛 Troubleshooting

### Problem: Blank page
**Solution**: Check if Apache and MySQL are running in XAMPP

### Problem: Database connection error
**Solution**: 
1. Check database name in `db/config.php`
2. Verify MySQL is running
3. Check username/password

### Problem: Images not showing
**Solution**:
1. Check image paths are correct
2. Ensure images are in `assets/images/`
3. Check file permissions

### Problem: Admin login not working
**Solution**:
1. Verify database was imported correctly
2. Check `admin` table exists
3. Try default credentials again

---

## 💝 Final Checklist Before Sharing

- [ ] All photos uploaded and showing correctly
- [ ] Background music added and working
- [ ] Love story timeline completed
- [ ] All love reasons added
- [ ] Love letters written and edited
- [ ] Anniversary date set correctly (Feb 23, 2026)
- [ ] Admin password changed
- [ ] Tested on mobile device
- [ ] All pages load without errors
- [ ] Music plays (test with sound on)

---

## 🎉 You're Ready!

Your romantic website is ready to make her feel incredibly special! 

Remember: The most important thing is the love and effort you put into this. She'll absolutely love it! 💕

**Good luck and Happy Anniversary! 🎊**

---

## 📞 Need Help?

If you encounter any issues:
1. Check the troubleshooting section above
2. Review the README.md file
3. Double-check all file paths
4. Ensure all services are running

**Pro Tip**: Test everything at least 2-3 days before Feb 23 to fix any issues!
