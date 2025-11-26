# Savetube
  This bot is developed in php, is designed to download videos from YouTube to the Telegram bot, runs in a Docker container, uses nginx server and is configured using Makefile and .env files.
## Install
  The following commands perform the installation of the project:

    git clone https://github.com/288dbvv/Savetube.git
    cd Savetube
## Configure
  First you have to set the parameters of the .env file:
  
    EMAIL=YOUR_EMAIL # Used to configure Let's Encrypt certbot
    DOMAIN=YOUR_DOMAIN # Your docker server address
    TOKEN=YOUR_TOKEN # Token of your telegram bot. Can be obtained from @BotFather
    NGINX_CONF=default # Default setting. Don't touch
    SECRET_TOKEN=YOUR_SECRET_TOKEN # Sets the token for the "X-Telegram-Bot-Api-Secret-Token" header
    
  If you don't know what X-Telegram-Bot-Api-Secret-Token is for, more information can be found here: https://core.telegram.org/bots/api#setwebhook

  The second thing you need to do is configure the bot using "Make":
  
    make install # Installing the certificate and configuring the default.conf file for nginx
    make set-webhook # Sets up your bot's webhook
    make # Performs final nginx configuration and runs docker-compose test

  If you skip the last command, there will be errors related to the default.conf file
## And congratulations on launching the bot!
  If you encounter any problems or bugs, I invite you to the discussion in the "Issue" tab.  
  If you need to delete containers, you can use the command:

    make uninstall
