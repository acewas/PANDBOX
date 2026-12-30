# Run Pandbox locally

Use these steps after restarting Windows.

## Django app

1. Open `C:\Users\HORR-ACE\Documents\PANDBOX` in VS Code.
2. Open the VS Code integrated terminal.
3. Start the app:

   ```powershell
   .\.venv\Scripts\python.exe manage.py runserver 127.0.0.1:8000
   ```

4. Open [http://127.0.0.1:8000](http://127.0.0.1:8000).
5. Press `Ctrl+C` in the terminal to stop the app.

VS Code: press `F5` and select **Django: Run local server** to start it in the debugger.

If dependencies are missing:

```powershell
.\.venv\Scripts\python.exe -m pip install -r requirements.txt
.\.venv\Scripts\python.exe manage.py check
```

## PHP app with XAMPP

The PHP app is installed in `C:\xampp2\htdocs\PANDBOX`, with Apache configured for port `8081` and the virtual host `pandbox.local`.

After restarting Windows:

1. Start Apache and MySQL from `C:\xampp2\xampp-control.exe`.
2. Ensure `C:\xampp2\htdocs\PANDBOX\public_html\config.local.php` exists and contains:

   ```php
   <?php

   return [
       'database_host' => '127.0.0.1',
       'database_name' => 'pandbox_local',
       'database_user' => 'root',
       'database_password' => '',
       'admin_setup_key' => 'your-local-admin-key',
       'site_url' => 'http://pandbox.local:8081',
   ];
   ```

3. Open [http://pandbox.local:8081](http://pandbox.local:8081).

If Apache was started manually instead of through XAMPP Control:

```powershell
C:\xampp2\apache\bin\httpd.exe
```

If Apache configuration was changed:

```powershell
C:\xampp2\apache\bin\httpd.exe -t
C:\xampp2\apache\bin\httpd.exe -k restart
```

If MySQL or Apache stops, restart its module in XAMPP Control. `C:\xampp2\apache\conf\extra\httpd-vhosts.conf` should contain the Pandbox virtual host on port `8081`, and Windows hosts should map `pandbox.local` to `127.0.0.1`.

Stop Apache/MySQL in XAMPP Control or stop the direct Apache process with:

```powershell
taskkill /F /IM httpd.exe
taskkill /F /IM mysqld.exe
```
