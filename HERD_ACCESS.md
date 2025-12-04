# Accessing Your Site with Herd

## ✅ Herd Auto-Detection

Herd automatically detects Laravel sites in the configured directory. Since your project is in:
```
/Users/macphersondesigns/Library/Application Support/Herd/config/valet/Sites/Bellus Medical
```

## 🌐 Try These URLs

Herd converts folder names to URLs by:
- Converting to lowercase
- Replacing spaces with hyphens
- Adding `.test` domain

**Try accessing your site at:**
1. `http://bellus-medical.test` ⭐ (most likely)
2. `http://bellus-medical.local`
3. `http://bellusmedical.test`

## 📱 Using Herd Dashboard

1. **Open the Herd application** (from Applications or Spotlight)
2. Click on the **Sites** tab
3. Look for "Bellus Medical" in the list
4. Click the **Open** button or copy the URL

## 🔍 Verify Site is Detected

If you want to check via command line:
```bash
"/Users/macphersondesigns/Library/Application Support/Herd/bin/herd" list
```

## 🛠️ Manual Setup (if needed)

If Herd isn't detecting your site automatically, you can:

1. **Check Herd Settings:**
   - Open Herd app
   - Go to Settings → Sites
   - Make sure the directory path includes your site

2. **Restart Herd:**
   - Quit and reopen the Herd application
   - Or restart the Herd service

3. **Check Folder Permissions:**
   ```bash
   ls -la "/Users/macphersondesigns/Library/Application Support/Herd/config/valet/Sites/Bellus Medical"
   ```

## ✅ Quick Test

Once you have the URL, test it:
```bash
# Replace with your actual URL
curl -I http://bellus-medical.test
```

You should see HTTP 200 or 302 (redirect) if it's working.

## 🚀 Quick Start (If Herd Not Detecting Site)

If Herd isn't detecting your site automatically, you can use PHP's built-in server:

```bash
./start-server.sh
```

Then access: `http://localhost:8000`

## 🐛 Troubleshooting

### Site Not Showing in Herd?
1. **Manually add site in Herd:**
   - Open Herd app → Sites tab
   - Click "Add Site" or "+"
   - Browse to: `/Users/macphersondesigns/Library/Application Support/Herd/config/valet/Sites/Bellus Medical`
   - Set site name: `bellus-medical`

2. **Or use PHP built-in server:**
   ```bash
   ./start-server.sh
   ```

3. **Check Herd is running:**
   - Look for Herd icon in menu bar
   - Make sure Herd service is active

### Getting 404 or Connection Refused?
- Verify Herd is running: Check the Herd menu bar icon
- Check PHP version in Herd matches your project
- Look at Herd logs in the application

### Database Connection Issues?
Your database is already set up and working:
- Database: `bellus_medical`
- 185 tables imported
- Connection verified ✅

## 💡 Pro Tip

The easiest way is to:
1. Open Herd app
2. Go to Sites tab
3. Find your site and click Open

This will open it in your default browser with the correct URL!

