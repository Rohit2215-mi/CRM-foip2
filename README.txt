SETUP (cPanel / any PHP 8+ hosting)
1. Create a MySQL database + user in cPanel. Import install.sql in phpMyAdmin.
2. Edit config.php with the DB details.
3. Upload all files to public_html (or a subfolder) and open your domain.
4. Click "Request employee access" - the FIRST account created becomes Admin. Later signups wait for approval in Team.
META LEAD ADS
- developers.facebook.com > your App > Webhooks > Page > Callback URL: https://YOURDOMAIN/webhook.php, Verify token = META_VERIFY_TOKEN from config.php. Subscribe to "leadgen".
- Put App Secret in META_APP_SECRET and a long-lived Page Access Token (leads_retrieval permission) in META_PAGE_TOKEN.
- Test with Meta's Lead Ads Testing Tool. New Meta leads are auto-assigned to the employee with the fewest leads.
Use HTTPS (free SSL in cPanel).
