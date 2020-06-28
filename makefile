# builds "public" directory
.PHONY: build
build:
	./node_modules/.bin/webpack --mode production

# builds "public" directory in dev mode
.PHONY: build.dev
build.dev:
	./node_modules/.bin/webpack --mode development

.PHONY: watch
watch:
	./node_modules/.bin/webpack --watch --mode development

.PHONY: laravel.clear
laravel.clear:
	./artisan cache:clear && \
	./artisan route:clear && \
	./artisan config:clear

.PHONY: test
test:
	phpunit ./