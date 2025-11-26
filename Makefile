.PHONY: all install set-webhook uninstall
SHELL = /bin/bash
nfpath=./nginx/default.template 
nspath=./nginx/conf.d/default.conf
url=https://api.telegram.org/bot
all:
	docker-compose up
	docker-compose stop
install:
	. .env;\
	export DOMAIN=$$(echo "$$DOMAIN" | sed 's/\r//g');\
	export SECRET_TOKEN=$$(echo "$$SECRET_TOKEN" | sed 's/\r//g');\
	envsubst "\$${DOMAIN} \$${SECRET_TOKEN}" < $(nfpath) > $(nspath)
	export NGINX_CONF=fst-start;\
	docker-compose up certbot
	docker-compose stop
set-webhook:
	. .env;\
	export DOMAIN=$$(echo "$$DOMAIN" | sed 's/\r//g');\
	export TOKEN=$$(echo "$$TOKEN" | sed 's/\r//g');\
	export SECRET_TOKEN=$$(echo "$$SECRET_TOKEN" | sed 's/\r//g');\
	curl $(url)$$TOKEN/deleteWebHook;\
	curl $(url)$$TOKEN/setWebHook?url=$$DOMAIN"&"secret_token=$$SECRET_TOKEN;
uninstall:
	docker-compose down