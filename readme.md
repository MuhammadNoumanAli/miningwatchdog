## About Yo!Kart B2B

Yo!Kart B2B is a purpose-built marketplace solution that has been engineered to give enterprises and SMBs a contemporary platform to conduct B2B eCommerce. The B2B marketplace software simplifies business transactions with features that are offered out of the box. Businesses can drive growth with an eCommerce platform that is engineered to facilitate ease of B2B eCommerce. Yo!Kart B2B enables buyers to place requests for bulk quantities by asking for quotations. After negotiations, the deal is finalized



## System Requirements
You will require the following server specifications for setting up the Yokart scripts:

- Environment : LAMP (Linux, Apache, MySQL, and PHP)

   - Supported Operating Systems: 
       - Linux x86
       - x86-64
   - Supported Web Servers: 
       - Apache 2.4.x
       - Nginx
   - PHP Compatibility: 7.4
   - Server Hosting :
       - Ability to run scheduled jobs.
       - Ability to override options in .htaccess files
   - Required Extensions:
       - GD with Free Font support
       - Zlib with zip support
       - JSON
       - DOM
       - cURL function should be enabled
       - Mbstring should be enabled
       - Iconv function should be enabled
       - Fileinfo function should be enabled
       - Calendar function should be enabled
       - Ioncube Loader
       - PHP Composer should be installed
       - Memory_limit 64M or more (Some pages with advanced feature may need upto 128M)
   - My SQL:
       - 5.7 or greater
       - sql_mode - strict_trans_tables should be disabled.

## Documentation & Updates

- [Documentation](https://www.yo-kart.com/resource-center.html) Find All The Resources At One Place To Help You Setup Your eCommerce Marketplace Successfully.
- [Feature List](https://support.fatbit.com/yokart-b2b/complete-feature-list) Feature List.


## Installation Instructions

1. **Prerequisite**

	- You are able to aceess the server using **SSH**.
	- You have installed **Apache** , **MySql** and **PHP** on linux server.
	- You have installed ioncube loader compatible to **Fatbit library v2.3**

1. **Clone Yo!Kart**

    Install git and clone Clone Yo!Kart to your root directory.

		sudo apt install git
		git --version
		cd ./path/to/your/rootdir
		git clone -b BR_RV_1.0.0 https://github.com/AblySoft268/Yokart-B2B.git .
		
    **Note:** OR if you have script files, Upload script files to the root directory and continue.

2. **Copy git-ignored files**

    Copy everything from `git-ignored-files` to root directory.

		cp -r git-ignored-files/* .

3. **Install Fatbit Library**

    Download and install Fatbit library and unzip to library directory.

		wget http://fatlib.4livedemo.com/download/v2.3/core.zip
		unzip core.zip -d library
		rm core.zip

4. **Install Dependencies**

    It will update versions of packages to be installed with your system.

		composer update

5. **Import Database**

    We have `sample.sql` (with default data) and `blank.sql`(without default data) database in `database` directory. Database can be imported as per requirement.

		mysql -u mysqlUsername -p mysqlDatabase < database/sample.sql
		mysqlPassword

6. **Connect Database**

    Configure MySQL database connection settings in `public/settings.php`

		nano public/settings.php

    `settings.php` file will look like below

		<?php
		define('CONF_WEBROOT_FRONTEND', '/');
		define('CONF_WEBROOT_BACKEND', '/admin/');
		define('CONF_DB_SERVER', 'localhost');
		define('CONF_DB_USER', 'root');
		define('CONF_DB_PASS', '');
		define('CONF_DB_NAME', '');
    Save and Exit (Ctrl+x and Shift+y)

7. **Grant Permissions**

		sudo mkdir user-uploads/caching
		sudo mkdir public/cache
		sudo touch mbs-errors.log
		sudo touch public/robots.txt

		sudo chmod -R 777 user-uploads
		sudo chmod -R 777 public/cache
		sudo chmod 777 mbs-errors.log
		sudo chmod 777 public/robots.txt

8. **Clone user-uploads - (Optional)**

    Only Required If We have `sample.sql` (with default data) Database 

		wget http://download.yokartb2b.4livedemo.com/user-uploads.zip
		unzip user-uploads.zip
		rm user-uploads.zip
		sudo chmod -R 777 user-uploads

9. **Upload License**
		Upload provided license file "license.txt" to ‘/library/’ in the scripts
		Or
		nano /library/license.txt
    Paste license key and Save and Exit (Ctrl+x and Shift+y)

10. **Setup Cron Job**

		crontab -e
		*/2 * * * * /usr/bin/curl  -s https://yourdomain.com/cron > /dev/null 2>&1
    Save and Exit (Ctrl+x and Shift+y)
    **Note:** The command may vary depending upon the products and their version.

11. **Create Procedure**

    - Login to admin dashboard 
	- Open url https://yourdomain.com/admin/admin-users/createProcedures to create procedures.

12. **Custom Configuration**

    Update `{root}/conf/conf-common.php` as per your requirements
		
		define('CONF_DEVELOPMENT_MODE', false);
		define('CONF_USE_FAT_CACHE', true);

## Contributors

You may contribute in several ways like creating new features, fixing bugs, improving documentation.
		[Find more information in CHANGELOG.md](CHANGELOG.md).
