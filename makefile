#docker
.PHONY: dockerBuild
dockerBuild:
	docker-compose -f docker-compose.dev.yml build

# useful when want to test/add/remove new dependencies
.PHONY: shell
shell:
	docker-compose -f docker-compose.dev.yml run --rm app

# builds "public" directory
.PHONY: build
build:
	docker-compose -f docker-compose.dev.yml run --rm app -c "./node_modules/.bin/webpack --mode production"

# builds "public" directory in dev mode
.PHONY: build.dev
build.dev:
	docker-compose -f docker-compose.dev.yml run --rm app -c "./node_modules/.bin/webpack --mode development"

.PHONY: watch
watch:
	docker-compose -f docker-compose.dev.yml run --rm app -c "./node_modules/.bin/webpack --watch --mode development"

.PHONY: laravel.clear
laravel.clear:
	cd mucha && \
	./artisan cache:clear && \
	./artisan route:clear && \
	./artisan config:clear

.PHONY: test
test:
	cd mucha && \
	phpunit ./